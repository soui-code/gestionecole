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
        <h1>ANNEE ACADEMIQUE</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="#"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste année academique</a>
            </li>
            <li class="active">
                <a href="add_annee.php">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouvelle année
                </a>
            </li>
        </ol>
        <hr>
        
        <div class="table-responsive">
            <table class="table table-hover" id="myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Libellé</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody> 
                    <?php
                       $i=0;
                       $annees = getAll('annee','libelle_an');
                    //    boucle tableau
                       foreach ($annees as $annee) {
                        $i++;
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=($annee['libelle_an']-1).' - '.$annee['libelle_an']?></td>
                        <td>
                            <?php if ($annee['etat_an'] == 0) { ?>
                                <a href="<?=$annee['id_an']?>" class="btn btn-danger btn_activer">
                                    Activer
                                </a>
                            <?php }else{ ?>
                                <a href="" class="btn btn-success">
                                    Desactiver
                                </a>
                            <?php  } ?>
                            &nbsp;
                            <a class="btn btn-info" href="Update_annee.php?id_an=<?=$annee['id_an']?>">
                                
                                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>&nbsp;
                                Modifier
                                
                            </a>
                            
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
        
        
       </div>
       <?php include './include/pieds_de_page.php' ?>
       <!-- pieds de page-->