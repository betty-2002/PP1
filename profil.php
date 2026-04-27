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

// Je récupère les infos de l'utilisateur
$sql = "SELECT * FROM utilisateurs WHERE id_utilisateur = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

// Je récupère les commandes de l'utilisateur
$sql = "SELECT * FROM commande WHERE id_utilisateur = ? ORDER BY date_commande DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_user);
$stmt->execute();
$commandes = $stmt->get_result();
?>

<div class="profil">

    <!-- Infos du compte -->
    <div class="profil-info">
        <h2>Mon compte</h2>
        <p><strong>Nom :</strong> <?= $user['nom'] ?></p>
        <p><strong>Prénom :</strong> <?= $user['prenom'] ?></p>
        <p><strong>Email :</strong> <?= $user['email'] ?></p>
        <p><strong>Membre depuis :</strong> <?= $user['date_inscription'] ?></p>
    </div>

    <!-- Historique des commandes -->
    <div class="profil-commandes">
        <h2>Mes commandes</h2>

        <?php if ($commandes->num_rows > 0) { ?>

            <?php while ($commande = $commandes->fetch_assoc()) { ?>

            <div class="commande-bloc">
                <p><strong>Commande du :</strong> <?= $commande['date_commande'] ?></p>
                <p><strong>Total :</strong> <?= number_format($commande['total'], 2, ',', ' ') ?> €</p>

                <!-- Détails de la commande -->
                <?php
                $sql2 = "SELECT d.quantite, d.prix_unitaire, m.nom, m.image
                         FROM detail_commande d
                         JOIN materiel m ON d.id_materiel = m.id_materiel
                         WHERE d.id_commande = ?";
                $stmt2 = $conn->prepare($sql2);
                $stmt2->bind_param("i", $commande['id_commande']);
                $stmt2->execute();
                $details = $stmt2->get_result();
                ?>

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
                        <?php while ($detail = $details->fetch_assoc()) { ?>
                        <tr>
                            <td><img src="images/<?= $detail['image'] ?>" height="50"> <?= $detail['nom'] ?></td>
                            <td><?= number_format($detail['prix_unitaire'], 2, ',', ' ') ?> €</td>
                            <td><?= $detail['quantite'] ?></td>
                            <td><?= number_format($detail['prix_unitaire'] * $detail['quantite'], 2, ',', ' ') ?> €</td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>

            <?php } ?>

        <?php } else { ?>
            <p>Vous n'avez pas encore passé de commande. <a href="catalogue.php">Voir le catalogue</a></p>
        <?php } ?>

    </div>

    <!-- Boutons -->
    <div class="profil-actions">
        <a href="catalogue.php" class="btn-vide">Continuer mes achats</a>
        <a href="deconnexion.php" class="btn">Se déconnecter</a>
    </div>

</div>

<?php include 'footer.php'; ?>