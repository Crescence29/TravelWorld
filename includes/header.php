<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>TravelWorld</title>

<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* HEADER */
header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    background: #2571b89a;
    padding: 15px 50px;
    z-index: 1000;
}



/* NAV */
nav {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* LOGO */
.logo {
    font-size: 22px;
    color: white;
    font-weight: bold;
}

/* MENU */
nav ul {
    display: flex;
    list-style: none;
    gap: 30px;
}

nav ul li a {
    color: white;
    text-decoration: none;
    transition: 0.3s;
}

nav ul li a:hover {
    color: #f4b042;
}

/* BUTTON */
.btn {
    background: #f4b042;
    padding: 10px 20px;
    border-radius: 8px;
    color: black;
    text-decoration: none;
    font-weight: bold;
}

.btn:hover {
    background: #ffcc66;
}

</style>

</head>

<body>

<header>
    <nav>

        <div class="logo"><h3>✈️TravelWorld</h3></div>

        <ul>
            <li><a href="index.php">Accueil</a></li>
            <li><a href="apropos.php">A propos</a></li>
            <li><a href="agences.php">Agences</a></li>
            <li><a href="newsletter.php">Newsletter</a></li>
            <li><a href="contact.php">Contact</a></li>
        </ul>

        <a class="btn" href="newsletter.php">Réserver votre voyage</a>

    </nav>
</header>