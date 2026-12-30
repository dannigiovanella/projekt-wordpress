<?php
/**
 * Mall för Contact-sida.
 *
 * Visar kontaktuppgifter, öppettider kontaktformuläret.
 *
 * @package NightmareCafe
 */

// Hämtar header från header.php.
get_header();
?>

<!-- Huvudinnehållet på Contact-sidan. -->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har hämtat något innehåll.
	if ( have_posts() ) :

		// Loopar igenom den aktuella WordPress-sidan.
		while ( have_posts() ) :
			the_post();
			?>

			<!-- Sektion som innehåller Contact-sidans innehåll. -->
			<section class="contact-section">

				<!-- Container för sidans innehåll. -->
				<div class="contact-container">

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
