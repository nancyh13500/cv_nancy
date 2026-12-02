document.addEventListener('DOMContentLoaded', function () {
  // Sélection de la navbar
  var navbar = document.querySelector('.navbar');
  if (navbar && !navbar.classList.contains('sticky-top')) {
    navbar.classList.add('sticky-top');
  }

  // Masquer/afficher la navbar selon le scroll
  let lastScrollTop = window.scrollY;
  let ticking = false;
  window.addEventListener('scroll', function () {
    if (!navbar) return;
    if (!ticking) {
      window.requestAnimationFrame(function () {
        let scrollTop = window.scrollY;
        if (scrollTop > lastScrollTop && scrollTop > 80) {
          // Scroll vers le bas : cacher la navbar
          navbar.style.transform = 'translateY(-100%)';
        } else {
          // Scroll vers le haut : afficher la navbar
          navbar.style.transform = 'translateY(0)';
        }
        lastScrollTop = scrollTop <= 0 ? 0 : scrollTop;
        ticking = false;
      });
      ticking = true;
    }
  });

  // Ajoute la transition si pas déjà présente
  if (navbar && !navbar.style.transition) {
    navbar.style.transition = 'transform 0.3s ease-in-out';
  }

  // Fermer le menu mobile après clic sur un lien
  const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
  const navbarCollapse = document.getElementById('navbarNav');
  navLinks.forEach(function(link) {
    link.addEventListener('click', function() {
      if (window.innerWidth < 992 && navbarCollapse.classList.contains('show')) {
        new bootstrap.Collapse(navbarCollapse).hide();
      }
    });
  });

  // Scroll fluide vers les ancres de la page courante (sans ajouter #... dans l'URL)
  document.querySelectorAll('a[href*="#"]').forEach(function(link) {
    link.addEventListener('click', function(e) {
      const url = new URL(this.href, window.location.href);
      if (url.pathname !== window.location.pathname || !url.hash) return;
      const target = document.querySelector(url.hash);
      if (target) {
        e.preventDefault();
        window.scrollTo({
          top: target.offsetTop - 80,
          behavior: 'smooth'
        });
      }
    });
  });
});

// À l'ouverture / au rechargement, la page démarre en haut (accueil).
// Seul un lien venant d'une autre page (ex. « Retour aux projets ») amène sur une section,
// puis l'ancre est retirée de l'URL pour qu'un rechargement revienne en haut.
if ('scrollRestoration' in history) {
  history.scrollRestoration = 'manual';
}
window.addEventListener('load', function () {
  const nav = performance.getEntriesByType && performance.getEntriesByType('navigation')[0];
  const isReload = nav && nav.type === 'reload';
  // On ne va sur une section que si l'on vient d'une page du site (ex. « Retour aux projets »).
  // Favori, lien externe, historique ou URL tapée avec #... => accueil.
  let fromSite = false;
  try {
    fromSite = !!document.referrer && new URL(document.referrer).origin === window.location.origin;
  } catch (e) {}
  const hash = window.location.hash;
  const target = hash && fromSite && !isReload ? document.querySelector(hash) : null;

  if (hash) {
    history.replaceState(null, '', window.location.pathname + window.location.search);
  }
  window.scrollTo(0, target ? target.offsetTop - 80 : 0);
});