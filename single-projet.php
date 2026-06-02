<?php
/**
 * Template pour afficher un projet en détail.
 */

get_header();
?>

<main id="primary" class="site-main single-cpt single-cpt--project">
	<?php
	while ( have_posts() ) :
		the_post();

		$thumbnail_id   = studio60_get_featured_image_id();
		$project_client = function_exists( 'get_field' ) ? get_field( 'project_client' ) : '';
		$technologies   = function_exists( 'get_field' ) ? get_field( 'technologies' ) : '';
		$project_link   = function_exists( 'get_field' ) ? get_field( 'lien_du_projet' ) : '';

		if ( ! $project_link && function_exists( 'get_field' ) ) {
			$project_link = get_field( 'project_url' );
		}

		$has_metadata = $project_client || $technologies || $project_link;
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

					<?php if ( $has_metadata ) : ?>
						<div class="project-metadata">
							<?php if ( $project_client ) : ?>
								<p class="metadata-item project-metadata__item">
									<strong class="metadata-label project-metadata__label">Client :</strong>
									<span class="metadata-value project-metadata__value"><?php echo esc_html( $project_client ); ?></span>
								</p>
							<?php endif; ?>

							<?php if ( $technologies ) : ?>
								<p class="metadata-item project-tech-list project-metadata__item">
									<strong class="metadata-label project-metadata__label">Technologies :</strong>
									<span class="metadata-value project-metadata__value"><?php echo esc_html( $technologies ); ?></span>
								</p>
							<?php endif; ?>

							<?php if ( $project_link ) : ?>
								<p class="metadata-item project-metadata__item">
									<strong class="metadata-label project-metadata__label">Lien :</strong>
									<a class="metadata-value project-metadata__value project-cta" href="<?php echo esc_url( $project_link ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( studio60_translate_theme_string( 'project_link_label', 'Voir le projet' ) ); ?></a>
								</p>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>

				<nav class="cpt-navigation">
					<a href="<?php echo esc_url( get_post_type_archive_link( 'projet' ) ); ?>">&larr; <?php echo esc_html( studio60_translate_theme_string( 'section_projects_title', 'Nos Réalisations' ) ); ?></a>
				</nav>
			</div>
		</article>

	<?php endwhile; ?>
</main>

<?php
get_footer();
