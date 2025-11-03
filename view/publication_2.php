<?php 
    session_start();
    require_once('../bdd/connexion.php');
?>
<!doctype html>
<html class="no-js" lang="en">
<head>
  <?php require_once('header2.php')  ?>
</head>
<body>
    <?php
    require_once('include/sidebar_2.php');
   ?>
    <div class="all-content-wrapper">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="logo-pro">
                        <a href="#"></a>

                    </div>
                </div>
            </div>
        </div>
        <div class="header-advance-area" >
            <?php
                require_once 'include/connexion.php';
            ?>
            <!-- Mobile Menu end -->
        </div>
        <div class="header-advance-area">
         <div class="data-table-area mg-b-15" style="margin-left: 19px !important; font-size: 10px;">
            <div class="container-fluid" style="padding-top:60px;">
                <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                    <div class="breadcome-list single-page-breadcome" style="margin-bottom: -6px !important;">
                        <div class="row">
                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                <div class="breadcome-heading">
                                    <h3>Bibliothèque Numérique</h3>
                                </div>
                            </div>
                            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                            <div class="modal-area-button">
                        <!--a class="Primary mg-b-10" href="#" data-toggle="modal" data-target="#PrimaryModalblbgpro"><i class="fa fa-print"></i> Lancer une impression</a-->
                        
                    </div>
                            </div>
                        </div>
                    </div>
                    </div>
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                         <div class="main-sparkline13-hd" style="border-radius: 5px; padding: 9px 4px 1px 9px;background-color:#141F29;">
                         <h1 style="color:white;font-size: 16px !important;letter-spacing: 0.2em"><i class="fa fa-product-hunt"></i> LISTE DES OUVRAGES<span class="table-project-n"></span>
                                </div>
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright" id="displayDataTable2">
                                                              
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Fin -->

<!-- Fin  Modal -->
<!-- JS -->

    <!-- data table JS data table JS
        ============================================ -->


<!-- Fin  Modal -->
<?php require_once('footer2.php'); ?>
<script>
    // Pour charger directement le formulaire quand on click sur le bouton click
     //  --------------------Chargement des données dans -------------
     $(document).ready(function(){
        displayData();
    });
    function displayData(){
        var displayData2="true";
        $.ajax({
            url:"../model/display-livre2.php",
            type:'post',
            data:{
                displaySend:displayData2
            },
            success:function(data,status){
                $('#displayDataTable2').html(data);
            }
        });
    }
     
    </script>
</body>
</html>