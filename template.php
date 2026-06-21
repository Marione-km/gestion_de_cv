<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Choisir un modèle de CV</title>
    <link rel="stylesheet" href="bootstrap-5.3.8-dist/css/bootstrap.min.css">

    <style>
        .cv-preview {
            border: 2px solid #ddd;
            border-radius: 10px;
            padding: 20px;
            transition: 0.3s;
            cursor: pointer;
        }
        .cv-preview:hover {
            transform: scale(1.03);
            border-color: #0d6efd;
        }
    </style>

    
    
<nav class="navbar px-3">
    <span class="navbar-brand mb-0 h1"></span>

    <a href="deconnexion.php" class="btn btn-danger">
        Déconnexion
    </a>
</nav>

</head>

<body class="bg-light">

<div class="container py-5">
    <h2 class="text-center mb-4">Choisissez un modèle de CV</h2>

    <div class="row">

        <!-- Modèle 1 -->
        <div class="col-md-6">
            <a href="cvfinal.php?modele=1" style="text-decoration:none; color:inherit;">
                <div class="cv-preview shadow-sm">
                    <h4 class="fw-bold">Modèle 1 — Moderne</h4>
                    <p>Design épuré, sections bien structurées, idéal pour un CV professionnel.</p>
                    <img src="modele1.png" class="img-fluid rounded">
                </div>
            </a>
        </div>

        <!-- Modèle 2 -->
        <div class="col-md-6">
            <a href="cvfinal.php?modele=2" style="text-decoration:none; color:inherit;">
                <div class="cv-preview shadow-sm">
                    <h4 class="fw-bold">Modèle 2 — Élégant</h4>
                    <p>Design avec bande latérale, parfait pour mettre en avant le profil.</p>
                    <img src="modele2.png" class="img-fluid rounded">
                </div>
            </a>
        </div>

    </div>
</div>

</body>
</html>







