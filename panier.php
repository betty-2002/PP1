<?php
include 'header.php';

$connecte = isset($_SESSION['id_utilisateur']);
$id_user = $connecte ? $_SESSION['id_utilisateur'] : 0;

// AJOUTER AU PANIER
if (isset($_GET['action']) && $_GET['action'] == 'ajouter' && $connecte) {
    $id_materiel = $_GET['id'];
    
    // Je vérifie si le produit est déjà dans le panier
    $sql = "SELECT * FROM panier WHERE id_utilisateur = ? AND id_materiel = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_user, $id_materiel);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Le produit existe déjà, j'augmente la quantité
        $sql = "UPDATE panier SET quantite = quantite + 1 WHERE id_utilisateur = ? AND id_materiel = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id_user, $id_materiel);
        $stmt->execute();
    } else {
        // Je l'ajoute
        $sql = "INSERT INTO panier (id_utilisateur, id_materiel, quantite) VALUES (?, ?, 1)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $id_user, $id_materiel);
        $stmt->execute();
    }
    header('Location: catalogue.php?ajoute=1');
    exit();
}

// SUPPRIMER DU PANIER
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && $connecte) {
    $id_panier = $_GET['id'];
    $sql = "DELETE FROM panier WHERE id_panier = ? AND id_utilisateur = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $id_panier, $id_user);
    $stmt->execute();
    header('Location: panier.php');
    exit();
}

$total = 0;
?>

<div class="panier">
    <h2>Mon panier</h2>

    <?php if (!$connecte) { ?>

        <p class="erreur">Connectez-vous pour voir votre panier.</p>
        <p>
            <a href="connexion.php" class="btn">Se connecter</a>
            &nbsp;
            <a href="inscription.php" class="btn">S'inscrire</a>
        </p>

    <?php } else { ?>

        <?php
        $sql = "SELECT p.id_panier, p.quantite, m.nom, m.prix, m.image
                FROM panier p
                JOIN materiel m ON p.id_materiel = m.id_materiel
                WHERE p.id_utilisateur = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id_user);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
        ?>

        <table class="table-panier">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Nom</th>
                    <th>Prix unitaire</th>
                    <th>Quantité</th>
                    <th>Sous-total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($ligne = $result->fetch_assoc()) {
                    $sous_total = $ligne['prix'] * $ligne['quantite'];
                    $total += $sous_total;
                ?>
                <tr>
                    <td><img src="images/<?= $ligne['image'] ?>" height="60"></td>
                    <td><?= $ligne['nom'] ?></td>
                    <td><?= number_format($ligne['prix'], 2, ',', ' ') ?> €</td>
                    <td><?= $ligne['quantite'] ?></td>
                    <td><?= number_format($sous_total, 2, ',', ' ') ?> €</td>
                    <td><a href="panier.php?action=supprimer&id=<?= $ligne['id_panier'] ?>" class="btn-supprimer">Supprimer</a></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>

<div class="panier-total">
            <p>Total : <strong><?= number_format($total, 2, ',', ' ') ?> €</strong></p>
            <a href="catalogue.php" class="btn-vide">Continuer mes achats</a>
            <a href="recap_commande.php" class="btn">Passer la commande</a></div>

        <?php } else { ?>
            <p>Votre panier est vide. <a href="catalogue.php">Voir le catalogue</a></p>
        <?php } ?>

    <?php } ?>
</div>

<?php include 'footer.php'; ?>