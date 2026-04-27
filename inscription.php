<?php
include 'db.php';

// Variable pour les erreurs
$erreur = "";

// Si le formulaire est envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Je récupère les données du formulaire
    $email = trim($_POST['login']);
    $mdp = $_POST['pwd'];
    $mdp_confirm = $_POST['pwd_confirm'];
    $prenom = trim($_POST['prenom']);
    $nom = trim($_POST['nom']);
    
    // Je vérifie que tous les champs sont remplis
    if (empty($email) || empty($mdp) || empty($mdp_confirm) || empty($prenom) || empty($nom)) {
        $erreur = "Tous les champs sont obligatoires";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erreur = "L'email n'est pas valide";
    }
    elseif ($mdp !== $mdp_confirm) {
        $erreur = "Les deux mots de passe ne correspondent pas";
    }
    elseif (strlen($mdp) < 8) {
        $erreur = "Le mot de passe doit contenir au moins 8 caractères";
    }
    else {
        $sql = "SELECT id_utilisateur FROM utilisateurs WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $erreur = "Cet email est déjà utilisé";
        }
        else {
            $mdp_crypte = password_hash($mdp, PASSWORD_DEFAULT);
            
            $sql = "INSERT INTO utilisateurs (email, mot_de_passe, prenom, nom, date_inscription) VALUES (?, ?, ?, ?, CURDATE())";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ssss", $email, $mdp_crypte, $prenom, $nom);
            
            if ($stmt->execute()) {
                header('Location: connexion.php');
                exit();
            } else {
                $erreur = "Erreur lors de l'inscription";
            }
        }
    }
}

include 'header.php';
?>

<div class="formulaire">
    <h2>Créer un compte</h2>
    
    <?php if (!empty($erreur)) { ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php } ?>
    
    <form method="POST" action="" autocomplete="off">
        <p>
            <label>Prénom :</label>
            <input type="text" name="prenom" required>
        </p>
        <p>
            <label>Nom :</label>
            <input type="text" name="nom" required>
        </p>
        <p>
            <label>Email :</label>
            <input type="email" name="login" autocomplete="off" required>
        </p>
        <p>
            <label>Mot de passe :</label>
            <input type="password" name="pwd"  id="pwd" autocomplete="new-password" required>
            <small>Au moins 8 caractères</small>
        </p>
        <p>
            <label>Confirmer le mot de passe :</label>
            <input type="password" name="pwd_confirm" id="pwd" required>
        </p>
        <p>
            <input type="submit" value="S'inscrire" class="btn">
        </p>
    </form>
    
    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
</div>

<?php include 'footer.php'; ?>