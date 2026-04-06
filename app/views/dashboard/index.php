<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">
        <div class="card-body">
            <?php require_once "../app/views/layout/header.php"; ?>

            <h2>Dashboard</h2>
            <p>Bienvenue <strong><?php echo $_SESSION['user_name']; ?></strong></p>

            <hr>

            <a href="?url=rendezvous/index" class="btn btn-success">
                Gérer les rendez-vous
            </a>

            <a href="?url=user/logout" class="btn btn-danger">
                Déconnexion
            </a>

        </div>
    </div>

</div>

</body>

</html>