
/* HAMEBURGARMENY - Öppnar och stänger navmeny */

// Hämtar hamburgarknappen.
const menuToggle = document.querySelector('.menu-toggle');

// Hämtar navmenyn.
const siteNav = document.querySelector('.site-nav');

// Kontrollerar att både knappen och menyn finns innan funktionalitet lägg på.
if (menuToggle && siteNav) {

    // Lyssnar efter klick på hamburgarknappen.
    menuToggle.addEventListener('click', function () {

        // Växlar mellan att lägga till och ta bort klassen is-open. (för öppen)
        const isOpen = siteNav.classList.toggle('is-open');

        // Uppdaterar knappens aria-expanded beroende på om menyn är öppen. (för tillgänglighet)
        menuToggle.setAttribute('aria-expanded', isOpen);

        // Ändrar knappens tillgängliga namn för aria label beroende på öppen eller stängd. (för tillgänglighet)
        menuToggle.setAttribute(
            'aria-label',
            isOpen ? 'Close menu' : 'Open menu'
        );

    });

}
