<?php
/**
 * Header med logotyp och navigering.
 * Innehåller webbplatsens grundläggande HTML-struktur och huvudmeny.
 *
 * @package NightmareCafe
 */

?>

<!DOCTYPE html>

<!--Hämtar språkinställningar från WordPress.-->
<html <?php language_attributes(); ?>>

<head>
	<!--Hämtar  teckenkodning från WordPress.-->
	<meta charset="<?php bloginfo( 'charset' ); ?>">

	<!-- Gör webbplatsen anpassningsbar till olika skärmstorlekar. -->
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<?php
	// wp_head() gör det möjligt för WordPress och tillägg att lägga till ex stilmallar, script och annat.
	wp_head();
	?>
</head>

<!--body_class() lägger automatiskt till CSS-klasser beroende på vilken typ av sida som visas. -->

<body <?php body_class(); ?>>

	<?php
	// wp_body_open() ger WordPress och tillägg möjlighet att lägga till innehåll när body öppnats.
	wp_body_open();
	?>

	<!-- Tillgänglighet. Länk som gör det möjligt att hoppa direkt till huvudinnehållet. (LÄGG TILL KLASS FÖR DETTTA PÅ SIDMALLARNAS MAIN!) -->
	<a class="skip-link screen-reader-text" href="#main-content">
	Skip to content
	</a>

	<!--Header med logo och navigatonsmeny.-->
	<header class="site-header">

		<!--Logo med länk till startsida.-->
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-logo">

			<!--Hämtar webbplatsens namn från Wordpress-inställningarna.-->
			<?php echo esc_html( get_bloginfo( 'name' ) ); ?>

		</a>

		<!-- Knapp som öppnar och stänger mobilmenyn.
			Aria används för tillgänglighet -->
	<button
		class="menu-toggle"
		type="button"
		aria-label="Open menu"
		aria-controls="primary-navigation"
		aria-expanded="false"
	>
		<!-- Tre streck som bildar hamburgarikonen.
		Aria används för tillgänglighet -->
		<span class="menu-toggle-icon" aria-hidden="true">
			<span></span>
			<span></span>
			<span></span>
		</span>
	</button>

	<!-- Navigeringsmeny som hämtas från WordPress.
	Aria används för tillgänglighet -->
	<nav
		class="site-nav"
		id="primary-navigation"
		aria-label="Main navigation"
	>

			<?php
			// Visar menyn som har menyplatsen main-menu.
			// Menyn skapas och hanteras med WordPress adminpanel.
			wp_nav_menu(
				array(

					// Anger vilken  menyplats som ska visas.
					'theme_location' => 'main-menu',

					// Tar bort WordPress standardbehållare runt menyn.
					'container'      => false,


					// Visas om ingen meny har tilldelats menyplatsen.
					'fallback_cb'    => false,
				)
			);
			?>

		</nav>


	</header>