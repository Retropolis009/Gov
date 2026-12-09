<?php
/**
 * Generic static page.
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<div id="page-header">
		<div class="c-container">
			<div class="page-title">
				<h1><?php the_title(); ?></h1>
			</div>
		</div>
	</div>

	<div id="content" class="c-container" style="padding-top:30px;padding-bottom:40px;">
		<div class="row">
			<div class="col-md-10 col-md-offset-1">
				<div class="c-content-box" style="padding:25px;">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<?php
endwhile;

get_footer();
