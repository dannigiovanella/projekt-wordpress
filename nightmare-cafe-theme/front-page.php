<?php
/**
 * Mall för Nightmare Cafés startsida.
 * Hämtar och visar startsidans olika sektioner genom separata templates.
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

	// Hämtar och visar introduktionssektionen.
	get_template_part( 'template-parts/intro' );

	// Hämtar och visar startsidans informationskort.
	get_template_part( 'template-parts/home-cards' );

	// Hämtar och visar de senaste nyheterna.
	get_template_part( 'template-parts/latest-updates' );
	?>
	
</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>
