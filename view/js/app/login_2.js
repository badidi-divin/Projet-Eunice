  $(document).ready(function(e){

    function show_message(etat,msg){
      if(etat==="1"){
        $('.alert-mg-b').removeClass('is-no-visible');
        $('.alert-mg-b').addClass('is-visible');
        $('.message-mg-rt').append(msg);
      }else{
        $('.alert-mg-b').removeClass('is-visible');
        $('.alert-mg-b').addClass('is-no-visible');
      }
    }
                          
            $('#cnx').click(function(e){
            
            e.preventDefault();

                var VNomUt = $('#NomUt').val();


            if(VNomUt ==''){ 
            show_message('1','<strong>Erreur !</strong> Veillez remplir le champ Matricule, veuillez SVP les remplir.');
            }
            else if(VNomUt ==''){ 
            show_message('1','<strong>Erreur !</strong> Veuillez fournir le nom  d\'ulisateur. ');
            }
            
            else{
                 show_message('2','');
               $.get("../model/login-traitement_2.php?User="+VNomUt, {}, function(data){

                    if(data.message === "OK"){
                      
                      $('#UserInfos').empty().append(data.user);

                      swal("Bienvenue ! "+data.user, "", "success");

                       $('.swal-button').click(function(){
                              location.href='tableau-de-bord_2.php';
                        })
                     } 
                    else{
                      
                     swal("Connexion Impossible !!", "Veuillez fournir les identifiants correct SVP.", "error");
                       // $('#success').attr('color','red');
                       $('#NomUt').val('');
                        $('#Pwd').val('');
                        
                       } 
                         
               },'json')
              }                
                });

             $('#reset').click(function(){
            
                var VNomUt = $('#NomUt').val('');
                var VPwd = $('#Pwd').val('');
                $('.alert-success').empty();
                $('#NomUt').focus();
                });
        
             
              $('.btn_log').click(function(){
      

                 });

         }); 