

<?php
include("includes/bd.php");

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    if($id > 0){

        try{

            $req = $db->prepare("DELETE FROM etudiant WHERE id = :id");

            $req->execute([
                "id"=>$id
            ]);

            header("Location: index.php");
            exit();

        }catch(PDOException $e){

            echo "Erreur : ".$e->getMessage();

        }

    }

}else{

    header("Location: index.php");
}
?>