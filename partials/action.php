<?php 
  include 'functions.php';
  btn_activer();
  function btn_activer(){
      if(isset ($_POST['btnActiver'])){
        $id_an = $_POST ['id_an'];
        $result = etat_annee($id_an,1);
        if($result){
            etat_all($id_an,0);
            echo "ok";
        } else{
            echo "Impossible d'activer cette année";
        }
      }

  }
  btnChargerClasse();
  function btnChargerClasse(){
    if(isset ($_POST['btnChargerClasse'])){
      $n = $_POST ['id_niv'];
      $f = $_POST ['id_fil'];
      echo chargerClasse($f,$n);    
    }
    
  }

  btnChargerScolarite();
  function  btnChargerScolarite(){
    if(isset ($_POST['btnChargerScolarite'])){
      $n = $_POST ['id_niv'];
      $s = $_POST ['id_stat'];
      $a = $_POST ['id_an'];
      // var_dump($_POST);die();
      $sco = getScolarite($n,$s,$a);
      echo $sco['montant_sco'] ;    
    }
    
  }
  //bouton suivant
  btnSuivant();
  function btnSuivant(): void{
    if(isset($_POST['btnSuivant'])){
      extract($_POST);
      var_dump($nom_etudiant);
    }
  }
