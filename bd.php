<?php
try {

   
    $dsn = "mysql:host=localhost;dbname=ecole;charset=utf8";
    $username = "root";
    $password = "";

   
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, 
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, 
        PDO::ATTR_EMULATE_PREPARES => false 
    ];

    
    $db = new PDO($dsn, $username, $password, $options);

} catch (PDOException $e) {

  
    die("Erreur de connexion à la base de données : " . $e->getMessage());

}
?>