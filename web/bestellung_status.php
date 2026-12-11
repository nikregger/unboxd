<?php
require 'includes/db.php';

$status_liste = ['offen', 'bezahlt', 'versendet', 'zugestellt', 'storniert'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && in_array($_POST['status'], $status_liste, true)) {
    $stmt = $pdo->prepare('UPDATE bestellung SET status = ? WHERE bestellung_id = ?');
    $stmt->execute([$_POST['status'], (int) $_POST['id']]);
    header('Location: bestellungen.php?meldung=' . urlencode('Status geändert.'));
    exit;
}

header('Location: bestellungen.php');
exit;
