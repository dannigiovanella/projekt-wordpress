<?php
/**
 * Reservmall som används av WordPress om ingen mer specifik sidmall finns.
 *
 * Visar innehållet från det aktuella inlägget eller sidan.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!--Huvudinnehållet på sida-->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har något innehåll att visa.
	if ( have_posts() ) :

		// Loopar igenom de inlägg eller sidor som WordPress har hämtat.
		while ( have_posts() ) :
			the_post();
			?>

			<!--Visar innehållet för det aktuella inlägget eller sidan-->
			<article class="page-content">

				<!--Visar rubriken-->
				<h1><?php the_title(); ?></h1>

				<!--Visar innehålle -->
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
