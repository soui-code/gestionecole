<!-- head du document -->
<?php
 
include './include/head.php' ;
$id_an=$_GET['id_an'];
 $annee=getOne('annee','id_an',$id_an);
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
        <h1>ANNEE ACADEMIQUE</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="#"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste année academique</a>
            </li>
            <li class="text-danger">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouvelle année
            </li>
        </ol>
        <hr>
        <!-- Formulaire d'enregistrement d'année -->
         <form action="" method="post">
            <div class="row">
                <div class="col-md-12">
                    <label for="libelle">Année academique <strong class="text-danger">*</strong></label>
                    <input type="text" name="libelle" id="libelle" class="form-control" value="<?=@$annee['libelle_an']?>" minlength="4" maxlength="4">
                    <input type="hidden" name="id_an" value="<?=@$annee['id_an']?>">
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <button type="submit" name="btnUpdateAnnee" class="btn btn-info">
                        
                        <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                            Modifier
                    </button>
                </div>
            </div>
         </form>
         <?php
            if (isset($_POST['btnUpdateAnnee']) ) {
                // recuperation des champs
                $annee = htmlspecialchars($_POST['libelle']);
                $id_an = htmlspecialchars($_POST['id_an']);
                // verification de champs
                if (empty($annee)) {
                    echo "<h3 class='text-danger'>Veuillez entrer une année académique !</h3>";
                }elseif (!ctype_digit($annee) || mb_strlen($annee) != 4) {
                    echo "<h3 class='text-danger'>Veuillez entrer une année académique de 4 chiffres !</h3>";
                }else{
                    $update = update_annee($id_an,$annee);
                    if ($update) { 
                        echo "<script>
                             alert('Année académique modifiée avec succès !');
                             window.location.href='annee.php';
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
   
    
