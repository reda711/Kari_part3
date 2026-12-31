<?php

declare(strict_types=1);
require_once __DIR__ . "/classes/Client.php";
require_once __DIR__ . "/config/db.php";
$pdo = db();
$clients = [];
$stmt = $pdo->prepare('select * from client');
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    $client = new Client($row['nom'], $row['prenom'],$row['telephone'],$row['id'],$row['ville'],$row['email'],$row['obtention_permis_date']);
    $clients[] = $client;
}
foreach ($clients as $client) {
   echo e($client->nomComplet());
   echo '<br>';
   echo e($client->getTelephone());
   echo '<br>';
   echo e($client->getEmail() ?? "non renseigné");
   echo '<br>';
   echo e($client->getVille() ?? "non renseigné");
   echo '<br>';
   echo e($client->getObtentionPermisDate() ?? "non renseigné");
   echo '<br>';
}