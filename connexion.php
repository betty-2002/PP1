<?php
session_start();
include 'db.php';

// Si l'utilisateur est déjà connecté
if (isset($_SESSION['id_utilisateur'])) {
    header('Location: index.php');
    exit();
}

// Variable pour les erreurs
$erreur = "";

// Si le formulaire est envoyé
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Je récupère les données
    $email = trim($_POST['login']);
    $mdp = $_POST['pwd'];
    
    // Je vérifie que les champs sont remplis
    if (empty($email) || empty($mdp)) {
        $erreur = "Tous les champs sont obligatoires";
    }
    else {
        // Je cherche l'utilisateur dans la base
        $sql = "SELECT * FROM utilisateurs WHERE email = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows == 1) {
            $user = $result->fetch_assoc();
            
            // Je vérifie le mot de passe
            if (password_verify($mdp, $user['mot_de_passe'])) {
                $_SESSION['id_utilisateur'] = $user['id_utilisateur'];
                $_SESSION['prenom'] = $user['prenom'];
                header('Location: index.php');
                exit();
            }
            else {
                $erreur = "Email ou mot de passe incorrect";
            }
        }
        else {
            $erreur = "Email ou mot de passe incorrect";
        }
    }
}

include 'header.php';
?>

<div class="formulaire">
    <h2>Connexion</h2>
    
    <?php if (!empty($erreur)) { ?>
        <p class="erreur"><?= $erreur ?></p>
    <?php } ?>
    
    <form method="POST" action="" autocomplete="off">
        <p>
            <label>Email :</label>
            <input type="email" name="login" autocomplete="off" required>
        </p>
        <p>
            <label>Mot de passe :</label>
            <input type="password" name="pwd" autocomplete="new-password" required>
        </p>
        <p>
            <input type="submit" value="Se connecter" class="btn">
        </p>
    </form>
    
    <p>Pas encore de compte ? <a href="inscription.php">S'inscrire</a></p>
</div>

<?php include 'footer.php'; ?>