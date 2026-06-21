<!DOCTYPE html>
<html lang="en">
<head>

<?php
require_once("fonction.php");
$editMode = isset($_GET['edit']);
if ($editMode) {
    $Iddiplome = $_GET['edit'];
    $diplomeData = getdiplomeForEdit($_SESSION['Idetudiant'], $Iddiplome);
}
?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Document</title>
<style>
main{
    margin-top:25%;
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
$Nomdiplome=$_POST["Nomdiplome"];
$Niveau=$_POST["Niveau"];
$Specialite=$_POST["Specialite"];
$Dateobtention=$_POST["Dateobtention"];
$Etablissement=$_POST["Etablissement"];
$action=$_POST["action"] ?? null;

if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}


if (isset($_POST['modifier'])) {
        $Iddiplome = $_POST['Iddiplome'];
        modifierdiplome($Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement, $Iddiplome);
        header("Location: profil.php");
        exit;
    }

if(isset($_POST['envoyer'])){
  $Iddiplome=ajoutdiplome($Nomdiplome,$Niveau,$Specialite,$Dateobtention,$Etablissement);
  if($Iddiplome){
    lieretudiantdiplome($_SESSION['Idetudiant'],$Iddiplome);
     laststep("diplome");
    
}

else{
  echo"<h3>Une erreur ❌ est survenue</h3>";
} 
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
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png"  class="logo" 
             alt="compétences" 
             style="width:80px;">
        <h4 class="fw-bold">Inserer vos diplômes</h4>
</div>
</div>
<form class="row g-3" method="post" action="#">

<div class="col-md-12">
<?php if ($editMode): ?>
        <input type="hidden" name="Iddiplome" value="<?= $diplomeData['Iddiplome'] ?>">
    <?php endif; ?>

</div>

  <div class="col-md-12">
    <label for="inputEmail4" class="form-label">Nom du diplôme</label>
    <input type="text" class="form-control"name="Nomdiplome" id="inputEmail4"  value="<?php 
    if($editMode){
    echo $diplomeData['Nomdiplome'];
    }
    else{
      echo '';
    } ?>">
  </div>

<div class="col-md-12">
    <label for="inputCity" class="form-label">Niveau</label>
    <select class="form-select" aria-label="Default select example" name="Niveau">
  <option selected>Ouvrez le menu por choisir</option>
  <option value="Débutant" <?= $editMode && $diplomeData['Niveau']=="Débutant" ? "selected" : "" ?>>Débutant</option>
  <option value="Intermédiare"  <?= $editMode && $diplomeData['Niveau']=="Intermédiare" ? "selected" : "" ?>>Intermédiare</option>
  <option value="Expert"  <?= $editMode && $diplomeData['Niveau']=="Expert" ? "selected" : "" ?>>Expert</option>
</select>
  </div>

  <div class="col-md-12">
    <label for="inputPassword4" class="form-label">Spécialité</label>
    <input type="text" class="form-control"name="Specialite" id="inputPassword4"   value="<?php 
    if($editMode){
    echo $diplomeData['Specialite'];
    }
    else{
      echo '';
    } ?>">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Date d'obtention</label>
    <input type="date" class="form-control" name="Dateobtention" id="inputAddress"   value="<?php 
    if($editMode){
    echo $diplomeData['Dateobtention'];
    }
    else{
      echo '';
    } ?>">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Etablissement</label>
    <input type="text" class="form-control" name="Etablissement" id="inputAddress2"   value="<?php 
    if($editMode){
    echo $diplomeData['Etablissement'];
    }
    else{
      echo '';
    } ?>">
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