<!-- head du document -->
<?php include './include/head.php';
$id_fil=@$_GET['id_fil'];
$filiere=getOne('filiere','id_fil',$id_fil);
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
        <h1>FILIERES</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="filiere.php"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste filieres</a>
            </li>
            <li class="text-danger">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouvelle filiere
            </li>
        </ol>
        <hr>
        <!-- Formulaire d'enregistrement de filiere -->
         <form action="" method="post">
            <div class="row">
                <div class="col-md-3">
                    <label for="type_filiere">Type filiere <strong class="text-danger">*</strong></label>
                    <select  name="type_filiere" id="type_filiere" class="form-control" required>
                        <?= selectTypeFiliere(@$filiere['type_filiere'])?>
                     </select>
                </div>
                <div class="col-md-7">
                    <label for="lib_fil">Libellé <strong class="text-danger">*</strong></label>
                    <input type="hidden" name="id_fil" id="id_fil" class="form-control" required value="<?=@$filiere['id_fil']?>"> 
                    <input type="text" name="lib_fil" id="lib_fil" class="form-control" required value="<?=@$filiere['lib_fil']?>"> 
                </div>
                <div class="col-md-2">
                    <label for="lib_fil_court">Libellé court <strong class="text-danger">*</strong></label>
                    <input type="text" name="lib_fil_court" id="lib_fil_court" class="form-control" required value="<?=@$filiere['lib_fil_court']?>">
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <button type="submit" name="btnUpdateFiliere" class="btn btn-info">
                        
                        <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                            Modifier
                    </button>
                </div>
            </div>
         </form>
         <?php
            if (isset($_POST['btnUpdateFiliere']) ) {
                // recuperation des champs
                $lib_fil = htmlspecialchars($_POST['lib_fil']);
                $id_fil = htmlspecialchars($_POST['id_fil']);
                $lib_fil_court = htmlspecialchars($_POST['lib_fil_court']);
                $type_filiere = htmlspecialchars($_POST['type_filiere']);
                $single_lib = getOne('filiere','lib_fil',$lib_fil);
                $single_lib_court = getOne('filiere','lib_fil_court',$lib_fil_court);
                // verification de champs
                if (empty($lib_fil)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libelle de la filière !</h3>";
                }elseif (empty($lib_fil_court)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libelle court de la filière !</h3>";
                }elseif (empty($type_filiere)) {
                    echo "<h3 class='text-danger'>Veuillez choisir le type de la filière !</h3>";
                }elseif (count($single_lib)>0 && $single_lib["id_fil"]!=$id_fil) {
                    echo "<h3 class='text-danger'>$lib_fil existe déjà !</h3>";
                }
                elseif (count($single_lib_court)>0 && $single_lib_court["id_fil"]!=$id_fil) {
                    echo "<h3 class='text-danger'>$lib_fil_court existe déjà !</h3>";
                }
               else{
                    $update = update_filiere($id_fil,$lib_fil,$lib_fil_court,$type_filiere);
                    if ($update) { 
                        echo "<script>
                          alert('Filière modifiée avec succès !');
                          window.location.href='filiere.php';
                        </script>";
                    }else {
                        echo "<h3 class='text-danger'>Enregistrement echoué !</h3>";
                    }
                }
            }
         ?>
       </div>
    </div>
    <?php include './include/pieds_de_page.php' ?>
       <!-- pieds de page-->
   
    
