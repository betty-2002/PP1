<?php
session_start();
include 'db.php';
include 'header.php';

// Si pas connecté → redirige vers connexion
if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: connexion.php');
    exit();
}

$id_user = $_SESSION['id_utilisateur'];

// Je récupère les produits du panier
$sql = "SELECT p.id_panier, p.quantite, m.nom, m.prix, m.image, m.id_materiel
        FROM panier p
        JOIN materiel m ON p.id_materiel = m.id_materiel
        WHERE p.id_utilisateur = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();

// Si panier vide → redirige vers catalogue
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

// J'insère la commande dans la table commande
$sql = "INSERT INTO commande (id_utilisateur, date_commande, total) VALUES (?, CURDATE(), ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("id", $id_user, $total);
$stmt->execute();

// Je récupère l'id de la commande qui vient d'être créée
$id_commande = $conn->insert_id;

// J'insère chaque produit dans la table detail_commande
foreach ($produits as $produit) {
    $sql = "INSERT INTO detail_commande (id_commande, id_materiel, quantite, prix_unitaire) VALUES (?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("iiid", $id_commande, $produit['id_materiel'], $produit['quantite'], $produit['prix']);
    $stmt->execute();
}

// Je vide le panier après la commande
$sql = "DELETE FROM panier WHERE id_utilisateur = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
?>

<div class="commande-succes">

    <h2>✅ Commande passée avec succès !</h2>
    <p>Merci pour votre commande. Voici le récapitulatif :</p>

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
        <a href="catalogue.php" class="btn">Continuer mes achats</a>
    </div>

</div>

<?php include 'footer.php'; ?>