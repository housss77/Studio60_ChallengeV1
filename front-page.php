<?php
/**
 * Template de la page d'accueil One-Page pour Studio60
 */

get_header();

$has_front_page_content = have_posts();

if ( $has_front_page_content ) {
	the_post();
}

$hero_title       = function_exists( 'get_field' ) ? get_field( 'hero_title' ) : '';
$hero_subtitle    = function_exists( 'get_field' ) ? get_field( 'hero_subtitle' ) : '';
$hero_button_text = function_exists( 'get_field' ) ? get_field( 'hero_button_text' ) : '';
$hero_button_url  = function_exists( 'get_field' ) ? get_field( 'hero_button_url' ) : '';
$hero_image       = function_exists( 'get_field' ) ? get_field( 'hero_image' ) : '';
$about_text       = function_exists( 'get_field' ) ? get_field( 'about_text' ) : '';

$hero_title       = $hero_title ? $hero_title : get_bloginfo( 'name' );
$hero_subtitle    = $hero_subtitle ? $hero_subtitle : studio60_translate_theme_string( 'hero_subtitle_fallback', 'Studio60 conçoit des expériences digitales claires, rapides et adaptées aux besoins des marques.' );
$hero_button_text = $hero_button_text ? $hero_button_text : studio60_translate_theme_string( 'hero_button_fallback', 'Découvrir nos services' );
$hero_button_url  = $hero_button_url ? $hero_button_url : '#services';
$about_text       = $about_text ? $about_text : studio60_translate_theme_string( 'about_text_fallback', 'Studio60 accompagne ses clients dans la création de sites web, d’identités digitales et de solutions WordPress robustes.' );
?>

<main id="primary" class="site-main front-page">
	<section id="hero" class="hero-section">
		<div class="container hero-section__inner">
			<div class="hero-section__content">
				<h1 class="hero-title"><?php echo esc_html( $hero_title ); ?></h1>
				<p class="hero-subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
				<a class="button hero-button" href="<?php echo esc_url( $hero_button_url ); ?>"><?php echo esc_html( $hero_button_text ); ?></a>
			</div>

			<div class="hero-section__media">
				<?php
				if ( $hero_image ) :
					if ( is_array( $hero_image ) && ! empty( $hero_image['ID'] ) ) :
						echo wp_get_attachment_image( $hero_image['ID'], 'large' );
					elseif ( is_numeric( $hero_image ) ) :
						echo wp_get_attachment_image( $hero_image, 'large' );
					else :
						?>
						<img src="<?php echo esc_url( $hero_image ); ?>" alt="">
						<?php
					endif;
				elseif ( has_post_thumbnail() ) :
					the_post_thumbnail( 'large' );
				else :
					?>
					<img class="hero-logo" src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/studio60-logo.jpg' ); ?>" alt="<?php esc_attr_e( 'Studio60', 'studio60-challenge' ); ?>">
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section id="about" class="about-section">
		<div class="container container--narrow">
			<h2><?php echo esc_html( studio60_translate_theme_string( 'section_about_title', 'À propos de Studio60' ) ); ?></h2>
			<div class="about-content">
				<?php echo wp_kses_post( wpautop( $about_text ) ); ?>
			</div>
		</div>
	</section>

	<section id="services" class="services-section">
		<div class="container">
			<h2><?php echo esc_html( studio60_translate_theme_string( 'section_services_title', 'Nos Services' ) ); ?></h2>

			<div class="services-grid">
				<?php
				$services = new WP_Query(
					array(
						'post_type'      => 'service',
						'posts_per_page' => -1,
					)
				);

				if ( $services->have_posts() ) :
					while ( $services->have_posts() ) :
						$services->the_post();
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'service-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="service-card__image">
									<?php the_post_thumbnail( 'medium' ); ?>
								</div>
							<?php endif; ?>

							<h3 class="service-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<div class="service-card__excerpt">
								<?php the_excerpt(); ?>
							</div>
							<a class="service-card__link" href="<?php the_permalink(); ?>"><?php echo esc_html( studio60_translate_theme_string( 'service_link_label', 'Voir le service' ) ); ?> &rarr;</a>
						</article>
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="section-empty"><?php echo esc_html( studio60_translate_theme_string( 'empty_services', 'Aucun service n’est encore publié.' ) ); ?></p>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<section id="projets" class="projets-section">
		<div class="container">
			<h2><?php echo esc_html( studio60_translate_theme_string( 'section_projects_title', 'Nos Réalisations' ) ); ?></h2>

			<div class="projets-grid">
				<?php
				$projets = new WP_Query(
					array(
						'post_type'      => 'projet',
						'posts_per_page' => -1,
					)
				);

				if ( $projets->have_posts() ) :
					while ( $projets->have_posts() ) :
						$projets->the_post();

						$technologies = function_exists( 'get_field' ) ? get_field( 'technologies' ) : '';
						$project_link = function_exists( 'get_field' ) ? get_field( 'lien_du_projet' ) : '';
						?>
						<article id="post-<?php the_ID(); ?>" <?php post_class( 'projet-card' ); ?>>
							<?php if ( has_post_thumbnail() ) : ?>
								<div class="projet-card__image">
									<?php the_post_thumbnail( 'medium' ); ?>
								</div>
							<?php endif; ?>

							<h3 class="projet-card__title">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>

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
						<?php
					endwhile;
					wp_reset_postdata();
				else :
					?>
					<p class="section-empty"><?php echo esc_html( studio60_translate_theme_string( 'empty_projects', 'Aucun projet n’est encore publié.' ) ); ?></p>
					<?php
				endif;
				?>
			</div>
		</div>
	</section>

	<section id="contact" class="contact-section">
		<div class="container container--contact">
			<h2><?php echo esc_html( studio60_translate_theme_string( 'section_contact_title', 'Contactez-nous' ) ); ?></h2>

			<div class="contact-form-wrapper">
				<?php
				$page_content = $has_front_page_content ? trim( get_the_content() ) : '';

				if ( $page_content ) {
					the_content();
				} elseif ( function_exists( 'gravity_form' ) ) {
					gravity_form( 1, false, false, false, null, true );
				} else {
					echo esc_html( studio60_translate_theme_string( 'gravity_form_fallback_text', 'Ajoutez un formulaire Gravity Forms dans le contenu de la page Accueil.' ) );
				}
				?>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
