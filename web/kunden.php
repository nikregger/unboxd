<?php
require 'includes/db.php';

// Kunden mit Alter und Anzahl Bestellungen
$kunden = $pdo->query("
    SELECT k.kunde_id, k.vorname, k.nachname, k.email, k.adresse,
           TIMESTAMPDIFF(YEAR, k.geburtsdatum, CURDATE()) AS alter_jahre,
           COUNT(b.bestellung_id) AS anzahl
    FROM kunde k
    LEFT JOIN bestellung b ON k.kunde_id = b.kunde_id
    GROUP BY k.kunde_id, k.vorname, k.nachname, k.email, k.adresse, k.geburtsdatum
    ORDER BY k.nachname
")->fetchAll();

include 'includes/header.php';
?>

<h1>Kunden</h1>

<?php if (isset($_GET['meldung'])): ?>
  <p class="meldung"><?= h($_GET['meldung']) ?></p>
<?php endif; ?>

<div class="werkzeuge">
  <input type="search" id="suche" placeholder="Kunde suchen ..." data-tabelle="kunden-tabelle">
  <a class="btn" href="kunde_form.php">+ Neuer Kunde</a>
</div>

<table id="kunden-tabelle">
  <tr><th>Name</th><th>E-Mail</th><th>Alter</th><th>Adresse</th><th>Bestellungen</th><th></th></tr>
  <?php foreach ($kunden as $k): ?>
    <tr>
      <td><?= h($k['vorname'] . ' ' . $k['nachname']) ?></td>
      <td><?= h($k['email']) ?></td>
      <td><?= $k['alter_jahre'] ?><?= $k['alter_jahre'] < 18 ? ' (unter 18)' : '' ?></td>
      <td><?= h($k['adresse']) ?></td>
      <td><?= $k['anzahl'] ?></td>
      <td><a class="btn btn-grau" href="kunde_form.php?id=<?= $k['kunde_id'] ?>">Bearbeiten</a></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
