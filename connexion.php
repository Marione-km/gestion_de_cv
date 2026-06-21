<!DOCTYPE html>
<html lang="en">
  <?php
require_once("fonction.php");
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Document</title>
</head>
<style>
main{
    margin-top:15%;
    display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
    border-radius:3%;
    background-color: linear-gradient(135deg, #0d6efd, #6610f2);
          
}

body{
    background-color: #f5f7fa;
 
}

button{
margin-top: 5%;
  width: 450px;
}


.login-card {
            width: 600px;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.2);
            animation: fadeIn 0.7s ease-in-out;
            background-color: #f5f7fa;
            
        }

        .logo {
            width: 70px;
            margin-bottom: 10px;
        }


</style>
</html>
<body>




    <?php
if($_SERVER['REQUEST_METHOD']==="POST"){
$Email=$_POST['Email'];
$Password=$_POST['Password'];
$action = $_POST['action'];

/*if($action === "créer"){
  if(verifuser($Email)){
    echo"Cet utilisateur existe déja";
  }
  else{
    $IdUser=ajoutuser($Email,$Password);

    header("Location: etudiant.php?IdUser=" . $IdUser);
 exit;
  //echo " compte crée";

  }
}*/

if($action ==="connexion"){
if (verifLogin($Email, $Password)){
header("Location: competence.php");
        exit;
    } 
    else {
      
        echo "Email ou mot de passe incorrect.";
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
        <img src="https://cdn-icons-png.flaticon.com/512/5087/5087579.png" class="logo" alt="logo">
        <h4 class="fw-bold">Connexion</h4>
        <p class="text-muted">Accédez à votre espace</p>
    </div>
<form class="row g-3" method="post" action="#">
    
  <div class="col-md-12">
    <label for="inputAddress" class="form-label">Email</label>
    <input type="email" class="form-control" name="Email" id="inputAddress" required>
  </div>
  <div class="col-md-12">
    <label for="inputAddress2" class="form-label">Mot de passe</label>
    <input type="password" class="form-control" name="Password" id="inputAddress2" required>
  </div>

  <div class="col-md-12">
    <button type="submit" name="action"  value="connexion" class="btn btn-primary">connexion</button>
  </div>
</form>
 <p>Pas de compte ? <a href="etudiant.php" class="text-decoration-none fw-bold">inscrivez vous</a></p>
</div>
</main>
</div>

<div class="col-md-4">
    
</div>
</div>

</body>
</html>
</body>
</html>

