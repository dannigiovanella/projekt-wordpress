<?php

/**
 * TEMAFUNKTIONER
 *
 * Samlar funktioner och inställningar som styr hur WordPress-temat fungerar
 */


// Grundläggande inställningar för WordPress-temat

// TITEL OCH MENYER

/* Funktion nightmare_cafe_theme_setup() för att hantera inställningar för temat
för att kunna fungera*/
function nightmare_cafe_theme_setup() {
    // Aktiverar WordPress hantering av webbplatsens titel i head
    // Gör att varje sida kan få egen titel
    add_theme_support( 'title-tag' );

    // Aktiverar stöd för bilder till inlägg (Featured image)
    // Detta gör det möjligt att välja bild som kan visas i olika sidmallar
    add_theme_support( 'post-thumbnails' );


    // Registrerar menyplatser som temat har
    // Dessa finns i array
    // Detta gör att menyer kan skapas och tilldelas dessa platser via admin i Wordpress
    // Menyer visas som Huvudmeny och Sidfotsmeny i WP
    register_nav_menus( array(

        // Huvudmenyn visas i webbplatsens header
        'main-menu' => __( 'Huvudmeny', 'nightmare-cafe'),

        // Footermenyn visas längst ned på webbplatsen. (bara 1 länk hittils som planeras för sida om AI)
        'footer-menu' => __( 'Sidfotsmeny', 'nightmare-cafe' ),

    ) );

}

// after_setup_theme - Kör temats inställningar när WordPress startar upp temat
add_action( 'after_setup_theme', 'nightmare_cafe_theme_setup' );



// CSS OCH JAVASCRIPT

/*
Funktion för att ladda CSS och JavaScript på webbplatsen
Filerna laddas in med wp_enqueue_style() och wp_enqueue_script()
istället för att länkas direkt i HTML-koden
*/

function nightmare_cafe_enqueue_assets() {


    // Första värdet är ett unikt namn för stilmallen/javascript
    // Andra värdet är sökvägen till css-filen
    // Tredje värdet anger eventuella beroenden
    // Fjärde värdet anger versionen på stilmallen

    // HUVUDSTILMALL
    wp_enqueue_style(
        'nightmare-cafe-style',
        get_stylesheet_uri(),
        array(),
        '1.0'
    );

    // YTTERLIGARE STILMALL
    // Hämtar fil med sökvägen till main.css i assets/css
    wp_enqueue_style(
        'nightmare-cafe-main',
        get_theme_file_uri('/assets/css/main.css'),
        array('nightmare-cafe-style'),
        '1.0.0'
    );

    // JAVASCRIPT-FIL
    // Hämtaf fil med sökvägen till main.js i assets/javascript
    wp_enqueue_script(
        'nightmare-cafe-script',
        get_theme_file_uri('/assets/javascript/main.js'),
        array(),
        '1.0.0',
        array(
            // Skriptet laddas med defer för att ladda JS efter att HTML lästs in
            'strategy' => 'defer',

            // Skriptet för JS placeras i sidans footer
            'in_footer' => true,
        )
    );

}

// Kopplar funktionen till wp_enqueue_scripts som då laddar filer för js och css när WP förbereder för dessa
add_action( 'wp_enqueue_scripts', 'nightmare_cafe_enqueue_assets' );



// SIDOPANEL OCH WIDGETS

// Widgetområde för restaurangens information
function nightmare_cafe_widgets_init() {

    // Skapar en widgetplats som kan fyllas med innehåll i admingränssnitt
    register_sidebar( array(

        // Namn på widgetområdet som visas i WordPress admin
        'name' => __( 'Sidfot - Restaurangen', 'nightmare-cafe' ),

        // Unikt id som används för att koppla widgetområdet till temat
        'id' => 'footer-about',

        // Beskrivning av vad widgetområdet används till
        'description' => __( 'Information och presentation av restaurangen i sidfoten.', 'nightmare-cafe' ),

        // HTML som läggs före varje widget
        'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',

        // HTML som avslutar varje widget
        'after_widget' => '</section>',

        // HTML som läggs före widgetens rubrik
        'before_title' => '<h2 class="footer-widget-title">',

        // HTML som avslutar widgetens rubrik
        'after_title' => '</h2>',
    ) );


    // Widgetområde för restaurangens kontaktuppgifter
    register_sidebar( array(

        // Namn på widgetområdet som visas i WordPress admin
        'name' => __( 'Sidfot - Kontakt', 'nightmare-cafe' ),

        // Unikt id som används för att koppla widgetområdet till temat
        'id' => 'footer-contact',

        // Beskrivning av vad widgetområdet används till
        'description' => __( 'Kontaktuppgifter och öppettider i sidfoten.', 'nightmare-cafe' ),

        // HTML som läggs före varje widget
        'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',

        // HTML som avslutar varje widget
        'after_widget' => '</section>',

        // HTML som läggs före widgetens rubrik
        'before_title' => '<h2 class="footer-widget-title">',

        // HTML som avslutar widgetens rubrik
        'after_title' => '</h2>',
    ) );


    // Widgetområde för övrig information och länkar
    register_sidebar( array(

        // Namn på widgetområdet som visas i WordPress admin
        'name' => __( 'Sidfot - Information', 'nightmare-cafe' ),

        // Unikt id som används för att koppla widgetområdet till temat
        'id' => 'footer-info',

        // Beskrivning av vad widgetområdet används till
        'description' => __( 'Övrig information och länkar i sidfoten.', 'nightmare-cafe' ),

        // HTML som läggs före varje widget
        'before_widget' => '<section id="%1$s" class="footer-widget %2$s">',

        // HTML som avslutar varje widget
        'after_widget' => '</section>',

        // HTML som läggs före widgetens rubrik
        'before_title' => '<h2 class="footer-widget-title">',

        // HTML som avslutar widgetens rubrik
        'after_title' => '</h2>',
    ) );
}

// Kopplar funktionen till widgets_init. då registreras widgetområdet när wordpress laddar widgets
add_action( 'widgets_init', 'nightmare_cafe_widgets_init' );



