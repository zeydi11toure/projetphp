<?php

class UserController extends Controller {

    public function login(){

        if($_SERVER['REQUEST_METHOD'] == 'POST'){

            $email = $_POST['email'];
            $password = $_POST['password'];

            $userModel = $this->model("User");

            $user = $userModel->login($email, $password);

            if($user){

                session_start();

                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nom'];
                $_SESSION['user_role'] = $user['role'];

                header("Location: ?url=dashboard/index");
                exit;

            } else {

                echo "Email ou mot de passe incorrect";

            }

        } else {

            $this->view("users/login");

        }

    }

    public function index(){
    header("Location: ?url=user/login");
    exit;
}

public function register(){

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $data = [
            'nom' => $_POST['nom'],
            'email' => $_POST['email'],
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
            'role' => 'user'
        ];

        $userModel = $this->model("User");

        if($userModel->register($data)){
            header("Location: ?url=user/login");
            exit;
        } else {
            echo "Erreur lors de l'inscription";
        }

    } else {

        $this->view("users/register");

    }

}

}
