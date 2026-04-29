<?php

 //afficher l molakhas eli sar w confirmation enregistre l commande dand DB 
 

session_start();

require_once 'test_pg.php';
//ken l panier feragh yrajaana lel index.php
if (!isset($_SESSION['panier']) || empty($_SESSION['panier'])) {
    header("Location: index.php");  
    exit();  
}

//tab behc nhotou les donnees mtaa kol produit
$articles = [];
$total_global = 0;

//parcour mtaa panier
foreach ($_SESSION['panier'] as $id => $quantite) {
    $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
    $stmt->execute([$id]);  
    $produit = $stmt->fetch(PDO::FETCH_ASSOC);  
    
    // Si le produit existe dans la base
    if ($produit) {
        
        $sous_total = $produit['prix'] * $quantite;
        
        $total_global += $sous_total;
        
        // Stocker les informations dans le tableau $articles
        $articles[] = [
            'id' => $id,                       
            'nom' => $produit['nom'],          
            'prix' => $produit['prix'],        
            'quantite' => $quantite,           
            'sous_total' => $sous_total        
        ];
    }
}


// ken l user nzel aala comfirme
if (isset($_POST['confirmer'])) {
    
    try {
        
        // Une transaction = tout reussit OU tout est annule
        $pdo->beginTransaction();
        
        // bech nzidou fel tab commande
        // nzidou commande jdida avec la date d'aujourd'hui et le total
        // RETURNING id : PostgreSQL bech nzidha automatiquemt
        $stmt = $pdo->prepare("INSERT INTO commandes (date_commande, total) VALUES (NOW(), ?) RETURNING id");
        $stmt->execute([$total_global]);
        $commande_id = $stmt->fetchColumn();  // nekhdhou l 'id mtaa l commande eli zedneha 
        
        // taw bech nzidou l relation fel tabel ligne commandee
        $stmt_ligne = $pdo->prepare("INSERT INTO ligne_commande (id_commande, id_produit, quantite, prix_unitaire) VALUES (?, ?, ?, ?)");
        
        // Parcourir les produit eli fel tab article l kol
        foreach ($articles as $article) {
            // Exécuter l'insertion pour chaque produit
            $stmt_ligne->execute([
                $commande_id,           
                $article['id'],         
                $article['quantite'],   
                $article['prix']        
            ]);
        }
        
        
        // taamel enregistrement l ay haja sart ekhira 
        $pdo->commit();
        
       
        unset($_SESSION['panier']);
        header("Location: confirmation.php?id=" . $commande_id);
        exit();
        
    } catch (Exception $e) {
       
        //alor rollback trajaa l BD kima kenet kbal l transaction kidha fama ghalta 
        $pdo->rollBack();
        // Stocker le message d'erreur pour l'afficher  l'utilisateur
        $erreur = "Erreur : " . $e->getMessage();
    }
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Validation de commande</title>
    <style>
        /* Style simple pour la page */
        body { font-family: Arial; background: #f5f5f5; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: left; }
        .total { text-align: right; font-size: 1.5em; color: #28a745; margin-top: 20px; }
        .btn { padding: 10px 20px; margin: 10px; border: none; border-radius: 5px; cursor: pointer; }
        .btn-valider { background: #28a745; color: white; }
        .btn-annuler { background: #dc3545; color: white; text-decoration: none; display: inline-block; }
        .error { background: #f8d7da; color: #721c24; padding: 10px; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>
    <div class="container">
        
        <h1> Validation de commande</h1>
        
        <!-- Afficher une erreur s'il y en a une -->
        <?php if (isset($erreur)): ?>
            <div class="error"> <?= htmlspecialchars($erreur) ?></div>
        <?php endif; ?>
        
        <!-- Sous-titre -->
        <h3>Recapitulatif :</h3>
        
        <!-- Tableau qui resume le panier -->
        <table>
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix unitaire</th>
                    <th>Quantite</th>
                    <th>Sous-total</th>
                </tr>
            </thead>
            <tbody>
                
                <?php foreach ($articles as $a): ?>
                <tr>
                    <td><?= htmlspecialchars($a['nom']) ?></td>           <!-- Nom -->
                    <td><?= number_format($a['prix'], 2) ?> DT</td>       <!-- Prix -->
                    <td><?= $a['quantite'] ?></td>                        <!-- Quantite -->
                    <td><?= number_format($a['sous_total'], 2) ?> DT</td> <!-- Sous-total -->
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        
        <!-- Affichage du total general -->
        <div class="total">Total a payer : <?= number_format($total_global, 2) ?> DT</div>
        
        <!-- Formulaire avec deux boutons -->
        <form method="post">
            <!-- Bouton pour revenir au panier -->
            <a href="panier.php" class="btn btn-annuler"> Retour au panier</a>
            
            <!-- Bouton pour confirmer la commande -->
            <!-- onclick="return confirm(...)" : demande confirmation avant d'envoyer -->
            <button type="submit" name="confirmer" class="btn btn-valider" onclick="return confirm('confirmer cette commande ?')">
               Confirmer ma commande
            </button>
        </form>
        
    </div>
</body>
</html>