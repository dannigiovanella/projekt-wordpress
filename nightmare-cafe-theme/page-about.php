<?php
/**
 * Mall för Nightmare Cafés About-sida.
 *
 * Visar information om restaurangen, dess historia och personerna bakom.
 *
 * @package NightmareCafe
 */

// Hämtar header från header.php.
get_header();
?>

<!-- Huvudinnehållet. -->
<main class="site-main">

	<!-- Sekction som innehåller About-sidans innehåll. -->
	<section class="about-section">

		<!-- Container för sidans innehåll. -->
		<div class="about-container">

			<!-- Huvudrubrik. -->
			<h1>About Nightmare Café</h1>

			<?php
			// Hämtar sidans introtext från WordPress med dess slugg.
			$intro_content = nightmare_cafe_get_page_intro( 'about-intro' );

			// Kontrollerar att det inte finns intro att visa.
			if ( ! empty( $intro_content ) ) :
				?>

				<!-- Sektion för introtext. -->
				<section class="intro-section">

					<!-- Visar introsidans innehåll(introtext). -->
                    <!-- wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut. -->
					<?php echo wp_kses_post( $intro_content ); ?>

				</section>

			<?php endif; ?>


<?php
// Hämtar storyn om restaurangen från WordPress med dess slugg.
$story_content = nightmare_cafe_get_page_intro( 'our-story' );

// Kontrollerar om det inte finns innehåll att visa.
if ( ! empty( $story_content ) ) :
	?>

	<!-- Sektion som visar storyn. -->
	<section class="our-story-section">

		<!-- Rubrik för storysektionen. -->
		<h2>Our Story</h2>

		<!-- Visar storyns innehåll från WordPress. -->
        <!-- wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut. -->
		<?php echo wp_kses_post( $story_content ); ?>

	</section>

<?php endif; ?>

		
<?php
// Hämtar WordPress-sidan  för Table 13 med dess slug.
$table_13_page = get_page_by_path( 'table-13' );

// Kontrollerar att sidan finns och är publicerad.
if ( $table_13_page && 'publish' === $table_13_page->post_status ) :

	// Hämtar sammanfattning för sidan.
	$table_13_excerpt = get_post_field( 'post_excerpt', $table_13_page->ID );
	?>

	<!-- Sektion som visar legenden om Table 13. -->
	<section class="table-13-section">

		<!-- Rubrik för Table 13. -->
		<h2>The Legend of Table 13</h2>

		<!-- Visar kort sammanfattning. -->
		<p>
			<?php echo esc_html( $table_13_excerpt ); ?>
		</p>

		<!-- Länk till sida för hela berättelsen. -->
		<a href="<?php echo esc_url( get_permalink( $table_13_page ) ); ?>">
			Discover the Legend
		</a>

	</section>

<?php endif; ?>



<?php
// Hämtar personalpresentationerna från WordPress med sidans slug.
$team_content = nightmare_cafe_get_page_intro( 'about-team' );

// Kontrollerar om det inte finns innehåll att visa.
if ( ! empty( $team_content ) ) :
	?>

	<!-- Sektion som presenterar utvald personal. -->
	<section class="team-section">

		<!-- Rubrik för personalpresentationerna. -->
		<h2>Meet the People Behind the Nightmare</h2>

		<!-- Visar personalpresentationerna. -->
        <!-- wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut. -->
		<?php echo wp_kses_post( $team_content ); ?>

	</section>

<?php endif; ?>

		</div>

	</section>

</main>

<?php
// Hämtar footer från footer.php.
get_footer();
?>
