<?php
/**
 * Complaint centre: CPT, workflow statuses, admin list and front-end handlers.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Complaint statuses (custom post statuses so they appear in wp-admin).
 */
class Complaint {

	const STATUSES = array(
		'tmc_new'        => 'New · نئی',
		'tmc_in_progress' => 'In progress · زیرِ عمل',
		'tmc_resolved'   => 'Resolved · حل شدہ',
		'tmc_closed'     => 'Closed · بند',
	);

	public static function label( $status ) {
		return isset( self::STATUSES[ $status ] ) ? self::STATUSES[ $status ] : $status;
	}
}

function tmc_register_complaint_status() {
	$defs = array(
		'tmc_new'         => array( 'New · نئی', 'New (%s)', 'New (%s)' ),
		'tmc_in_progress' => array( 'In progress · زیرِ عمل', 'In progress (%s)', 'In progress (%s)' ),
		'tmc_resolved'    => array( 'Resolved · حل شدہ', 'Resolved (%s)', 'Resolved (%s)' ),
		'tmc_closed'      => array( 'Closed · بند', 'Closed (%s)', 'Closed (%s)' ),
	);

	foreach ( $defs as $slug => $d ) {
		register_post_status(
			$slug,
			array(
				'label'                     => $d[0],
				'public'                    => false,
				'exclude_from_search'       => true,
				'show_in_admin_all_list'    => true,
				'show_in_admin_status_list' => true,
				'label_count'               => _n_noop( $d[1], $d[2], 'tmcgulberg' ),
			)
		);
	}
}
add_action( 'init', 'tmc_register_complaint_status' );

/**
 * Complaint post type — staff only.
 */
function tmc_register_complaint_cpt() {
	register_post_type(
		'complaint',
		array(
			'labels'       => array(
				'name'          => __( 'Complaints', 'tmcgulberg' ),
				'singular_name' => __( 'Complaint', 'tmcgulberg' ),
				'menu_name'     => __( 'Complaints', 'tmcgulberg' ),
				'add_new'       => __( 'Add New', 'tmcgulberg' ),
				'add_new_item'  => __( 'Add New Complaint', 'tmcgulberg' ),
				'edit_item'     => __( 'Edit Complaint', 'tmcgulberg' ),
				'all_items'     => __( 'All Complaints', 'tmcgulberg' ),
				'search_items'  => __( 'Search Complaints', 'tmcgulberg' ),
				'not_found'     => __( 'No complaints found.', 'tmcgulberg' ),
			),
			'public'       => false,
			'show_ui'      => true,
			'show_in_menu' => true,
			'supports'     => array( 'title' ),
			'map_meta_cap' => true,
			'capability_type' => 'post',
			'rewrite'      => false,
			'query_var'    => false,
			'menu_icon'    => 'dashicons-warning',
		)
	);
}
add_action( 'init', 'tmc_register_complaint_cpt' );

/**
 * Admin columns for the complaints list.
 */
function tmc_complaint_columns( $columns ) {
	$columns = array(
		'cb'           => isset( $columns['cb'] ) ? $columns['cb'] : '',
		'ticket'       => __( 'Ticket', 'tmcgulberg' ),
		'complainant'  => __( 'Complainant', 'tmcgulberg' ),
		'problem'      => __( 'Problem', 'tmcgulberg' ),
		'block'        => __( 'Block', 'tmcgulberg' ),
		'status'       => __( 'Status', 'tmcgulberg' ),
		'date'         => __( 'Filed', 'tmcgulberg' ),
	);
	return $columns;
}
add_filter( 'manage_complaint_posts_columns', 'tmc_complaint_columns' );

function tmc_complaint_column_content( $column, $post_id ) {
	switch ( $column ) {
		case 'ticket':
			echo '<strong><a href="' . esc_url( get_edit_post_link( $post_id ) ) . '">' . esc_html( get_the_title( $post_id ) ) . '</a></strong>';
			break;
		case 'complainant':
			echo esc_html( tmc_meta( '_name', $post_id ) ) . '<br><small>' . esc_html( tmc_meta( '_mobile', $post_id ) ) . '</small>';
			break;
		case 'problem':
			echo esc_html( tmc_meta( '_problem_type', $post_id ) );
			break;
		case 'block':
			echo esc_html( tmc_meta( '_block', $post_id ) );
			break;
		case 'status':
			$status = get_post_status( $post_id );
			echo '<span style="font-weight:600">' . esc_html( Complaint::label( $status ) ) . '</span>';
			break;
	}
}
add_action( 'manage_complaint_posts_custom_column', 'tmc_complaint_column_content', 10, 2 );

/**
 * Status filter links above the list table.
 */
function tmc_complaint_views( $views ) {
	$statuses = get_post_stati( array( 'show_in_admin_all_list' => true ), 'objects' );
	$counts   = array();

	foreach ( array_keys( Complaint::STATUSES ) as $slug ) {
		$counts[ $slug ] = (int) wp_count_posts( 'complaint' )->{$slug};
	}

	$current = isset( $_GET['post_status'] ) ? sanitize_key( $_GET['post_status'] ) : '';

	$views['all'] = sprintf(
		'<a href="%s" class="%s">%s <span class="count">(%d)</span></a>',
		esc_url( admin_url( 'edit.php?post_type=complaint' ) ),
		'' === $current ? 'current' : '',
		esc_html__( 'All', 'tmcgulberg' ),
		array_sum( $counts )
	);

	foreach ( Complaint::STATUSES as $slug => $label ) {
		$views[ $slug ] = sprintf(
			'<a href="%s" class="%s">%s <span class="count">(%d)</span></a>',
			esc_url( admin_url( 'edit.php?post_type=complaint&post_status=' . $slug ) ),
			$current === $slug ? 'current' : '',
			esc_html( $label ),
			$counts[ $slug ]
		);
	}

	return $views;
}
add_filter( 'views_edit-complaint', 'tmc_complaint_views' );

/**
 * Status + notes metabox on the complaint edit screen.
 */
function tmc_complaint_metabox() {
	add_meta_box(
		'tmc_complaint_status',
		__( 'Complaint workflow', 'tmcgulberg' ),
		'tmc_complaint_metabox_render',
		'complaint',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tmc_complaint_metabox' );

function tmc_complaint_metabox_render( $post ) {
	wp_nonce_field( 'tmc_save_complaint', 'tmc_complaint_nonce' );
	$status = get_post_status( $post->ID );
	$notes  = tmc_meta( '_admin_notes', $post->ID );
	?>
	<p>
		<label for="tmc_status"><strong><?php esc_html_e( 'Status', 'tmcgulberg' ); ?></strong></label><br>
		<select name="tmc_status" id="tmc_status" style="width:100%">
			<?php foreach ( Complaint::STATUSES as $slug => $label ) : ?>
				<option value="<?php echo esc_attr( $slug ); ?>" <?php selected( $status, $slug ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<p>
		<label for="tmc_admin_notes"><strong><?php esc_html_e( 'Internal notes', 'tmcgulberg' ); ?></strong></label><br>
		<textarea name="tmc_admin_notes" id="tmc_admin_notes" rows="5" style="width:100%"><?php echo esc_textarea( $notes ); ?></textarea>
	</p>
	<?php
	$details = array(
		__( 'Name', 'tmcgulberg' )      => tmc_meta( '_name', $post->ID ),
		__( 'Mobile', 'tmcgulberg' )    => tmc_meta( '_mobile', $post->ID ),
		__( 'Problem', 'tmcgulberg' )   => tmc_meta( '_problem_type', $post->ID ),
		__( 'Block', 'tmcgulberg' )     => tmc_meta( '_block', $post->ID ),
		__( 'Address', 'tmcgulberg' )   => tmc_meta( '_address', $post->ID ),
	);
	echo '<hr><ul style="margin:0;padding:0;list-style:none;font-size:12px">';
	foreach ( $details as $k => $v ) {
		printf( '<li><strong>%s:</strong> %s</li>', esc_html( $k ), esc_html( $v ) );
	}
	echo '</ul>';
}

function tmc_save_complaint_metabox( $post_id ) {
	if ( ! isset( $_POST['tmc_complaint_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['tmc_complaint_nonce'] ), 'tmc_save_complaint' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	if ( isset( $_POST['tmc_status'] ) && array_key_exists( $_POST['tmc_status'], Complaint::STATUSES ) ) {
		wp_update_post(
			array(
				'ID'          => $post_id,
				'post_status' => sanitize_key( $_POST['tmc_status'] ),
			)
		);
		if ( 'tmc_resolved' === $_POST['tmc_status'] && ! tmc_meta( '_resolved_at', $post_id ) ) {
			update_post_meta( $post_id, '_resolved_at', current_time( 'mysql' ) );
		}
	}

	if ( isset( $_POST['tmc_admin_notes'] ) ) {
		update_post_meta( $post_id, '_admin_notes', wp_kses_post( trim( wp_unslash( $_POST['tmc_admin_notes'] ) ) ) );
	}
}
add_action( 'save_post_complaint', 'tmc_save_complaint_metabox' );

/**
 * Next ticket number: TMC-YY-00001 based on the post ID.
 */
function tmc_next_ticket( $post_id ) {
	return sprintf( 'TMC-%s-%05d', date( 'y' ), $post_id );
}

/**
 * Handle the front-end complaint submission.
 *
 * @return array{ok: bool, ticket?: string, errors?: array<string,string>}
 */
function tmc_submit_complaint( $data, $files ) {
	$errors = array();

	$name    = isset( $data['name'] ) ? sanitize_text_field( $data['name'] ) : '';
	$mobile  = isset( $data['mobile'] ) ? preg_replace( '/[^0-9+\-\s()]/', '', $data['mobile'] ) : '';
	$problem = isset( $data['problem_type'] ) ? sanitize_text_field( $data['problem_type'] ) : '';
	$block   = isset( $data['block_no'] ) ? (int) $data['block_no'] : 0;
	$uc      = isset( $data['union_committee_id'] ) ? (int) $data['union_committee_id'] : 0;
	$address = isset( $data['address'] ) ? sanitize_text_field( $data['address'] ) : '';
	$desc    = isset( $data['description'] ) ? sanitize_textarea_field( $data['description'] ) : '';

	if ( '' === $name ) {
		$errors['name'] = __( 'Name is required.', 'tmcgulberg' );
	}
	if ( ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $mobile ) ) {
		$errors['mobile'] = __( 'A valid mobile number is required.', 'tmcgulberg' );
	}
	if ( ! array_key_exists( $problem, tmc_problem_types() ) ) {
		$errors['problem_type'] = __( 'Please choose the type of problem.', 'tmcgulberg' );
	}
	if ( $block < 1 || $block > 22 ) {
		$errors['block_no'] = __( 'Please choose a block.', 'tmcgulberg' );
	}
	if ( '' === $address ) {
		$errors['address'] = __( 'Address / landmark is required.', 'tmcgulberg' );
	}
	if ( '' === $desc ) {
		$errors['description'] = __( 'Please describe the problem.', 'tmcgulberg' );
	}

	if ( $errors ) {
		return array( 'ok' => false, 'errors' => $errors );
	}

	$post_id = wp_insert_post(
		array(
			'post_type'    => 'complaint',
			'post_status'  => 'tmc_new',
			'post_title'   => 'pending',
			'post_content' => $desc,
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		return array( 'ok' => false, 'errors' => array( 'general' => $post_id->get_error_message() ) );
	}

	$ticket = tmc_next_ticket( $post_id );
	wp_update_post(
		array(
			'ID'         => $post_id,
			'post_title' => $ticket,
		)
	);

	update_post_meta( $post_id, '_name', $name );
	update_post_meta( $post_id, '_mobile', $mobile );
	update_post_meta( $post_id, '_problem_type', $problem );
	update_post_meta( $post_id, '_block', $block );
	update_post_meta( $post_id, '_uc', $uc );
	update_post_meta( $post_id, '_address', $address );

	// Optional photo (up to 8 MB).
	if ( ! empty( $files['photo']['name'] ) && UPLOAD_ERR_OK === $files['photo']['error'] ) {
		if ( $files['photo']['size'] <= 8 * MB_IN_BYTES ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$attachment_id = media_handle_upload( 'photo', $post_id );
			if ( ! is_wp_error( $attachment_id ) ) {
				update_post_meta( $post_id, '_photo', (int) $attachment_id );
			}
		}
	}

	return array(
		'ok'     => true,
		'ticket' => $ticket,
		'post'   => $post_id,
	);
}

/**
 * Look up a complaint by ticket + mobile.
 *
 * @return WP_Post|null
 */
function tmc_track_complaint( $ticket, $mobile ) {
	$ticket = trim( (string) $ticket );
	$mobile = preg_replace( '/[^0-9+\-\s()]/', '', (string) $mobile );

	$ids = get_posts(
		array(
			'post_type'      => 'complaint',
			'post_status'    => array_keys( Complaint::STATUSES ),
			'title'          => $ticket,
			'posts_per_page' => 1,
			'fields'         => 'ids',
		)
	);

	if ( ! $ids ) {
		// Fallback for older rows: LIKE on title.
		global $wpdb;
		$ids = $wpdb->get_col(
			$wpdb->prepare(
				"SELECT ID FROM {$wpdb->posts} WHERE post_type = 'complaint' AND post_title LIKE %s LIMIT 1",
				'%' . $wpdb->esc_like( $ticket ) . '%'
			)
		);
	}

	if ( ! $ids ) {
		return null;
	}

	$post = get_post( (int) $ids[0] );
	if ( ! $post ) {
		return null;
	}

	$stored = (string) get_post_meta( $post->ID, '_mobile', true );
	if ( str_replace( ' ', '', $stored ) !== str_replace( ' ', '', $mobile ) ) {
		return null;
	}

	return $post;
}
