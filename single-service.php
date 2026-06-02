<?php
/**
 * Template pour afficher un service en détail.
 */

get_header();
?>

<main id="primary" class="site-main single-cpt single-cpt--service">
	<?php
	while ( have_posts() ) :
		the_post();

		$thumbnail_id = studio60_get_featured_image_id();
		?>

		<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-cpt__article' ); ?>>
			<header class="single-cpt__header">
				<div class="container container--narrow">
					<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
				</div>
			</header>

			<div class="container container--narrow">
				<?php if ( $thumbnail_id ) : ?>
					<div class="single-cpt__image">
						<?php echo wp_get_attachment_image( $thumbnail_id, 'large' ); ?>
					</div>
				<?php endif; ?>

				<div class="single-cpt__body">
					<div class="entry-content">
						<?php the_content(); ?>
					</div>
				</div>

				<nav class="cpt-navigation">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'service' ) ); ?>">&larr; <?php echo esc_html( studio60_translate_theme_string( 'section_services_title', 'Nos Services' ) ); ?></a>
				</nav>
			</div>
		</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
