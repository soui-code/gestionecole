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
                    Liste niveaux</a>
            </li>
            <li class="active">
                <a href="add_niveau.php">
                    
                    <span class="glyphicon glyphicon-plus" aria-hidden="true"></span>
                    Nouveau niveau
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
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                       $i=0;
                       $niveaux = getAll('niveau','lib_niv');
                    //    boucle tableau
                       foreach ($niveaux as $niveau) {
                        $i++;
                    ?>
                    <tr>
                        <td><?=$i?></td>
                        <td><?=($niveau['lib_niv'])?></td>
                        <td><?=($niveau['lib_niv_court'])?></td>
                        <td>
                            <a href="update_niveau.php?id_niv=<?=$niveau['id_niv']?>" class="btn btn-info">
                                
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