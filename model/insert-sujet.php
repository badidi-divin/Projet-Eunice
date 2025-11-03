<?php
include '../bdd/connexion.php';
// Postage des données à partir d'Ajax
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
         $ps=$connexion->prepare("INSERT INTO sujet(titre,etudiant)VALUES(?,?)");
    //Pour bien recupere les données on crée un table de parametre
    $params=array($sujet,$_SESSION['user']);
    //Execution de la requête par leur paramètre en ordre 
    $ps->execute($params);

    ?>
            <script type="text/javascript">
                alert( "Enregistrement effectué avec succès");

                      window.open('./sujet.php','_self')
            </script>
            <?php

            exit(); 
    }

}
   