<!DOCTYPE html>
<html lang="en">
<head>
      
<?php

require_once("fonction.php");
//$userConnected= $_SESSION['userConnected'];

?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Document</title>
<style>
main{
    margin-top:10%;
     
     display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
    border-radius:3%;
    
}

body{
    background-color: #f5f7fa;

}

button{
  width: 450px;
}

.register-card {
            width: 600px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.7s ease-in-out;
            padding: 30px;
    background-color: #f5f7fa;
            
        }

        .logo {
            width: 70px;
            margin-bottom: 10px;
        }


</style>

</head>
<body>
  <?php
if($_SERVER['REQUEST_METHOD']==="POST"){
//$Idetudiant=$_POST['Idedudiant'];
$Nom=$_POST['Nom'];
$Prenom=$_POST['Prenom'];
$Datenaissance=$_POST['Datenaissance'];
$Email=$_POST['Email'];
$Telephone=$_POST['Telephone'];
$description=$_POST['description'];
$Password=$_POST['Password'];
//$IdUser=$_POST['IdUser'];
$action=$_POST['action'];
if($action === "créer"){
  if(verifuser($Email)){
    echo"Cet utilisateur existe déja";
  }
  else{
    $Idetudiant=ajoutuser($Nom,$Prenom,$Datenaissance,$Email,$Telephone,$description, $Password);

    //header("Location: connexion.php?IdUser=" . $Idetudiant);
    header("location:connexion.php");
 exit;
  

  }
}

}

  ?>
   
<div class="row">
<div class="col-md-4">
    
</div>

<div class="col-md-4">
<main>
  <div class="register-card">
    <div class="text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" class="logo" alt="logo">
        <h4 class="fw-bold">Créer un compte</h4>
        <p class="text-muted">Rejoignez notre plateforme</p>
    </div>

<form class="row g-3" method="post" action="#">
  <div class="col-md-6">
    <label for="inputEmail4" class="form-label">Nom</label>
    <input type="text" class="form-control"name="Nom" id="inputEmail4">
  </div>
  <div class="col-md-6">
    <label for="inputPassword4" class="form-label">Prenom</label>
    <input type="text" class="form-control"name="Prenom" id="inputPassword4">
  </div>
  <div class="col-12">
    <label for="inputAddress" class="form-label">Date de naissance</label>
    <input type="date" class="form-control" name="Datenaissance" id="inputAddress">
  </div>
  <div class="col-12">
    <label for="inputAddress2" class="form-label">Email</label>
    <input type="email" class="form-control" name="Email" id="inputAddress2">
  </div>
  <div class="col-md-12">
    <label for="inputCity" class="form-label">Télephone</label>
    <input type="text" class="form-control" name="Telephone" id="inputCity">
  </div>

  <div class="col-md-12">
    <label for="inputCity" class="form-label">Description</label>
    <textarea class="form-control" name="description" id="inputCity">
</textarea>
</div>

  <div class="col-md-12">
    <label for="inputAddress2" class="form-label">Mot de passe</label>
    <input type="password" class="form-control" name="Password" id="inputAddress2" required>
  </div>
  

  <div class="col-md-12">
     <button type="submit" name="action" value="créer" class="btn btn-primary">Créer</button>
  </div>
</form>
  <p>Déjà un compte ? <a href="connexion.php" class="text-decoration-none fw-bold">Connectez-vous</a></p>
</div>
</main>
</div>

<div class="col-md-4">
    
</div>
</div>

</body>
</html>