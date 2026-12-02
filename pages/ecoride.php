<?php
require_once __DIR__ . '/../templates/header.php';
?>

<!-- Hero Section -->
<header class="hero-section" style="min-height: 400px;">
    <div class="container">
        <h1 class="name display-4 fw-bold">Ecoride</h1>
        <h3 class="lead">Covoiturage écologique et responsable</h3>
    </div>
</header>

<!-- Section présentation du projet -->
<section class="presentation py-5">
    <div class="container px-4 py-5">
        <div class="row flex-lg-row align-items-center g-5 py-5">
            <div class="col-md-6">
                <h1 class="display-5 fw-bold text-body-emphasis lh-1 mb-3">À propos du projet</h1>
                <p class="pt-3">Cette application a été faite dans le cadre de mon titre professionel. Le sujet et le cahier des charges étpermet aux utilisateurs de consulter un covoiturage écologique et responsable.</p>
                <div class="d-grid gap-2 d-md-flex justify-content-md-start mt-5">
                    <a href="../index.php#projects" class="btn bg-dark text-white btn-lg px-4 me-md-2">
                        <i class="bi bi-arrow-left"></i> Retour aux projets
                    </a>
                </div>
            </div>
            <div class="col-md-6">
                <a href="https://ecoride.lokia.fr/" target="_blank" rel="noopener noreferrer">
                    <img src="../assets/img/ecoride fond blanc.png" alt="Ecoride" class="img-fluid d-block mx-auto logo-nh">
                </a>
            </div>
        </div>
    </div>
</section>

<?php
// Captures du projet : les noms de fichiers contiennent des espaces / accents,
// on les encode pour obtenir des URL valides (PHP local comme build Netlify).
function ecorideImg(string $file): string
{
    return '../assets/img/ecoride_img/' . rawurlencode($file);
}

function ecorideShot(string $file, string $alt, string $extraClass = ''): void
{
    $src = htmlspecialchars(ecorideImg($file));
    $alt = htmlspecialchars($alt);
    echo '<button type="button" class="project-shot ' . $extraClass . '" data-bs-toggle="modal" data-bs-target="#shotModal" data-src="' . $src . '" data-alt="' . $alt . '">'
        . '<img src="' . $src . '" alt="' . $alt . '" class="img-fluid" loading="lazy">'
        . '<span class="project-shot-zoom"><i class="bi bi-arrows-fullscreen"></i></span>'
        . '</button>';
}
?>

<!-- Section : de la maquette à l'application -->
<section class="project-gallery py-5 bg-light">
    <div class="container px-4">
        <h2 class="text-center mb-2">De la maquette à l'application</h2>
        <p class="text-center text-muted mb-5">Cliquez sur une image pour l'agrandir.</p>

        <!-- Étape 1 : maquettes -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <span class="project-step">Étape 1</span>
                <h3 class="fw-bold mt-2">Maquettes desktop &amp; mobile</h3>
                <p>Conception de l'interface avant le développement : page d'accueil avec recherche de trajet,
                    trajets du moment, avis des utilisateurs, et une version mobile pensée dès le départ.</p>
            </div>
            <div class="col-lg-6">
                <div class="row g-3 align-items-center">
                    <div class="col-8"><?php ecorideShot('ecoride accueil.jpg', "Maquette de la page d'accueil Ecoride"); ?></div>
                    <div class="col-4"><?php ecorideShot('ecoride page connexion mobile.jpg', 'Maquette mobile de la page de connexion'); ?></div>
                </div>
            </div>
        </div>

        <!-- Étape 2 : recherche de trajets -->
        <div class="row align-items-center g-5 mb-5 flex-lg-row-reverse">
            <div class="col-lg-6">
                <span class="project-step">Étape 2</span>
                <h3 class="fw-bold mt-2">Recherche et filtres de trajets</h3>
                <p>L'application développée : recherche par ville et date, filtre « voyage écologique »
                    (véhicules électriques), crédit maximum, note du chauffeur et suggestions de trajets.</p>
            </div>
            <div class="col-lg-6">
                <?php ecorideShot('ecoride filtre.png', 'Page de recherche de trajets avec filtres'); ?>
            </div>
        </div>

        <!-- Étape 3 : suivi du trajet et calcul du temps -->
        <div class="row align-items-center g-5 mb-5">
            <div class="col-lg-6">
                <span class="project-step">Étape 3</span>
                <h3 class="fw-bold mt-2">Suivi des trajets en temps réel</h3>
                <p>Le chauffeur démarre puis arrête son covoiturage depuis son espace. Pendant le trajet, l'application
                    calcule le temps écoulé et le compare à la durée estimée. Elle affiche aussi la distance parcourue
                    et le CO₂ émis par passager.</p>
            </div>
            <div class="col-lg-6">
                <?php ecorideShot('ecoride temps ecoulé.png', 'Suivi d\'un trajet en cours : temps écoulé, durée estimée, distance et CO2'); ?>
            </div>
        </div>

        <!-- Étape 4 : espaces employé et administrateur -->
        <div class="row align-items-center g-5 flex-lg-row-reverse">
            <div class="col-lg-6">
                <span class="project-step">Étape 4</span>
                <h3 class="fw-bold mt-2">Administrateur &amp; Espace employé</h3>
                <p>Les employés modèrent les avis avant publication. L'administrateur suit l'activité de la
                    plateforme et son impact écologique : kilomètres partagés, CO₂ évité, trajets électriques.</p>
            </div>
            <div class="col-lg-6">
                <?php ecorideShot('ecoride dashboard.png', "Tableau de bord administrateur et impact écologique", 'mb-3'); ?>
                <div class="row g-3">
                    <div class="col-6 offset-3"><?php ecorideShot('avis en attente.png', 'Espace employé : avis en attente de validation'); ?></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modale d'agrandissement des captures -->
<div class="modal fade" id="shotModal" tabindex="-1" aria-label="Capture agrandie" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered shot-modal-dialog">
        <div class="modal-content bg-transparent border-0">
            <button type="button" class="btn-close btn-close-white ms-auto mb-2" data-bs-dismiss="modal" aria-label="Fermer"></button>
            <img src="" alt="" class="img-fluid rounded shot-modal-img">
        </div>
    </div>
</div>
<script>
    document.getElementById('shotModal').addEventListener('show.bs.modal', function(event) {
        const trigger = event.relatedTarget;
        const img = this.querySelector('.shot-modal-img');
        img.src = trigger.dataset.src;
        img.alt = trigger.dataset.alt;
    });
</script>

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
                    <img src="../assets/img/tech/php.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">PHP</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/mysql.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">MySQL</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/mongodb.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">MongoDB</p>
                </div>
            </div>
            <div class="col-md-3 col-sm-6 text-center">
                <div class="tech-card">
                    <img src="../assets/img/tech/docker.svg" alt="" width="64" height="64">
                    <p class="mt-3 mb-0">Docker</p>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
require_once __DIR__ . '/../templates/footer.php';
?>