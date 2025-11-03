<?php
    //------------Connexion --------------
    $con=new mysqli('localhost','root','','isptkin_bibliotheque');
    if (!$con) {
        die(mysqli_error($con));
    }
    //------------Connexion Fin--------------

    if (isset($_POST['updateid'])) {

        $user_id=$_POST['updateid'];
        $sql="select * from `etudiant` where id=$user_id";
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
        $matricule_edit=$_POST['matricule_edit'];
        $nom_edit=$_POST['nom_edit'];
        $option_edit=$_POST['option_edit'];
        $promotion_edit=$_POST['promotion_edit'];
        $telephone_edit=$_POST['telephone_edit'];
        $adresse_edit=$_POST['adresse_edit'];
        $sql="update `etudiant`set matricule='$matricule_edit',nom='$nom_edit',option='$option_edit',promotion='$promotion_edit',telephone='$telephone_edit',adresse='$adresse_edit' where id=$uniqueid";
        $result=mysqli_query($con,$sql);
    }