<?php
echo "<h1>Installation de la base de données...</h1>";

$host = 'localhost';
$user = 'root';
$pass = '';

$mysqli = new mysqli($host, $user, $pass);

if ($mysqli->connect_error) {
    die("<p style='color:red'>Erreur de connexion MySQL : " . $mysqli->connect_error . "</p>");
}

$sql_create_db = "CREATE DATABASE IF NOT EXISTS php_exam_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if ($mysqli->query($sql_create_db) === TRUE) {
    echo "<p style='color:green'>Base de données 'php_exam_db' créée ou déjà existante.</p>";
} else {
    die("<p style='color:red'>Erreur lors de la création de la base de données : " . $mysqli->error . "</p>");
}

$mysqli->select_db("php_exam_db");

$sql_file = __DIR__ . '/database.sql';
if (!file_exists($sql_file)) {
    die("<p style='color:red'>Erreur : Le fichier database.sql est introuvable.</p>");
}

$sql_content = file_get_contents($sql_file);

if ($mysqli->multi_query($sql_content)) {
    do {
        if ($result = $mysqli->store_result()) {
            $result->free();
        }
    } while ($mysqli->next_result());
    
    if ($mysqli->errno) {
        echo "<p style='color:red'>Erreur lors de l'exécution du SQL : " . $mysqli->error . "</p>";
    } else {
        echo "<p style='color:green'>Tables créées avec succès !</p>";
        echo "<hr>";
        echo "<h2>Installation terminée ! ✅</h2>";
        echo "<p>Vous pouvez maintenant accéder à l'accueil : <a href='index.php'>Aller sur le site</a></p>";
        echo "<p><em>Note : Pour des raisons de sécurité, supprimez ce fichier setup.php après usage.</em></p>";
    }
} else {
    echo "<p style='color:red'>Erreur lors de l'exécution du SQL : " . $mysqli->error . "</p>";
}

$mysqli->close();
?>
