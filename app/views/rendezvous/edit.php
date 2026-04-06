<?php require_once "../app/views/layout/header.php"; ?>

<h2>Modifier un rendez-vous</h2>

<form method="POST">

<div class="mb-3">
    <label>Service</label>
    <select name="service_id" class="form-control">
        <option value="1" <?php if($data['rdv']['service_id']==1) echo "selected"; ?>>Consultation</option>
        <option value="2" <?php if($data['rdv']['service_id']==2) echo "selected"; ?>>Support technique</option>
        <option value="3" <?php if($data['rdv']['service_id']==3) echo "selected"; ?>>Administration</option>
    </select>
</div>

<div class="mb-3">
    <label>Date</label>
    <input type="date" name="date_rdv" value="<?php echo $data['rdv']['date_rdv']; ?>" class="form-control">
</div>

<div class="mb-3">
    <label>Heure</label>
    <input type="time" name="heure_rdv" value="<?php echo $data['rdv']['heure_rdv']; ?>" class="form-control">
</div>

<button class="btn btn-primary">Modifier</button>

</form>

<?php require_once "../app/views/layout/footer.php"; ?>