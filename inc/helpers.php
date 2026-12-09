<?php
/**
 * Template helpers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Blank media placeholder — every image/video slot on this build is empty
 * on purpose, rendered as a neutral hatched box.
 */
function tmc_blank( $class = '' ) {
	printf(
		'<span class="blank-media %s" aria-hidden="true"></span>',
		esc_attr( $class )
	);
}

/**
 * Urdu text, right-to-left in the Nastaliq face.
 */
function tmc_urdu( $text, $tag = 'span', $class = '' ) {
	if ( '' === (string) $text ) {
		return;
	}
	printf(
		'<%1$s class="urdu %2$s" dir="rtl">%3$s</%1$s>',
		esc_attr( $tag ),
		esc_attr( $class ),
		esc_html( $text )
	);
}

/**
 * Display date, e.g. "3 Dec 2026".
 */
function tmc_date( $post_id = null ) {
	return get_the_date( 'j M Y', $post_id );
}

/**
 * Post meta with default.
 */
function tmc_meta( $key, $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	$value   = get_post_meta( $post_id, $key, true );
	return is_string( $value ) ? $value : '';
}

/**
 * All categories split into departments and union committees.
 * UC terms use the slug pattern uc-{n}-{name} (same as the live site).
 *
 * @return array{departments: array, ucs: array}
 */
function tmc_terms() {
	$departments = array();
	$ucs         = array();

	foreach ( get_categories( array( 'hide_empty' => false ) ) as $term ) {
		if ( preg_match( '/^uc-(\d+)-/', $term->slug, $m ) ) {
			$term->uc_no         = (int) $m[1];
			$term->chairman      = get_term_meta( $term->term_id, 'chairman', true );
			$term->vice_chairman = get_term_meta( $term->term_id, 'vice_chairman', true );
			$ucs[]               = $term;
		} else {
			$departments[] = $term;
		}
	}

	usort(
		$ucs,
		function ( $a, $b ) {
			return $a->uc_no <=> $b->uc_no;
		}
	);

	return array(
		'departments' => $departments,
		'ucs'         => $ucs,
	);
}

/**
 * Count of published updates (optionally within a term).
 */
function tmc_update_count( $term_id = null ) {
	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'no_found_rows'  => false,
	);

	if ( $term_id ) {
		$args['cat'] = $term_id;
	}

	$query = new WP_Query( $args );
	$count = (int) $query->found_posts;
	wp_reset_postdata();

	return $count;
}

/**
 * Central query builder for Gulberg360 / advance search / category filters.
 *
 * @param array $f Filter values: q, uc (term_id), block, department (slug),
 *                 year, month, from, to.
 * @return WP_Query|null null when a keyword matched nothing.
 */
function tmc_updates_query( $f = array(), $per_page = 12 ) {
	$args = array(
		'post_type'      => 'post',
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => max( 1, (int) get_query_var( 'paged' ) ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	// Keyword: search English title/content plus the Urdu title/excerpt meta.
	$q = isset( $f['q'] ) ? trim( (string) $f['q'] ) : '';
	if ( '' !== $q ) {
		$ids = array();

		$en = new WP_Query(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				's'              => $q,
				'posts_per_page' => 500,
				'fields'         => 'ids',
			)
		);
		$ids = array_merge( $ids, $en->posts );

		$ur = new WP_Query(
			array(
				'post_type'      => 'post',
				'post_status'    => 'publish',
				'posts_per_page' => 500,
				'fields'         => 'ids',
				'relation'       => 'OR',
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_tmc_title_ur',
						'value'   => $q,
						'compare' => 'LIKE',
					),
					array(
						'key'     => '_tmc_excerpt_ur',
						'value'   => $q,
						'compare' => 'LIKE',
					),
				),
			)
		);
		$ids = array_merge( $ids, $ur->posts );

		$ids = array_unique( array_map( 'intval', $ids ) );
		if ( empty( $ids ) ) {
			return null;
		}
		$args['post__in'] = $ids;
		$args['orderby']  = 'post__in';
	}

	$tax = array();

	if ( ! empty( $f['department'] ) ) {
		$tax[] = array(
			'taxonomy'         => 'category',
			'field'            => 'slug',
			'terms'            => $f['department'],
			'include_children' => false,
		);
	}

	if ( ! empty( $f['uc'] ) ) {
		$tax[] = array(
			'taxonomy'         => 'category',
			'field'            => 'term_id',
			'terms'            => (int) $f['uc'],
			'include_children' => false,
		);
	}

	if ( $tax ) {
		$args['tax_query'] = $tax;
	}

	$meta = array();

	if ( ! empty( $f['block'] ) ) {
		$meta[] = array(
			'key'   => '_tmc_block',
			'value' => (int) $f['block'],
		);
	}

	if ( $meta ) {
		$args['meta_query'] = $meta;
	}

	$date = array();
	if ( ! empty( $f['from'] ) ) {
		$date['after'] = $f['from'];
	}
	if ( ! empty( $f['to'] ) ) {
		$date['before'] = $f['to'];
	}
	if ( $date ) {
		$date['inclusive'] = true;
		$args['date_query'] = array( $date );
	} elseif ( ! empty( $f['year'] ) ) {
		$args['year'] = (int) $f['year'];
		if ( ! empty( $f['month'] ) ) {
			$args['monthnum'] = (int) $f['month'];
		}
	} elseif ( ! empty( $f['month'] ) ) {
		$args['monthnum'] = (int) $f['month'];
	}

	return new WP_Query( $args );
}

/**
 * TownPress-styled pagination.
 */
function tmc_pagination( $query ) {
	if ( $query->max_num_pages <= 1 ) {
		return;
	}

	echo '<div class="c-pagination">';
	echo wp_kses_post(
		paginate_links(
			array(
				'total'   => (int) $query->max_num_pages,
				'current' => max( 1, (int) get_query_var( 'paged' ) ),
				'type'    => 'plain',
			)
		)
	);
	echo '</div>';
}

/**
 * One update card (used by home, archives, search, gallery).
 */
function tmc_card( $post_id = null ) {
	$post_id = $post_id ? $post_id : get_the_ID();
	get_template_part( 'template-parts/update-card', null, array( 'post_id' => $post_id ) );
}

/**
 * Problem types offered on the complaint form.
 *
 * @return array<string,string>
 */
function tmc_problem_types() {
	return array(
		'Roads & footpaths'      => 'Roads & footpaths — سڑک اور فٹ پاتھ',
		'Water supply'           => 'Water supply — پانی کی فراہمی',
		'Sewerage & drains'      => 'Sewerage & drains — سیوریج اور نالے',
		'Garbage & cleanliness'  => 'Garbage & cleanliness — کچرا اور صفائی',
		'Street lights'          => 'Street lights — اسٹریٹ لائٹس',
		'Parks & playgrounds'    => 'Parks & playgrounds — پارک اور کھیل کے میدان',
		'Schools'                => 'Schools — اسکول',
		'Health'                 => 'Health — صحت',
		'Encroachment'           => 'Encroachment — تجاوزات',
		'Other'                  => 'Other — دیگر',
	);
}
