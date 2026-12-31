<?php
require_once __DIR__ . '/../../config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if ($id === null || $id === false || $id < 1) {
    redirect('../index.php#clients');
}

try {
    $pdo = db();
    $stmt = $pdo->prepare('SELECT * FROM client WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    http_response_code(500);
    exit('Impossible de charger le client. Veuillez réessayer.');
}

if ($row === false) {
    redirect('../index.php#clients');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom'] ?? '');
    $prenom = trim($_POST['prenom'] ?? '');
    $telephone = trim($_POST['telephone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $ville = trim($_POST['ville'] ?? '');
    $obtention_permis_date = trim($_POST['obtention_permis_date'] ?? '');
    $date = date('Y-m-d');

    if (mb_strlen($nom, 'UTF-8') < 2 || mb_strlen($nom, 'UTF-8') > 40) {
        $errors[] = 'Enter a valid name between 2 and 40 chars';
    }
    if ($prenom === '') {
        $errors[] = 'Le prénom est obligatoire.';
    }
    if (!preg_match('/^06[0-9]{8}$/', $telephone)) {
        $errors[] = 'Le téléphone doit respecter le format 06XXXXXXXX.';
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'L’adresse e-mail est invalide.';
    }
    if ($obtention_permis_date !== '') {
        $parts = explode('-', $obtention_permis_date);

        if (count($parts) !== 3 || !checkdate((int) $parts[1], (int) $parts[2], (int) $parts[0])) {
            $errors[] = 'Date invalide.';
        } elseif ($obtention_permis_date > $date) {
            $errors[] = 'La date ne peut pas être dans le futur.';
        }
    }
    if (empty($errors)) {
        try {
            $update = $pdo->prepare(
                'UPDATE client
                 SET nom = :nom, prenom = :prenom, telephone = :telephone,
                     email = :email, ville = :ville,
                     obtention_permis_date = :obtention_permis_date
                 WHERE id = :id'
            );

            $update->execute([
                ':id' => $id,
                ':nom' => $nom,
                ':prenom' => $prenom,
                ':telephone' => $telephone,
                ':email' => $email === '' ? null : $email,
                ':ville' => $ville === '' ? null : $ville,
                ':obtention_permis_date' => $obtention_permis_date === '' ? null : $obtention_permis_date,
            ]);

            redirect('../index.php#clients');
        } catch (PDOException $e) {
            $errors[] = 'Impossible de modifier le client. Veuillez réessayer.';
        }
    }
}
?>

<!doctype html>
<html lang="fr">
  <head>
    <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier le client · Kraya</title>
  <style>
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: clamp(1rem, 4vw, 3rem);
      background: #f4f6f2;
      color: #142638;
      font: 1rem system-ui, sans-serif;
    }
    main {
      max-width: 40rem;
      margin: 0 auto;
      padding: clamp(1rem, 4vw, 2rem);
      background: white;
      border: 1px solid #dce5df;
      border-radius: 14px;
    }
    h1 { margin: 0 0 1.5rem; }
    .fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1rem; }
    label { display: grid; gap: .4rem; font-weight: 600; }
    input {
      width: 100%;
      min-width: 0;
      padding: .65rem;
      border: 1px solid #bacac2;
      border-radius: 8px;
      font: inherit;
      font-weight: 400;
    }
    .actions { display: flex; align-items: center; gap: 1rem; margin-top: 1.5rem; }
    button {
      padding: .65rem 1rem;
      border: 0;
      border-radius: 8px;
      background: #106653;
      color: white;
      font: inherit;
      cursor: pointer;
    }
    button:hover { background: #0b5141; }
    a { color: #106653; }
    :focus-visible { outline: 3px solid #b66e22; outline-offset: 2px; }
    @media (max-width: 540px) {
      .fields { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <main>
    <h1>Modifier le client</h1>
    <?php if ($errors): ?>
      <ul role="alert">
        <?php foreach ($errors as $error): ?>
          <li><?= e($error) ?></li>
        <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <form action="" method="post">
      <div class="fields">
        <label>Nom <input name="nom" minlength="2" maxlength="40" required value='<?= e($row['nom'] ?? "") ?>'></label>
        <label>Prénom <input name="prenom" maxlength="50" required value='<?= e($row['prenom'] ?? "") ?>'></label>
        <label>Téléphone
          <input type="tel" name="telephone" pattern="06[0-9]{8}" placeholder="06XXXXXXXX" value='<?= e($row['telephone'] ?? "") ?>' required>
        </label>
        <label>E-mail <input type="email" name="email" maxlength="254" value='<?= e($row['email'] ?? "") ?>'></label>
        <label>Ville <input name="ville" maxlength="80" value='<?= e($row['ville'] ?? "") ?>'></label>
        <label>Date d’obtention du permis <input type="date" name="obtention_permis_date" value='<?= e($row['obtention_permis_date'] ?? "") ?>'></label>
      </div>
      <div class="actions">
        <a href="../index.php#clients"><button type="submit">Enregistrer</button></a>
        <a href="../index.php#clients">Annuler</a>
      </div>
    </form>
  </main>
</body>
</html>
