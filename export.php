<?php
$pdo = new PDO("mysql:host=localhost;dbname=travelworld;charset=utf8","root","");

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="newsletter.csv"');

$output = fopen("php://output", "w");

fputcsv($output, ['ID','Nom','Prenom','Pays','Ville','Email','Date']);

$stmt = $pdo->query("SELECT * FROM newsletter");

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    fputcsv($output, $row);
}

fclose($output);
exit;