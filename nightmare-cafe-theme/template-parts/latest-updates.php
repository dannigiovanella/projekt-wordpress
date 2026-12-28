<?php
/**
 * Sektion för de senaste uppdateringarna på Nightmare Cafés startsida.
 *
 * Hämtar två senaste inläggen från kategorin News & Updates och visar dom som infokort.
 *
 * @package NightmareCafe
 */

// Hämtar de två senaste nyhetsinläggen.
// WP_Query används som fråga för att hämta inlägg.
// Sparar resultatet i variabeln $news_query.
$updates_query = new WP_Query(
	array(
		// Anger vilken typ som hämtas. post betyder vanliga WordPress-inlägg.
		'post_type'      => 'post',

		// Anger hur många inlägg som ska hämtas.
		'posts_per_page' => 2,

		// Hämtar specifikt från nyheter kategorin med sluggen news-updates.
		'category_name'  => 'news-updates',
	)
);
?>

<!-- Sektion för de senaste uppdateringarna. -->
<section class="latest-updates-section">

	<!-- Container som samlar sektionens innehåll. -->
	<div class="latest-updates-container">

		<!-- Rubrik. -->
		<h2>News & Updates</h2>

		<!-- Lista som innehåller senaste uppdateringarna. -->
		<div class="updates-list">

			<?php
			// Kontrollerar om frågan innehåller några inlägg.
			// Om det finns inlägg loopas dessa igenom.
			if ( $updates_query->have_posts() ) :

				// while körs så länge det finns fler inlägg att hämta.
				// the_post() hämtar nästa inlägg.
				while ( $updates_query->have_posts() ) :
					$updates_query->the_post();
					?>

					<!-- Skapar ett card för nyhetsinlägget. -->
					<article class="update-card">

						<!-- Skriver ut publiceringsdatum för nyhetsinlägget -->
						<p class="update-date">
							<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
						</p>

						<!-- Visar inläggets rubrik. -->
						<h3><?php the_title(); ?></h3>

						<!-- Visar en kort sammanfattning av inlägget. -->
						<div class="update-excerpt">
							<?php the_excerpt(); ?>
						</div>

						<!-- Länk till den full nyhet. -->
						<a href="<?php echo esc_url( get_permalink() ); ?>" class="text-link">
							Read More
						</a>

					</article>

					<?php
				endwhile;

			else :
				// Visas om det inte finns några uppdateringar/nyheter att visa.
				?>
				<p>There are no updates to display right now.</p>

				<?php
			endif;

			// Återställer WordPress ursprungliga inläggsinformation.
			// Eftersom separat fråga använts  återställs informationen om inlägget efter loop.
			wp_reset_postdata();
			?>

		</div>

		<!-- Länk vidare till sidan med alla uppdateringar. -->
		<a href="<?php echo esc_url( get_permalink( get_page_by_path( 'news' ) ) ); ?>" class="text-link">
			View All News and Updates
		</a>

	</div>

</section>
