<?php
session_start();
include 'db.php';
include 'header.php';

// Si pas connecté → retour connexion
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$id_user = $_SESSION['id_utilisateur'];

// Je récupère les produits du panier
$sql = "SELECT p.quantite, m.nom, m.prix, m.image, m.id_materiel
        FROM panier p
        JOIN materiel m ON p.id_materiel = m.id_materiel
        WHERE p.id_utilisateur = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

// Panier vide → retour catalogue
if ($result->num_rows == 0) {
    header('Location: catalogue.php');
    exit();
}

// Je stocke les produits et calcule le total
$produits = [];
$total = 0;
while ($ligne = $result->fetch_assoc()) {
    $total += $ligne['prix'] * $ligne['quantite'];
    $produits[] = $ligne;
}
?>

<div class="commande-succes">

    <h2>Récapitulatif de votre commande</h2>
    <p>Vérifiez votre commande avant de confirmer.</p>

    <table class="table-panier">
        <thead>
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Sous-total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($produits as $produit) {
                $sous_total = $produit['prix'] * $produit['quantite'];
            ?>
            <tr>
                <td><img src="images/<?= $produit['image'] ?>" height="60"> <?= $produit['nom'] ?></td>
                <td><?= number_format($produit['prix'], 2, ',', ' ') ?> €</td>
                <td><?= $produit['quantite'] ?></td>
                <td><?= number_format($sous_total, 2, ',', ' ') ?> €</td>
            </tr>
            <?php } ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3"><strong>Total</strong></td>
                <td><strong><?= number_format($total, 2, ',', ' ') ?> €</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="commande-actions">
        <a href="panier.php" class="btn-vide">Annuler</a>
        <a href="commande.php" class="btn">Confirmer la commande</a>
    </div>

</div>

<?php include 'footer.php'; ?>