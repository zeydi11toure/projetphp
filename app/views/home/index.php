<!DOCTYPE html>
<html>

<head>
    <title>Accueil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">Gestion RDV</a>

        <div>
            <a href="?url=user/login" class="btn btn-outline-light me-2">Connexion</a>
            <a href="?url=user/register" class="btn btn-primary">Inscription</a>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<div class="container mt-5">
    <div class="row align-items-center">

        <!-- Texte -->
        <div class="col-md-6">
            <h1 class="fw-bold mb-3">
                Gérez vos rendez-vous facilement
            </h1>

            <p class="lead">
                Connectez-vous pour planifier, modifier et suivre vos rendez-vous en toute simplicité.
            </p>

            <a href="?url=user/login" class="btn btn-success btn-lg mt-3">
                Commencer
            </a>
        </div>

        <!-- Image -->
        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/2921/2921222.png" 
                 class="img-fluid" 
                 style="max-height: 300px;">
        </div>

    </div>
</div>

<!-- Section avantages -->
<div class="container mt-5">
    <div class="row text-center">

        <div class="col-md-4">
            <h4> Rapide</h4>
            <p>Planifiez vos rendez-vous en quelques clics.</p>
        </div>

        <div class="col-md-4">
            <h4> Sécurisé</h4>
            <p>Vos données sont protégées et confidentielles.</p>
        </div>

        <div class="col-md-4">
            <h4> Notifications</h4>
            <p>Recevez des confirmations par email.</p>
        </div>

    </div>
</div>

</body>

</html>