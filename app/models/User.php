<?php

class User extends Model {

    public function login($email, $password){

        $query = "SELECT * FROM users WHERE email = :email LIMIT 1";

        $stmt = $this->db->prepare($query);

        $stmt->bindParam(":email", $email);

        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])){
            return $user;
        }

        return false;

    }

   public function register($data){

    $query = "INSERT INTO users (nom, email, password, role)
              VALUES (:nom, :email, :password, :role)";

    $stmt = $this->db->prepare($query);

    $stmt->bindParam(":nom", $data['nom']);
    $stmt->bindParam(":email", $data['email']);
    $stmt->bindParam(":password", $data['password']);
    $stmt->bindParam(":role", $data['role']);

    return $stmt->execute();
}
}