<?php
require 'includes/db.php';

// Leeres Produkt als Startwert (für "Neues Produkt")
$produkt = ['produkt_id' => 0, 'name' => '', 'bild' => '', 'warenwert' => '', 'thema_id' => 0, 'seltenheit_id' => 0];
$fehler = '';

// Bearbeiten: vorhandenes Produkt laden
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare('SELECT * FROM produkt WHERE produkt_id = ?');
    $stmt->execute([(int) $_GET['id']]);
    $produkt = $stmt->fetch();
    if (!$produkt) {
        die('Produkt nicht gefunden.');
    }
}

// Formular wurde abgeschickt
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $produkt['produkt_id']    = (int) $_POST['produkt_id'];
    $produkt['name']          = trim($_POST['name']);
    $produkt['bild']          = trim($_POST['bild']);
    $produkt['warenwert']     = $_POST['warenwert'];
    $produkt['thema_id']      = (int) $_POST['thema_id'];
    $produkt['seltenheit_id'] = (int) $_POST['seltenheit_id'];

    if ($produkt['name'] === '' || $produkt['bild'] === '') {
        $fehler = 'Bitte Name und Bild ausfüllen.';
    } elseif (!is_numeric($produkt['warenwert']) || $produkt['warenwert'] <= 0) {
        $fehler = 'Der Warenwert muss grösser als 0 sein.';
    } elseif ($produkt['thema_id'] === 0 || $produkt['seltenheit_id'] === 0) {
        $fehler = 'Bitte Thema und Seltenheit wählen.';
    } else {
        $werte = [$produkt['name'], $produkt['bild'], $produkt['warenwert'], $produkt['thema_id'], $produkt['seltenheit_id']];

        if ($produkt['produkt_id'] > 0) {
            // UPDATE: bestehendes Produkt ändern
            $werte[] = $produkt['produkt_id'];
            $stmt = $pdo->prepare('UPDATE produkt SET name = ?, bild = ?, warenwert = ?, thema_id = ?, seltenheit_id = ? WHERE produkt_id = ?');
            $stmt->execute($werte);
            $meldung = 'Produkt gespeichert.';
        } else {
            // INSERT: neues Produkt anlegen
            $stmt = $pdo->prepare('INSERT INTO produkt (name, bild, warenwert, thema_id, seltenheit_id) VALUES (?, ?, ?, ?, ?)');
            $stmt->execute($werte);
            $meldung = 'Produkt hinzugefügt.';
        }
        header('Location: produkte.php?meldung=' . urlencode($meldung));
        exit;
    }
}

// Auswahl für die Dropdowns
$themen = $pdo->query('SELECT * FROM thema ORDER BY name')->fetchAll();
$seltenheiten = $pdo->query('SELECT * FROM seltenheit ORDER BY drop_chance DESC')->fetchAll();

include 'includes/header.php';
?>

<h1><?= $produkt['produkt_id'] > 0 ? 'Produkt bearbeiten' : 'Neues Produkt' ?></h1>

<?php if ($fehler !== ''): ?>
  <p class="fehler"><?= h($fehler) ?></p>
<?php endif; ?>

<form method="post">
  <input type="hidden" name="produkt_id" value="<?= $produkt['produkt_id'] ?>">

  <label for="name">Name</label>
  <input type="text" id="name" name="name" value="<?= h($produkt['name']) ?>" required>

  <label for="bild">Bild (Dateiname, z.B. gaming_ps5.jpg)</label>
  <input type="text" id="bild" name="bild" value="<?= h($produkt['bild']) ?>" required>

  <label for="warenwert">Warenwert in CHF</label>
  <input type="number" id="warenwert" name="warenwert" step="0.05" min="0.05" value="<?= h($produkt['warenwert']) ?>" required>

  <label for="thema_id">Thema</label>
  <select id="thema_id" name="thema_id" required>
    <option value="">Bitte wählen</option>
    <?php foreach ($themen as $t): ?>
      <option value="<?= $t['thema_id'] ?>" <?= $t['thema_id'] == $produkt['thema_id'] ? 'selected' : '' ?>><?= h($t['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <label for="seltenheit_id">Seltenheit</label>
  <select id="seltenheit_id" name="seltenheit_id" required>
    <option value="">Bitte wählen</option>
    <?php foreach ($seltenheiten as $s): ?>
      <option value="<?= $s['seltenheit_id'] ?>" <?= $s['seltenheit_id'] == $produkt['seltenheit_id'] ? 'selected' : '' ?>><?= h($s['name']) ?></option>
    <?php endforeach; ?>
  </select>

  <div class="knoepfe">
    <button type="submit" class="btn">Speichern</button>
    <a class="btn btn-grau" href="produkte.php">Abbrechen</a>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
