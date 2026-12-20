<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Domain\AutomateAbus;

// Test de l'automate. À lancer dans le terminal VS Code, à la racine du projet :
//   C:\xampp\php\php.exe tests\automate.php

// mot => état d'arrivée attendu (les 4 premiers sont les exemples du rapport)
$cas = [
    'rhrhrh' => 0,  // Normal : réservations honorées
    'rarhra' => 1,  // Normal : le h remet le compteur à zéro
    'rarara' => 3,  // Suspect : trois annulations d'affilée
    'rrraaa' => 3,  // Suspect : trois réservations bloquées puis annulées
    'aah'    => 0,  // Le h ramène à q0
    'aaah'   => 3,  // q3 est un état puits : on n'en sort pas
    ''       => 0,  // Aucun événement : on reste en q0
];

$echecs = 0;
foreach ($cas as $mot => $attendu) {
    $obtenu = AutomateAbus::lire((string) $mot);
    $ok = $obtenu === $attendu;
    $echecs += $ok ? 0 : 1;
    printf("%s  %-8s -> q%d (attendu q%d)\n", $ok ? 'OK    ' : 'ECHEC ', $mot === '' ? '(vide)' : $mot, $obtenu, $attendu);
}
echo $echecs === 0 ? "\nTout est bon.\n" : "\n$echecs échec(s).\n";
exit($echecs === 0 ? 0 : 1);