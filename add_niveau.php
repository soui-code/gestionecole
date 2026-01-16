<!-- head du document -->
<?php include './include/head.php' ?>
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
        <!-- Formulaire d'enregistrement de filiere -->
         <form action="" method="post">
            <div class="row">
                
                <div class="col-md-8">
                    <label for="lib_niv">Libellé <strong class="text-danger">*</strong></label>
                    <input type="text" name="lib_niv" id="lib_niv" class="form-control" required> 
                </div>
                <div class="col-md-4">
                    <label for="lib_niv_court">Libellé court <strong class="text-danger">*</strong></label>
                    <input type="text" name="lib_niv_court" id="lib_niv_court" class="form-control" required>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <button type="submit" name="btnAddNiveau" class="btn btn-info">
                        
                        <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                            Enregistrer
                    </button>
                </div>
            </div>
         </form>
         <?php
            if (isset($_POST['btnAddNiveau']) ) {
                // recuperation des champs
                $lib_niv = htmlspecialchars($_POST['lib_niv']);
                $lib_niv_court = htmlspecialchars($_POST['lib_niv_court']);
                // verification de champs
                if (empty($lib_niv)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libelle du niveau !</h3>";
                }elseif (empty($lib_niv_court)) {
                    echo "<h3 class='text-danger'>Veuillez saisir le libelle court du niveau !</h3>";
                }elseif (count(getOne('niveau','lib_niv',$lib_niv_court))>0) {
                    echo "<h3 class='text-danger'>$lib_niv existe déjà !</h3>";
                }
                elseif (count(getOne('niveau','lib_niv_court',$lib_niv_court))>0) {
                    echo "<h3 class='text-danger'>$lib_niv_court existe déjà !</h3>";
                }
               else{
                    $add = add_niveau($lib_niv,$lib_niv_court);
                    if ($add) { 
                        echo "<h3 class='text-success'>Niveau enregistré avec succès !</h3>";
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
   
    
