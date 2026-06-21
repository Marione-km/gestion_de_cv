<!DOCTYPE html>
<html lang="en">
<head>

<?php
require_once("fonction.php");

$editMode = isset($_GET['edit']);
if ($editMode) {
    $Idexperience = $_GET['edit'];
    $experienceData = getexperienceForEdit( $Idexperience);
}
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Document</title>
<style>
main{
    margin-top:15%;
    background-color: #f5f7fa;
    padding:10%;
    width:600px;
    border-radius:3%;
     box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.7s ease-in-out;
    
}

body{
    background-color:  #f5f7fa;
    /*background-image :url("photo.png");*/

}

button{
  width: 500px;
}

.card{
    background-color: #f5f7fa;
border: none;
}


</style>

    
<nav class="navbar px-3">
    <span class="navbar-brand mb-0 h1"></span>

    <a href="deconnexion.php" class="btn btn-danger">
        Déconnexion
    </a>
</nav>
</head>
<body>
  <?php
if($_SERVER['REQUEST_METHOD']==="POST"){
  $Poste=$_POST['Poste'];
$Entreprise=$_POST['Entreprise'];
$Datedebut=$_POST['Datedebut'];
$Datefin=$_POST['Datefin'];
$Duree=$_POST['Duree'];
$Description=$_POST['Description'];

if(!isset($_SESSION['Idetudiant'])){
 header( location:'connextion.php');
 exit;
}


 if(isset($_POST['modifier'])){
  $Idexperience= $_POST['Idexperience'];
  modifierexperience($Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$_SESSION['Idetudiant'],$Idexperience);
  header("location: profil.php");
  exit;
 }

    if(isset($_POST["envoyer"])){
if(ajoutexperience($Poste,$Entreprise,$Datedebut,$Datefin,$Duree,$Description,$_SESSION['Idetudiant'])){
  laststep("experience");	
}
}
else{
  echo"<h3>Une erreur ❌ est survenue</h3>";
  
}
    }
  ?>
   
<div class="row">
<div class="col-md-4">
    
</div>

<div class="col-md-4">
<main>

<div class="card login-card p-4">
    <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/942/942748.png" class="logo" 
             alt="compétences" 
             style="width:80px;">
        <h4 class="fw-bold">Inserer vos expériences</h4>
</div>
</div>
<form class="row g-3" method="post" action="#">
<div class="col-md-12">
  <?php
if($editMode){
echo '<input  type="hidden" name="Idexperience" value="'.$experienceData['Idexperience'].'" >';
}
?>

</div>

  <div class="col-md-12">
    <label for="inputEmail4" class="form-label">Nom du poste</label>
    <input type="text" class="form-control"name="Poste" id="inputEmail4"  value="<?php 
    if($editMode){
 echo $experienceData['Poste'];
    }
 else {
  echo " ";
 }

     ?>">
  </div>

<div class="col-md-12">
    <label for="inputCity" class="form-label">Nom de l'entreprise</label>
    <input type="text" class="form-control" name="Entreprise" id="inputCity"  value="<?php 
    if($editMode){
 echo $experienceData['Entreprise'];
    }
 else{
  echo "";
 }
 ?>">
  </div>

  <div class="col-md-12">
    <label for="inputCity" class="form-label">Date de debut</label>
    <input type="date" class="form-control" name="Datedebut" id="inputCity" value="<?php 
    if($editMode){
    echo $experienceData['Datedebut'];
    }
    else{
      echo '';
    } ?>">
  </div>

<div class="col-md-12">
    <label for="inputCity" class="form-label">Date de fin</label>
    <input type="date" class="form-control" name="Datefin" id="inputCity"  value="<?php 
    if($editMode){
 echo $experienceData['Datefin'];
    }
 else{
  echo "";
 }
 ?>">
  </div>

<div class="col-md-12">
    <label for="inputCity" class="form-label">Durée</label>
    <input type="number" class="form-control" name="Duree" id="inputCity"  value="<?php 
    if($editMode){
 echo $experienceData['Duree'];
    }
 else{
  echo "";
 }
 ?>">
  </div>

  <div class="col-md-12">
    <label for="inputCity" class="form-label">Description</label>
    <textarea class="form-control" name="Description" id="inputCity"><?php 
    if($editMode){
 echo $experienceData['Description'];
    }
 else{
  echo "";
 }
 ?>
    </textarea>
  </div>

  <div class="col-md-12">
    
    <?php if ($editMode): ?>
            <button type="submit" name="modifier" class="btn btn-primary">Modifier</button>
        <?php else: ?>
            <button type="submit" name="envoyer" class="btn btn-primary">Ajouter</button>
        <?php endif; ?>
  </div>
  <p><a href="profil.php">Retour</a></p>
</form>
</main>
</div>

<div class="col-md-4">
    
</div>
</div>

</body>
</html>