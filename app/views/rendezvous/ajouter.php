<?php require_once "../app/views/layout/header.php"; ?>

<h2>Ajouter un rendez-vous</h2>

<form method="POST" action="?url=rendezvous/add">

<div class="mb-3">
    <label>Service</label>
    <select name="service_id" class="form-control">
        <option value="1">Consultation</option>
        <option value="2">Support technique</option>
        <option value="3">Administration</option>
    </select>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date_rdv" class="form-control" required>
</div>

<div class="mb-3">
    <label>Heure</label>
    <input type="time" name="heure_rdv" class="form-control" required>
</div>

<button type="submit" class="btn btn-primary">
    Ajouter
</button>

</form>

<?php require_once "../app/views/layout/footer.php"; ?>