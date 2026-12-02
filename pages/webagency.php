<?php
require_once __DIR__ . '/../templates/header.php';
?>

<!-- Hero Section -->
<header class="hero-section" style="min-height: 400px;">
    <div class="container">
        <h1 class="name display-4 fw-bold">WebAgency</h1>
        <h3 class="lead">L'agence de tous vos projets en toute liberté</h3>
    </div>
</header>

<!-- Section présentation du projet -->
<section class="presentation py-5">
    <div class="container px-4 py-5">
        <div class="row flex-lg-row align-items-center g-5 py-5">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">À propos du projet</h1>
                <p class="pt-3">WebAgency est un site vitrine one-page pour une agence web proposant des services de création, de design et de référencement. Ce projet a été réalisé dans le cadre de ma formation de développeur web et web mobile.</p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-5">
                    <a href="../index.php#projects" class="btn bg-dark text-white btn-lg px-4 me-md-2">
                        <i class="bi bi-arrow-left"></i> Retour aux projets
                    </a>
                    <a href="https://web-agency-nh.netlify.app/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-lg px-4">
                        Voir le site <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <a href="https://web-agency-nh.netlify.app/" target="_blank" rel="noopener noreferrer">
                    <img src="../assets/img/logo.png" alt="WebAgency" class="img-fluid d-block mx-auto logo-nh">
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Section technologies utilisées -->
<section class="py-5 bg-dark text-white">
    <div class="container">
        <h2 class="text-center mb-5">Technologies utilisées</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-filetype-html" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">HTML5</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-filetype-css" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">CSS3</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-filetype-js" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">JavaScript</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-cloud-upload" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">Netlify</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section fonctionnalités -->
<section class="py-5 bg-white">
    <div class="container">
        <h2 class="text-center mb-5">Fonctionnalités</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-images" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Slider et animations</h5>
                        <p class="card-text">Bannière avec images en rotation, menu qui se masque au défilement et apparition des images au scroll.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-funnel" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Portfolio filtrable</h5>
                        <p class="card-text">Galerie des réalisations de l'agence, filtrable par catégorie (créatif, corporate, portfolio).</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-envelope-paper" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Formulaire de contact</h5>
                        <p class="card-text">Formulaire géré par Netlify Forms pour permettre aux clients de contacter l'agence.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>
