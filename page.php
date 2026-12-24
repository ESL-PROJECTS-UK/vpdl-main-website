<?php
// Standard page template for VPDL.

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="vpdl-primary" class="vpdl-page-wrapper">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'vpdl-page-article' ); ?>>
			<!-- Page header -->
			<header class="vpdl-page-header" style="padding: 48px 0 24px; border-bottom: 1px solid #e5e7eb;">
				<div class="vpdl-container">
					<h1 class="vpdl-page-title"><?php the_title(); ?></h1>
				</div>
			</header>

			<!-- Page content -->
			<div class="vpdl-page-content" style="padding: 40px 0 64px;">
				<div class="vpdl-container" style="max-width: 900px; line-height: 1.7;">
					<?php
					the_content();

					wp_link_pages(
						array(
							'before' => '<div class="vpdl-page-links">' . esc_html__( 'Pages:', 'vpdl-theme' ),
							'after'  => '</div>',
						)
					);
					?>
				</div>
			</div>
		</article>
	<?php endwhile; ?>
</main>

<?php get_footer(); ?>