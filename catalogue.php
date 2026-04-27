<?php
include 'header.php';
?>

<?php if (isset($_GET['ajoute'])) { ?>
    <div id="message-ajout">✅ Produit ajouté au panier !</div>
<?php } ?>

<?php
// Je récupère tous les produits de la base de données
$sql = "SELECT * FROM materiel";
$result = $conn->query($sql);
?>

<div class="catalogue">
    <h2>Notre catalogue</h2>

    <div class="produits">
        <?php
        if ($result && $result->num_rows > 0) {
            while ($produit = $result->fetch_assoc()) {
                $id = $produit['id_materiel'];
                $nom = $produit['nom'];
                $desc = $produit['description'];
                $prix = $produit['prix'];
                $image = $produit['image'];
        ?>
        <div class="carte">
            <img src="images/<?= $image ?>" alt="<?= $nom ?>">
            <div class="carte-info">
                <h3><?= $nom ?></h3>
                <p><?= $desc ?></p>
                <p class="prix"><?= number_format($prix, 2, ',', ' ') ?> €</p>
                <?php if (isset($_SESSION['id_utilisateur'])) { ?>
                    <a href="panier.php?action=ajouter&id=<?= $id ?>" class="btn">Ajouter au panier</a>
                <?php } else { ?>
                    <a href="connexion.php" class="btn">Connectez-vous</a>
                <?php } ?>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<p>Aucun produit disponible.</p>";
        }
        $conn->close();
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>