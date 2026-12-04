<?php
header("Content-Type: application/json; charset=UTF-8");

$conn = new mysqli("localhost", "root", "", "boujloud_db");
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die(json_encode(["error" => "Connexion échouée"]));
}

$sql = "
SELECT 
    calendrier.id,
    calendrier.titre,
    calendrier.titre_en,
    calendrier.titre_ar,
   
    calendrier.image,
    calendrier.date_event,
    calendrier.heure_event,
  
    calendrier.categorie_id,
    calendrier.evenement_id,
    categories_evenements.nom AS categorie,
    categories_evenements.nom_en AS categorie_en,
    categories_evenements.nom_ar AS categorie_ar
FROM calendrier
LEFT JOIN categories_evenements 
ON calendrier.categorie_id = categories_evenements.id
";

$result = $conn->query($sql);
$events = [];

while ($row = $result->fetch_assoc()) {
    $events[] = $row;
}

echo json_encode($events, JSON_UNESCAPED_UNICODE);

$conn->close();
?>