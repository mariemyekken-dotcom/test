<?php

  //panier.php - Page qui affiche le contenu du panier
  //tkhalik tmodifi les quantite , tsupprimi les produit et twarik l total
 

// Demarrer la session
session_start();

// Inclure la connexion BDD
require_once 'test_pg.php';
if (isset($_GET['vider'])) {
    unset($_SESSION['panier']);
    header("Location: panier.php");
    exit();
}


// Si l'utilisateur a clique sur "Modifier" (formulaire envoye en POST)

if (isset($_POST['modifier'])) {
    //ken hat modifier nokhou l id mt3 l poduit w quantite jdida 
    $id = (int)$_POST['id'];
    $nouvelle_qte = (int)$_POST['quantite'];
    
    if ($nouvelle_qte <= 0) {
        // ken akal <=0 supprimer
        unset($_SESSION['panier'][$id]);
    } else {
        //kenech nbadlou l quantite
        $_SESSION['panier'][$id] = $nouvelle_qte;
    }
    header("Location: panier.php");
    exit();
}

// Si l'utilisateur a clique sur "supprmer"
if (isset($_GET['supprimer'])) {
    $id = (int)$_GET['supprimer'];
    unset($_SESSION['panier'][$id]);
    header("Location: panier.php");
    exit();
}

//taw bech nekhdhou les produit eli mawjoudin fel panier
$articles = [];      // tab fergh bech nhotou fiha kol produit avec l info mte3o
$total_global = 0;   

if (isset($_SESSION['panier']) && !empty($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $id => $quantite) {
        // hne nhay2ou bech nebaadhouh en prepare ama l id fergh
        $stmt = $pdo->prepare("SELECT * FROM produits WHERE id = ?");
        //hne nekhdou l id
        $stmt->execute([$id]);
        //taw aana produit fi tab 
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($produit) {
            $sous_total = $produit['prix'] * $quantite;
            $total_global += $sous_total;
            
            $articles[] = [
                'id' => $id,
                'nom' => $produit['nom'],
                'prix' => $produit['prix'],
                'quantite' => $quantite,
                'sous_total' => $sous_total
            ];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon panier - Ma Boutique</title>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 1000px;
            margin: 0 auto;
        }
        
        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #333;
        }
        
        .btn-retour {
            background: #667eea;
            color: white;
            padding: 8px 15px;
            border-radius: 20px;
            text-decoration: none;
        }
        
        /* Tableau du panier */
        .panier-table {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th {
            background: #667eea;
            color: white;
            padding: 15px;
            text-align: left;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .quantite-input {
            width: 60px;
            padding: 5px;
            border: 1px solid #ddd;
            border-radius: 5px;
            text-align: center;
        }
        
        .btn-modifier {
            background: #ffc107;
            color: #333;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            margin-left: 5px;
        }
        
        .btn-supprimer {
            background: #dc3545;
            color: white;
            border: none;
            padding: 5px 10px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .total-section {
            background: white;
            border-radius: 15px;
            padding: 20px;
            text-align: right;
            margin-bottom: 20px;
        }
        
        .total {
            font-size: 1.8rem;
            color: #667eea;
            font-weight: bold;
        }
        
        .actions {
            display: flex;
            gap: 15px;
            justify-content: space-between;
        }
        
        .btn-valider {
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
        }
        
        .btn-vider {
            background: #dc3545;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
        }
        
        .panier-vide {
            background: white;
            border-radius: 15px;
            padding: 50px;
            text-align: center;
        }
        
        .panier-vide a {
            display: inline-block;
            margin-top: 15px;
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <div class="header">
            <h1> Mon panier</h1>
            <a href="index.php" class="btn-retour"> Continuer mes achats</a>
        </div>
        
        <?php if (count($articles) > 0): ?>
            
            <div class="panier-table">
                <table>
                    <thead>
                        <tr>
                            <th>Produit</th>
                            <th>Prix unitaire</th>
                            <th>Quantite</th>
                            <th>Sous-total</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($articles as $a): ?>
                        <tr>
                            <td><?= htmlspecialchars($a['nom']) ?></td>
                            <td><?= number_format($a['prix'], 2) ?> DT</td>
                            <td>
                                <form method="post" style="display: flex; align-items: center; gap: 5px;">
                                    <input type="number" name="quantite" value="<?= $a['quantite'] ?>" min="0" class="quantite-input">
                                    <input type="hidden" name="id" value="<?= $a['id'] ?>">
                                     <button type="submit" name="modifier" class="btn-modifier">Modifier</button>
                                </form>
                            </td>
                            <td><?= number_format($a['sous_total'], 2) ?> DT</td>
                            <td>
                                <a href="panier.php?supprimer=<?= $a['id'] ?>" class="btn-supprimer" onclick="return confirm('Supprimer ce produit ?')">Supprimer</a>                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <div class="total-section">
                <p>Total : <span class="total"><?= number_format($total_global, 2) ?> DT</span></p>
            </div>
            
            <div class="actions">
                <a href="index.php" class="btn-retour"> Ajouter plus de produits</a>
                <div>
                    <a href="?vider=1" class="btn-vider" onclick="return confirm('Vider tout le panier ?')"> Vider le panier</a>
                    <a href="valider.php" class="btn-valider"> Valider la commande</a>
                </div>
            </div>
            
        <?php else: ?>
            
            <div class="panier-vide">
                <h2> Votre panier est vide</h2>
                <p>Ajoutez des produits depuis notre boutique.</p>
                <a href="index.php">Voir les produits</a>
            </div>
            
        <?php endif; ?>
        
    </div>
</body>
</html>