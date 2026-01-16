<!-- head du document -->
<?php include './include/head.php';
$id_niv=@$_GET['id_niv'];
$niveau=getOne('niveau','id_niv',$id_niv);
?>
<body>
    <!-- bare de navigation -->
<?php include './include/nav.php' ?>
    <!-- Le corps de la page -->
    <div class="container-fluid">
       <!-- cote gauche -->
       <?php include './include/menu.php' ?>
       <!-- cote droit -->
       <div class="col-md-9">
        <h1>NIVEAUX</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="niveau.php"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste niveau</a>
            </li>
            <li class="text-danger">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouveau niveau
            </li>
        </ol>
        <hr>
        <!-- Formulaire d'enregistrement de niveau -->
         <form action="" method="post">
            <div class="row">
               
                <div class="col-md-8">
                    <label for="lib_fil">Libellé <strong class="text-danger">*</strong></label>
                    <input type="hidden" name="id_niv" id="id_niv" class="form-control" required value="<?=@$niveau['id_niv']?>"> 
                    <input type="text" name="lib_niv" id="lib_niv" class="form-control" required value="<?=@$niveau['lib_niv']?>"> 
                </div>
                <div class="col-md-4">
                    <label for="lib_niv_court">Libellé court <strong class="text-danger">*</strong></label>
                    <input type="text" name="lib_niv_court" id="lib_niv_court" class="form-control" required value="<?=@$niveau['lib_niv_court']?>">
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <button type="submit" name="btnUpdateNiveau" class="btn btn-info">
                        
                        <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                            Modifier
                    </button>
                </div>
            </div>
         </form>
         <?php
            if (isset($_POST['btnUpdateNiveau']) ) {
                // recuperation des champs
                $lib_niv = htmlspecialchars($_POST['lib_niv']);
                $id_niv = htmlspecialchars($_POST['id_niv']);
                $lib_niv_court = htmlspecialchars($_POST['lib_niv_court']);
                $single_lib = getOne('niveau','lib_niv',$lib_niv);
                $single_lib_court = getOne('niveau','lib_niv_court',$lib_niv_court);
                // verification de champs
                if (empty($lib_niv)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libellé du niveau !</h3>";
                }elseif (empty($lib_niv_court)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libellé court du niveau !</h3>";
                }elseif (count($single_lib)>0 && $single_lib["id_niv"]!=$id_niv) {
                    echo "<h3 class='text-danger'>$lib_niv existe déjà !</h3>";
                }
                elseif (count($single_lib_court)>0 && $single_lib_court["id_niv"]!=$id_niv) {
                    echo "<h3 class='text-danger'>$lib_niv_court existe déjà !</h3>";
                }
               else{
                    $update = update_niveau($id_niv,$lib_niv,$lib_niv_court);
                    if ($update) { 
                        echo "<script>
                          alert('Niveau modifié avec succès !');
                          window.location.href='niveau.php';
                        </script>";
                    }else {
                        echo "<h3 class='text-danger'>Modification echouée !</h3>";
                    }
                }
            }
         ?>
       </div>
    </div>
    <?php include './include/pieds_de_page.php' ?>
       <!-- pieds de page-->
   
    
