<?php
require_once __DIR__ . '/../templates/header.php';
?>

<!-- Hero Section -->
<header class="hero-section" style="min-height: 400px;">
    <div class="container">
        <h1 class="name display-4 fw-bold">Hook et Aiguille</h1>
        <h3 class="lead">Patrons de tricot et crochet sur mesure</h3>
    </div>
</header>

<!-- Section présentation du projet -->
<section class="presentation py-5">
    <div class="container px-4 py-5">
        <div class="row flex-lg-row align-items-center g-5 py-5">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">À propos du projet</h1>
                <p class="pt-3">Hook et Aiguille génère des patrons de crochet sur mesure, calculés d'après l'échantillon et les mesures de chacun : pull, débardeur ou top en granny squares.</p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-5">
                    <a href="../index.php#projects" class="btn bg-dark text-white btn-lg px-4 me-md-2">
                        <i class="bi bi-arrow-left"></i> Retour aux projets
                    </a>
                    <a href="https://hook-et-aiguille.netlify.app/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-lg px-4">
                        Voir le site <i class="bi bi-box-arrow-up-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <a href="https://hook-et-aiguille.netlify.app/" target="_blank" rel="noopener noreferrer">
                    <img src="../assets/img/hook-et-aiguille.png" alt="Hook et Aiguille" class="img-fluid d-block mx-auto logo-nh">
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
                    <i class="bi bi-filetype-js" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">JavaScript</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-layers" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">Vue.js</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="p-4 bg-secondary rounded">
                    <i class="bi bi-lightning-charge" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">Vite</p>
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
                        <i class="bi bi-rulers" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Patrons sur mesure</h5>
                        <p class="card-text">Le nombre de mailles et de rangs est calculé à partir de l'échantillon et des mesures saisies.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-diagram-3" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Schéma en direct</h5>
                        <p class="card-text">Le schéma du vêtement se redessine à chaque mesure modifiée.</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="bi bi-shield-check" style="font-size: 2.5rem; color: #333;"></i>
                        <h5 class="card-title mt-3">Respect de la vie privée</h5>
                        <p class="card-text">Tout est calculé dans le navigateur : les mesures restent sur l'appareil, sans cookie ni collecte de données.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>