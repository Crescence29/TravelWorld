<?php
$pdo = new PDO("mysql:host=localhost;dbname=travelworld;charset=utf8","root","");

// Recherche
$search = $_GET['search'] ?? '';

if($search){
    $stmt = $pdo->prepare("SELECT * FROM newsletter WHERE nom LIKE ? OR email LIKE ?");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM newsletter ORDER BY id DESC");
}

$inscrits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Compteur
$count = $pdo->query("SELECT COUNT(*) FROM newsletter")->fetchColumn();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Pro</title>

<style>
body {background:#0f2a44;color:white;font-family:Arial;padding:20px;}
h1{text-align:center;}

.top{
    display:flex;
    justify-content:space-between;
    margin-bottom:20px;
}

input{
    padding:10px;
    border-radius:5px;
    border:none;
}

button{
    padding:10px;
    border:none;
    background:#f5a623;
    cursor:pointer;
    border-radius:5px;
}

.table-container{
    background:#163a5c;
    padding:20px;
    border-radius:10px;
}

table{width:100%;border-collapse:collapse;}
th,td{padding:10px;text-align:center;}
th{background:#1e4b75;}
tr:nth-child(even){background:#1a3f63;}

.delete{
    background:red;
    color:white;
}
</style>
</head>

<body>

<h1>📊 Dashboard Newsletter</h1>

<div class="top">
    <div>👥 Total abonnés : <b><?= $count ?></b></div>

    <form method="GET">
        <input type="text" name="search" placeholder="Rechercher..." value="<?= htmlspecialchars($search) ?>">
        <button>🔍</button>
    </form>

    <a href="export.php"><button>📥 Export CSV</button></a>
</div>

<div class="table-container">

<table>
<tr>
    <th>ID</th>
    <th>Nom</th>
    <th>Prénom</th>
    <th>Pays</th>
    <th>Ville</th>
    <th>Email</th>
    <th>Date</th>
    <th>Action</th>
</tr>

<?php foreach($inscrits as $user): ?>
<tr>
    <td><?= $user['id'] ?></td>
    <td><?= $user['nom'] ?></td>
    <td><?= $user['prenom'] ?></td>
    <td><?= $user['pays'] ?></td>
    <td><?= $user['ville'] ?></td>
    <td><?= $user['email'] ?></td>
    <td><?= $user['date_inscription'] ?></td>
    <td>
        <form method="POST" action="delete_newsletter.php">
            <input type="hidden" name="id" value="<?= $user['id'] ?>">
            <button class="delete">Supprimer</button>
        </form>
    </td>
</tr>
<?php endforeach; ?>

</table>

</div>

</body>
</html>