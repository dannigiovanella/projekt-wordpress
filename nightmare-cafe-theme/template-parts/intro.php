<?php
/**
 * Introduktionssektion för Nightmare Cafés startsida.
 *
 * Hämtar och visar introduktionens innehåll från en separat WordPress-sida så att innehållet kan redigeras via adminpanelen.
 *
 * @package NightmareCafe
 */

// Hämtar WordPress-sidan med dess slug.
$intro_page = get_page_by_path( 'homepage-intro' );

// Kontrollerar att sidan hittades och har statusen publicerad.
if ( $intro_page && 'publish' === $intro_page->post_status ) :
	?>

	<!-- Introduktionssektionen på startsidan. -->
	<section class="intro-section">

		<!-- Hämtar och visar innehållet från WordPress-sidan. -->
		<?php
		// Hämtar sidans sparade innehåll från egenskapen post_content.
		// Innehållet är skapat i blockredigeraren.
		$intro_content = $intro_page->post_content;

		// Bearbetar innehållet med WordPress innehållsfilter the_content.
		// Filtret hanterar bla. block och formatering.
		$intro_content = apply_filters( 'the_content', $intro_content );

		// Skriver ut det bearbetade innehållet på startsidan.
		// wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut.
		echo wp_kses_post( $intro_content );
		?>

	</section>

<?php endif; ?>