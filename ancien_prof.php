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
        <h1>FORMULAIRE D'ENREGISTREMENT</h1>
        
        <?php include 'include/menu_professeur.php';?>
        <hr>
        
        <div class="container-fluid">
            <form action="" method="post">
                    <!-- info enseignant -->
                    <h4>MODIFICATION DES INFORMATIONS SUR L'ENSEIGNANT</h4>
                    <hr>
                    <div class="row">

                    <!-- <div class="col-md-12">
                            <label for="id_prof">Identifiant : <strong class="text-danger">*</strong></label>
                            <input type="text" name="id_prof" id="id_prof" class="form-control" required>
                        </div> -->
                        <!-- <div class="col-md-3">
                            <label for="nom_prof">Nom : <strong class="text-danger">*</strong></label>
                            <input type="text" name="nom_prof" id="nom_prof" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="prenom_prof">Prénoms : <strong class="text-danger">*</strong></label>
                            <input type="text" name="prenom_prof" id="prenom_prof" class="form-control" required>
                        </div> -->
                    </div>
                    <br>
                    <div class="row">
                    <div class="col-md-6">
                            <label for="email_prof">Email  : <strong class="text-danger">*</strong></label>
                            <input type="email" name="email_prof" id="email_prof" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label for="tel_prof">Téléphone : <strong class="text-danger">*</strong></label>
                            <input type="text" name="tel_prof" id="tel_prof" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label for="password_prof">Mot de passe d'enregistrement : <strong class="text-danger">*</strong></label>
                            <input type="password" name="password_prof" id="password_prof" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <!-- <div class="row">
                        <div class="col-md-4">
                            <label for="domicile_etudiant">Domicile etudiant : <strong class="text-danger">*</strong></label>
                            <input type="text" name="domicile_etudiant" id="domicile_etudiant" class="form-control" required>
                        </div>
                        <div class="col-md-5">
                            <label for="nom_tuteur">Nom tuteur : </label>
                            <input type="text" name="nom_tuteur" id="nom_tuteur" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="tel_tuteur">Téléphone du tuteur : </label>
                            <input type="text" name="tel_tuteur" id="tel_tuteur" class="form-control">
                        </div>
                    </div> -->
                    
                </div>
                <!-- Bloc filière,niveau,classe,scolarite -->
                <!-- <div class="bloc_filiere_niveau_classe_scolarite">
                    <h4>Filière,niveau,classe et scolarite</h4>
                <div class="row">
                        <div class="col-md-6">
                            <label for="filiere">Filières : <strong class="text-danger">*</strong></label>
                            <select name="filiere" id="filiere" class="form-control" required>
                            <?= selectFiliere('')?>
                            </select>
                        </div>
                        <div class="col-md-6">
                        <label for="niveau">Niveau : <strong class="text-danger">*</strong></label>
                            <select name="niveau" id="niveau" class="form-control" required>
                            <?= selectNiveau('')?>
                            </select>
                        </div>
                    </div>
                </div> -->
            </form>
            
        </div>
        
        
       </div>
       <?php include './include/pieds_de_page.php' ?>
       <!-- pieds de page-->