<?php 
    include '../bdd/connexion.php';

if (isset($_POST['displaySend'])) {
    $table='              
    <table id="table" data-toggle="table" data-pagination="true" data-search="true" data-show-columns="true" data-show-pagination-switch="true" data-show-refresh="true" data-key-events="true" data-show-toggle="true" data-resizable="true" data-cookie="true"
    data-cookie-id-table="saveId" data-show-export="true" data-click-to-select="true" data-toolbar="#toolbar" class="table table-striped">
    <thead class="gradient-ohhappiness" style="font-weight:bold;font-size:10px;">
        <tr>
            <th>ID</th><th>CODE</th><th>TITRE</th><th>AUTEUR</th><th>EDITION</th><th>VILLE</th><th>DATE DE LA PUBLICATION</th><th>EMPLACEMENT</th><th>OPERATION</th>
        </tr>
    </thead>';
        $requete="SELECT * FROM ouvrage";                  
        $resultat=$connexion->query($requete);
        $number=1;

        while ($et=$resultat->fetch()){
        $id=$et['id'];
        $code=$et['code'];
        $titre=$et['titre'];
        $auteur=$et['auteur'];
        $edition=$et['edition'];
        $ville=$et['ville'];
        $date=$et['date_publication'];
        $emplacement=$et['emplacement'];
        $table.='<tr>

        <td>'.$number.'</td>
        <td>'.$code.'</td>
        <td>'.$titre.'</td>
        <td>'.$auteur.'</td>
        <td>'.$edition.'</td>
        <td>'.$ville.'</td>
        <td>'.$date.'</td>
        <td>'.$emplacement.'</td>
        <td>
            <button class="btn btn-primary" onclick="GetDetails('.$id.')"><span class="glyphicon glyphicon-pencil"></span></button>
            <button class="btn btn-danger" onclick="DeleteUser('.$id.')"><span class="glyphicon glyphicon-trash"></span></button>
        </td>
        </tr>';

        $number++;
    }
    $table.='</table>';
    echo $table;
}
   
              


?>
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
