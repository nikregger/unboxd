<?php
require 'includes/db.php';

$fehler = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $kunde_id = (int) $_POST['kunde_id'];
    $thema_id = (int) $_POST['thema_id'];
    $stufe_id = (int) $_POST['stufe_id'];

    // Alter des Kunden direkt in SQL berechnen
    $stmt = $pdo->prepare('SELECT TIMESTAMPDIFF(YEAR, geburtsdatum, CURDATE()) AS alter_jahre FROM kunde WHERE kunde_id = ?');
    $stmt->execute([$kunde_id]);
    $kunde = $stmt->fetch();

    $stmt = $pdo->prepare('SELECT * FROM thema WHERE thema_id = ?');
    $stmt->execute([$thema_id]);
    $thema = $stmt->fetch();

    $stmt = $pdo->prepare('SELECT * FROM budgetstufe WHERE stufe_id = ?');
    $stmt->execute([$stufe_id]);
    $stufe = $stmt->fetch();

    if (!$kunde || !$thema || !$stufe) {
        $fehler = 'Bitte Kunde, Thema und Box wählen.';
    } elseif ($kunde['alter_jahre'] < $thema['mindestalter']) {
        // Geschäftsregel: Alkohol-Box erst ab 18
        $fehler = 'Diese Box gibt es erst ab ' . $thema['mindestalter'] . ' Jahren.';
    } else {
        // Produkte des Themas zufällig mischen, gewichtet nach Drop-Chance:
        // seltene Produkte landen seltener vorne. Dann so lange nehmen, bis die Garantie erreicht ist.
        $stmt = $pdo->prepare('
            SELECT p.produkt_id, p.warenwert
            FROM produkt p
            JOIN seltenheit s ON p.seltenheit_id = s.seltenheit_id
            WHERE p.thema_id = ?
            ORDER BY -LOG(1 - RAND()) / s.drop_chance
        ');
        $stmt->execute([$thema_id]);

        $inhalt = [];
        $summe = 0;
        foreach ($stmt->fetchAll() as $p) {
            $inhalt[] = $p['produkt_id'];
            $summe += $p['warenwert'];
            if ($summe >= $stufe['min_warenwert']) {
                break;
            }
        }

        if ($summe < $stufe['min_warenwert']) {
            $fehler = 'Im Thema ' . $thema['name'] . ' gibt es zu wenig Produkte für diese Box.';
        } else {
            // Bestellung und Box-Inhalt zusammen speichern (alles oder nichts)
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('INSERT INTO bestellung (preis, kunde_id, thema_id, stufe_id) VALUES (?, ?, ?, ?)');
            $stmt->execute([$stufe['preis'], $kunde_id, $thema_id, $stufe_id]);
            $bestellung_id = $pdo->lastInsertId();

            $stmt = $pdo->prepare('INSERT INTO box_inhalt (bestellung_id, produkt_id) VALUES (?, ?)');
            foreach ($inhalt as $produkt_id) {
                $stmt->execute([$bestellung_id, $produkt_id]);
            }

            $pdo->commit();
            header('Location: bestellung.php?id=' . $bestellung_id . '&neu=1');
            exit;
        }
    }
}

// Auswahl für die Dropdowns
$kunden = $pdo->query('SELECT kunde_id, vorname, nachname FROM kunde ORDER BY nachname')->fetchAll();
$themen = $pdo->query('SELECT * FROM thema ORDER BY name')->fetchAll();
$stufen = $pdo->query('SELECT * FROM budgetstufe ORDER BY preis')->fetchAll();

include 'includes/header.php';
?>

<h1>Box bestellen</h1>
<p>Wähle Thema und Budget. Was drin ist, siehst du erst nach dem Öffnen.</p>

<?php if ($fehler !== ''): ?>
  <p class="fehler"><?= h($fehler) ?></p>
<?php endif; ?>

<form method="post" class="bestellen">
  <label for="kunde_id">Kunde</label>
  <select id="kunde_id" name="kunde_id" required>
    <option value="">Bitte wählen</option>
    <?php foreach ($kunden as $k): ?>
      <option value="<?= $k['kunde_id'] ?>"><?= h($k['vorname'] . ' ' . $k['nachname']) ?></option>
    <?php endforeach; ?>
  </select>

  <fieldset>
    <legend>Thema</legend>
    <div class="auswahl">
      <?php foreach ($themen as $t): ?>
        <label class="wahl">
          <input type="radio" name="thema_id" value="<?= $t['thema_id'] ?>" required>
          <span>
            <b><?= h($t['name']) ?></b>
            <?php if ($t['mindestalter'] > 0): ?><small>ab <?= $t['mindestalter'] ?></small><?php endif; ?>
          </span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <fieldset>
    <legend>Box</legend>
    <div class="auswahl">
      <?php foreach ($stufen as $s): ?>
        <label class="wahl">
          <input type="radio" name="stufe_id" value="<?= $s['stufe_id'] ?>" required>
          <span>
            <b><?= h($s['name']) ?></b>
            <span class="preis"><?= chf($s['preis']) ?></span>
            <small>mind. <?= chf($s['min_warenwert']) ?> Warenwert</small>
          </span>
        </label>
      <?php endforeach; ?>
    </div>
  </fieldset>

  <div class="knoepfe">
    <button type="submit" class="btn">Box öffnen</button>
  </div>
</form>

<?php include 'includes/footer.php'; ?>
