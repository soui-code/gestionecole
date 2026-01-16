
<html>
<head>
<title>GRAND SITE D'ACHATS </title>
</head>
<body style="background-color: rgb(78, 235, 35);">
   
          <H1><font color=BLUE>RENSEIGNEMENT PERSONNEL</legend></font></H1>
          <h2>   Matricule<input type="text" name="Matricule" placeholder="XX XX XX XX X" site="7" maxlength="10"></input><br>
            Nom:<input type="text" name="nom" placeholder="Nom"><br>
    Prénom:<input type="text" name="prenom" placeholder="Prénom(s)"><br>
 Lieu de naissance: <input type="text" name="lieu" placeholder="Lieu de naissance"><br>
Date de naissance:<input type="date" value="18/04/24" name="date_naiss" placeholder="Date de naissance"><br>

Taille:<input type="number" name="taille"><br> 
Sexe:M<input type="radio" name="sexe" value="M"> F<input type="radio" name="sexe" value="F"> Autre<input type="radio" name="sexe" value="Autre"><br>
Filière:<select>Filière<option value="IDA">IDA</option><option value="IDA">IDA</option><option value="GEC">GEC</option><option value="SEI">SEI</option><option value="RIT">RIT</option>
<option value="RHCOM">RHCOM</option><option value="FC">FC</option><option value="GBAT">GBAT</option><option value="AD">AD</option><option value="RGP">RGP</option><option value="LOG">LOG</option></select><br>
Photo:<input type="file" name="photo" ><br>
Les informations de connexion <br>
<font face="arial black" color="blue">
Login<input type="text" name="password" placeholder="connexion password">
Mot de passe<input type="password" name="password" placeholder="code secret"></font>
<form action="upload.php" method="post" enctype="multipart/form-data">
  <label for="image">Sélectionnez une image à télécharger :</label>
  <input type="file" id="image" name="image">
  <input type="submit" value="Télécharger">
</form>

<label for="email">Adresse e-mail :</label>
  <input type="email" id="email" name="email" required><br><br>

          <input type="submit" name="ok" value="valider"><input type="reset" value="annuler"></h2> 
        
      </input>
      </form>
  
  <select><option>BOUAKE</option><option>ABDJAN</option><option>DIVO</option>
  SELECTIONNEZ LE NOM DE VOTRE VILLE

          
  <frameset rows="30%,70%">
    <frame></frame>
  </frameset>
</body>
   </html>

