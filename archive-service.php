<?php
/**
 * Template pour afficher la liste des services.
 */

get_header();
?>

<main id="primary" class="site-main archive-page archive-page--services">
	<section class="archive-hero">
		<div class="container container--narrow">
			<h1 class="page-title"><?php echo esc_html( studio60_translate_theme_string( 'section_services_title', 'Nos Services' ) ); ?></h1>
		</div>
	</section>

	<section class="archive-content">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="services-grid">
					<?php
					while ( have_posts() ) :
						the_post();

						$thumbnail_id = studio60_get_featured_image_id();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'service-card' ); ?>>
							<?php if ( $thumbnail_id ) : ?>
								<a class="service-card__image" href="<?php the_permalink(); ?>">
									<?php echo wp_get_attachment_image( $thumbnail_id, 'medium_large' ); ?>
								</a>
							<?php endif; ?>

							<h2 class="service-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="service-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="section-empty"><?php echo esc_html( studio60_translate_theme_string( 'empty_services', 'Aucun service n’est encore publié.' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
