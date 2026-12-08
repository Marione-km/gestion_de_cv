<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choisir un modèle de CV</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #eef4fc 0%, #d4e3fa 100%);
            min-height: 100vh;
        }
        .template-card {
            background-color: #ffffff;
            border: 2px solid #e1ecff;
            border-radius: 14px;
            padding: 24px;
            transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            cursor: pointer;
        }
        .template-card:hover {
            transform: translateY(-6px);
            border-color: #0d6efd;
            box-shadow: 0 12px 24px rgba(13, 110, 253, 0.16);
        }
        .preview-box {
            background-color: #f8faff;
            border: 1px solid #e6eefb;
            border-radius: 10px;
            padding: 12px;
            overflow: hidden;
        }
        .preview-box img {
            max-height: 320px;
            width: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white shadow-sm px-4 py-3">
    <div class="container">
        <span class="navbar-brand fw-bold text-primary mb-0">Générateur de CV</span>
        <div class="d-flex gap-2">
            <a href="profil.php" class="btn btn-outline-primary btn-sm fw-semibold">
                Retour à mon espace
            </a>
            <a href="deconnexion.php" class="btn btn-danger">
        Déconnexion
    </a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-dark">Choisissez un modèle de CV</h1>
        <p class="text-secondary mb-0">Sélectionnez la mise en page qui correspond le mieux à votre profil</p>
    </div>

    <div class="row g-4 justify-content-center">

        <!-- Modèle 1 -->
        <div class="col-md-6">
            <a href="cvfinal.php?modele=1" class="text-decoration-none text-dark d-block h-100">
                <div class="template-card shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="fw-bold text-primary mb-0">Modèle 1 — Moderne</h4>
                            <span class="badge bg-primary-subtle text-primary">Classique</span>
                        </div>
                        <p class="text-muted small mb-3">
                            Design épuré et sections bien structurées, idéal pour un CV clair et professionnel.
                        </p>
                    </div>
                    <div class="preview-box">
                        <img src="modele1.png" alt="Aperçu du modèle de CV moderne">
                    </div>
                </div>
            </a>
        </div>

        
        <div class="col-md-6">
            <a href="cvfinal.php?modele=2" class="text-decoration-none text-dark d-block h-100">
                <div class="template-card shadow-sm h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h4 class="fw-bold text-primary mb-0">Modèle 2 — Élégant</h4>
                            <span class="badge bg-info-subtle text-info-emphasis">Bande latérale</span>
                        </div>
                        <p class="text-muted small mb-3">
                            Design avec bande latérale, parfait pour mettre en avant votre profil et vos compétences.
                        </p>
                    </div>
                    <div class="preview-box">
                        <img src="modele2.png" alt="Aperçu du modèle de CV élégant">
                    </div>
                </div>
            </a>
        </div>

    </div>
</div>

<script src="bootstrap-5.3.8-dist/js/bootstrap.min.js"></script>
</body>
</html>