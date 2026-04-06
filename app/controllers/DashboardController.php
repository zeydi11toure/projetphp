<?php

class DashboardController extends Controller {

    public function index(){

        session_start();

        if(!isset($_SESSION['user_id'])){
            header("Location: ?url=user/login");
            exit;
        }

        $this->view("dashboard/index");

    }

}
