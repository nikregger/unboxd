<?php
require 'includes/db.php';

// Anzahl Einträge pro Tabelle
$tabellen = [
    'produkt'     => ['Produkte', 'produkte.php'],
    'kunde'       => ['Kunden', 'kunden.php'],
    'bestellung'  => ['Bestellungen', 'bestellungen.php'],
    'box_inhalt'  => ['Box-Inhalte', 'bestellungen.php'],
    'thema'       => ['Themen', 'stammdaten.php'],
    'budgetstufe' => ['Budgetstufen', 'stammdaten.php'],
    'seltenheit'  => ['Seltenheiten', 'stammdaten.php'],
];
$anzahl = [];
foreach ($tabellen as $tabelle => $info) {
    $anzahl[$tabelle] = $pdo->query("SELECT COUNT(*) FROM $tabelle")->fetchColumn();
}

// Live-Feed: die letzten Rare- und Legendary-Drops
$feed = $pdo->query("
    SELECT k.vorname, p.name AS produkt, s.name AS seltenheit
    FROM box_inhalt bi
    JOIN bestellung b ON bi.bestellung_id = b.bestellung_id
    JOIN kunde k      ON b.kunde_id = k.kunde_id
    JOIN produkt p    ON bi.produkt_id = p.produkt_id
    JOIN seltenheit s ON p.seltenheit_id = s.seltenheit_id
    WHERE s.name IN ('Rare', 'Legendary')
    ORDER BY b.datum DESC, bi.bestellung_id DESC
    LIMIT 5
")->fetchAll();

// Leaderboard: wer hat den höchsten Warenwert rausgeholt
$leaderboard = $pdo->query("
    SELECT k.vorname, k.nachname, SUM(p.warenwert) AS total
    FROM kunde k
    JOIN bestellung b  ON k.kunde_id = b.kunde_id
    JOIN box_inhalt bi ON b.bestellung_id = bi.bestellung_id
    JOIN produkt p     ON bi.produkt_id = p.produkt_id
    GROUP BY k.kunde_id, k.vorname, k.nachname
    ORDER BY total DESC
    LIMIT 5
")->fetchAll();

include 'includes/header.php';
?>

<section class="hero">
  <p class="leer">Übersicht</p>
  <h1>Gamble your <span class="neon">stuff.</span></h1>
  <p class="leer">Alle Tabellen der Datenbank auf einen Blick.</p>
  <a class="btn btn-gross" href="bestellen.php">Box öffnen</a>
</section>

<?php if (count($feed) > 0): ?>
  <div class="ticker">
    <div class="ticker-band">
      <?php for ($runde = 0; $runde < 2; $runde++): ?>
        <?php foreach ($feed as $f): ?>
          <span><?= h($f['vorname']) ?> hat <b><?= h($f['produkt']) ?></b> gezogen <?= badge($f['seltenheit']) ?></span>
        <?php endforeach; ?>
      <?php endfor; ?>
    </div>
  </div>
<?php endif; ?>

<div class="kacheln">
  <?php foreach ($tabellen as $tabelle => $info): ?>
    <a class="karte kachel" href="<?= $info[1] ?>">
      <span class="zahl"><?= $anzahl[$tabelle] ?></span>
      <span><?= $info[0] ?></span>
      <span class="leer"><?= $tabelle ?></span>
    </a>
  <?php endforeach; ?>
</div>

<div class="zwei-spalten">
  <section>
    <h2>Live-Feed</h2>
    <?php if (count($feed) === 0): ?>
      <p class="leer">Noch keine seltenen Drops.</p>
    <?php else: ?>
      <table>
        <tr><th>Wer</th><th>Produkt</th><th>Seltenheit</th></tr>
        <?php foreach ($feed as $f): ?>
          <tr>
            <td><?= h($f['vorname']) ?></td>
            <td><?= h($f['produkt']) ?></td>
            <td><?= badge($f['seltenheit']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>

  <section>
    <h2>Leaderboard</h2>
    <?php if (count($leaderboard) === 0): ?>
      <p class="leer">Noch keine Bestellungen.</p>
    <?php else: ?>
      <table>
        <tr><th>#</th><th>Kunde</th><th>Warenwert</th></tr>
        <?php foreach ($leaderboard as $i => $l): ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= h($l['vorname'] . ' ' . $l['nachname']) ?></td>
            <td class="preis"><?= chf($l['total']) ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
    <?php endif; ?>
  </section>
</div>

<?php include 'includes/footer.php'; ?>
