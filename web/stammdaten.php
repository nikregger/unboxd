<?php
require 'includes/db.php';

// Themen mit Anzahl Produkten (LEFT JOIN, damit auch leere Themen erscheinen)
$themen = $pdo->query("
    SELECT t.thema_id, t.name, t.mindestalter, COUNT(p.produkt_id) AS produkte
    FROM thema t
    LEFT JOIN produkt p ON t.thema_id = p.thema_id
    GROUP BY t.thema_id, t.name, t.mindestalter
    ORDER BY t.thema_id
")->fetchAll();

$stufen = $pdo->query('SELECT * FROM budgetstufe ORDER BY preis')->fetchAll();

// Seltenheiten mit Anzahl Produkten
$seltenheiten = $pdo->query("
    SELECT s.seltenheit_id, s.name, s.drop_chance, COUNT(p.produkt_id) AS produkte
    FROM seltenheit s
    LEFT JOIN produkt p ON s.seltenheit_id = p.seltenheit_id
    GROUP BY s.seltenheit_id, s.name, s.drop_chance
    ORDER BY s.drop_chance DESC
")->fetchAll();

include 'includes/header.php';
?>

<h1>Stammdaten</h1>

<h2>Themen <span class="leer">(thema)</span></h2>
<table>
  <tr><th>ID</th><th>Name</th><th>Mindestalter</th><th>Produkte</th></tr>
  <?php foreach ($themen as $t): ?>
    <tr>
      <td><?= $t['thema_id'] ?></td>
      <td><a href="produkte.php?thema=<?= $t['thema_id'] ?>"><?= h($t['name']) ?></a></td>
      <td><?= $t['mindestalter'] > 0 ? 'ab ' . $t['mindestalter'] : 'keins' ?></td>
      <td><?= $t['produkte'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<h2>Budgetstufen <span class="leer">(budgetstufe)</span></h2>
<table>
  <tr><th>ID</th><th>Name</th><th>Preis</th><th>Warenwert garantiert ab</th></tr>
  <?php foreach ($stufen as $s): ?>
    <tr>
      <td><?= $s['stufe_id'] ?></td>
      <td><?= h($s['name']) ?></td>
      <td class="preis"><?= chf($s['preis']) ?></td>
      <td><?= chf($s['min_warenwert']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<h2>Seltenheiten <span class="leer">(seltenheit)</span></h2>
<table>
  <tr><th>ID</th><th>Name</th><th>Drop-Chance</th><th>Produkte</th></tr>
  <?php foreach ($seltenheiten as $s): ?>
    <tr>
      <td><?= $s['seltenheit_id'] ?></td>
      <td><?= badge($s['name']) ?></td>
      <td><?= rtrim(rtrim($s['drop_chance'], '0'), '.') ?> %</td>
      <td><?= $s['produkte'] ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
