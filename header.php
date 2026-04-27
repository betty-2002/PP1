<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
require_once('db.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>NextGen Informatique</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<script src="js/script.js" defer></script>

<div class="header">
    <div class="headerchild"><a href="index.php"><img src="Logo/logo.png" height=80></a></div>
    <div class="headerchild">
       <form action="search.php" method="GET" name="findit">
    <input type="text" name="chose" placeholder="Rechercher ..." class="inp"/>
    <button type="submit">🔍</button>
</form>
        
    </div>
    <?php if (isset($_SESSION['id_utilisateur'])) { ?>
    <div class="headerchild"><a href="profil.php"><img src="Logo/compte.png" height=80></a></div>
<?php } else { ?>
    <div class="headerchild"><a href="connexion.php"><img src="Logo/compte.png" height=80></a></div>
<?php } ?>
    <div class="headerchild"><a href="panier.php"><img src="Logo/panier.png" height=80></a></div>
</div>