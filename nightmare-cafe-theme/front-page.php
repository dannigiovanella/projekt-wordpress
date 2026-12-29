<?php
/**
 * Mall för Nightmare Cafés startsida.
 * Hämtar och visar startsidans olika sektioner.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet på startsidan. -->
<main class="site-main">

	<?php
	// Hämtar och visar startsidans hero-sektion.
	get_template_part( 'template-parts/hero' );
	?>


	<?php
	// Hämtar startsidans introtext från WordPress med dess slug.
	$intro_content = nightmare_cafe_get_page_intro( 'homepage-intro' );

	// Kontrollerar om det inte finns något innehålla att visa.
	if ( ! empty( $intro_content ) ) :
		?>

		<!-- Intrsektion. -->
		<section class="intro-section">

			<!-- Visar introts innehåll. -->
			<!-- wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut. -->
			<?php echo wp_kses_post( $intro_content ); ?>

		</section>

	<?php endif; ?>

	<?php
	// Hämtar och visar startsidans informationskort.
	get_template_part( 'template-parts/home-cards' );

	// Hämtar och visar dom senaste nyheterna.
	get_template_part( 'template-parts/latest-updates' );
	?>
	
</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>
