<?php
/**
 * Mall för Meny-sida.
 *
 * Visar restaurangens meny med innehåll som hanteras med WordPress blockredigerare.
 *
 * @package NightmareCafe
 */

// Hämtar  header från header.php.
get_header();
?>

<!-- Huvudinnehållet på Meny-sidan. -->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har hämtat något innehåll.
	if ( have_posts() ) :

		// Loopar igenom den aktuella WordPress-sidan.
		while ( have_posts() ) :
			the_post();
			?>

			<!-- Sektion som innehåller hela menyn. -->
			<section class="menu-section">

				<!-- Container för menyinnehållet. -->
				<div class="menu-container">

					<!-- Visar sidans innehåll från WordPress. -->
					<?php the_content(); ?>

				</div>

			</section>

			<?php
		endwhile;
	endif;
	?>

</main>

<?php
// Hämtar footer från footer.php.
get_footer();
?>
