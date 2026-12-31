<?php

declare(strict_types=1);

require_once __DIR__ . "/classes/Client.php";

$rows = [
    [
        'id' => 1,
        'nom' => 'Amrani',
        'prenom' => 'Sara',
        'telephone' => '0612345678'
    ],
    [
        'id' => 2,
        'nom' => 'Bennani',
        'prenom' => 'Karim',
        'telephone' => '0698765432'
    ],
    [
        'id' => 3,
        'nom' => 'Alami',
        'prenom' => 'Youssef',
        'telephone' => '0654321987'
    ]
];
$clients = [];
foreach ($rows as $row) {
    $client = new Client($row['nom'], $row['prenom'], $row['telephone'], $row['id']);
    $clients[] = $client;
}
    foreach($clients as $client){
        echo $client->nomComplet();
        echo "<br>";
        echo $client->getTelephone();
        echo "<br>";
        echo $client->getId();
        echo "<br>";
    }