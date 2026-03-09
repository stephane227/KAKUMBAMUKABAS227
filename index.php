<?php
include("includes/bd.php"); 
include("includes/head.php"); 


if(isset($_POST["inscrire"])){
    $nom = trim($_POST['nom']);
    $postnom = trim($_POST['postnom']);
    $prenom = trim($_POST['prenom']);
    $age = intval($_POST['age']); 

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
        die("Erreur lors de l'insertion : " . $e->getMessage());
    }
}
?>

<body>
<div class="container mt-4">

   
    <a href="inscription.php" class="btn btn-primary mb-3">S'inscrire</a>

    <h1 class="mb-4">Liste des étudiants</h1>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>Nom</th>
                <th>Postnom</th>
                <th>Prénom</th>
                <th>Âge</th>
                <th>Actions</th> 
            </tr>
        </thead>
        <tbody>
            <?php
            
            $stmt = $db->prepare("SELECT * FROM etudiant ORDER BY nom ASC");
            $stmt->execute();
            $etudiants = $stmt->fetchAll();

            foreach($etudiants as $etudiant):
            ?>
            <tr>
                <td><?= htmlspecialchars($etudiant["nom"]) ?></td>
                <td><?= htmlspecialchars($etudiant["postnom"]) ?></td>
                <td><?= htmlspecialchars($etudiant["prenom"]) ?></td>
                <td><?= htmlspecialchars($etudiant["age"]) ?></td>
                <td>
                    <a href="modifier.php?id=<?= $etudiant['id'] ?>" class="btn btn-warning btn-sm">Modifier</a>
                    <a href="supprimer.php?id=<?= $etudiant['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Voulez-vous vraiment supprimer cet étudiant ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

<?php include("includes/footer.php"); ?>