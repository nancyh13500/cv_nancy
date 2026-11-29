<?php
/**
 * Génère une version statique du site (dossier dist/) pour Netlify.
 *
 * Netlify n'exécute pas PHP : on rend donc chaque page PHP en HTML au moment
 * du build, on remplace les liens .php par .html et on copie les fichiers
 * statiques. Le site PHP d'origine (Docker / WAMP) n'est pas modifié.
 *
 * Utilisation : php build.php
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$root = __DIR__;
$dist = $root . '/dist';

// Pages à générer : source PHP => fichier HTML de sortie
$pages = ['index.php' => 'index.html'];
foreach (glob($root . '/pages/*.php') as $file) {
    $name = basename($file, '.php');
    $pages['pages/' . $name . '.php'] = 'pages/' . $name . '.html';
}

// Dossiers / fichiers statiques à copier tels quels
$staticPaths = ['assets', 'cv', 'images'];

function removeDir(string $dir): void
{
    if (!is_dir($dir)) {
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($items as $item) {
        $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
    }
    rmdir($dir);
}

function copyPath(string $src, string $dest): void
{
    if (is_file($src)) {
        @mkdir(dirname($dest), 0777, true);
        copy($src, $dest);
        return;
    }
    $items = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($src, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::SELF_FIRST
    );
    @mkdir($dest, 0777, true);
    $srcLength = strlen($src);
    foreach ($items as $item) {
        $target = $dest . substr($item->getPathname(), $srcLength);
        if ($item->isDir()) {
            @mkdir($target, 0777, true);
        } elseif (strtolower($item->getExtension()) !== 'php') {
            // Jamais de code source PHP dans le site publié
            copy($item->getPathname(), $target);
        }
    }
}

/**
 * Rend une page PHP dans un processus séparé (les templates utilisent
 * require_once, ils ne seraient inclus qu'une fois dans un même processus).
 */
function renderPage(string $root, string $source): string
{
    // Petit script d'amorçage temporaire (évite les problèmes d'échappement
    // des guillemets en ligne de commande, notamment sous Windows)
    $bootstrap = tempnam(sys_get_temp_dir(), 'build') . '.php';
    file_put_contents($bootstrap, sprintf(
        '<?php $_SERVER["PHP_SELF"] = %s; chdir(%s); include %s;',
        var_export('/' . $source, true),
        var_export(dirname($root . '/' . $source), true),
        var_export($root . '/' . $source, true)
    ));
    $cmd = escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($bootstrap);
    exec($cmd, $output, $code);
    unlink($bootstrap);
    if ($code !== 0) {
        fwrite(STDERR, "Erreur lors du rendu de $source\n" . implode("\n", $output) . "\n");
        exit(1);
    }
    return implode("\n", $output);
}

// Remplace les liens locaux "xxx.php" par "xxx.html" (href / action)
function rewriteLinks(string $html): string
{
    return preg_replace_callback(
        '/\b(href|action)="(?!https?:|\/\/|mailto:|tel:)([^"#?]*?)\.php([#?][^"]*)?"/i',
        fn ($m) => $m[1] . '="' . $m[2] . '.html' . ($m[3] ?? '') . '"',
        $html
    );
}

removeDir($dist);
mkdir($dist, 0777, true);

foreach ($pages as $source => $target) {
    $html = rewriteLinks(renderPage($root, $source));
    @mkdir(dirname($dist . '/' . $target), 0777, true);
    file_put_contents($dist . '/' . $target, $html);
    echo "✔ $source -> dist/$target\n";
}

foreach ($staticPaths as $path) {
    if (file_exists($root . '/' . $path)) {
        copyPath($root . '/' . $path, $dist . '/' . $path);
        echo "✔ $path/ copié\n";
    }
}

echo "Build terminé : dist/\n";
