<?php
/**
 * Edit-screen meta boxes: Urdu fields for updates + UC chairman fields.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Update details box (Urdu title/excerpt/body, block, photo count).
 */
function tmc_add_update_meta_boxes() {
	add_meta_box(
		'tmc_details',
		__( 'Update details (TMC)', 'tmcgulberg' ),
		'tmc_update_meta_box_render',
		'post',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'tmc_add_update_meta_boxes' );

function tmc_update_meta_box_render( $post ) {
	wp_nonce_field( 'tmc_save_update', 'tmc_update_nonce' );

	$title_ur  = tmc_meta( '_tmc_title_ur', $post->ID );
	$excerpt_ur = tmc_meta( '_tmc_excerpt_ur', $post->ID );
	$body_ur   = tmc_meta( '_tmc_body_ur', $post->ID );
	$block     = tmc_meta( '_tmc_block', $post->ID );
	$photos    = tmc_meta( '_tmc_photo_count', $post->ID );
	?>
	<p>
		<label for="tmc_title_ur"><strong><?php esc_html_e( 'Title (Urdu)', 'tmcgulberg' ); ?> *</strong></label><br>
		<input type="text" id="tmc_title_ur" name="tmc_title_ur" dir="rtl" class="urdu widefat" value="<?php echo esc_attr( $title_ur ); ?>">
	</p>
	<p>
		<label for="tmc_excerpt_ur"><strong><?php esc_html_e( 'Excerpt (Urdu)', 'tmcgulberg' ); ?></strong></label><br>
		<textarea id="tmc_excerpt_ur" name="tmc_excerpt_ur" dir="rtl" class="urdu widefat" rows="2"><?php echo esc_textarea( $excerpt_ur ); ?></textarea>
	</p>
	<p>
		<label for="tmc_body_ur"><strong><?php esc_html_e( 'Body (Urdu) — shown above the English body', 'tmcgulberg' ); ?></strong></label><br>
		<textarea id="tmc_body_ur" name="tmc_body_ur" dir="rtl" class="urdu widefat" rows="6"><?php echo esc_textarea( $body_ur ); ?></textarea>
	</p>
	<p>
		<label for="tmc_block"><strong><?php esc_html_e( 'Block', 'tmcgulberg' ); ?></strong></label><br>
		<select id="tmc_block" name="tmc_block">
			<option value=""><?php esc_html_e( '— none —', 'tmcgulberg' ); ?></option>
			<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
				<option value="<?php echo esc_attr( $i ); ?>" <?php selected( (string) $block, (string) $i ); ?>>
					<?php echo esc_html( sprintf( 'Block %d', $i ) ); ?>
				</option>
			<?php endfor; ?>
		</select>
	</p>
	<p>
		<label for="tmc_photo_count"><strong><?php esc_html_e( 'Photos count (blank placeholders are rendered)', 'tmcgulberg' ); ?></strong></label><br>
		<input type="number" id="tmc_photo_count" name="tmc_photo_count" min="0" max="100" value="<?php echo esc_attr( '' !== $photos ? $photos : '0' ); ?>">
	</p>
	<p class="description">
		<?php esc_html_e( 'Assign the department and the UC in the Categories box (UC terms are named “UC 1 Shafiq Colony” etc.).', 'tmcgulberg' ); ?>
	</p>
	<?php
}

/**
 * Save update details.
 */
function tmc_save_update_meta( $post_id ) {
	if ( ! isset( $_POST['tmc_update_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['tmc_update_nonce'] ), 'tmc_save_update' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$map = array(
		'tmc_title_ur'    => '_tmc_title_ur',
		'tmc_excerpt_ur'  => '_tmc_excerpt_ur',
		'tmc_body_ur'     => '_tmc_body_ur',
	);

	foreach ( $map as $field => $key ) {
		if ( isset( $_POST[ $field ] ) ) {
			update_post_meta( $post_id, $key, wp_kses_post( trim( wp_unslash( $_POST[ $field ] ) ) ) );
		}
	}

	if ( isset( $_POST['tmc_block'] ) ) {
		$block = (int) $_POST['tmc_block'];
		if ( $block >= 1 && $block <= 22 ) {
			update_post_meta( $post_id, '_tmc_block', $block );
		} else {
			delete_post_meta( $post_id, '_tmc_block' );
		}
	}

	if ( isset( $_POST['tmc_photo_count'] ) ) {
		update_post_meta( $post_id, '_tmc_photo_count', max( 0, (int) $_POST['tmc_photo_count'] ) );
	}
}
add_action( 'save_post_post', 'tmc_save_update_meta' );

/**
 * Chairman / vice chairman fields on UC category terms.
 */
function tmc_category_edit_fields( $term ) {
	$chairman = get_term_meta( $term->term_id, 'chairman', true );
	$vice     = get_term_meta( $term->term_id, 'vice_chairman', true );
	?>
	<tr class="form-field">
		<th scope="row"><label for="chairman"><?php esc_html_e( 'Chairman', 'tmcgulberg' ); ?></label></th>
		<td><input type="text" id="chairman" name="chairman" value="<?php echo esc_attr( $chairman ); ?>"></td>
	</tr>
	<tr class="form-field">
		<th scope="row"><label for="vice_chairman"><?php esc_html_e( 'Vice Chairman', 'tmcgulberg' ); ?></label></th>
		<td><input type="text" id="vice_chairman" name="vice_chairman" value="<?php echo esc_attr( $vice ); ?>"></td>
	</tr>
	<?php
}
add_action( 'category_edit_form_fields', 'tmc_category_edit_fields' );

function tmc_save_category_fields( $term_id ) {
	if ( ! isset( $_POST['chairman'] ) && ! isset( $_POST['vice_chairman'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_categories' ) ) {
		return;
	}
	if ( isset( $_POST['chairman'] ) ) {
		update_term_meta( $term_id, 'chairman', sanitize_text_field( wp_unslash( $_POST['chairman'] ) ) );
	}
	if ( isset( $_POST['vice_chairman'] ) ) {
		update_term_meta( $term_id, 'vice_chairman', sanitize_text_field( wp_unslash( $_POST['vice_chairman'] ) ) );
	}
}
add_action( 'edited_category', 'tmc_save_category_fields' );
add_action( 'create_category', 'tmc_save_category_fields' );
