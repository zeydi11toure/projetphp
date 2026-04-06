<?php require_once "../app/views/layout/header.php"; ?>

<h2>Inscription</h2>

<form method="POST" action="?url=user/register">

<div class="mb-3">
    <label>Nom</label>
    <input type="text" name="nom" class="form-control" required>
</div>

<div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" required>
</div>

<div class="mb-3">
    <label>Mot de passe</label>
    <input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary">S'inscrire</button>

</form>

<?php require_once "../app/views/layout/footer.php"; ?>