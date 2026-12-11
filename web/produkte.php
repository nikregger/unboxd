<?php
require 'includes/db.php';

// Themen für den Filter
$themen = $pdo->query('SELECT * FROM thema ORDER BY name')->fetchAll();

// Gewähltes Thema aus der URL, z.B. produkte.php?thema=2
$thema_id = isset($_GET['thema']) ? (int) $_GET['thema'] : 0;

$sql = "
    SELECT p.produkt_id, p.name, p.bild, p.warenwert,
           t.name AS thema, s.name AS seltenheit
    FROM produkt p
    JOIN thema t      ON p.thema_id = t.thema_id
    JOIN seltenheit s ON p.seltenheit_id = s.seltenheit_id
";
if ($thema_id > 0) {
    $sql .= ' WHERE p.thema_id = ?';
}
$sql .= ' ORDER BY t.name, p.warenwert DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($thema_id > 0 ? [$thema_id] : []);
$produkte = $stmt->fetchAll();

include 'includes/header.php';
?>

<h1>Produkte</h1>

<?php if (isset($_GET['meldung'])): ?>
  <p class="meldung"><?= h($_GET['meldung']) ?></p>
<?php endif; ?>
<?php if (isset($_GET['fehler'])): ?>
  <p class="fehler"><?= h($_GET['fehler']) ?></p>
<?php endif; ?>

<div class="werkzeuge">
  <form method="get" class="filter">
    <select name="thema" onchange="this.form.submit()">
      <option value="0">Alle Themen</option>
      <?php foreach ($themen as $t): ?>
        <option value="<?= $t['thema_id'] ?>" <?= $t['thema_id'] == $thema_id ? 'selected' : '' ?>>
          <?= h($t['name']) ?>
        </option>
      <?php endforeach; ?>
    </select>
  </form>
  <input type="search" id="suche" placeholder="Produkt suchen ..." data-tabelle="produkt-tabelle">
  <a class="btn" href="produkt_form.php">+ Neues Produkt</a>
</div>

<p class="anzahl"><?= count($produkte) ?> Produkte</p>

<table id="produkt-tabelle">
  <tr>
    <th>Bild</th><th>Name</th><th>Thema</th><th>Seltenheit</th><th>Warenwert</th><th></th>
  </tr>
  <?php foreach ($produkte as $p): ?>
    <tr>
      <td><?= produktbild($p['bild'], $p['name']) ?></td>
      <td><?= h($p['name']) ?></td>
      <td><?= h($p['thema']) ?></td>
      <td><?= badge($p['seltenheit']) ?></td>
      <td class="preis"><?= chf($p['warenwert']) ?></td>
      <td>
        <div class="aktionen">
        <a class="btn btn-grau" href="produkt_form.php?id=<?= $p['produkt_id'] ?>">Bearbeiten</a>
        <form method="post" action="produkt_loeschen.php" class="js-loeschen">
          <input type="hidden" name="id" value="<?= $p['produkt_id'] ?>">
          <button type="submit" class="btn btn-grau">Löschen</button>
        </form>
        </div>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
