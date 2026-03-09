<?php
include("includes/bd.php");

$error = "";

if(isset($_POST["inscrire"])){

    $nom = trim($_POST["nom"]);
    $postnom = trim($_POST["postnom"]);
    $prenom = trim($_POST["prenom"]);
    $age = intval($_POST["age"]);

    if(!empty($nom) && !empty($postnom) && !empty($prenom) && $age > 0){

        try{

            $req = $db->prepare("INSERT INTO etudiant(nom, postnom, prenom, age) VALUES(:nom,:postnom,:prenom,:age)");

            $req->execute([
                "nom"=>$nom,
                "postnom"=>$postnom,
                "prenom"=>$prenom,
                "age"=>$age
            ]);

            header("Location: index.php");
            exit();

        }catch(PDOException $e){

            $error = "Erreur : ".$e->getMessage();

        }

    }else{

        $error = "Veuillez remplir tous les champs.";

    }

}
?>

<!DOCTYPE html>
<html>
<head>
<title>Ajouter étudiant</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>

<body>

<div class="container mt-5">

<h2>Ajouter un étudiant</h2>

<?php
if($error != ""){
    echo "<div class='alert alert-danger'>$error</div>";
}
?>

<form method="POST">

<div class="mb-3">
<label>Nom</label>
<input type="text" name="nom" class="form-control" required>
</div>

<div class="mb-3">
<label>Postnom</label>
<input type="text" name="postnom" class="form-control" required>
</div>

<div class="mb-3">
<label>Prénom</label>
<input type="text" name="prenom" class="form-control" required>
</div>

<div class="mb-3">
<label>Age</label>
<input type="number" name="age" class="form-control" required>
</div>

<button type="submit" name="inscrire" class="btn btn-success">
Ajouter
</button>

<a href="index.php" class="btn btn-primary">
Retour
</a>

</form>

</div>

</body>
</html>