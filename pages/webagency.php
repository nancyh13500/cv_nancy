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
                <div class="tech-card">
                    <img src="../assets/img/tech/html5.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">HTML5</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/css3.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">CSS3</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/javascript.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">JavaScript</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/netlify.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">Netlify</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>