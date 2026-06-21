<!DOCTYPE html>
<html lang="en">
<head>

<?php
require_once("fonction.php");
$editMode = isset($_GET['edit']);
if ($editMode) {
    $Idcompetence = $_GET['edit'];
    $competenceData = getCompetenceForEdit($_SESSION['Idetudiant'], $Idcompetence);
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
  //$Idetudiant=$_POST['Idetudiant'];
$Nomcompt=$_POST['Nomcompt'];
$Type=$_POST['Type'];
$Niveau=$_POST['Niveau'];
$action=$_POST['action'] ?? null;

if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}

if (isset($_POST['modifier'])) {
        $Idcompetence = $_POST['Idcompetence'];
        modifierCompetence($Nomcompt,$Type, $Niveau, $Idcompetence);
        header("Location: profil.php");
        exit;
    }

    if(isset($_POST["envoyer"])){
      $Idcompetence=ajoutcompetence($Nomcompt,$Type,$Niveau);
if($Idcompetence){
  lieretudiantcompetence($_SESSION['Idetudiant'],$Idcompetence);
 laststep("competence");
		
}
else{
  echo"<h3>Une erreur ❌ est survenue</h3>";
  
}
}
}


/*elseif($action==="precedent"){
header("Location: experience.php?Idetudiant=" .$Idetudiant);
        exit;
}*/

  ?>
   
<div class="row">
<div class="col-md-4">
    
</div>

<div class="col-md-4">
<main>



<div class="card login-card p-4">
    <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/1995/1995574.png" class="logo" 
             alt="compétences" 
             style="width:80px;">
        <h4 class="fw-bold">Inserer vos compétences</h4>
</div>
</div>

<form class="row g-3" method="post" action="#">
 <div class="col-md-12">
<?php if ($editMode): ?>
        <input type="hidden" name="Idcompetence" value="<?= $competenceData['Idcompetence'] ?>">
    <?php endif; ?>

</div>

  <div class="col-md-12">
    <label for="inputEmail4" class="form-label">Nom de compétence</label>
    <input type="text" class="form-control"name="Nomcompt" id="inputEmail4" value="<?php 
    if($editMode){
    echo $competenceData['Nomcompt'];
    }
    else{
      echo '';
    } ?>">
  </div>

<div class="col-md-12">
    <label for="inputCity" class="form-label">Type de compétence</label>
    <input type="text" class="form-control" name="Type" id="inputCity" value="<?php
    if($editMode){
    echo $competenceData['Type'];
    }
    else{
      echo '';
    } ?>">
  </div>

  <div class="col-md-12">
    <label for="inputCity" class="form-label">Niveau</label>
<select class="form-select" aria-label="Default select example" name="Niveau">
  <option selected>Ouvrez le menu pour  A choisir</option>
  <option value="Débutant" <?= $editMode && $competenceData['Niveau']=="Débutant" ? "selected" : "" ?>>Débutant</option>
  <option value="Intermédiare" <?= $editMode && $competenceData['Niveau']=="Intermédiare" ? "selected" : "" ?>>Intermédiare</option>
  <option value="Expert" <?= $editMode && $competenceData['Niveau']=="Expert" ? "selected" : "" ?>>Expert</option>
</select>
  </div>


  
  <!--div class="col-md-6">
  <button  class="btn btn-primary" name="action" value="precedent">Précédent</button>
</div-->

  <div class="col-md-12">
    <!--button type="submit" name="envoyer" class="btn btn-primary">Ajouter</button-->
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








