<?php
include("includes/bd.php");   
include("includes/head.php"); 


if(isset($_POST["inscrire"])) {
    $nom = trim($_POST['nom']);
    $postnom = trim($_POST['postnom']);
    $prenom = trim($_POST['prenom']);
    $age = intval($_POST['age']);

    
    if($nom && $postnom && $prenom && $age > 0) {
        $stmt = $db->prepare("INSERT INTO etudiant (nom, postnom, prenom, age) VALUES (:nom, :postnom, :prenom, :age)");
        try {
            $stmt->execute([
                'nom' => $nom,
                'postnom' => $postnom,
                'prenom' => $prenom,
                'age' => $age
            ]);

          
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            die("Erreur lors de l'inscription : " . $e->getMessage());
        }
    } else {
        $error = "Veuillez remplir tous les champs correctement.";
    }
}
?>

<body>
<div class="container mt-4">

    <a href="index.php" class="btn btn-primary mb-3">Liste des étudiants</a>

    <h2 class="mb-4">Inscription d'un étudiant</h2>

    <?php if(isset($error)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form action="inscription.php" method="POST">

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" name="nom" id="nom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="postnom" class="form-label">Postnom</label>
            <input type="text" name="postnom" id="postnom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" name="prenom" id="prenom" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Âge</label>
            <input type="number" name="age" id="age" class="form-control" min="1" required>
        </div>

        <div>
            <input type="submit" name="inscrire" value="S'inscrire" class="btn btn-success">
        </div>

    </form>
</div>

<?php include("includes/footer.php"); ?>