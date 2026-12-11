<?php
require 'includes/db.php';

// Alle Bestellungen mit Kunde, Thema, Stufe und Warenwert der Box
$bestellungen = $pdo->query("
    SELECT b.bestellung_id, b.datum, b.preis, b.status,
           k.vorname, k.nachname, t.name AS thema,
           s.name AS stufe, s.min_warenwert,
           COALESCE(SUM(p.warenwert), 0) AS warenwert
    FROM bestellung b
    JOIN kunde k            ON b.kunde_id = k.kunde_id
    JOIN thema t            ON b.thema_id = t.thema_id
    JOIN budgetstufe s      ON b.stufe_id = s.stufe_id
    LEFT JOIN box_inhalt bi ON b.bestellung_id = bi.bestellung_id
    LEFT JOIN produkt p     ON bi.produkt_id = p.produkt_id
    GROUP BY b.bestellung_id, b.datum, b.preis, b.status, k.vorname, k.nachname, t.name, s.name, s.min_warenwert
    ORDER BY b.datum DESC
")->fetchAll();

$status_liste = ['offen', 'bezahlt', 'versendet', 'zugestellt', 'storniert'];

include 'includes/header.php';
?>

<h1>Bestellungen</h1>

<?php if (isset($_GET['meldung'])): ?>
  <p class="meldung"><?= h($_GET['meldung']) ?></p>
<?php endif; ?>

<table>
  <tr>
    <th>Nr.</th><th>Datum</th><th>Kunde</th><th>Box</th><th>Preis</th><th>Warenwert</th><th>Status</th><th></th>
  </tr>
  <?php foreach ($bestellungen as $b): ?>
    <tr>
      <td><?= $b['bestellung_id'] ?></td>
      <td><?= date('d.m.Y', strtotime($b['datum'])) ?></td>
      <td><?= h($b['vorname'] . ' ' . $b['nachname']) ?></td>
      <td><?= h($b['thema']) ?>, <?= h($b['stufe']) ?></td>
      <td><?= chf($b['preis']) ?></td>
      <td class="<?= $b['warenwert'] >= $b['min_warenwert'] ? 'ok' : 'nicht-ok' ?>"><?= chf($b['warenwert']) ?></td>
      <td>
        <form method="post" action="bestellung_status.php">
          <input type="hidden" name="id" value="<?= $b['bestellung_id'] ?>">
          <select name="status" onchange="this.form.submit()">
            <?php foreach ($status_liste as $st): ?>
              <option value="<?= $st ?>" <?= $st === $b['status'] ? 'selected' : '' ?>><?= $st ?></option>
            <?php endforeach; ?>
          </select>
        </form>
      </td>
      <td><a class="btn btn-grau" href="bestellung.php?id=<?= $b['bestellung_id'] ?>">Inhalt</a></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include 'includes/footer.php'; ?>
