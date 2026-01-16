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
        <h1>INSCRIPTION</h1>
        
        <?php include 'include/menu_etudiant.php';?>
        <hr>
        <div id="result"></div>
        <div class="container-fluid">
            <form action="" method="post" id="frmEnregistrerEtudiant">
                <input type="hidden" value="1" name="btnSuivant">
                <!-- Bloc année,statut,etudiant -->
                <div class="bloc_annee_statut_etudiant">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="annee">Année academique : <strong class="text-danger">*</strong></label>
                            <select name="annee" id="annee" class="form-control" required>
                            <?= selectAnnee('')?>
                            </select>
                        </div>
                        <div class="col-md-6">
                        <label for="statut">Statut : <strong class="text-danger">*</strong></label>
                            <select name="statut" id="statut" class="form-control" required>
                            <?= selectStatut('')?>
                            </select>
                        </div>
                    </div>
                    <!-- info etudiant -->
                    <h4>INFORMATION DE L'ETUDIANT</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <label for="nom_etudiant">Nom : <strong class="text-danger">*</strong></label>
                            <input type="text" name="nom_etudiant" id="nom_etudiant" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label for="prenom_etudiant">Prénoms : <strong class="text-danger">*</strong></label>
                            <input type="text" name="prenom_etudiant" id="prenom_etudiant" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label for="date_naiss">Date de naissance : <strong class="text-danger">*</strong></label>
                            <input type="date" name="date_naiss" id="date_naiss" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="lieu_naiss">Lieu de naissance : <strong class="text-danger">*</strong></label>
                            <input type="text" name="lieu_naiss" id="lieu_naiss" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="email_etudiant">Email de l'etudiant : <strong class="text-danger">*</strong></label>
                            <input type="email" name="email_etudiant" id="email_etudiant" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="tel_etudiant">Téléphone de l'etudiant : <strong class="text-danger">*</strong></label>
                            <input type="text" name="tel_etudiant" id="tel_etudiant" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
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
                    </div>
                    <h4>INFORMATION PARENTS</h4>
                    <hr>
                    <div class="row">
                        <div class="col-md-5">
                            <label for="nom_pere">Nom & Prénoms du père : <strong class="text-danger">*</strong> </label>
                            <input type="text" name="nom_pere" id="nom_pere" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="tel_pere">Téléphone du père : </label>
                            <input type="text" name="tel_pere" id="tel_pere" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="profession_pere">Profession du père : <strong class="text-danger">*</strong> </label>
                            <input type="text" name="profession_pere" id="profession_pere" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-5">
                            <label for="nom_mere">Nom & Prénoms de la mère : <strong class="text-danger">*</strong> </label>
                            <input type="text" name="nom_mere" id="nom_mere" class="form-control" required>
                        </div>
                        <div class="col-md-4">
                            <label for="tel_mere">Téléphone de la mère : </label>
                            <input type="text" name="tel_mere" id="tel_mere" class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label for="profession_mere">Profession de la mère : <strong class="text-danger">*</strong> </label>
                            <input type="text" name="profession_mere" id="profession_mere" class="form-control" required>
                        </div>
                    </div>
                    <br>
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <a class="btn-info btn btnSuivant1">
                                <span class="glyphicon glyphicon-arrow-right" aria-hidden="true"></span>
                                &nbsp;Suivant
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Bloc filière,niveau,classe,scolarite -->
                <div class="bloc_filiere_niveau_classe_scolarite">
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
                    <br>
                    <!-- classe et scolarité -->
                    <div class="classe_scolarite">
                    <div class="row">
                            <div class="col-md-6 bloc_classe">
                                <label for="selectClasse">Classe : <strong class="text-danger">*</strong></label>
                                <select name="classe" id="selectClasse" class="form-control" required></select>
                            </div>
                            <div class="col-md-6 bloc_scolarite">
                            <label for="scolarite">Scolarite : <strong class="text-danger">*</strong></label>
                                <input type="number" name="scolarite" id="scolarite" class="form-control" required>
                                <hr>
                               
                                <button class="btn btn-primary">
                                    
                                    <span class="glyphicon glyphicon-check" aria-hidden="true"></span>
                                    Enregistrer
                                </button>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
                        <a class="btn btn-danger btnPrecedant">
                                    
                                    <span class="glyphicon glyphicon-arrow-left" aria-hidden="true"></span>
                                    Page Precedante 
</a>
                        </div>
                    </div>
                </div>
                    
                  
                    
                </div>
            </form>
            
        </div>
        <?php 
        //   var_dump(getScolarite(2,1,5)['montant_sco']) ;
        ?>
        
        
       </div>
       <?php include './include/pieds_de_page.php' ?>
       <!-- pieds de page-->