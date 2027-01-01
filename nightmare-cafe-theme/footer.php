<?php
/**
 * Footer med restauranginformation, kontaktuppgifter och länkar.
 * Innehållet hanteras via widgetområden i WordPress.
 *
 * @package NightmareCafe
 */

?>

<footer class="site-footer">

    <!-- Logo som länkar till startsidan. -->
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo footer-logo">

        <!-- Hämtar webbplatsnamnet från WordPress inställningarna. -->
        <?php echo esc_html( get_bloginfo( 'name' ) ); ?>

    </a>

	<!-- Container för tre widgetområden -->
	<div class="footer-container">

	<?php
	// Kontrollerar om widgetområdet för restauranginformation innehåller widgets.
	if ( is_active_sidebar( 'footer-about' ) ) :

		// Hämtar och visar innehållet från widgetområdet.
		dynamic_sidebar( 'footer-about' );

endif;
	?>

<?php
// Kontrollerar om widgetområdet för kontaktuppgifter innehåller widgets.
if ( is_active_sidebar( 'footer-contact' ) ) :

	// Hämtar och visar innehållet från widgetområdet.
	dynamic_sidebar( 'footer-contact' );

endif;
?>

<?php
// Kontrollerar om widgetområdet för övrig information innehåller widgets.
if ( is_active_sidebar( 'footer-info' ) ) :

	// Hämtar och visar innehållet från widgetområdet.
	dynamic_sidebar( 'footer-info' );

endif;
?>

	</div>

</footer>

<?php
// Ger WordPress och tillägg möjlighet att lägga till script och annat innehåll innan body stängs.
wp_footer();
?>

</body>
</html>
