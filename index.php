<?php

session_start();

//hne njibou l BD ykhalina nestamlou l $pdo
require_once 'test_pg.php';

          //hedhi trajaalek id mtaa l produit eli nzel alih fil url
if (isset($_GET['ajouter'])) {
    //yataha9a9a mel ken l user nzel aala ajouter

// hatina l id fi variable 
    $id_produit = (int)$_GET['id'];
    
    
    
    if (isset($_SESSION['panier'][$id_produit])) {//l produit mawjoud  fil panier
        //l produit mawjoud  fil panier deja nzidou fel quantite b 1
        $_SESSION['panier'][$id_produit]++;
    } else {//idha l produit mouch mawjoud fil panier quantite +1
        $_SESSION['panier'][$id_produit] = 1;
    }
    
    // dima yraj3k lel page index.php
    header("Location: index.php");
    exit();
}

// bech njibou les donnees mel BD
// hne njibou njibou les produit eli mkaydin fel BD l kol w nzidou nratbouhom 1 ila 6
$stmt = $pdo->query("SELECT * FROM produits ORDER BY id");
// fetchAll() trawlelna le resultat en tableau PHP
//emp
//$produits = [
 //   ['id' => 1, 'nom' => 'Telephone', 'prix' => 500],
  //  ['id' => 2, 'nom' => 'Casque', 'prix' => 50],
  //  ['id' => 3, 'nom' => 'Clavier', 'prix' => 80]
//];
$produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
// FETCH_ASSOC trajaalek fi chakel sfouf fiha asami les produit


$nb_articles = 0;
if (isset($_SESSION['panier'])) {
    foreach ($_SESSION['panier'] as $quantite) {
        $nb_articles += $quantite;
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ma Boutique - Accueil</title>
    
    
    <style>
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        /* Corps de la page */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        /* Conteneur principal */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* En-tete */
        .header {
            background: white;
            border-radius: 15px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .header h1 {
            color: #333;
            font-size: 1.8rem;
        }
        
        .header h1 span {
            color: #667eea;
        }
        
        /* Bouton panier */
        .panier-btn {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        
        .panier-btn:hover {
            background: #5a67d8;
            transform: scale(1.05);
        }
        
        /* Badge pour le nombre d'articles */
        .badge {
            background: #ff6b6b;
            color: white;
            border-radius: 50%;
            padding: 2px 8px;
            font-size: 0.8rem;
            margin-left: 5px;
        }
        
        /* Grille des produits */
        .produits-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }
        
        /* Carte produit */
        .produit-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .produit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        /* Zone image (si tu as des images plus tard) */
        .produit-image {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            height: 150px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3rem;
        }
        
        /* Infos produit */
        .produit-info {
            padding: 20px;
        }
        
        .produit-nom {
            font-size: 1.3rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .produit-prix {
            font-size: 1.5rem;
            color: #667eea;
            font-weight: bold;
            margin-bottom: 15px;
        }
        
        .produit-prix small {
            font-size: 0.8rem;
            color: #999;
        }
        
        /* Bouton ajouter */
        .btn-ajouter {
            display: block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 10px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn-ajouter:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }
        
        /* Pied de page */
        .footer {
            text-align: center;
            margin-top: 40px;
            color: rgba(255,255,255,0.8);
        }
        
        /* Message si aucun produit */
        .empty-message {
            text-align: center;
            color: white;
            font-size: 1.2rem;
            padding: 50px;
        }
    </style>
</head>
<body>
    <div class="container">
        
        
        <div class="header">
            <h1>Ma Boutique</h1>
            <a href="panier.php" class="panier-btn">
                 Mon panier 
                <?php if ($nb_articles > 0): ?>
                    <span class="badge"><?= $nb_articles ?></span>
                <?php endif; ?>
            </a>
        </div>
        
        
        
        <?php if (count($produits) > 0): ?>
            <div class="produits-grid">
                <?php foreach ($produits as $p): ?>
                    <div class="produit-card">
                        <div class="produit-image">
                            
                        </div>
                        <div class="produit-info">
                            <div class="produit-nom"><?= htmlspecialchars($p['nom']) ?></div>
                            <div class="produit-prix">
                                <?= number_format($p['prix'], 2) ?> <small>DT</small>
                            </div>
                            <?php/*khoudh l produit w hotou fel panier ajouter 1 = nehb nzid 1 ra9m $p[id]*/?>
                            <a href="?ajouter=1&id=<?= $p['id'] ?>" class="btn-ajouter">
                                 Ajouter au panier
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-message">
                <p>Aucun produit disponible pour le moment.</p>
            </div>
        <?php endif; ?>
        
        
        
        
    </div>
</body>
</html>

