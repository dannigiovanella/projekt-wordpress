<?php
/**
 * Mall för vanliga WordPress-sidor.
 *
 * Visar innehåll från aktuell sida me WordPress inbyggda loop.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet på sidan. -->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har något innehåll att visa.
	if ( have_posts() ) :

		// Hämtar den aktuella sidan.
		while ( have_posts() ) :
			the_post();
			?>

			<!-- Innehåller den aktuella sidans innehåll. -->
			<article class="page-content">

				<!-- Visar sidans rubrik. -->
				<h1><?php the_title(); ?></h1>

				<!-- Visar innehållet från WordPress redigerare. -->
				<?php the_content(); ?>

			</article>

			<?php
		endwhile;
	endif;
	?>

</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>
