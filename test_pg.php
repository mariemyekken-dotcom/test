<?php
/*$conn = pg_connect("host=localhost dbname=postgres user=postgres password=admin");
if ($conn) {
    echo " Connexion PostgreSQL reussie !";
} else {
    echo " echec de connexion";
}*/
/*$host = '127.0.0.1';
$port = '5432';
$dbname = 'shop_db';
$user = 'postgres';
$password = 'admin';
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "Connexion reussie!";
} catch(PDOException $e) {
    echo "Erreur : " . $e->getMessage();
    die();
}*/

// Ce fichier sert a se connecter a PostgreSQL une seule fois


// ========== test_pg.php ==========
// Ce fichier sert a se connecter a la base de données PostgreSQL

// Les informations pour se connecter
$host = '127.0.0.1';      // adresse mtaa serveuri 
$port = '5432';           // port de PostgreSQL
$dbname = 'shop_db';      // nom BD
$user = 'postgres';       // nom d'utilisateur
$password = 'admin';      // mot de passe s

try {//mendhir l try wel catch manajmouch nahsrou l ghalta w ykhrjemna erreur fatal ken
     //error yekf w maykamalch 
    // naamel connexion avec PDO
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$dbname", $user, $password);
    
    // nkoul lel PDO affichili les erreur (pour les corriger facilement)
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
} catch(PDOException $e) {// PDOException nawaa khas mtaa akhta2 fi pdo
    //ken fama ghalta on arrete tout et on montre l'erreur
    die("Erreur de connexion : " . $e->getMessage());
}

?>
