<?php
/**
 * Mall för Nightmare Cafés startsida.
 * Hämtar och visar det redigerbara innehållet från startsidan i Wordprss.
 * Startsidan byggs med blockredigeraren, där sektionerna hero, introduktion
 * och infocard hanteras som block i WordPress. (EVENTUELLT ÄNDRA OM DET INTE SER BRA UT)
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet på startsidan. -->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har innehåll att visa.
	if ( have_posts() ) :

		// Hämtar det redigerbara innehållet från startsidan i Wordpress.
		while ( have_posts() ) :
			the_post();

			// Visar innehållet som har skapats i WordPress blockredigerare.
			the_content();

		endwhile;
	endif;
	?>

</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>
