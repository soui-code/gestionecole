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
        <h1>CLASSES</h1>
        
        <ol class="breadcrumb">
            <li>
                <a href="classe.php"> 
                <span class="glyphicon glyphicon-list" aria-hidden="true"></span>
                    Liste des classes</a>
            </li>
            <li class="active">
                <a href="add_classe.php">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouvelle classe
                </a>
            </li>
        </ol>
        <hr>
        
        <div class="table-responsive">
            <table class="table table-hover" id="myTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Libellé classe</th>
                        <th>Filière</th>
                        <th>Niveau</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                       $i=0;
                       $classes = getAllClasse();
                    //    boucle tableau
                       foreach ($classes as $classe) {
                        $i++;
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=($classe['lib_classe'])?></td>
                        <td><?=($classe['lib_fil_court'])?></td>
                        <td><?=($classe['lib_niv_court'])?></td>
                        <td>
                            <a href="update_classe.php?id_classe=<?=$classe['id_classe']?>" class="btn btn-info">
                                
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