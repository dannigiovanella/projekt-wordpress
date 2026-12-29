<?php
/**
 * Mall för enskilda WordPress inlägg.
 *
 * Visar innehåll från aktuellt inlägg.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet för det enskilda inlägget. -->
<main class="site-main">

	<?php
	// Kontrollerar om WordPress har något innehåll att visa.
	if ( have_posts() ) :

		// Hämtar inlägget.
		while ( have_posts() ) :
			the_post();
			?>

			<!-- Container för det aktuella inlägget. -->
			<article class="single-post">

				<!-- Visar inläggets rubrik. -->
				<h1><?php the_title(); ?></h1>

				<!-- Visar publiceringsdatum. -->
				<p class="post-date">
				<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
				</p>

				<?php
				// Kontrollerar om inlägget har en utvald bild.
				if ( has_post_thumbnail() ) :
					?>

				<!-- Visar inläggets featured bild i stor storlek. -->
				<div class="post-image">
					<?php the_post_thumbnail( 'large' ); ?>
				</div>

				<?php endif; ?>

				<!-- Visar hela inläggets innehåll. -->
				<div class="post-content">
				<?php the_content(); ?>
				</div>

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
