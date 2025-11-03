<?php
include '../bdd/connexion.php';
// Postage des données à partir d'Ajax
$requser=$connexion->prepare("SELECT * FROM sujet WHERE id=?");
    $requser->execute(array($_GET['id']));
    $userinfo=$requser->fetch();

 if (isset($_POST['envoie'])) {
    $sujet=$_POST['sujet'];
    $errors=array();
    // Vérification----
    $req=$connexion->prepare('SELECT id FROM sujet WHERE titre=?');
                    $req->execute([$_POST['sujet']]);
                    $user=$req->fetch();
                    if ($user) {
                        $errors['sujet']='Ce Sujet est déjà pris';
                    }
    if (empty($errors)) {
         $ps=$connexion->prepare("UPDATE sujet SET titre=?,etudiant=? WHERE id=?");
    //Pour bien recupere les données on crée un table de parametre
    $params=array($sujet,$_SESSION['user'],$_GET['id']);
    //Execution de la requête par leur paramètre en ordre 
    $ps->execute($params);

    ?>
            <script type="text/javascript">
                alert( "Modification effectuée avec succès");

                      window.open('./sujet.php','_self')
            </script>
            <?php

            exit(); 
    }

}
   