<?php
/**
 * Template Name: Complaint Centre
 *
 * /complaint/ and /complaint-centre/ — file a complaint + track status.
 */

get_header();

$terms = tmc_terms();
$ucs   = $terms['ucs'];

$submitted = isset( $_GET['tmc_done'] ) ? sanitize_text_field( wp_unslash( $_GET['tmc_done'] ) ) : '';
$ticket    = isset( $_GET['ticket'] ) ? sanitize_text_field( wp_unslash( $_GET['ticket'] ) ) : '';

// Validation errors are fed back through the query string by tmc_complaint_form_handler().
$errors = array();
if ( isset( $_GET['tmc_err'] ) ) {
	$messages = tmc_problem_types();
	$map      = array(
		'name'         => __( 'Name is required.', 'tmcgulberg' ),
		'mobile'       => __( 'A valid mobile number is required.', 'tmcgulberg' ),
		'problem_type' => __( 'Please choose the type of problem.', 'tmcgulberg' ),
		'block_no'     => __( 'Please choose a block.', 'tmcgulberg' ),
		'address'      => __( 'Address / landmark is required.', 'tmcgulberg' ),
		'description'  => __( 'Please describe the problem.', 'tmcgulberg' ),
		'general'      => __( 'The complaint could not be submitted. Please try again.', 'tmcgulberg' ),
	);
	foreach ( $map as $key => $message ) {
		if ( isset( $_GET[ 'e_' . $key ] ) ) {
			$errors[ $key ] = $message;
		}
	}
	unset( $messages );
}

// Track form.
$track_post = null;
$track_tried = false;
$track_ticket = '';
$track_mobile = '';
if ( isset( $_POST['tmc_track'] ) ) {
	$track_tried   = true;
	$track_ticket  = isset( $_POST['ticket'] ) ? sanitize_text_field( wp_unslash( $_POST['ticket'] ) ) : '';
	$track_mobile  = isset( $_POST['mobile'] ) ? sanitize_text_field( wp_unslash( $_POST['mobile'] ) ) : '';
	$track_post    = tmc_track_complaint( $track_ticket, $track_mobile );
}
?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<p class="tmc-kicker">TMC Gulberg &middot; Karachi</p>
				<h1><?php esc_html_e( 'Complaint Centre', 'tmcgulberg' ); ?></h1>
				<p class="urdu" dir="rtl">شکایت مرکز</p>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:25px;padding-bottom:40px;">

		<?php if ( '1' === $submitted ) : ?>
			<div class="c-alert-message m-success" style="display:block;">
				<?php esc_html_e( 'Complaint received. Your ticket number is', 'tmcgulberg' ); ?>
				<strong style="color:#004b0c;"><?php echo esc_html( $ticket ); ?></strong>
				<span class="urdu" dir="rtl">شکایت موصول ہوگئی، اپنا ٹکٹ نمبر محفوظ کریں</span>
			</div>
			<br>
		<?php endif; ?>

		<?php /* ============ NEW COMPLAINT ============ */ ?>
		<div class="c-content-box" style="padding:25px;" id="gc-new">
			<h2 class="post-list-title" style="margin-top:0;">
				<i class="ico tp tp-envelope" aria-hidden="true"></i>
				<?php esc_html_e( 'New Complaint', 'tmcgulberg' ); ?>
				<span class="urdu" dir="rtl">نئی شکایت</span>
			</h2>

			<form method="post" action="<?php echo esc_url( home_url( '/complaint/' ) ); ?>" enctype="multipart/form-data" class="tmc-form">
				<input type="hidden" name="tmc_submit" value="1">

				<?php if ( ! empty( $errors['general'] ) ) : ?>
					<div class="c-alert-message m-error" style="display:block;"><?php echo esc_html( $errors['general'] ); ?></div>
				<?php endif; ?>

				<div class="row">
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Name', 'tmcgulberg' ); ?> <span class="required">*</span><br>
							<input type="text" name="name" required value="<?php echo esc_attr( isset( $_POST['name'] ) ? wp_unslash( $_POST['name'] ) : '' ); ?>">
						</label>
						<?php if ( ! empty( $errors['name'] ) ) : ?>
							<p class="tmc-error"><?php echo esc_html( $errors['name'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Mobile', 'tmcgulberg' ); ?> <span class="required">*</span><br>
							<input type="tel" name="mobile" required placeholder="03XX-XXXXXXX" value="<?php echo esc_attr( isset( $_POST['mobile'] ) ? wp_unslash( $_POST['mobile'] ) : '' ); ?>">
						</label>
						<?php if ( ! empty( $errors['mobile'] ) ) : ?>
							<p class="tmc-error"><?php echo esc_html( $errors['mobile'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<div class="row">
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Type of problem', 'tmcgulberg' ); ?> <span class="required">*</span><br>
							<select name="problem_type" required>
								<option value=""><?php esc_html_e( 'Choose…', 'tmcgulberg' ); ?></option>
								<?php foreach ( tmc_problem_types() as $type ) : ?>
									<option value="<?php echo esc_attr( $type ); ?>" <?php selected( isset( $_POST['problem_type'] ) ? wp_unslash( $_POST['problem_type'] ) : '', $type ); ?>><?php echo esc_html( $type ); ?></option>
								<?php endforeach; ?>
							</select>
						</label>
						<?php if ( ! empty( $errors['problem_type'] ) ) : ?>
							<p class="tmc-error"><?php echo esc_html( $errors['problem_type'] ); ?></p>
						<?php endif; ?>
					</div>
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Block', 'tmcgulberg' ); ?> <span class="required">*</span><br>
							<select name="block_no" required>
								<option value=""><?php esc_html_e( 'Choose…', 'tmcgulberg' ); ?></option>
								<?php for ( $i = 1; $i <= 22; $i++ ) : ?>
									<option value="<?php echo esc_attr( $i ); ?>" <?php selected( isset( $_POST['block_no'] ) ? (int) $_POST['block_no'] : 0, $i ); ?>>Block <?php echo (int) $i; ?></option>
								<?php endfor; ?>
							</select>
						</label>
						<?php if ( ! empty( $errors['block_no'] ) ) : ?>
							<p class="tmc-error"><?php echo esc_html( $errors['block_no'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>

				<label><?php esc_html_e( 'UC', 'tmcgulberg' ); ?><br>
					<select name="union_committee_id">
						<option value=""><?php esc_html_e( "I don't know", 'tmcgulberg' ); ?></option>
						<?php foreach ( $ucs as $uc ) : ?>
							<option value="<?php echo esc_attr( $uc->term_id ); ?>" <?php selected( isset( $_POST['union_committee_id'] ) ? (int) $_POST['union_committee_id'] : 0, $uc->term_id ); ?>>
								<?php echo esc_html( 'UC ' . $uc->uc_no . ' ' . $uc->name ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				</label>

				<label><?php esc_html_e( 'Street / House / Landmark', 'tmcgulberg' ); ?> <span class="required">*</span><br>
					<input type="text" name="address" required value="<?php echo esc_attr( isset( $_POST['address'] ) ? wp_unslash( $_POST['address'] ) : '' ); ?>">
				</label>
				<?php if ( ! empty( $errors['address'] ) ) : ?>
					<p class="tmc-error"><?php echo esc_html( $errors['address'] ); ?></p>
				<?php endif; ?>

				<label><?php esc_html_e( 'Describe the problem', 'tmcgulberg' ); ?> <span class="required">*</span><br>
					<textarea name="description" rows="5" required><?php echo esc_textarea( isset( $_POST['description'] ) ? wp_unslash( $_POST['description'] ) : '' ); ?></textarea>
				</label>
				<?php if ( ! empty( $errors['description'] ) ) : ?>
					<p class="tmc-error"><?php echo esc_html( $errors['description'] ); ?></p>
				<?php endif; ?>

				<label><?php esc_html_e( 'Photo (optional, max 8 MB)', 'tmcgulberg' ); ?><br>
					<input type="file" name="photo" accept="image/*">
				</label>

				<p class="tmc-privacy">
					<?php esc_html_e( 'Your contact details are used only to follow up on this complaint.', 'tmcgulberg' ); ?>
				</p>

				<p>
					<button type="submit" class="c-button"><?php esc_html_e( 'Send complaint', 'tmcgulberg' ); ?></button>
					<span class="urdu" dir="rtl">شکایت بھیجیں</span>
				</p>
			</form>
		</div>

		<br>

		<?php /* ============ CHECK STATUS ============ */ ?>
		<div class="c-content-box" style="padding:25px;" id="gc-track">
			<h2 class="post-list-title" style="margin-top:0;">
				<i class="ico tp tp-magnifier" aria-hidden="true"></i>
				<?php esc_html_e( 'Check Complaint Status', 'tmcgulberg' ); ?>
				<span class="urdu" dir="rtl">شکایت کی صورتحال</span>
			</h2>

			<form method="post" action="<?php echo esc_url( home_url( '/complaint-centre/' ) ); ?>#gc-track" class="tmc-form">
				<input type="hidden" name="tmc_track" value="1">
				<div class="row">
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Ticket number', 'tmcgulberg' ); ?><br>
							<input type="text" name="ticket" required placeholder="TMC-26-00001" value="<?php echo esc_attr( $track_ticket ); ?>">
						</label>
					</div>
					<div class="col-sm-6">
						<label><?php esc_html_e( 'Mobile number', 'tmcgulberg' ); ?><br>
							<input type="tel" name="mobile" required value="<?php echo esc_attr( $track_mobile ); ?>">
						</label>
					</div>
				</div>
				<p>
					<button type="submit" class="c-button"><?php esc_html_e( 'Check status', 'tmcgulberg' ); ?></button>
				</p>
			</form>

			<?php if ( $track_tried ) : ?>
				<?php if ( $track_post ) : ?>
					<div class="c-alert-message m-success" style="display:block;">
						<strong><?php echo esc_html( get_the_title( $track_post ) ); ?></strong> &mdash;
						<?php echo esc_html( Complaint::label( get_post_status( $track_post ) ) ); ?>
						<?php if ( get_post_meta( $track_post->ID, '_resolved_at', true ) ) : ?>
							<?php
							printf(
								/* translators: %s: resolution date */
								esc_html__( 'Resolved on %s', 'tmcgulberg' ),
								esc_html( date_i18n( 'j M Y', strtotime( get_post_meta( $track_post->ID, '_resolved_at', true ) ) ) )
							);
							?>
						<?php endif; ?>
					</div>
				<?php else : ?>
					<div class="c-alert-message m-error" style="display:block;">
						<?php esc_html_e( 'Ticket number not found.', 'tmcgulberg' ); ?>
						<span class="urdu" dir="rtl">ٹکٹ نمبر موجود نہیں</span>
					</div>
				<?php endif; ?>
			<?php endif; ?>
		</div>

	</div>

	<?php get_footer(); ?>
