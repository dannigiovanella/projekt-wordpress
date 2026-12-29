<?php
/**
 * Mall för Nightmare Cafés What's On-sida.
 *
 * Visar publicerade eventinlägg från kategorin Events.
 *
 * @package NightmareCafe
 */

// Hämtar webbplatsens header från header.php.
get_header();
?>

<!-- Huvudinnehållet på What's On-sidan. -->
<main class="site-main">


<?php
// Hämtar alla publicerade inlägg från kategorin Events.
// WP_Query används för att skapa en separat fråga till WordPress.
$events_query = new WP_Query(
	array(
		// Anger att vanliga WordPress inlägg ska hämtas.
		'post_type'      => 'post',

		// Hämtar alla inlägg utan nån övre gräns.
		'posts_per_page' => -1,

		// Hämtar inlägg från kategorin med sluggen events.
		'category_name'  => 'events',

		// Visar bara publicerade inlägg.
		'post_status'    => 'publish',
	)
);
?>


<!-- Sektion som innehåller alla event. -->
<section class="events-section">

	<!-- Container för eventsektionens innehåll. -->
	<div class="events-container">

		<!-- Huvudrubrik. -->
		<h1>What's On</h1>

		<?php
		// Hämtar sidans introtext från WordPress med dess slug.
		$intro_content = nightmare_cafe_get_page_intro( 'whats-on-intro' );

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
		// Kontrollerar om frågan innehåller några event.
		if ( $events_query->have_posts() ) :

			// Loopar igenom alla event som WordPress har hämtat.
			while ( $events_query->have_posts() ) :
				$events_query->the_post();
				?>

			<!-- Card för ett event. -->
			<article class="event-card">

				<?php
				// Kontrollerar om eventet har en featured bild.
				if ( has_post_thumbnail() ) :
					?>

				<!-- Visar eventets bild, med medelstor storlek. -->
				<div class="event-image">
						<?php the_post_thumbnail( 'medium' ); ?>
				</div>

				<?php endif; ?>

				<!-- Innehåller eventets information. -->
				<div class="event-content">

				<!-- Visar eventets rubrik. -->
				<h2><?php the_title(); ?></h2>

				<!-- Visar eventets publiceringsdatum. -->
				<p class="event-date">
				<?php echo esc_html( get_the_date( 'F j, Y' ) ); ?>
				</p>

				<!-- Visar sammanfattning av eventet. -->
				<div class="event-excerpt">
				<?php the_excerpt(); ?>
				</div>

				<!-- Länk till hela inlägget för eventet. -->
				<a href="<?php echo esc_url( get_permalink() ); ?>" class="text-link">Learn More</a>

				</div>

			</article>

				<?php
			endwhile;

		else :
			// Visas om det inte finns några event att visa.
			?>
			<p>There are no upcoming events right now.</p>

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
