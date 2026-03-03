<?php


spl_autoload_register(function ($class) {
    $prefix = 'App\\';
    $baseDir = __DIR__ . '/../src/';

    $len = strlen($prefix);
    if (strncmp($class, $prefix, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relativeClass) . '.php';

    if (is_file($file)) {
        require $file;
    }
});


$bootstrap = __DIR__ . '/../bootstrap.php';
if (is_file($bootstrap)) {
    require $bootstrap;
}

use App\Container\AppFactory;

function printResponse($label, $res)
{
    echo "[RESPONSE] " . $label . " => success=" . ($res->isSuccess() ? 'true' : 'false');

    if ($res->isSuccess()) {
        echo " data=" . json_encode($res->getData()) . PHP_EOL;
    } else {
        echo " error=" . $res->getError() . PHP_EOL;
    }
}

$ctrl = AppFactory::createController();

// 1) OK: transaction filière + étudiant
$r1 = $ctrl->handle(array(
    'action' => 'create_filiere_then_student',
    'code' => 'bio',
    'libelle' => 'Biologie',
    'cne' => 'CNE7777',
    'nom' => 'Test',
    'prenom' => 'Tx',
    'email' => 'test.tx@example.com'
));
printResponse('Create Filiere + Etudiant', $r1);

// 2) Erreur: email interdit
$r2 = $ctrl->handle(array(
    'action' => 'create_etudiant',
    'cne' => 'CNE1234',
    'nom' => 'Doe',
    'prenom' => 'Jane',
    'email' => 'jane@mailinator.com',
    'filiere_id' => 1
));
printResponse('Email interdit', $r2);

// 3) Erreur: CNE invalide
$r3 = $ctrl->handle(array(
    'action' => 'create_etudiant',
    'cne' => 'ABC9999',
    'nom' => 'Bad',
    'prenom' => 'Cne',
    'email' => 'ok@example.com',
    'filiere_id' => 1
));
printResponse('CNE invalide', $r3);

// 4) Erreur: suppression filière interdite si étudiants
$r4 = $ctrl->handle(array(
    'action' => 'delete_filiere',
    'id' => 1
));
printResponse('Suppression filière interdite', $r4);
