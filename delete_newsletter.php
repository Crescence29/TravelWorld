<?php
require 'config.php';

if(isset($_POST['id'])){
    $stmt = $pdo->prepare("DELETE FROM newsletter WHERE id = ?");
    $stmt->execute([$_POST['id']]);
}

header("Location: admin_newsletter.php");
exit;