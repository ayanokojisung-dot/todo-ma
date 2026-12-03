<?php
require __DIR__ . '/../src/Taches.php';

$echecs = 0;
function verifier(string $nom, bool $condition): void {
    global $echecs;
    echo ($condition ? "[ OK ] " : "[ECHEC] ") . $nom . PHP_EOL;
    if (!$condition) { $echecs++; }
}

$dossier = sys_get_temp_dir() . '/todo_test_' . uniqid();
mkdir($dossier);
$t = new Taches($dossier);

verifier('liste vide au départ', $t->toutes() === []);
$a = $t->ajouter('Réviser Git');
verifier('premier id = 1', $a['id'] === 1);
$b = $t->ajouter('Écrire le Dockerfile');
verifier('second id = 2', $b['id'] === 2);
verifier('deux tâches', count($t->toutes()) === 2);
verifier('suppression réussie', $t->supprimer(1) === true);
verifier('une tâche restante', count($t->toutes()) === 1);
verifier('suppression inconnue = false', $t->supprimer(99) === false);

try { $t->ajouter('   '); verifier('titre vide refusé', false); }
catch (InvalidArgumentException $e) { verifier('titre vide refusé', true); }

array_map('unlink', glob($dossier . '/*'));
rmdir($dossier);
exit($echecs === 0 ? 0 : 1);
