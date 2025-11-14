<?php
$con= new PDO("mysql:host=localhost;dbname=mandigo","root","");
//mes variable
$matricule="";
$nom="";
$prenom="";
$DDN="";
$nationnalite="";
$sat_mat="";
$nbr_enf="";
$domicile="";
$quartier="";
$cycle="";
$filiere="";
$tel="";
$Email="";
$tel_p="";
$nbr_enf_p="";
$profession_p="";
$nationalite_p="";
$LDH_p="";
$prenom_p="";
$nom_p="";
$tel_m="";
$nbr_enf_m="";
$profession_m="";
$nationalite_m="";
$LDH_m="";
$prenom_m="";
$nom_m="";
$tel_urg="";
$DDN_urg="";
$profession_urg="";
$nationalite_urg="";
$LDH_urg="";
$prenom_urg="";
$nom_urg="";

if (isset($_POST['enregistre'])) {
   $req=$con->prepare("INSERT INTO stagiaire(matricule,nom,prenom,DDN,nationnalite,sat_mat,nbr_enf,domicile,quartier,tel,cycle,filliere,Email,nom_p,prenom_p,nationalite_p,profession_p,nbr_enf_p,tel_p,LDH_p,nom_m,prenom_m,nationalite_m,profession_m,nbr_enf_m,tel_m,LDH_m,nom_urg,prenom_urg,LDH_urg,nationalite_urg,profession_urg,tel_urg,DDN_urg) VALUES(:matricule,:nom,:prenom,:DDN,:nationnalite,:sat_mat,:nbr_enf,:domicile,:quartier,:tel,:cycle,:filliere,:Email,:nom_p,:prenom_p,:nationalite_p,:profession_p,:nbr_enf_p,:tel_p,:LDH_p,:nom_m,:prenom_m,:nationalite_m,:profession_m,:nbr_enf_m,:tel_m,:LDH_m,:nom_urg,:prenom_urg,:LDH_urg,:nationalite_urg,:profession_urg,:tel_urg,:DDN_urg)");
   $req->bindParam(":matricule",$_POST["sai_matricule"]);
   $req->bindParam(":nom",$_POST["sai_nom"]);
   $req->bindParam(":prenom",$_POST["sai_prenom"]);
   $req->bindParam(":DDN",$_POST["sai_DDN"]);
   $req->bindParam(":nationnalite",$_POST["sai_nationnalite"]);
   $req->bindParam(":sat_mat",$_POST["sai_sat_mat"]);
   $req->bindParam(":nbr_enf",$_POST["sai_nbr_enf"]);
   $req->bindParam(":domicile",$_POST["sai_domicile"]);
   $req->bindParam(":quartier",$_POST["sai_quatier"]);
   $req->bindParam(":cycle",$_POST["sai_cycle"]);
   $req->bindParam(":filliere",$_POST["sai_filliere"]);
   $req->bindParam(":tel",$_POST["sai_tel"]);
   $req->bindParam(":Email",$_POST["sai_Email"]);
   $req->bindParam(":nom_p",$_POST["sai_nom_p"]);
   $req->bindParam(":prenom_p",$_POST["sai_prenom_p"]);
   $req->bindParam(":LDH_p",$_POST["sai_LDH_p"]);
   $req->bindParam(":nationalite_p",$_POST["sai_nationalite_p"]);
   $req->bindParam(":profession_p",$_POST["sai_profession_p"]);
   $req->bindParam(":nbr_enf_p",$_POST["sai_nbr_enf_p"]);
   $req->bindParam(":tel_p",$_POST["sai_tel_p"]);
   $req->bindParam(":nom_m",$_POST["sai_nom_m"]);
   $req->bindParam(":prenom_m",$_POST["sai_prenom_m"]);
   $req->bindParam(":LDH_m",$_POST["sai_LDH_m"]);
   $req->bindParam(":nationalite_m",$_POST["sai_nationalite_m"]);
   $req->bindParam(":profession_m",$_POST["sai_profession_m"]);
   $req->bindParam(":nbr_enf_m",$_POST["sai_nbr_enf_m"]);
   $req->bindParam(":tel_m",$_POST["sai_tel_m"]);
   $req->bindParam(":nom_urg",$_POST["sai_nom_urg"]);
   $req->bindParam(":prenom_urg",$_POST["sai_prenom_urg"]);
   $req->bindParam(":LDH_urg",$_POST["sai_LDH_urg"]);
   $req->bindParam(":nationalite_urg",$_POST["sai_nationalite_urg"]);
   $req->bindParam(":profession_urg",$_POST["sai_profession_urg"]);
   $req->bindParam(":tel_urg",$_POST["sai_tel_urg"]);
   $req->bindParam(":DDN_urg",$_POST["sai_DDN_urg"]);
   $result=$req->execute();
   if ($result==true) {
   	 echo "enregistrement effectué avec success";
   }else{
   	echo "enregistrement echoué";
   }
}
//supprimer
if (isset($_POST['suprimer'])) {
  $req=$con->prepare("DELETE FROM stagiaire WHERE matricule=:matricule ");

   $req->bindParam(":matricule",$_POST["sai_matricule"]);
   $result=$req->execute();
   if ($result==true) {
     echo "suppression effectué";
   } else{
    echo "suppression echoué";
   }
}
//modifie
if (isset($_POST['modifie'])) {
  $req=$con->prepare("UPDATE stagiaire SET nom=:nom,prenom=:prenom,DDN=:DDN,nationnalite=:nationnalite,sat_mat=:sat_mat,nbr_enf=:nbr_enf,domicile=:domicile,quartier=:quartier,cycle=:cycle,filliere=:filliere,tel=:tel,Email=:Email,nom_p=:nom_p,prenom_p=:prenom_p,LDH_p=:LDH_p,nationalite_p=:nationalite_p,profession_p=:profession_p,nbr_enf_p=:nbr_enf_p,tel_p=:tel_p,nom_m=:nom_m,prenom_m=:prenom_m,LDH_m=:LDH_m,nationalite_m=:nationalite_m,profession_m=:profession_m,nbr_enf_m=:nbr_enf_m,tel_m=:tel_m,nom_urg=:nom_urg  WHERE matricule=:matricule");
    $req->bindParam(":matricule",$_POST["sai_matricule"]);
   $req->bindParam(":nom",$_POST["sai_nom"]);
   $req->bindParam(":prenom",$_POST["sai_prenom"]);
   $req->bindParam(":DDN",$_POST["sai_DDN"]);
   $req->bindParam(":nationnalite",$_POST["sai_nationnalite"]);
   $req->bindParam(":sat_mat",$_POST["sai_sat_mat"]);
   $req->bindParam(":nbr_enf",$_POST["sai_nbr_enf"]);
   $req->bindParam(":domicile",$_POST["sai_domicile"]);
   $req->bindParam(":quartier",$_POST["sai_quatier"]);
   $req->bindParam(":cycle",$_POST["sai_cycle"]);
   $req->bindParam(":filliere",$_POST["sai_filliere"]);
   $req->bindParam(":tel",$_POST["sai_tel"]);
   $req->bindParam(":Email",$_POST["sai_Email"]);
   $req->bindParam(":nom_p",$_POST["sai_nom_p"]);
   $req->bindParam(":prenom_p",$_POST["sai_prenom_p"]);
   $req->bindParam(":LDH_p",$_POST["sai_LDH_p"]);
   $req->bindParam(":nationalite_p",$_POST["sai_nationalite_p"]);
   $req->bindParam(":profession_p",$_POST["sai_profession_p"]);
   $req->bindParam(":nbr_enf_p",$_POST["sai_nbr_enf_p"]);
   $req->bindParam(":tel_p",$_POST["sai_tel_p"]);
   $req->bindParam(":nom_m",$_POST["sai_nom_m"]);
   $req->bindParam(":prenom_m",$_POST["sai_prenom_m"]);
   $req->bindParam(":LDH_m",$_POST["sai_LDH_m"]);
   $req->bindParam(":nationalite_m",$_POST["sai_nationalite_m"]);
   $req->bindParam(":profession_m",$_POST["sai_profession_m"]);
   $req->bindParam(":nbr_enf_m",$_POST["sai_nbr_enf_m"]);
   $req->bindParam(":tel_m",$_POST["sai_tel_m"]);
   $req->bindParam(":nom_urg",$_POST["sai_nom_urg"]);
   // $req->bindParam(":prenom_urg",$_POST["sai_prenom_urg"]);
   // $req->bindParam(":LDH_urg",$_POST["sai_LDH_urg"]);
   // $req->bindParam(":nationalite_urg",$_POST["sai_nationalite_urg"]);
   // $req->bindParam(":profession_urg",$_POST["sai_profession_urg"]);
   // $req->bindParam(":tel_urg",$_POST["sai_tel_urg"]);
   // $req->bindParam(":DDN_urg",$_POST["sai_DDN_urg"]);
   $result=$req->execute();

   
?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>fiche d'inscription</title>
</head>
<body>
  <center>
  	<h1 style="border: solid black;">FICHE D'INSCRIPRION</h1>
  </center>
  <h3 style="border:solid black;">I-IDENTIFICATION DU STAGIAIRE</h3>
  <form action="" method="POST">
  	 <fieldset>
  	 	Matricule <input type="text" name="sai_matricule"> <br><br>
     	Nom <input type="text" name="sai_nom"> 
    	Prenom <input type="text" name="sai_prenom"><br><br>
    	Date de naissance <input type="Date" name="sai_DDN"><br><br>
    	Nationnalite <input type="text" name="sai_nationnalite"><br><br>
    	Situation matrimoniale <input type="text" name="sai_sat_mat">
    	Nombre d'enfant <input type="number" name="sai_nbr_enf"><br><br>
        Domicile <input type="text" name="sai_domicile">
        Quatier <input type="text" name="sai_quatier"><br><br>
        Tel <input type="text" name="sai_tel">
        E-mail <input type="E-mail" name="sai_Email"><br><br>
        Cycle <input type="text" name="sai_cycle">
        Filliere <input type="text" name="sai_filliere"><br><br>
        <br><br>
        <h3 style="border:solid black;">II-IDENTIFICATION DES PARENTS DU STAGIAIRE</h3>
          <table cellspacing="10">
          	<tr>
          		<td></td>
          		<td>PERE</td>
          		<td></td>
          		<td>MERE</td>
          	</tr>
          	<tr>
          		<td>NOM</td>
          		<td><input type="text" name="sai_nom_p"></td>
          		<td>NOM</td>
          		<td><input type="text" name="sai_nom_m"></td>
          	</tr>
          	<tr>
          		<td>Prenom</td>
          		<td><input type="text" name="sai_prenom_p"></td>
          		<td>Prenom</td>
          		<td><input type="text" name="sai_prenom_m"></td>
          	</tr>
          	<tr>
          		<td>Lieu d'habitation</td>
              <td><input type="text" name="sai_LDH_p"></td>
          		<td>Lieu d'habitation</td>
          		<td><input type="text" name="sai_LDH_m"></td>
          	</tr>
          	<tr>
          		<td>Nationnalite</td>
          		<td><input type="text" name="sai_nationalite_p"></td>
          		<td>Nationnalite</td>
          		<td><input type="text" name="sai_nationalite_m"></td>
          	</tr>
          	<tr>
          		<td>Profession</td>
          		<td><input type="text" name="sai_profession_p"></td>
          		<td>Profession</td>
          		<td><input type="text" name="sai_profession_m"></td>
          	</tr>
          	<tr>
          		<td>Nombre d'enfant</td>
          		<td><input type="text" name="sai_nbr_enf_p"></td>
          		<td>Nombre d'enfant</td>
          		<td><input type="text" name="sai_nbr_enf_m"></td>
          	</tr>
          	<tr>
          		<td>Tel</td>
          		<td><input type="text" name="sai_tel_p"></td>
          		<td>Tel</td>
          		<td><input type="text" name="sai_tel_m"></td>
          	</tr>
          </table>
          	<h3 style="border:solid black;">III-PERSONNE A CONTACTE EN CAS D'URGENCE</h3>
          <table cellspacing="10">
   
          	<tr>
          		<td>NOM</td>
          		<td><input type="text" name="sai_nom_urg"></td>
          		
          	</tr>
            <tr>
              <td>Prenom</td>
              <td><input type="text" name="sai_prenom_urg"></td>
              
            </tr>

          	<tr>
          		<td>Lieu d'habitation</td>
          		<td><input type="text" name="sai_LDH_urg"></td>
          		
          	</tr>
            <tr>
              <td>Date de naissance</td>
              <td><input type="Date" name="sai_DDN_urg"></td>
              
            </tr>
          	<tr>
          		<td>Nationnalite</td>
          		<td><input type="text" name="sai_nationalite_urg"></td>

          	</tr>
          	<tr>
              <td>Proffession</td>
              <td><input type="text" name="sai_profession_urg"></td>

            </tr>
           	<tr>
          		<td>Tel</td>
          		<td><input type="text" name="sai_tel_urg"></td>
  
          	</tr> 
          </table>
         <center>
          <button name="enregistre">ENREGISTRE</button>
          <button name="suprimer">SUPRIMER</button>
          <button name="modifie">MODIFIERE</button>
          <button>  <a href="liste.php">VOIR LA LISTE</a>  </button>
         </center>
         <?php
           if($result==true){
    echo "Modification effectué avec sucess";
   } else{
    echo "Echec";
   }
}

         ?>
  	 </fieldset>
  </form>
</body>
</html>