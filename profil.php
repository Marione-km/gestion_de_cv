<?php
require_once("fonction.php");

if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}

$competences = getCompetencesByUser($_SESSION['Idetudiant']);
$diplome = getdiplomesByUser($_SESSION['Idetudiant']);
$experience = getexperiencesByUser($_SESSION['Idetudiant']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <title>Espace CV — Tableau de bord</title>
    <style>
        body {
            background: linear-gradient(135deg, #eef4fc 0%, #d4e3fa 100%);
            min-height: 100vh;
        }
        .section-card {
            background-color: #ffffff;
            border: none;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(13, 110, 253, 0.08);
        }
        .item-card {
            background-color: #f8faff;
            border: 1px solid #e1ecff;
            border-left: 4px solid #0d6efd;
            border-radius: 10px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .item-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 16px rgba(13, 110, 253, 0.14);
        }
        .template-cta {
            background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
            color: #ffffff;
            border-radius: 14px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }
        .template-cta:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(13, 110, 253, 0.3);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container">
        <span class="navbar-brand fw-bold text-primary mb-0">Générateur de CV</span>
        <a href="deconnexion.php" class="btn btn-danger">
        Déconnexion
    </a>
    </div>
</nav>

<div class="container py-5">
    <!-- En-tête -->
    <div class="text-center mb-5">
        <h1 class="fw-bold text-dark">Bienvenue sur votre espace CV</h1>
        <p class="text-secondary">Gérez facilement vos compétences, diplômes et expériences professionnelles</p>
    </div>

    <div class="row g-4">

        <!-- Colonne 1 : Mes compétences -->
        <div class="col-lg-6">
            <div class="card section-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h4 class="fw-bold text-primary mb-0">Mes compétences</h4>
                    <a href="competence.php" class="btn btn-primary btn-sm">+ Ajouter</a>
                </div>

                <?php if (empty($competences)): ?>
                    <div class="text-center text-muted py-4">
                        <p class="mb-0">Aucune compétence enregistrée pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($competences as $c): ?>
                            <div class="item-card p-3 d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($c['Nomcompt']) ?></h6>
                                    <div class="small text-muted">
                                        <span class="badge bg-primary-subtle text-primary me-1"><?= htmlspecialchars($c['Type']) ?></span>
                                        <span>Niveau : <strong><?= htmlspecialchars($c['Niveau']) ?></strong></span>
                                    </div>
                                </div>
                                <a href="competence.php?edit=<?= $c['Idcompetence'] ?>" class="btn btn-outline-primary btn-sm">
                                    Modifier
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card section-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h4 class="fw-bold text-primary mb-0">Mes diplômes</h4>
                    <a href="diplome.php" class="btn btn-primary btn-sm">+ Ajouter</a>
                </div>

                <?php if (empty($diplome)): ?>
                    <div class="text-center text-muted py-4">
                        <p class="mb-0">Aucun diplôme enregistré pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($diplome as $d): ?>
                            <div class="item-card p-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($d['Nomdiplome']) ?></h6>
                                        <p class="small text-primary fw-semibold mb-1">
                                            <?= htmlspecialchars($d['Etablissement']) ?> — <?= htmlspecialchars($d['Dateobtention']) ?>
                                        </p>
                                        <p class="small text-muted mb-0">
                                            Niveau : <?= htmlspecialchars($d['Niveau']) ?> | Spécialité : <?= htmlspecialchars($d['Specialite']) ?>
                                        </p>
                                    </div>
                                    <a href="diplome.php?edit=<?= $d['Iddiplome'] ?>" class="btn btn-outline-primary btn-sm ms-2">
                                        Modifier
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card section-card p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h4 class="fw-bold text-primary mb-0">Mes expériences</h4>
                    <a href="experience.php" class="btn btn-primary btn-sm">+ Ajouter</a>
                </div>

                <?php if (empty($experience)): ?>
                    <div class="text-center text-muted py-4">
                        <p class="mb-0">Aucune expérience enregistrée pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="d-flex flex-column gap-3">
                        <?php foreach ($experience as $e): ?>
                            <div class="item-card p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold text-dark mb-0"><?= htmlspecialchars($e['Poste']) ?></h6>
                                        <span class="small text-primary fw-semibold"><?= htmlspecialchars($e['Entreprise']) ?></span>
                                    </div>
                                    <a href="experience.php?edit=<?= $e['Idexperience'] ?>" class="btn btn-outline-primary btn-sm">
                                        Modifier
                                    </a>
                                </div>
                                <p class="small text-muted mb-2">
                                    Du <?= htmlspecialchars($e['Datedebut']) ?> au <?= htmlspecialchars($e['Datefin']) ?> (<?= htmlspecialchars($e['Duree']) ?>)
                                </p>
                                <p class="small text-secondary mb-0">
                                    <?= htmlspecialchars($e['Description']) ?>
                                </p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card section-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h4 class="fw-bold text-primary mb-3 pb-2 border-bottom">Générer mon CV</h4>
                    <p class="text-secondary small">
                        Vos informations sont prêtes ? Choisissez un modèle de mise en page pour visualiser et exporter votre CV.
                    </p>
                </div>

                <a href="template.php" class="text-decoration-none mt-3">
                    <div class="template-cta p-4 text-center">
                        <h5 class="fw-bold mb-2">Choisir mon modèle de CV</h5>
                        <p class="small mb-3 opacity-75">Cliquez ici pour sélectionner un template et générer votre CV</p>
                        <span class="btn btn-light text-primary fw-bold btn-sm px-4">C'est parti</span>
                    </div>
                </a>
            </div>
        </div>

    </div>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
</body>
</html>