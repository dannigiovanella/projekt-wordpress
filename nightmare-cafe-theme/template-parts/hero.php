<?php
/**
 * Hero-sektion för Nightmare Cafés startsida.
 *
 * Visar startsidans tagline och en länk vidare till meny.
 * OBS GÖR DEN MER DYNBAMISK SEN OM DET GÅR. DETTA ÖR GRUND
 *
 * @package NightmareCafe
 */

?>

<!-- Hero-sektionen på startsidan. -->
<section class="hero-section">

	<!-- Innehåll som placeras ovanpå hero-bakgrunden. -->
	<div class="hero-content">

		<!-- Startsidas tagline. -->
		<h1>GOOD FOOD. BAD DREAMS. GREAT COMPANY.</h1>

		<!-- Länk till meny. -->
		<a href="<?php echo esc_url( home_url( '/menu/' ) ); ?>" class="hero-button">
			Explore the Menu
		</a>

	</div>

</section>
