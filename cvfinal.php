
<!DOCTYPE html>
<html lang="fr">
    <?php
require_once("fonction.php");
$competences = getCompetencesByUser($_SESSION['Idetudiant']);
$diplome= getdiplomesByUser($_SESSION['Idetudiant']);
$experience=getexperiencesByUser($_SESSION['Idetudiant']);
$etudiant= getetudiantByUser($_SESSION['Idetudiant']);
if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}



$modele = $_GET['modele'] ?? 1;
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon CV</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <style>
        body {
            background: #f4f6f9;
            font-family: "Segoe UI", sans-serif;
        }
        .cv-container {
            max-width: 900px;
            margin: 40px auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }
        .section-title {
            border-left: 4px solid #0d6efd;
            padding-left: 10px;
            margin-bottom: 20px;
            font-weight: bold;
            font-size: 1.4rem;
        }
        .info-label {
            font-weight: bold;
            color: #555;
        }
        .experience-card, .diplome-card, .competence-card {
            border-left: 4px solid #0d6efd;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 6px;
            margin-bottom: 15px;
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
<?php if($modele==1):?>
<div class="cv-container">

    <!-- HEADER -->
    <div class="text-center mb-4">
        <h1 class="fw-bold"><?= $etudiant['Nom'] . " " . $etudiant['Prenom'] ?></h1>
        <p class="text-muted"><?= $etudiant['Email'] ?> • <?= $etudiant['Telephone'] ?></p>
        <p><?= $etudiant['Datenaissance'] ?></p>
    </div>

    <!-- PROFIL -->
    <div class="mb-4">
        <div class="section-title">Profil</div>
        <p><?= $etudiant['description'] ?></p>
    </div>

    <!-- EXPERIENCES -->
    <div class="mb-4">
        <div class="section-title">Expériences Professionnelles</div>

        <?php foreach($experience as $exp): ?>
            <div class="experience-card">
                <h5 class="fw-bold"><?= $exp['Poste'] ?></h5>
                <p class="mb-1"><strong><?= $exp['Entreprise'] ?></strong></p>
                <p class="text-muted"><?= $exp['Datedebut'] ?> → <?= $exp['Datefin'] ?> - <?= $exp['Duree'] ?></p>
                <p><?= $exp['Description'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- DIPLOMES -->
    <div class="mb-4">
        <div class="section-title">Diplômes</div>

        <?php foreach($diplome as $d): ?>
            <div class="diplome-card">
                <h6 class="fw-bold"><?= $d['Nomdiplome'] ?> (<?= $d['Niveau'] ?>)</h6>
                <p class="mb-1">Spécialité : <?= $d['Specialite'] ?></p>
                <p class="text-muted">Obtenu en <?= $d['Dateobtention'] ?> — <?= $d['Etablissement'] ?></p>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- COMPETENCES -->
    <div class="mb-4">
        <div class="section-title">Compétences</div>

        <div class="row">
            <?php foreach($competences as $c): ?>
                <div class="col-md-6">
                    <div class="competence-card">
                        <strong><?= $c['Nomcompt'] ?> - <?= $c['Type'] ?></strong><br>
                        <small class="text-muted"><?= $c['Niveau'] ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

</div>

<?php else:?>


<div class="container my-4 shadow-lg" style="max-width:900px; background:white; border-radius:10px;">
    <div class="row">

        <!-- Bande latérale -->
        <div class="col-md-4 text-white p-4" style="background:#0d6efd; border-radius:10px 0 0 10px;">
            <h2 class="fw-bold"><?= $etudiant['Nom'] ?><br><?= $etudiant['Prenom'] ?></h2>
            <hr>
            <p><strong>Email :</strong><br><?= $etudiant['Email'] ?></p>
            <p><strong>Téléphone :</strong><br><?= $etudiant['Telephone'] ?></p>
            <p><strong>Adresse :</strong><br><?= $etudiant['Datenaissance'] ?></p>

            <h4 class="mt-4">Compétences</h4>
            <ul>
                <?php foreach($competences as $c): ?>
                    <li><?= $c['Nomcompt'] ?> (<?= $c['Niveau'] ?>)</li>
                <?php endforeach; ?>
            </ul>
        </div>

        <!-- Contenu principal -->
        <div class="col-md-8 p-4">

            <h3 class="fw-bold">Profil</h3>
            <p><?= $etudiant['description'] ?></p>

            <h3 class="fw-bold mt-4">Expériences</h3>
            <?php foreach($experience as $exp): ?>
                <div class="mb-3">
                    <h5><?= $exp['Poste'] ?> — <?= $exp['Entreprise'] ?></h5>
                    <small><?= $exp['Datedebut'] ?> → <?= $exp['Datefin'] ?> - <?= $exp['Duree'] ?></small>
                    <p><?= $exp['Description'] ?></p>
                </div>
            <?php endforeach; ?>

            <h3 class="fw-bold mt-4">Diplômes</h3>
            <?php foreach($diplome as $d): ?>
                <p><strong><?= $d['Nomdiplome'] ?> - <?= $d['Specialite'] ?></strong> (<?= $d['Niveau'] ?>)<br>
                <?= $d['Etablissement'] ?> — <?= $d['Dateobtention'] ?></p>
            <?php endforeach; ?>

        </div>
    </div>
</div>
<?php endif;  ?>