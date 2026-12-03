<?php
$racine = dirname(__DIR__);
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($racine, FilesystemIterator::SKIP_DOTS));
$erreurs = 0;
foreach ($it as $f) {
    if ($f->getExtension() !== 'php') { continue; }
    exec('php -l ' . escapeshellarg($f->getPathname()) . ' 2>&1', $sortie, $code);
    if ($code !== 0) { echo "[ECHEC] " . $f->getPathname() . PHP_EOL; $erreurs++; }
    else { echo "[ OK ] " . substr($f->getPathname(), strlen($racine) + 1) . PHP_EOL; }
}
exit($erreurs === 0 ? 0 : 1);
