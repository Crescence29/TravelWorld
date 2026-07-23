<?php
include __DIR__ . '/includes/header.php'; 
$pdo = new PDO("mysql:host=localhost;dbname=travelworld;charset=utf8","root","");

// Recherche
$search = $_GET['search'] ?? '';

if($search){
    $stmt = $pdo->prepare("SELECT * FROM agences 
        WHERE LOWER(pays) LIKE LOWER(?) 
        OR LOWER(ville) LIKE LOWER(?) 
        ORDER BY id DESC");
    $stmt->execute(["%$search%","%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM agences ORDER BY id DESC LIMIT 100");
}
$agences = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
 <br/>
 <br/>
<!DOCTYPE html>
<html>
<head>
<title>Nos agences</title>

<style>
body {
    background:#0f2a44;
    color:white;
    font-family:Arial;
    padding:20px;
}

h1 {
    text-align:center;
}

.search-box {
    text-align:center;
    margin-bottom:20px;
}

input {
    padding:10px;
    width:300px;
    border-radius:8px;
    border:none;
}

button {
    padding:10px 15px;
    background:#f4b042;
    border:none;
    border-radius:8px;
    cursor:pointer;
}

.table-container {
    background:#163a5c;
    padding:20px;
    border-radius:10px;
}

table {
    width:100%;
    border-collapse:collapse;
}

th, td {
    padding:12px;
    text-align:center;
}

th {
    background:#1e4b75;
}

tr:nth-child(even){
    background:#1a3f63;
}

tr:hover{
    background:#245b8f;
}
</style>

</head>
<body>

<h1>🌍 Nos agences dans le monde</h1>

<div class="search-box">
<form method="GET">
    <input type="text" name="search" value="<?= $search ?>" 
onfocus="this.value=''" placeholder="🔍 Rechercher...">
    <button>Rechercher</button>
</form>
</div>

<div class="table-container">

<table>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Pays</th>
    <th>Ville</th>
    <th>Adresse</th>
    <th>Téléphone</th>
</tr>

<?php foreach($agences as $a): ?>
<tr>
    <td><?= $a['id'] ?></td>
    <td><?= $a['nom'] ?></td>
    <td><?= $a['pays'] ?></td>
    <td><?= $a['ville'] ?></td>
    <td><?= $a['adresse'] ?></td>
    <td><?= $a['telephone'] ?></td>
</tr>
<?php endforeach; ?>

</table>

</div>

</body>
</html>
<?php include __DIR__ . '/footer.php';?>