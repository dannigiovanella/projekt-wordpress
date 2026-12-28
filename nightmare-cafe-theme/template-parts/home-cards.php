<?php
/**
 * Kortsektion för Nightmare Cafés startsida.
 *
 * Hämtar och visar innehållet från WordPress-sidan Homepage Cards så att kortens innehåll kan redigeras
 * via adminpanelen.
 *
 * @package NightmareCafe
 */

// Hämtar WordPress-sidan med dess slug.
$cards_page = get_page_by_path( 'homepage-cards' );

// Kontrollerar att sidan hittades och har statusen publicerad.
if ( $cards_page && 'publish' === $cards_page->post_status ) :
	?>

	<!-- Sektionen som innehåller startsidans kort. -->
	<section class="home-cards-section">

		<?php
		// Hämtar sidans sparade innehåll från egenskapen post_content.
		// Innehållet är skapat i blockredigeraren.
		$cards_content = $cards_page->post_content;

		// Bearbetar innehållet med WordPress innehållsfilter the_content.
		// Filtret hanterar bla. block och formatering.
		$cards_content = apply_filters( 'the_content', $cards_content );

		// Skriver ut det bearbetade innehållet på startsidan.
		// wp_kses_post() kontrollerar att HTML-koden är säker att skriva ut.
		echo wp_kses_post( $cards_content );
		?>

	</section>

<?php endif; ?>
