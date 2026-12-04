<?php
require_once "config.php"; 

$lang = $_GET['lang'] ?? $_COOKIE['boujloud_lang'] ?? 'fr';

$allowed_langs = ['fr', 'en', 'ar'];
if (!in_array($lang, $allowed_langs)) {
    $lang = 'fr';
}

$title_col = "title_" . $lang;
$desc_col  = "description_" . $lang;

// IMPORTANT : On utilise "evenements" au lieu de "events"

$query = "SELECT * FROM evenements";

$eventsData = [];

if (isset($conn) && $conn) {
    $result = mysqli_query($conn, $query);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $eventsData[] = $row;
        }
    }
}
?>

<?php
// 1. Récupérer la langue depuis le cookie (par défaut 'fr')
$lang = $_COOKIE['boujloud_lang'] ?? 'fr';

// 2. Sécuriser la variable langue (pour éviter les injections SQL)
$allowed_langs = ['fr', 'en', 'ar'];
if (!in_array($lang, $allowed_langs)) {
    $lang = 'fr';
}

// 3. Préparer les noms de colonnes
$title_col = "title_" . $lang;
$desc_col  = "description_" . $lang;

// 4. Exécuter la requête SQL dynamique
// On utilise "AS title" et "AS description" pour garder des clés simples en PHP/JS
// Sélectionner toutes les colonnes de la table
$query = "SELECT * FROM evenements";

$result = mysqli_query($conn, $query);

$eventsData = [];
if ($result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $eventsData[] = $row;
    }
}
?>