
<?php
require_once("fonction.php");

if (!isset($_SESSION['Idetudiant'])) {
    header("Location: connexion.php");
    exit;
}

$competences = getCompetencesByUser($_SESSION['Idetudiant']);
$diplome = getdiplomesByUser($_SESSION['Idetudiant']);
$experience = getexperiencesByUser($_SESSION['Idetudiant']);
$etudiant = getetudiantByUser($_SESSION['Idetudiant']);

$modele = $_GET['modele'] ?? 1;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mon CV</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #eef4fc 0%, #d4e3fa 100%);
            font-family: "Segoe UI", sans-serif;
            min-height: 100vh;
        }
        .cv-toolbar {
            max-width: 900px;
            margin: 24px auto 0;
            background: #ffffff;
            padding: 14px 20px;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, 0.06);
        }
        .cv-container {
            max-width: 900px;
            margin: 24px auto 48px;
            background: #ffffff;
            padding: 40px;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.09);
        }
        .section-title {
            border-left: 4px solid #0d6efd;
            padding-left: 12px;
            margin-bottom: 18px;
            font-weight: 700;
            font-size: 1.25rem;
            color: #1e293b;
        }
        .experience-card, .diplome-card, .competence-card {
            border-left: 4px solid #0d6efd;
            padding: 16px;
            background: #f8faff;
            border: 1px solid #e6effd;
            border-left-width: 4px;
            border-radius: 8px;
            margin-bottom: 14px;
        }
        .cv-sidebar-sheet {
            max-width: 900px;
            margin: 24px auto 48px;
            background: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.09);
        }
        .cv-sidebar-panel {
            background: linear-gradient(180deg, #0d6efd 0%, #0a58ca 100%);
            color: #ffffff;
            padding: 36px 28px;
        }
        @media print {
            body {
                background: #ffffff;
            }
            .no-print {
                display: none !important;
            }
            .cv-container, .cv-sidebar-sheet {
                box-shadow: none;
                margin: 0;
                max-width: 100%;
                border-radius: 0;
            }
        }
    </style>
</head>
<body>

<nav class="navbar px-3 no-print">
    <span class="navbar-brand mb-0 h1"></span>

    <a href="deconnexion.php" class="btn btn-danger">
        Déconnexion
    </a>
</nav>

<div class="cv-toolbar d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
    <div class="d-flex flex-wrap gap-2">
        <a href="template.php" class="btn btn-outline-primary btn-sm">Changer de modèle</a>
        <a href="cvfinal.php?modele=1" class="btn btn-sm <?= $modele != 2 ? 'btn-primary' : 'btn-outline-secondary' ?>">Modèle 1</a>
        <a href="cvfinal.php?modele=2" class="btn btn-sm <?= $modele == 2 ? 'btn-primary' : 'btn-outline-secondary' ?>">Modèle 2</a>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-dark btn-sm">
        Imprimer / Enregistrer en PDF
    </button>
</div>

<?php if ($modele != 2): ?>
<div class="cv-container">

    <!-- HEADER -->
    <div class="text-center pb-4 mb-4 border-bottom">
        <h1 class="fw-bold text-dark mb-2"><?= htmlspecialchars($etudiant['Nom'] . " " . $etudiant['Prenom']) ?></h1>
        <p class="text-muted mb-1">
            <?= htmlspecialchars($etudiant['Email']) ?> &bull; <?= htmlspecialchars($etudiant['Telephone']) ?>
        </p>
        <p class="small text-secondary mb-0">Né(e) le <?= htmlspecialchars($etudiant['Datenaissance']) ?></p>
    </div>

    <!-- PROFIL -->
    <div class="mb-4">
        <div class="section-title">Profil</div>
        <p class="text-secondary mb-0"><?= nl2br(htmlspecialchars($etudiant['description'])) ?></p>
    </div>

    <!-- EXPERIENCES -->
    <div class="mb-4">
        <div class="section-title">Expériences Professionnelles</div>

        <?php if (empty($experience)): ?>
            <p class="text-muted small">Aucune expérience renseignée.</p>
        <?php else: ?>
            <?php foreach ($experience as $exp): ?>
                <div class="experience-card">
                    <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2">
                        <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($exp['Poste']) ?></h5>
                        <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($exp['Duree']) ?></span>
                    </div>
                    <p class="fw-semibold text-primary mb-1"><?= htmlspecialchars($exp['Entreprise']) ?></p>
                    <p class="small text-muted mb-2"><?= htmlspecialchars($exp['Datedebut']) ?> &rarr; <?= htmlspecialchars($exp['Datefin']) ?></p>
                    <p class="small text-secondary mb-0"><?= nl2br(htmlspecialchars($exp['Description'])) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- DIPLOMES -->
    <div class="mb-4">
        <div class="section-title">Diplômes</div>

        <?php if (empty($diplome)): ?>
            <p class="text-muted small">Aucun diplôme renseigné.</p>
        <?php else: ?>
            <?php foreach ($diplome as $d): ?>
                <div class="diplome-card">
                    <h6 class="fw-bold text-dark mb-1">
                        <?= htmlspecialchars($d['Nomdiplome']) ?> <span class="text-muted fw-normal">(<?= htmlspecialchars($d['Niveau']) ?>)</span>
                    </h6>
                    <p class="small text-dark mb-1">Spécialité : <?= htmlspecialchars($d['Specialite']) ?></p>
                    <p class="small text-muted mb-0">Obtenu en <?= htmlspecialchars($d['Dateobtention']) ?> &mdash; <?= htmlspecialchars($d['Etablissement']) ?></p>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- COMPETENCES -->
    <div class="mb-2">
        <div class="section-title">Compétences</div>

        <?php if (empty($competences)): ?>
            <p class="text-muted small">Aucune compétence renseignée.</p>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($competences as $c): ?>
                    <div class="col-md-6">
                        <div class="competence-card h-100 mb-0">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($c['Nomcompt']) ?></div>
                            <div class="small text-primary fw-semibold"><?= htmlspecialchars($c['Type']) ?></div>
                            <div class="small text-muted">Niveau : <?= htmlspecialchars($c['Niveau']) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

</div>

<?php else: ?>

<div class="cv-sidebar-sheet">
    <div class="row g-0">

        <!-- Bande latérale -->
        <div class="col-md-4 cv-sidebar-panel">
            <h2 class="fw-bold mb-1"><?= htmlspecialchars($etudiant['Nom']) ?></h2>
            <h4 class="fw-normal opacity-90 mb-3"><?= htmlspecialchars($etudiant['Prenom']) ?></h4>
            <hr class="border-light opacity-50">

            <p class="small mb-2">
                <strong class="d-block opacity-75">Email</strong>
                <?= htmlspecialchars($etudiant['Email']) ?>
            </p>
            <p class="small mb-2">
                <strong class="d-block opacity-75">Téléphone</strong>
                <?= htmlspecialchars($etudiant['Telephone']) ?>
            </p>
            <p class="small mb-4">
                <strong class="d-block opacity-75">Date de naissance</strong>
                <?= htmlspecialchars($etudiant['Datenaissance']) ?>
            </p>

            <h5 class="fw-bold border-bottom border-light border-opacity-50 pb-2 mb-3">Compétences</h5>
            <?php if (empty($competences)): ?>
                <p class="small opacity-75">Aucune compétence renseignée.</p>
            <?php else: ?>
                <ul class="list-unstyled small mb-0">
                    <?php foreach ($competences as $c): ?>
                        <li class="mb-2">
                            <strong><?= htmlspecialchars($c['Nomcompt']) ?></strong><br>
                            <span class="opacity-75"><?= htmlspecialchars($c['Type']) ?> &bull; <?= htmlspecialchars($c['Niveau']) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>

        <!-- Contenu principal -->
        <div class="col-md-8 p-4 p-md-5">

            <div class="mb-4">
                <div class="section-title">Profil</div>
                <p class="text-secondary mb-0"><?= nl2br(htmlspecialchars($etudiant['description'])) ?></p>
            </div>

            <div class="mb-4">
                <div class="section-title">Expériences</div>
                <?php if (empty($experience)): ?>
                    <p class="text-muted small">Aucune expérience renseignée.</p>
                <?php else: ?>
                    <?php foreach ($experience as $exp): ?>
                        <div class="experience-card">
                            <div class="d-flex flex-wrap justify-content-between align-items-baseline gap-2">
                                <h6 class="fw-bold text-dark mb-1"><?= htmlspecialchars($exp['Poste']) ?> &mdash; <span class="text-primary"><?= htmlspecialchars($exp['Entreprise']) ?></span></h6>
                                <span class="badge bg-primary-subtle text-primary"><?= htmlspecialchars($exp['Duree']) ?></span>
                            </div>
                            <p class="small text-muted mb-2"><?= htmlspecialchars($exp['Datedebut']) ?> &rarr; <?= htmlspecialchars($exp['Datefin']) ?></p>
                            <p class="small text-secondary mb-0"><?= nl2br(htmlspecialchars($exp['Description'])) ?></p>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div>
                <div class="section-title">Diplômes</div>
                <?php if (empty($diplome)): ?>
                    <p class="text-muted small">Aucun diplôme renseigné.</p>
                <?php else: ?>
                    <?php foreach ($diplome as $d): ?>
                        <div class="diplome-card">
                            <div class="fw-bold text-dark">
                                <?= htmlspecialchars($d['Nomdiplome']) ?> <span class="text-muted fw-normal">(<?= htmlspecialchars($d['Niveau']) ?>)</span>
                            </div>
                            <div class="small text-primary fw-semibold">Spécialité : <?= htmlspecialchars($d['Specialite']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($d['Etablissement']) ?> &mdash; <?= htmlspecialchars($d['Dateobtention']) ?></div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<?php endif; ?>

<script src="bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
</body>
</html>