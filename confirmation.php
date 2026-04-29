<?php
/**
 * ============================================================
 * confirmation.php - Page de confirmation après commande
 * ============================================================
 * Cette page s'affiche après que l'utilisateur a validé sa commande
 * Elle montre :
 * 1. Un message de succès
 * 2. Le numéro de commande
 * 3. Un lien pour continuer les achats
 */

// ==================== 1. VÉRIFIER QUE L'ID EXISTE ====================
// On récupère l'ID de la commande depuis l'URL (ex: confirmation.php?id=5)
if (!isset($_GET['id'])) {
    // Si pas d'ID dans l'URL, on renvoie vers l'accueil
    header("Location: index.php");
    exit();
}

// Récupérer l'ID et le convertir en nombre (sécurité)
$commande_id = (int)$_GET['id'];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Commande confirmée - Ma Boutique</title>
    
    <style>
        /* Style pour une belle page de confirmation */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            max-width: 500px;
            margin: 20px;
        }
        
        .card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .success-icon {
            font-size: 4rem;
            margin-bottom: 20px;
        }
        
        h1 {
            color: #28a745;
            margin-bottom: 15px;
        }
        
        .commande-number {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px;
            border-radius: 10px;
            font-size: 1.8rem;
            font-weight: bold;
            margin: 20px 0;
        }
        
        .message {
            color: #666;
            margin-bottom: 20px;
        }
        
        .btn {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 12px 25px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .btn:hover {
            background: #218838;
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <!-- Icône de succès -->
            <div class="success-icon">✅</div>
            
            <!-- Titre -->
            <h1>Commande confirmée !</h1>
            
            <!-- Message de remerciement -->
            <p class="message">Merci pour votre achat.</p>
            
            <!-- Numéro de commande (important) -->
            <div class="commande-number">
                N° <?= $commande_id ?>
            </div>
            
            <!-- Message supplémentaire -->
            <p class="message">Un email de confirmation vous sera envoyé.</p>
            
            <!-- Lien pour continuer les achats -->
            <a href="index.php" class="btn">🛍️ Continuer mes achats</a>
        </div>
    </div>
</body>
</html>