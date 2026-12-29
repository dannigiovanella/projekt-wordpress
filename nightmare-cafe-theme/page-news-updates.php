<?php
/**
 * Mall för Nightmare Cafés Nyhetssida.
 *
 * Visar publicerade nyheter och uppdateringar från kategorin News & Updates.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet på Nyhetssidan. -->
<main class="site-main">


<?php
// Hämtar alla publicerade inlägg från kategorin Events.
// WP_Query används för att skapa en separat fråga till WordPress.
$news_query = new WP_Query(
	array(
		// Anger att vanliga WordPress inlägg ska hämtas.
		'post_type'      => 'post',

		// Hämtar alla inlägg utan nån övre gräns.
		'posts_per_page' => -1,

		// Hämtar inlägg från kategorin med sluggen news-updates.
		'category_name'  => 'news-updates',

		// Visar bara publicerade inlägg.
		'post_status'    => 'publish',
	)
);
?>

<?php
// Visar hur många inlägg som WordPress hittade.
echo '<p>Antal hittade nyheter: ' . esc_html( $news_query->found_posts ) . '</p>';
?>


<!-- Sektion som innehåller alla nyheter. -->
<section class="news-section">

	<!-- Container för nyhetssektionens innehåll. -->
	<div class="news-container">

		<!-- Huvudrubrik. -->
		<h1>News & Updates</h1>

		<?php
		// Hämtar sidans introtext från WordPress med dess slug.
		$intro_content = nightmare_cafe_get_page_intro( 'news-updates-intro' );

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
		// Kontrollerar om frågan innehåller några nyheter.
		if ( $news_query->have_posts() ) :

			// Loopar igenom alla nyheter som WordPress har hämtat.
			while ( $news_query->have_posts() ) :
				$news_query->the_post();
				?>

			<!-- Card för nyheter. -->
			<article class="news-card">

				<?php
				// Kontrollerar om eventet har en featured bild.
				if ( has_post_thumbnail() ) :
					?>

				<!-- Visar nyhetsbild, med medelstor storlek. -->
				<div class="event-image">
						<?php the_post_thumbnail( 'medium' ); ?>
				</div>

				<?php endif; ?>


				<!-- Innehåller nyhets information. -->
				<div class="news-content">

				<!-- Visar nyhetsrubrik. -->
				<h2><?php the_title(); ?></h2>

				<!-- Visar nyhetens publiceringsdatum. -->
				<p class="event-date">
				<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
				</p>

				<!-- Visar sammanfattning av nyhet. -->
				<div class="event-excerpt">
				<?php the_excerpt(); ?>
				</div>

				<!-- Länk till hela inlägget för nyhet. -->
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="text-link">Read More</a>

				</div>

			</article>

				<?php
			endwhile;

		else :
			// Visas om det inte finns några nyheter att visa.
			?>
			<p>There are no news or updates right now.</p>

			<?php
		endif;

		// Återställer WordPress ursprungliga inläggsinformation.
		wp_reset_postdata();
		?>

	</div>

</section>

</main>

<?php
// Hämtar webbplatsens footer från footer.php.
get_footer();
?>
