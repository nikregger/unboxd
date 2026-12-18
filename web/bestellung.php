<?php
require 'includes/db.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Kopfdaten der Bestellung
$stmt = $pdo->prepare("
    SELECT b.*, k.vorname, k.nachname, t.name AS thema, s.name AS stufe, s.min_warenwert
    FROM bestellung b
    JOIN kunde k       ON b.kunde_id = k.kunde_id
    JOIN thema t       ON b.thema_id = t.thema_id
    JOIN budgetstufe s ON b.stufe_id = s.stufe_id
    WHERE b.bestellung_id = ?
");
$stmt->execute([$id]);
$bestellung = $stmt->fetch();

if (!$bestellung) {
    die('Bestellung nicht gefunden.');
}

// Was war in der Box? (über die Zwischentabelle box_inhalt)
$stmt = $pdo->prepare("
    SELECT p.name, p.bild, p.warenwert, s.name AS seltenheit
    FROM box_inhalt bi
    JOIN produkt p    ON bi.produkt_id = p.produkt_id
    JOIN seltenheit s ON p.seltenheit_id = s.seltenheit_id
    WHERE bi.bestellung_id = ?
    ORDER BY p.warenwert DESC
");
$stmt->execute([$id]);
$inhalt = $stmt->fetchAll();

$summe = 0;
foreach ($inhalt as $p) {
    $summe += $p['warenwert'];
}

include 'includes/header.php';
?>

<?php
// Gibt es ein Legendary in der Box?
$jackpot = false;
foreach ($inhalt as $p) {
    if ($p['seltenheit'] === 'Legendary') {
        $jackpot = true;
    }
}
$neu = isset($_GET['neu']);
?>

<?php if ($neu && $jackpot): ?>
  <p class="meldung jackpot">JACKPOT! Ein Legendary ist in deiner Box.</p>
<?php elseif ($neu): ?>
  <p class="meldung">Box geöffnet! Das ist drin:</p>
<?php endif; ?>

<h1>Bestellung Nr. <?= $bestellung['bestellung_id'] ?></h1>
<p>
  <?= h($bestellung['vorname'] . ' ' . $bestellung['nachname']) ?> ·
  <?= h($bestellung['thema']) ?>, <?= h($bestellung['stufe']) ?> ·
  bezahlt <?= chf($bestellung['preis']) ?> ·
  Status: <?= h($bestellung['status']) ?>
</p>

<h2>Inhalt der Box</h2>

<div class="produkte<?= $neu ? ' reveal' : '' ?>">
  <?php foreach ($inhalt as $i => $p): ?>
    <div class="karte drop-<?= strtolower($p['seltenheit']) ?>" style="--nr: <?= $i ?>">
      <?= produktbild($p['bild'], $p['name']) ?>
      <h3><?= h($p['name']) ?></h3>
      <p><?= badge($p['seltenheit']) ?></p>
      <p class="preis"><?= chf($p['warenwert']) ?></p>
    </div>
  <?php endforeach; ?>
</div>

<p class="summe">
  Warenwert total: <span class="preis"><?= chf($summe) ?></span>
  (garantiert: <?= chf($bestellung['min_warenwert']) ?>)
</p>

<a class="btn btn-grau" href="bestellungen.php">Zurück</a>

<?php include 'includes/footer.php'; ?>
