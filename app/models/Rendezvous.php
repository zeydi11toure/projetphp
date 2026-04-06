<?php

class Rendezvous extends Model {

  public function getAll($user_id, $role){

    if($role == 'admin'){

        $query = "SELECT rendezvous.*, services.nom_service 
                  FROM rendezvous
                  JOIN services ON rendezvous.service_id = services.id";

        $stmt = $this->db->prepare($query);

    } else {

        $query = "SELECT rendezvous.*, services.nom_service 
                  FROM rendezvous
                  JOIN services ON rendezvous.service_id = services.id
                  WHERE rendezvous.user_id = :user_id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
    }

    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
    public function create($data){

    $query = "INSERT INTO rendezvous (user_id, service_id, date_rdv, heure_rdv, statut)
              VALUES (:user_id, :service_id, :date_rdv, :heure_rdv, :statut)";

    $stmt = $this->db->prepare($query);

    $stmt->bindParam(":user_id", $data['user_id']);
    $stmt->bindParam(":service_id", $data['service_id']);
    $stmt->bindParam(":date_rdv", $data['date_rdv']);
    $stmt->bindParam(":heure_rdv", $data['heure_rdv']);
    $stmt->bindParam(":statut", $data['statut']);

    return $stmt->execute();
}

public function getById($id){

    $query = "SELECT * FROM rendezvous WHERE id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

public function update($data){

    $query = "UPDATE rendezvous 
              SET service_id = :service_id,
                  date_rdv = :date_rdv,
                  heure_rdv = :heure_rdv
              WHERE id = :id";

    $stmt = $this->db->prepare($query);

    $stmt->bindParam(":service_id", $data['service_id']);
    $stmt->bindParam(":date_rdv", $data['date_rdv']);
    $stmt->bindParam(":heure_rdv", $data['heure_rdv']);
    $stmt->bindParam(":id", $data['id']);

    return $stmt->execute();
}

public function delete($id){

    $query = "DELETE FROM rendezvous WHERE id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $id);

    return $stmt->execute();
}

public function confirm($id){

    $query = "UPDATE rendezvous SET statut = 'confirmé' WHERE id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $id);

    return $stmt->execute();
}

public function getWithUser($id){

    $query = "SELECT rendezvous.*, users.email 
              FROM rendezvous
              JOIN users ON rendezvous.user_id = users.id
              WHERE rendezvous.id = :id";

    $stmt = $this->db->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}

