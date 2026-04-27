<?php
include 'header.php';

$recherche = $_GET['chose'] ?? "";

if (!empty($recherche)) {
    $sql = "SELECT * FROM materiel WHERE nom LIKE ? OR description LIKE ?";
    $stmt = $conn->prepare($sql);
    $mot = "%" . $recherche . "%";
    $stmt->bind_param("ss", $mot, $mot);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql = "SELECT * FROM materiel";
    $result = $conn->query($sql);
}
?>

<div class="catalogue">
    <h2>
        <?php
        if (!empty($recherche)) {
            echo "Résultats pour : " . htmlspecialchars($recherche);
        } else {
            echo "Tous les produits";
        }
        ?>
    </h2>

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
                <a href="panier.php?action=ajouter&id=<?= $id ?>" class="btn">Ajouter au panier</a>
            </div>
        </div>
        <?php
            }
        } else {
            echo "<p>Aucun produit trouvé.</p>";
        }
        $conn->close();
        ?>
    </div>
</div>

<?php include 'footer.php'; ?>