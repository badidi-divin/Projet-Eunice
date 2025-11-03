<?php
    //------------Connexion --------------
    $con=new mysqli('localhost','root','','isptkin_bibliotheque');
    if (!$con) {
        die(mysqli_error($con));
    }
    //------------Connexion Fin--------------

    if (isset($_POST['updateid'])) {

        $user_id=$_POST['updateid'];
        $sql="select * from `ouvrage` where id=$user_id";
        $result=mysqli_query($con,$sql);
        $response=array();
        while($row=mysqli_fetch_assoc($result)){
            $response=$row;
        }
        echo json_encode($response);
    }else{
        $response['status']=200;
        $response['message']="Invalid or data not found";
    }
    // ------------------------Modification des données------------------------
    if (isset($_POST['hiddendata'])) {
        $uniqueid=$_POST['hiddendata'];
        $code_edit=$_POST['code_edit'];
        $titre_edit=$_POST['titre_edit'];
        $auteur_edit=$_POST['auteur_edit'];
        $edition_edit=$_POST['maison_edit'];
        $ville_edit=$_POST['ville_edit'];
        $date_edit=$_POST['date_edit'];
        $emplacement_edit=$_POST['emplacement_edit'];
        $sql="update `ouvrage` set code='$code_edit',titre='$titre_edit',auteur='$auteur_edit',edition='$edition_edit',ville='$ville_edit',date_publication='$date_edit',emplacement='$emplacement_edit' where id=$uniqueid";
        $result=mysqli_query($con,$sql);
    }