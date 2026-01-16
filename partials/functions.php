<?php

// connexion to database 

function getCon(){
    $user_name = 'root';
    $password = '';
    $db_name = 'gestionecole';
    $host = 'localhost';
    $url = 'mysql:host='.$host.';dbname='.$db_name;
    $con = null;
    try {
        $con = new PDO($url, $user_name, $password);
    } catch (\Throwable $th) {
        die('Erreur de connexion : '.$th->getMessage());
    }
    return $con;
}
//tous les enregistrements d'une table
function getAll($table,$ordre=''){
    $result = [];
    // requete sql
    $sql = 'SELECT * FROM '.$table.' ORDER BY ' .$ordre.' DESC ;';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $query->execute([]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);

    } catch (\Throwable $th) {
        die('Erreur de selection : '.$th->getMessage());

    }
    return $result;
}
// insertion d'annee
function add_annee($libelle){
    $result = false;
    // requete sql
    $sql = 'INSERT INTO annee(libelle_an) VALUES(?)';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$libelle]);

    } catch (\Throwable $th) {
        die('Erreur de insertion : '.$th->getMessage());

    }
    return $result;
}
//modification de l'annee
function update_annee($id,$libelle){
    $result = false;
    // requete sql
    $sql = 'UPDATE  annee SET libelle_an=? WHERE id_an=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$libelle,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}
//fonction pour activé l'année
function etat_annee($id,$etat){
    $result = false;
    // requete sql
    $sql = 'UPDATE  annee SET etat_an=? WHERE id_an=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$etat,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}

function etat_all($id,$etat){
    $result = false;
    // requete sql
    $sql = 'UPDATE  annee SET etat_an=? WHERE id_an !=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$etat,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}
//obtenir un seul enregistrement d'une table
function getOne($table,$field,$value){
    $result = [];
    // requete sql
    $sql = 'SELECT * FROM '.$table.' WHERE ' .$field.' =?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $query->execute([$value]);
        if ($query->rowCount()>0) {
            $result = $query->fetch(PDO::FETCH_ASSOC);
        }

    } catch (\Throwable $th) {
        die('Erreur de selection : '.$th->getMessage());

    }
    return $result;
}

// liste type filière combo (select)

function selectTypeFiliere($type = ""){
    $resultat = '<option value=""> Veuillez choisir un type </option>';
    if (empty($type)) {
        $list = getAll("type_filiere","lib_type_fil");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_type_fil'].'"> '.$row['lib_type_fil'].' </option>';
       }
    } else {
        $type_fil =getOne('type_filiere','id_type_fil',$type);
        $resultat ='<option value="'.$type_fil['id_type_fil'].'"> '.$type_fil['lib_type_fil'].' </option>';
        $list = getAll("type_filiere","lib_type_fil");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_type_fil'].'"> '.$row['lib_type_fil'].' </option>';
       }
    }
    return $resultat;
    
}

// insertion de filière
function add_filiere($lib,$lib_court,$type){
    $result = false;
    // requete sql
    $sql = 'INSERT INTO filiere(lib_fil,lib_fil_court,type_filiere) VALUES(?,?,?)';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$lib_court,$type]);

    } catch (\Throwable $th) {
        die('Erreur de insertion : '.$th->getMessage());

    }
    return $result;
}
//toutes les filières
function getAllFiliere(){
    $result = [];
    // requete sql
    $sql = 'SELECT * FROM filiere f,type_filiere t
    WHERE t.id_type_fil = f.type_filiere ORDER BY lib_type_fil';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $query->execute([]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);

    } catch (\Throwable $th) {
        die('Erreur de selection : '.$th->getMessage());

    }
    return $result;
}
// 29/01/2025
//modification de filière
function update_filiere($id,$lib,$lib_court,$type){
    $result = false;
    // requete sql
    $sql = 'UPDATE  filiere SET lib_fil=?,type_filiere=?,lib_fil_court=? WHERE id_fil=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$type,$lib_court,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}
// 26/02/2025
// insertion de niveau
function add_niveau($lib,$lib_court){
    $result = false;
    // requete sql
    $sql = 'INSERT INTO niveau(lib_niv,lib_niv_court) VALUES(?,?)';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$lib_court]);

    } catch (\Throwable $th) {
        die('Erreur de insertion : '.$th->getMessage());

    }
    return $result;
}

//modification de niveau
function update_niveau($id,$lib,$lib_court){
    $result = false;
    // requete sql
    $sql = 'UPDATE  niveau SET lib_niv=?,lib_niv_court=? WHERE id_niv=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$lib_court,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}

//toutes les filières
function getAllClasse(){
    $result = [];
    // requete sql
    $sql = 'SELECT * FROM classe c,filiere f,niveau n
    WHERE c.filiere = f.id_fil AND c.niveau = n.id_niv ORDER BY lib_niv_court';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $query->execute([]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);

    } catch (\Throwable $th) {
        die('Erreur de selection : '.$th->getMessage());

    }
    return $result;
}

// liste  filière combo (select)

function selectFiliere($filiere = ""){
    $resultat = '<option value=""> Veuillez choisir une filière </option>';
    if (empty($filiere)) {
        $list = getAll("filiere","lib_fil");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_fil'].'"> '.$row['lib_fil'].' </option>';
       }
    } else {
        $filiere =getOne('filiere','id_fil',$filiere);
        $resultat ='<option value="'.$filiere['id_fil'].'"> '.$filiere['lib_fil'].' </option>';
        $list = getAll("filiere","lib_fil");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_fil'].'"> '.$row['lib_fil'].' </option>';
       }
    }
    return $resultat;
    
}

// liste  niveau combo (select)

function selectNiveau($niveau = ""){
    $resultat = '<option value=""> Veuillez choisir un niveau </option>';
    if (empty($niveau)) {
        $list = getAll("niveau","lib_niv");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_niv'].'"> '.$row['lib_niv'].' </option>';
       }
    } else {
        $niveau =getOne('niveau','id_niv',$niveau);
        $resultat ='<option value="'.$niveau['id_niv'].'"> '.$niveau['lib_niv'].' </option>';
        $list = getAll("niveau","lib_niv");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_niv'].'"> '.$row['lib_niv'].' </option>';
       }
    }
    return $resultat;
    
}

// insertion de classe
function add_classe($lib,$filiere,$niveau){
    $result = false;
    // requete sql
    $sql = 'INSERT INTO classe(lib_classe,filiere,niveau) VALUES(?,?,?)';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$filiere,$niveau]);

    } catch (\Throwable $th) {
        die('Erreur de insertion : '.$th->getMessage());

    }
    return $result;
}

//modification de classe
function update_classe($id,$lib,$filiere,$niveau){
    $result = false;
    // requete sql
    $sql = 'UPDATE  classe SET lib_classe=?,filiere=?,niveau=? WHERE id_classe=?';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
       $result= $query->execute([$lib,$filiere,$niveau,$id]);

    } catch (\Throwable $th) {
        die('Erreur de modification : '.$th->getMessage());

    }
    return $result;
}

// liste classe par filière et niveau
function getAllClasseByFilAndNiv($f,$n){
    $result = [];
    // requete sql
    $sql = 'SELECT * FROM filiere f,niveau n,classe c
    WHERE f.id_fil = c.filiere AND n.id_niv = c.niveau 
    AND id_fil = ? AND id_niv = ? ';
    // $sql = "SELECT * FROM $table";
    try {
        //Preparation de la requete
        $query = getCon()->prepare($sql);
        // execution de la requete
        $query->execute([$f,$n]);
        $result = $query->fetchAll(PDO::FETCH_ASSOC);

    } catch (\Throwable $th) {
        die('Erreur de selection : '.$th->getMessage());

    }
    return $result;
}

// chargement de classe par filière et niveau
function chargerClasse($filiere,$niveau){
    $resultat = '<option value=""> Veuillez choisir une classe </option>';
    
        $list = getAllClasseByFilAndNiv($filiere,$niveau);
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_classe'].'"> '.$row['lib_classe'].' </option>';
       }
    
    return $resultat;
    
}

// 12/03/2025
// Chargement de scolarite par niveau,classe et filière
function getScolarite($n,$s,$a){
    $result = [];
    // requête sql
    $sql = 'SELECT montant_sco FROM scolarite sc WHERE niveau = ? AND statut = ? AND annee = ?';
   // $sql = "SELECT * FROM $table";
   try {
    //Preparation de la requete
    $query = getCon()->prepare($sql);
    // execution de la requete
    $query->execute([$n,$s,$a]);
    $result = $query->fetch(PDO::FETCH_ASSOC);

} catch (\Throwable $th) {
    die('Erreur de selection : '.$th->getMessage());

}
return $result;
}
// liste  statut combo (select)

function selectStatut($statut = ""){
    $resultat = '';
    if (empty($statut)) {
        $list = getAll("statut","lib_st");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_st'].'"> '.$row['lib_st'].' </option>';
       }
    } else {
        $statut =getOne('statut','id_st',$statut);
        $resultat ='<option value="'.$statut['id_st'].'"> '.$statut['lib_st'].' </option>';
        $list = getAll("statut","lib_st");
       foreach ($list as $row) {
        $resultat.='<option value="'.$row['id_st'].'"> '.$row['lib_st'].' </option>';
       }
    }
    return $resultat;
    
}

// liste  annee combo (select)

function selectAnnee($annee = ""){
    $resultat = '';
    if (empty($annee)) {
        $list = getAll("annee","libelle_an");
       foreach ($list as $row) {
            if ($row['etat_an'] == 1) {
                $resultat.='<option value="'.$row['id_an'].'"> '.($row['libelle_an']-1).' - '.$row['libelle_an'].' </option>';  
            }
       }
    } else {
        $annee =getOne('annee','id_an',$annee);
        $resultat ='<option value="'.$annee['id_an'].'"> '.($annee['libelle_an']-1).' - '.$annee['libelle_an'].' </option>';
        $list = getAll("annee","libelle_an");
       foreach ($list as $row) {
        if ($row['etat_an'] == 1) {
            $resultat.='<option value="'.$row['id_an'].'"> '.($row['libelle_an']-1).' - '.$row['libelle_an'].' </option>';  
        }
       }
    }
    return $resultat;
    
}
