<?php
/**
 * Template pour afficher la liste des projets.
 */

get_header();
?>

<main id="primary" class="site-main archive-page archive-page--projects">
	<section class="archive-hero">
		<div class="container container--narrow">
			<h1 class="page-title"><?php echo esc_html( studio60_translate_theme_string( 'section_projects_title', 'Nos Réalisations' ) ); ?></h1>
		</div>
	</section>

	<section class="archive-content">
		<div class="container">
			<?php if ( have_posts() ) : ?>
				<div class="projets-grid">
					<?php
					while ( have_posts() ) :
						the_post();

						$thumbnail_id = studio60_get_featured_image_id();
						$technologies = function_exists( 'get_field' ) ? get_field( 'technologies' ) : '';
						$project_link = function_exists( 'get_field' ) ? get_field( 'lien_du_projet' ) : '';
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'projet-card' ); ?>>
							<?php if ( $thumbnail_id ) : ?>
								<a class="projet-card__image" href="<?php the_permalink(); ?>">
									<?php echo wp_get_attachment_image( $thumbnail_id, 'medium_large' ); ?>
								</a>
							<?php endif; ?>

							<h2 class="projet-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h2>

							<div class="projet-card__excerpt">
								<?php the_excerpt(); ?>
							</div>

							<?php if ( $technologies || $project_link ) : ?>
								<div class="project-meta">
									<?php if ( $technologies ) : ?>
										<p><strong><?php echo esc_html( studio60_translate_theme_string( 'project_tech_label', 'Tech:' ) ); ?></strong> <?php echo esc_html( $technologies ); ?></p>
									<?php endif; ?>

									<?php if ( $project_link ) : ?>
										<p><a class="project-cta" href="<?php echo esc_url( $project_link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( studio60_translate_theme_string( 'project_link_label', 'Voir le projet' ) ); ?> &rarr;</a></p>
									<?php endif; ?>
								</div>
							<?php endif; ?>
						</article>
					<?php endwhile; ?>
				</div>
			<?php else : ?>
				<p class="section-empty"><?php echo esc_html( studio60_translate_theme_string( 'empty_projects', 'Aucun projet n’est encore publié.' ) ); ?></p>
			<?php endif; ?>
		</div>
	</section>
</main>

<?php
get_footer();
