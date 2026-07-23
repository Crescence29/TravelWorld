<?php
$pdo = new PDO("mysql:host=localhost;dbname=travelworld;charset=utf8","root","");

// Pays + villes réalistes
$data = [
    "Bénin" => ["Cotonou","Porto-Novo","Parakou"],
    "France" => ["Paris","Lyon","Marseille"],
    "USA" => ["New York","Los Angeles","Chicago"],
    "Canada" => ["Montréal","Toronto","Vancouver"],
    "Allemagne" => ["Berlin","Hambourg","Munich"],
    "Sénégal" => ["Dakar","Thiès","Saint-Louis"],
    "Côte d'Ivoire" => ["Abidjan","Bouaké","Yamoussoukro"],
    "Maroc" => ["Casablanca","Rabat","Marrakech"],
    "Nigeria" => ["Lagos","Abuja","Kano"],
    "Brésil" => ["Rio","São Paulo","Brasília"],
    "Inde" => ["Delhi","Mumbai","Bangalore"],
    "Chine" => ["Pékin","Shanghai","Shenzhen"],
    "Japon" => ["Tokyo","Osaka","Kyoto"],
    "Australie" => ["Sydney","Melbourne","Perth"],
    "Espagne" => ["Madrid","Barcelone","Valence"],
    "Italie" => ["Rome","Milan","Naples"],
    "Afrique du Sud" => ["Johannesburg","Cape Town","Durban"],
    "Égypte" => ["Le Caire","Alexandrie","Gizeh"],
    "Turquie" => ["Istanbul","Ankara","Izmir"]
];

for($i=1; $i<=5000; $i++){

    $pays = array_rand($data);
    $ville = $data[$pays][array_rand($data[$pays])];

    $nom = "Travel Agency ".$i;
    $adresse = "Avenue ".rand(1,200).", ".$ville;
    $tel = "+".rand(100000000,999999999);

    $stmt = $pdo->prepare("INSERT INTO agences (nom,pays,ville,adresse,telephone) VALUES (?,?,?,?,?)");
    $stmt->execute([$nom,$pays,$ville,$adresse,$tel]);
}

echo "✅ 5000 agences mondiales ajoutées !";