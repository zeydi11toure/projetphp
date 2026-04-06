<!DOCTYPE html>
<html>

<head>
    <title>Liste des rendez-vous</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php require_once "../app/views/layout/header.php"; ?>

<h1>Liste des rendez-vous</h1>
<a href="?url=rendezvous/add" class="btn btn-success mb-3">
     Ajouter un rendez-vous
</a>
<table class="table table-striped table-bordered table-hover">

<tr>
    <th>ID</th>
    <th>Date</th>
    <th>Heure</th>
    <th>Statut</th>
    <th>Service</th>
    <th>Actions</th>
</tr>

<?php foreach($data['rendezvous'] as $rdv): ?>

<tr>
    <td ><?php echo $rdv['id']; ?></td>
    <td><?php echo $rdv['date_rdv']; ?></td>
    <td><?php echo $rdv['heure_rdv']; ?></td>
    <td><?php echo $rdv['statut']; ?></td>
    <td><?php echo $rdv['nom_service']; ?></td>
      <td>
        <a href="?url=rendezvous/edit/<?php echo $rdv['id']; ?>" 
           class="btn btn-warning btn-sm">Modifier</a>
         <a href="?url=rendezvous/delete/<?php echo $rdv['id']; ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Voulez-vous supprimer ce rendez-vous ?')">
        Supprimer
    </a>
     <?php if(isset($_SESSION['user_role']) && $_SESSION['user_role'] == 'admin'): ?>

    <a href="?url=rendezvous/confirm/<?php echo $rdv['id']; ?>" 
       class="btn btn-success btn-sm">
        Confirmer
    </a>

<?php endif; ?>
    </td>
   
</tr>


<?php endforeach; ?>

</table>

</body>

</html>
