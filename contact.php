<?php include __DIR__ . '/includes/header.php'; ?>

<?php 
$pdo = new PDO("mysql:host=localhost;dbname=travelworld;charset=utf8","root","");

$message_ok = "";

if(isset($_POST['envoyer'])){

    $nom = trim($_POST['nom'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if(!empty($nom) && !empty($email) && !empty($message)){

        $sql = "INSERT INTO contact (nom, email, message) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$nom, $email, $message]);

        $message_ok = "Message envoyé avec succès ✅";
    }
}
?>

<style>

/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial;
    background: #0f2a44;
}

/* 🔥 IMPORTANT : espace sous le header */
.main-content {
    padding-top: 120px; /* adapte à la hauteur du header */
}

/* CONTAINER */
.container {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 60px;
    padding: 40px;
    min-height: calc(100vh - 120px);
}

/* FORM */
.form-box {
    background: rgba(22,58,92,0.95);
    backdrop-filter: blur(10px);
    padding: 35px;
    border-radius: 15px;
    width: 380px;
    color: white;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.form-box h1 {
    margin-bottom: 20px;
    text-align: center;
}

/* INPUT */
input, textarea {
    width: 100%;
    padding: 12px;
    border-radius: 10px;
    border: none;
    margin-bottom: 15px;
}

input:focus, textarea:focus {
    outline: none;
    box-shadow: 0 0 0 2px #f4b042;
}

/* BUTTON */
button {
    width: 100%;
    background: #f4b042;
    border: none;
    padding: 12px;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
}

button:hover {
    background: #ffcc66;
}

.main-content {
    padding-top: 120px;
}


/* IMAGE */
.image-box img {
    width: 420px;
    border-radius: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.4);
}

/* SUCCESS */
.success {
    background: rgba(0,255,157,0.1);
    padding: 10px;
    border-radius: 8px;
    color: #00ff9d;
    margin-bottom: 15px;
    text-align: center;
}

/* RESPONSIVE */
@media(max-width: 900px){
    .container {
        flex-direction: column;
    }

    .image-box img {
        width: 100%;
    }
}

</style>

            

 
<div class="main-content">

    <div class="container">
        <!-- FORMULAIRE -->
        <div class="form-box">
            <h1>Contactez-nous</h1>

            <?php if($message_ok): ?>
                <div class="success"><?= $message_ok ?></div>
            <?php endif; ?>

            <form method="POST">

                <input type="text" name="nom" placeholder="Nom" required>

                <input type="email" name="email" placeholder="Email" required>

                <textarea name="message" placeholder="Votre message" required></textarea>

                <button type="submit" name="envoyer">Envoyer</button>

            </form>
        </div>

        <!-- IMAGE -->
        <div class="image-box">
            <img src="assets/images/assite.png" alt="assistante">
        </div>

    </div>

</div>

<?php include __DIR__ . '/footer.php';?>