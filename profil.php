<!DOCTYPE html>
<html lang="en">
  <?php
require_once("fonction.php");
$competences = getCompetencesByUser($_SESSION['Idetudiant']);
$diplome= getdiplomesByUser($_SESSION['Idetudiant']);
$experience=getexperiencesByUser($_SESSION['Idetudiant']);
if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}
?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Document</title>
</head>
 <style>
        body {
            background: #c7d9f3;
        
        }
        .card:hover {
            transform: translateY(-5px);
            transition: 0.3s;
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
            cursor:pointer;
           

                }

        .card{
            background-color:  #d8e5f9;
             margin-bottom: 5%;
             width: 500px;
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

<div class="container mt-5">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary">Bienvenue sur votre espace CV</h2>
        <p class="text-muted">Gérez facilement vos informations professionnelles</p>
    </div>

    <div class="row justify-content-center" style="margin-top:8%;">

        
        <div class="col-md-4 mb-3"  style="min-height:600px;"  >
<h3 class="fw-bold">Mes compétences</h3>
 <?php if (!isset($competences) || empty($competences)): ?>
        <p>Pas de compétence enregistrés</p>
    <?php else: ?>

<?php foreach($competences as $c): ?>
    <div class="card p-3 mb-2 shadow-sm">
        <strong><?= $c['Nomcompt'] ?></strong><br>
        <small>Type : <?= $c['Type'] ?></small><br>
        <small>Niveau : <?= $c['Niveau'] ?></small><br>

        <a href="competence.php?edit=<?= $c['Idcompetence'] ?>" class="btn btn-primary btn-sm mt-2">
            Modifier
        </a>
    </div>
<?php endforeach; ?>
 <?php endif; ?>
        </div>

        <div class="col-md-3 mb-3"  style="min-height:600px;">

</div>
        
        <div class="col-md-5 mb-3"  style="min-height:600px;">
                <h3 class="fw-bold">Mes diplomes</h3>
                <?php if (!isset($diplome) || empty($diplome)): ?>
        <p>Pas de diplomes enregistrés</p>
    <?php else: ?>

            <?php foreach($diplome as $d): ?>
    <div class="card p-3 mb-2 shadow-sm">
        <strong><?= $d['Nomdiplome'] ?></strong><br>
        <small>niveau : <?= $d['Niveau'] ?></small><br>
        <small>specialite : <?= $d['Specialite'] ?></small><br>
        <small>dateobtention: <?= $d['Dateobtention'] ?></small><br>
        <small>etablissement : <?= $d['Etablissement'] ?></small><br>
        <a href="diplome.php?edit=<?= $d['Iddiplome'] ?>" class="btn btn-primary btn-sm mt-2">
            Modifier
        </a>
    </div>
<?php endforeach; ?>
    <?php endif; ?>
    </div>

    <div class="row justify-content-center" >

        <div class="col-md-4 mb-3"  style="min-height:600px;">
                <h3 class="fw-bold">Mes Expériences</h3>
                 <?php if (!isset($experience) || empty($experience)): ?>
        <p>aucune expérience enregistrés</p>
    <?php else: ?>

                <?php foreach($experience as $e): ?>

    <div class="card p-3 mb-2 shadow-sm">
        <strong><?= $e['Poste'] ?></strong><br>
        <small>entreprise : <?= $e['Entreprise'] ?></small><br>
        <small>date debut : <?= $e['Datedebut'] ?></small><br>
        <small>date fin: <?= $e['Datefin'] ?></small><br>
        <small>durée : <?= $e['Duree'] ?></small><br>
        <small>description : <?= $e['Description'] ?></small><br>
        <a href="experience.php?edit=<?= $e['Idexperience'] ?>" class="btn btn-primary btn-sm mt-2">
            Modifier
        </a>
     <?php endforeach; ?>
      <?php endif; ?>

            </div>
          
        </div>

        
        <div class="col-md-3 mb-3"  style="min-height:600px;">

</div>
        
        <div class="col-md-5 mb-3">
    <h3 class="fw-bold mb-3">Choisissez votre modèle de CV</h3>
    <a href="template.php" class="text-decoration-none">
        <div class="card shadow-sm border-0 card-hover" style="min-height: 200px; border-left: 5px solid #0d6efd;">
            <div class="card-body text-center d-flex flex-column justify-content-center">
                <h5 class="card-title fw-bold text-primary">Modèle de CV</h5>
                <p class="card-text text-muted">Cliquez pour choisir votre modèle</p>
            </div>
        </div>
    </a>
</div>

    </div>
</div>


<script src="bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>

</body>
</html>


