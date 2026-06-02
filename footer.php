<?php
/**
 * The template for displaying the footer
 *
 * @package Studio60_Challenge
 */

?>

	<footer id="colophon" class="site-footer">
		<div class="container site-footer__inner">
			<p class="site-footer__brand"><?php bloginfo( 'name' ); ?></p>
			<p class="site-footer__copy">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Studio60. <?php echo esc_html( studio60_translate_theme_string( 'footer_rights', 'Tous droits réservés.' ) ); ?></p>
		</div>
	</footer>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
