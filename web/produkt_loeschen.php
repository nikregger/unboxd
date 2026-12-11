<?php
require 'includes/db.php';

// Nur per Formular (POST) löschen, nie per Link
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: produkte.php');
    exit;
}

try {
    $stmt = $pdo->prepare('DELETE FROM produkt WHERE produkt_id = ?');
    $stmt->execute([(int) $_POST['id']]);
    header('Location: produkte.php?meldung=' . urlencode('Produkt gelöscht.'));
} catch (PDOException $e) {
    // Fremdschlüssel verhindert das Löschen, wenn das Produkt in einer Bestellung steckt
    header('Location: produkte.php?fehler=' . urlencode('Das Produkt steckt schon in einer Bestellung und kann nicht gelöscht werden.'));
}
exit;
