<?php
session_start();
require_once '../bdd/connexion.php';

if(!$_SESSION['user'])
{
    header('Location:../index.php');
}

if(isset($_GET['logout'])=="yes"){
        session_destroy();
        header("location:../index.php");
}
    
    