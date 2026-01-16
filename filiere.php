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
        <h1>FILIERES</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="#"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste des filieres</a>
            </li>
            <li class="active">
                <a href="add_filiere.php">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouvelle filiere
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
                        <th>Libellé court</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                       $i=0;
                       $filieres = getAllFiliere();
                    //    boucle tableau
                       foreach ($filieres as $filiere) {
                        $i++;
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=($filiere['lib_fil'])?></td>
                        <td><?=($filiere['lib_fil_court'])?></td>
                        <td><?=($filiere['lib_type_fil'])?></td>
                        <td>
                            <a href="update_filiere.php?id_fil=<?=$filiere['id_fil']?>" class="btn btn-info">
                                
                                <span class="glyphicon glyphicon-edit" aria-hidden="true"></span>
                                &nbsp; Modifier
                                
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