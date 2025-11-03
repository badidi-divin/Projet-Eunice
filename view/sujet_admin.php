<?php 
    session_start();
    require_once('../bdd/connexion.php');
    require_once('../model/sujet.php');
    require_once('../model/insert-sujet.php');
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
                                    <h3>Sujet de defenses</h3>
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
                         <h1 style="color:white;font-size: 16px !important;letter-spacing: 0.2em"><i class="fa fa-product-hunt"></i> LISTE DES SUJETS<span class="table-project-n"></span>
                                </div>
                        <div class="sparkline13-list">
                            <div class="sparkline13-graph">
                                <div class="datatable-dashv1-list custom-datatable-overright">
                                    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
                                        data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" class="table table-striped">
                                        <thead class="gradient-ohhappiness" style="font-weight:bold;font-size:10px;">
                                            <tr>
                                                <th>CODE</th><th>SUJET</th><th>ETUDIANT</th><th>ETAT</th><th>DATES</th><th>OPERATION</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while ($et=$ps->fetch()){?>
                                            <tr>
                                                <td><?php  echo($et['id'])?></td>
                                                <td><?php  echo($et['titre']) ?></td>
                                                <td><?php  echo($et['etudiant'])?></td>
                                                <td><?php  
                                                    if ($et['etat']=="valider") {
                                                        ?>
                                                        <p style="color:green;"><?= $et['etat']; ?></p>
                                                        <?php
                                                    }else if($et['etat']=="en cours"){
                                                         ?>
                                                        <p style="color:black;background-color:yellow;"><?= $et['etat']; ?></p>
                                                        <?php
                                                    }else{
                                                        ?>
                                                        <p style="color:white;background-color:red;"><?= $et['etat']; ?></p>
                                                        <?php 
                                                    } ?></td>
                                                <td><?php  echo($et['dates'])?></td>
                                                <td>
                                                    <a href="./Edit-memoire_admin.php?id=<?php echo($et['id'])?>" class="btn btn-primary">Editer</a>
                                                    <a onclick="return confirm('Etes-vous sûre...?');" href="../model/supprimer-sujet.php?id=<?php echo($et['id'])?>" class="btn btn-danger">Supprimer</a>
                                           
                                            </td>
                                                        </tr>   
                                                <?php } ?>  
                                        </tbody>
                                            
                                    </table>
                                                                                                  
                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
<!-- Fin -->
  <!-- Modal -->
<div class="modal fade" id="completeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLabel">Ajout Sujet</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <?php
            if (!empty($errors)):
            ?>
            <div class="alert alert-danger">
                <p></p>
                <ul>
                    <?php foreach($errors as $error):?>
                    <li><?= $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php endif; ?>
        <form method="post" action="">
            <div class="form-group">
                <label for="completeemail">Sujet:</label>
                <input type="text" class="form-control" name="sujet"  required="required"  placeholder="Entrer le Sujet"/>    
            </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-success" name="envoie">Enregistrer</button>
        <button type="button" class="btn btn-danger" data-dismiss="modal">Fermer</button>
      </div>
    </form>
    </div>
  </div>
</div>
<!-- Fin  Modal -->
<!-- JS -->

    <!-- data table JS data table JS
        ============================================ -->


<!-- Fin  Modal -->
<?php require_once('footer2.php'); ?>
<script src="js/app/produit-process.js"></script>
<script src="js/data-table/bootstrap-table.js"></script>
<script src="js/data-table/tableExport.js"></script>
<script src="js/data-table/data-table-active.js"></script>
<script src="js/data-table/bootstrap-table-editable.js"></script>
<script src="js/data-table/bootstrap-editable.js"></script>
<script src="js/data-table/bootstrap-table-resizable.js"></script>
<script src="js/data-table/colResizable-1.5.source.js"></script>
<script src="js/data-table/bootstrap-table-export.js"></script>
<script src="js/scrollbar/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="js/scrollbar/mCustomScrollbar-active.js"></script>
</body>
</html>