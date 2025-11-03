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
    require_once('include/sidebar.php');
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
                    <a class="Warning Warning-color mg-b-10" href="#" data-toggle="modal" data-target="#completeModal" style="font-weight: bolder; letter-spacing: 0.1em;"><i class="fa fa-plus-square"></i> Ajouter</a>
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
                                <div class="datatable-dashv1-list custom-datatable-overright" id="displayDataTable">
                                                              
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Fin -->
<!-- Modal Edition-->
<div class="modal fade" id="UpdateModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLabel">Edition</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="form-group">
            
                <input type="hidden" class="form-control" id="matricule_edit"/>
            </div>
            <div class="form-group">
                <label for="completename">Code:</label>
                <input type="text" class="form-control" id="code_edit"  required="required" placeholder="Entrer le code" />
            </div>
            <div class="form-group">
                <label for="completeemail">Titre:</label>
                <input type="text" class="form-control" id="titre_edit"  required="required"/>    
              </div>
            <div class="form-group">
                <label for="completemobile">Auteur(s):</label>
                <input type="text" class="form-control" id="auteur_edit" placeholder="Auteur" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Maison d'Edition:</label>
                <input type="text" class="form-control" id="maison_edit" placeholder="Maison d'edition" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Ville:</label>
                <input type="text" class="form-control" id="ville_edit" placeholder="Maison d'edition" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Date de la Publication:</label>
                <input type="date" class="form-control" id="date_edit" placeholder="date" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Emplacement du livre:</label>
                <input type="text" class="form-control" id="emplacement_edit" placeholder="Entrer l'adresse Complète"  />
            </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onclick="updateDetails()">Editer</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
        <input type="hidden" id="hiddendata">
      </div>
    </div>
  </div>
</div>
        
    </div>
  <!-- Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLabel">Ajout Ouvrage</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
            <div class="form-group">
                <label for="completename">Code:</label>
                <input type="text" class="form-control" id="code"  required="required"  placeholder="Entrer le code"/>
            </div>
            <div class="form-group">
                <label for="completeemail">Titre:</label>
                <input type="text" class="form-control" id="titre"  required="required"  placeholder="Entrer le Titre"/>    
              </div>
            <div class="form-group">
                <label for="completemobile">Auteur(s):</label>
                <input type="text" class="form-control" id="auteur" placeholder="Auteur" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Maison d'Edition:</label>
                <input type="text" class="form-control" id="maison" placeholder="Maison d'edition" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Ville:</label>
                <input type="text" class="form-control" id="ville" placeholder="Maison d'edition" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Date de la Publication:</label>
                <input type="date" class="form-control" id="dates" placeholder="date" required="required"/>
            </div>
            <div class="form-group">
                <label for="completemobile">Emplacement du livre:</label>
                <input type="text" class="form-control" id="emplacement" placeholder="Entrer l'adresse Complète" required="required"  value="vide" />
            </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-success" onclick="adduser()">Enregistrer</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
      </div>
    </div>
  </div>
</div>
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
        var displayData="true";
        $.ajax({
            url:"../model/display-livre.php",
            type:'post',
            data:{
                displaySend:displayData
            },
            success:function(data,status){
                $('#displayDataTable').html(data);
            }
        });
    }
     //  --------------------Fin Chargement des données dans -------------
        function adduser(){
        var answer1=$('#code').val();
        var answer2=$('#titre').val();
        var answer3=$('#auteur').val();
        var answer4=$('#maison').val();
        var answer5=$('#ville').val();
        var answer6=$('#dates').val();
        var answer7=$('#emplacement').val();

        $.ajax({
            url:"../model/insert-livre.php",
            type:'post',
            data:{
                answer1Send:answer1,
                answer2Send:answer2,
                answer3Send:answer3,
                answer4Send:answer4,
                answer5Send:answer5,
                answer6Send:answer6,
                answer7Send:answer7,
            },
            
            success:function(data,status){
                //Function to display data
                //console.log(status);
                swal("Enregistrement effectué avec succès  !!","Patientez s'il vous plaît...", "success");
                    $('.swal-button').click(function(){
                        $('#code').val('');
                        $('#titre').val('');
                        $('#auteur').val('');
                        $('#maison').val('');
                        $('#ville').val('');
                        $('#dates').val('');
                        $('#emplacement').val('');
                        //$('#completeModal').modal('hide');
                        displayData();
                })
               
                }
            });
        
        
    }
    // Delete record
    function DeleteUser(deleteid){
        $.ajax({
            url:"../model/delete-livre.php",
            type:'post',
            data:{
                deletesend:deleteid
            },
                success:function(data,status){
                swal("Suppression effectuée avec succès  !!","Patientez s'il vous plaît...", "success");

                $('.swal-button').click(function(){
                    displayData();
                    $('#completeModal').modal('hide');
                })

            }
        });
    }
//    ---------------------------------Edition des données----------------- ///
    function GetDetails(updateid){
        $('#hiddendata').val(updateid);

        $.post("../model/update-livre.php",{updateid:updateid},function(data,status){
            var userid=JSON.parse(data);
            $('#code_edit').val(userid.code);
            $('#titre_edit').val(userid.titre);
            $('#auteur_edit').val(userid.auteur);
            $('#maison_edit').val(userid.edition);
            $('#ville_edit').val(userid.ville);
            $('#date_edit').val(userid.date_publication);
            $('#emplacement_edit').val(userid.emplacement);
        });
        $('#UpdateModal').modal("show");
    }
    // ------Modification des données--------
    function updateDetails(){
        var code_edit=$('#code_edit').val();
        var titre_edit=$('#titre_edit').val();
        var auteur_edit=$('#auteur_edit').val();
        var maison_edit=$('#maison_edit').val();
        var ville_edit=$('#ville_edit').val();
        var date_edit=$('#date_edit').val();
        var emplacement_edit=$('#emplacement_edit').val();
        var hiddendata=$('#hiddendata').val();

        $.post("../model/update-livre.php",{
            code_edit:code_edit,
            titre_edit:titre_edit,
            auteur_edit:auteur_edit,
            maison_edit:maison_edit,
            ville_edit:ville_edit,
            date_edit:date_edit,
            emplacement_edit:emplacement_edit,
            hiddendata:hiddendata
        },function(data,status){
            swal("Modification effectuée avec succès  !!","Patientez s'il vous plaît...", "success");
                $('.swal-button').click(function(){
                    $('#UpdateModal').modal('hide');
                    displayData();
                    
                })
        });
    }
    </script>
</body>
</html>