<!-- head du document -->
<?php include './include/head.php';
$id_classe=@$_GET['id_classe'];
$classe=getOne('classe','id_classe',$id_classe);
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
        <h1>CLASSES</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="classe.php"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste classe</a>
            </li>
            <li class="text-danger">
                    
                    <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                Modification de classe
            </li>
        </ol>
        <hr>
        <!-- Formulaire d'enregistrement de niveau -->
        <form action="" method="post">
            <div class="row">
                <div class="col-md-7">
                    <label for="filiere">Filiere <strong class="text-danger">*</strong></label>
                    <select  name="filiere" id="filiere" class="form-control" required>
                        <?= selectFiliere(@$classe['filiere'])?>
                     </select>
                </div>
                <div class="col-md-5">
                    <label for="niveau">Niveau <strong class="text-danger">*</strong></label>
                    <select  name="niveau" id="niveau" class="form-control" required>
                        <?= selectNiveau(@$classe['niveau'])?>
                     </select>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-12">
                    <label for="lib_classe">Libellé de la classe <strong class="text-danger">*</strong></label>
                    <input type="text" name="lib_classe" id="lib_classe" class="form-control" value="<?=@$classe['lib_classe']?>" required>
                    <input type="hidden" name="id_classe" id="id_classe" class="form-control" value="<?=@$classe['id_classe']?>" required>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <button type="submit" name="btnUpdateClasse" class="btn btn-info">
                        
                        <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                            Enregistrer
                    </button>
                </div>
            </div>
         </form>
         <?php
            if (isset($_POST['btnUpdateClasse']) ) {
                // recuperation des champs
                $lib_classe = htmlspecialchars($_POST['lib_classe']);
                $filiere = htmlspecialchars($_POST['filiere']);
                $niveau = htmlspecialchars($_POST['niveau']);
                $id_classe = htmlspecialchars($_POST['id_classe']);
                $single_lib = getOne('classe','lib_claase',$lib_classe);
                // verification de champs
                if (empty($filiere)) {
                    echo "<h3 class='text-danger'>Veuillez choisir une filière !</h3>";
                }elseif (empty($niveau)) {
                    echo "<h3 class='text-danger'>Veuillez choisir un niveau !</h3>";
                }elseif (empty($lib_classe)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libelle de la classe !</h3>";
                }
                elseif (count($single_lib)>0 && $single_lib['id_classe']!=$id_classe) {
                    echo "<h3 class='text-danger'>$lib_classe existe déjà !</h3>";
                }
               else{
                    $update = update_classe($id_classe,$lib_classe,$filiere,$niveau);
                    if ($update) { 
                        echo "<script>
                          alert('Classe modifiée avec succès !');
                          window.location.href='classe.php';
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
   
    
