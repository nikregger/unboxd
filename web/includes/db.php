<?php
require __DIR__ . '/config.php';

try {
    $pdo = new PDO("mysql:host=$db_host;dbname=$db_name;charset=utf8mb4", $db_user, $db_pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die('Keine Verbindung zur Datenbank: ' . $e->getMessage());
}

// Text sicher ausgeben (Schutz vor XSS)
function h($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Preis formatieren, z.B. 49.90 CHF
function chf($betrag)
{
    return number_format((float) $betrag, 2, '.', "'") . ' CHF';
}

// Produktbild oder Platzhalter, falls das Bild noch fehlt
function produktbild($datei, $name)
{
    if ($datei !== '' && file_exists(__DIR__ . '/../img/produkte/' . $datei)) {
        return '<img src="img/produkte/' . h($datei) . '" alt="' . h($name) . '">';
    }
    return '<div class="platzhalter">?</div>';
}

// Seltenheit als farbiges Badge
function badge($seltenheit)
{
    return '<span class="badge ' . strtolower(h($seltenheit)) . '">' . h($seltenheit) . '</span>';
}
