<?php

$users = [
  ['name' => 'Davide', 'surname' => 'Cariola', 'gender' => 'NB'],
  ['name' => 'Maria',  'surname' => 'Rossi',   'gender' => 'F'],
  ['name' => 'Luca',   'surname' => 'Bianchi', 'gender' => 'M']
];

foreach ($users as $user) {

    switch ($user['gender']) {
        case 'M':
            $prefix = "Sig.";
            break;

        case 'F':
            $prefix = "Sig.ra";
            break;

        default:
            $prefix = "";
            break;
    }

    $greeting = trim("Buongiorno $prefix {$user['name']} {$user['surname']}");

    echo $greeting . "\n";
}
