<?php
require_once __DIR__ . '/../../config/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('../index.php#ajouter-client');
}

$errors = [];

$nom = trim($_POST['nom'] ?? '');
$prenom = trim($_POST['prenom'] ?? '');
$telephone = trim($_POST['telephone'] ?? '');
$email = trim($_POST['email'] ?? '');
$ville = trim($_POST['ville'] ?? '');
$obtention_permis_date = trim($_POST['obtention_permis_date'] ?? '');
$date = date('Y-m-d');

try {
    if (mb_strlen($nom, "UTF-8") < 2 || mb_strlen($nom, "UTF-8") > 40) {
        $errors[] = 'Le nom doit contenir entre 2 et 40 caractères.';
    }

    if (trim($prenom) === "") {
        $errors[] = 'Le prénom est obligatoire.';
    }

    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = 'Le téléphone doit respecter le format 06XXXXXXXX.';
    }

    if ($email !== "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L’adresse e-mail est invalide.';
    }

if ($obtention_permis_date !== '') {
    $parts = explode('-', $obtention_permis_date);

    if (count($parts) !== 3 || !checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0])) {
        $errors[] = 'Date invalide.';
    } elseif ($obtention_permis_date > $date) {
        $errors[] = 'La date ne peut pas être dans le futur.';
    }
}

    if (empty($errors)) {
        $pdo = db();
        $checkPhone = $pdo->prepare('SELECT COUNT(*) FROM client WHERE telephone = :telephone');
        $checkPhone->execute([':telephone' => $telephone]);

        if ($checkPhone->fetchColumn() > 0) {
            $errors[] = 'Ce numéro de téléphone est déjà enregistré.';
        }
    }

    if (empty($errors)) {
        $insert = $pdo->prepare(
            'INSERT INTO client (nom, prenom, telephone, email, ville, obtention_permis_date)
             VALUES (:nom, :prenom, :telephone, :email, :ville, :obtention_permis_date)'
        );

        $insert->execute([
            ':nom' => $nom,
            ':prenom' => $prenom,
            ':telephone' => $telephone,
            ':email' => $email !== '' ? $email : null,
            ':ville' => $ville !== '' ? $ville : null,
            ':obtention_permis_date' => $obtention_permis_date !== '' ? $obtention_permis_date : null
        ]);

        redirect('../index.php#clients');
    }
} catch (PDOException $e) {
    $errors[] = 'Impossible d’ajouter le client. Veuillez réessayer.';
}

$_SESSION['client_errors'] = $errors;
$_SESSION['client_old'] = compact('nom', 'prenom', 'telephone', 'email', 'ville', 'obtention_permis_date');
redirect('../index.php#ajouter-client');
