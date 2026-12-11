<?php
require 'includes/db.php';

$kunde = ['kunde_id' => 0, 'vorname' => '', 'nachname' => '', 'email' => '', 'geburtsdatum' => '', 'adresse' => ''];
$fehler = '';

// Bearbeiten: vorhandenen Kunden laden
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM kunde WHERE kunde_id = ?');
    $stmt->execute([(int) $_GET['id']]);
    $kunde = $stmt->fetch();
    if (!$kunde) {
        die('Kunde nicht gefunden.');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunde['kunde_id']     = (int) $_POST['kunde_id'];
    $kunde['vorname']      = trim($_POST['vorname']);
    $kunde['nachname']     = trim($_POST['nachname']);
    $kunde['email']        = trim($_POST['email']);
    $kunde['geburtsdatum'] = $_POST['geburtsdatum'];
    $kunde['adresse']      = trim($_POST['adresse']);

    if ($kunde['vorname'] === '' || $kunde['nachname'] === '' || $kunde['adresse'] === '' || $kunde['geburtsdatum'] === '') {
        $fehler = 'Bitte alle Felder ausfüllen.';
    } elseif (!filter_var($kunde['email'], FILTER_VALIDATE_EMAIL)) {
        $fehler = 'Bitte eine gültige E-Mail eingeben.';
    } else {
        $werte = [$kunde['vorname'], $kunde['nachname'], $kunde['email'], $kunde['geburtsdatum'], $kunde['adresse']];
        try {
            if ($kunde['kunde_id'] > 0) {
                // UPDATE
                $werte[] = $kunde['kunde_id'];
                $stmt = $pdo->prepare('UPDATE kunde SET vorname = ?, nachname = ?, email = ?, geburtsdatum = ?, adresse = ? WHERE kunde_id = ?');
                $stmt->execute($werte);
                $meldung = 'Kunde gespeichert.';
            } else {
                // INSERT
                $stmt = $pdo->prepare('INSERT INTO kunde (vorname, nachname, email, geburtsdatum, adresse) VALUES (?, ?, ?, ?, ?)');
                $stmt->execute($werte);
                $meldung = 'Kunde angelegt.';
            }
            header('Location: kunden.php?meldung=' . urlencode($meldung));
            exit;
        } catch (PDOException $e) {
            // UNIQUE auf email: dieselbe Adresse darf nur einmal vorkommen
            $fehler = 'Diese E-Mail ist schon registriert.';
        }
    }
}

include 'includes/header.php';
?>

<h1><?= $kunde['kunde_id'] > 0 ? 'Kunde bearbeiten' : 'Neuer Kunde' ?></h1>

<?php if ($fehler !== ''): ?>
  <p class="fehler"><?= h($fehler) ?></p>
<?php endif; ?>

<form method="post">
  <input type="hidden" name="kunde_id" value="<?= $kunde['kunde_id'] ?>">

  <label for="vorname">Vorname</label>
  <input type="text" id="vorname" name="vorname" value="<?= h($kunde['vorname']) ?>" required>

  <label for="nachname">Nachname</label>
  <input type="text" id="nachname" name="nachname" value="<?= h($kunde['nachname']) ?>" required>

  <label for="email">E-Mail</label>
  <input type="email" id="email" name="email" value="<?= h($kunde['email']) ?>" required>

  <label for="geburtsdatum">Geburtsdatum</label>
  <input type="date" id="geburtsdatum" name="geburtsdatum" value="<?= h($kunde['geburtsdatum']) ?>" required>

  <label for="adresse">Adresse</label>
  <input type="text" id="adresse" name="adresse" value="<?= h($kunde['adresse']) ?>" required>

  <div class="knoepfe">
    <button type="submit" class="btn">Speichern</button>
    <a class="btn btn-grau" href="kunden.php">Abbrechen</a>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
