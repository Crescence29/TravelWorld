<?php include __DIR__ . '/includes/header.php'; ?>


<div class="container">


  <h1 class="title">Newsletter & Réservation</h1>

  <div class="form-grid">

    <!-- NEWSLETTER -->
    <div class="form-card">
      <h3>Abonnez-vous</h3>
      <form method="POST">
        <input type="text" name="nom_newsletter" placeholder="Votre nom" required>
        <input type="text" name="prenom_newsletter" placeholder="Votre prenom" required>
        <input type="text" name="pays_newsletter" placeholder="Votre pays" required>
        <input type="text" name="ville_newsletter" placeholder="Votre ville" required>
        <input type="email" name="email_newsletter" placeholder="Votre email" required>
        <button type="submit" name="subscribe" class="btn">S'abonner</button>
      </form>
    </div>

    <!-- INSCRIPTION -->
    <div class="form-card">
      <h3>Créer un compte</h3>
      <form method="POST">
        <input type="text" name="nom" placeholder="Nom" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Mot de passe" required>
        <button type="submit" name="register" class="btn">S'inscrire</button>
      </form>
    </div>

    <!-- RESERVATION -->
    <div class="form-card">
      <h3>Réserver un voyage</h3>
      <form method="POST">
        <input type="text" name="nom_res" placeholder="Nom" required>
        <input type="email" name="email_res" placeholder="Email" required>
        <input type="text" name="destination" placeholder="Destination" required>
        <input type="date" name="date_voyage" placeholder="Date du voyage" required>
        <input type="number" name="personnes" placeholder="Nombre de personnes" required>
        <input type="date" name="date_depart" placeholder="Date de départ" required>
        <input type="date" name="date_retour" placeholder="Date de retour" required>
        <button type="submit" name="reserve" class="btn">Réserver</button>
      </form>
    </div>

  </div>

</div>



<?php
$conn = new mysqli("localhost", "root", "", "travelworld");

// ABONNEMENT NEWSLETTER
if (isset($_POST['subscribe'])) {
    $nom = $_POST['nom_newsletter'];
    $prenom = $_POST['prenom_newsletter'];
    $email = $_POST['email_newsletter'];
    $pays = $_POST['pays_newsletter'];
    $ville = $_POST['ville_newsletter'];

    $sql = "INSERT INTO newsletter (email, nom, prenom, pays, ville) VALUES ('$email', '$nom', '$prenom', '$pays', '$ville')";
    if ($conn->query($sql)) {
        echo "Abonnement réussi !";
    } else {
        echo "Erreur : " . $conn->error;
    }
}

// INSCRIPTION UTILISATEUR
if (isset($_POST['register'])) {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO Inscription (nom, email, password) VALUES ('$nom', '$email', '$password')";
    if ($conn->query($sql)) {
        echo "Inscription réussie !";
    } else {
        echo "Erreur : " . $conn->error;
    }
}

// RESERVATION
if (isset($_POST['reserve'])) {
    $nom = $_POST['nom_res'];
    $email = $_POST['email_res'];
    $destination = $_POST['destination'];
    $date = $_POST['date_voyage'];
    $personnes = $_POST['personnes'];
    $date_depart = $_POST['date_depart'];
    $date_retour = $_POST['date_retour'];

    $sql = "INSERT INTO reservations (nom, email, destination, date_voyage, personnes, date_depart, date_retour)
            VALUES ('$nom', '$email', '$destination', '$date', '$personnes', '$date_depart', '$date_retour')";

    if ($conn->query($sql)) {
        echo "Réservation effectuée avec succès !";
    } else {
        echo "Erreur : " . $conn->error;
    }
}

$conn->close();
?>

<?php include __DIR__ . '/footer.php';?>