<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


require_once __DIR__ . "/../libraries/PHPMailer/PHPMailer.php";
require_once __DIR__ . "/../libraries/PHPMailer/SMTP.php";
require_once __DIR__ . "/../libraries/PHPMailer/Exception.php";

class RendezvousController extends Controller {

    public function index(){

        session_start();

        if(!isset($_SESSION['user_id'])){
            header("Location: ?url=user/login");
            exit;
        }

        $rendezvousModel = $this->model("Rendezvous");

       $data['rendezvous'] = $rendezvousModel->getAll(
            $_SESSION['user_id'],
           isset($_SESSION['user_role']) ? $_SESSION['user_role'] : 'user'
        );
        $this->view("rendezvous/index", $data);

    }

    public function add(){

    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: ?url=user/login");
        exit;
    }

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $data = [
            'user_id' => $_SESSION['user_id'],
            'service_id' => $_POST['service_id'],
            'date_rdv' => $_POST['date_rdv'],
            'heure_rdv' => $_POST['heure_rdv'],
            'statut' => 'en_attente'
        ];

        $rendezvousModel = $this->model("Rendezvous");

        if($rendezvousModel->create($data)){
            header("Location: ?url=rendezvous/index");
            exit;
        } else {
            echo "Erreur lors de l'ajout";
        }

    } else {

        $this->view("rendezvous/ajouter");

    }

}

public function edit($id){

    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: ?url=user/login");
        exit;
    }

    $rendezvousModel = $this->model("Rendezvous");

    if($_SERVER['REQUEST_METHOD'] == 'POST'){

        $data = [
            'id' => $id,
            'service_id' => $_POST['service_id'],
            'date_rdv' => $_POST['date_rdv'],
            'heure_rdv' => $_POST['heure_rdv']
        ];

        if($rendezvousModel->update($data)){
            header("Location: ?url=rendezvous/index");
            exit;
        }

    } else {

        $data['rdv'] = $rendezvousModel->getById($id);

        $this->view("rendezvous/edit", $data);
    }
}

public function delete($id){

    session_start();

    if(!isset($_SESSION['user_id'])){
        header("Location: ?url=user/login");
        exit;
    }

    $rendezvousModel = $this->model("Rendezvous");

    if($rendezvousModel->delete($id)){
        header("Location: ?url=rendezvous/index");
        exit;
    } else {
        echo "Erreur lors de la suppression";
    }
}

public function confirm($id){

    session_start();

    if($_SESSION['user_role'] != 'admin'){
        echo "Accès refusé";
        exit;
    }

    $rendezvousModel = $this->model("Rendezvous");

    if($rendezvousModel->confirm($id)){
        header("Location: ?url=rendezvous/index");
        exit;
    }

    if($rendezvousModel->confirm($id)){

    $rdv = $rendezvousModel->getWithUser($id);

   if($rendezvousModel->confirm($id)){

    $rdv = $rendezvousModel->getWithUser($id);

    $mail = new PHPMailer(true);

    try {

        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;

        $mail->Username = 'zeyditoure11@gmail.com'; // TON EMAIL
        $mail->Password = 'qxjh vxkg lidh sdbl'; // MOT DE PASSE APP

        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        $mail->setFrom('zeyditoure11@gmail.com', 'Gestion RDV');
        $mail->addAddress($rdv['email']);

        $mail->isHTML(true);
        $mail->Subject = 'Confirmation de rendez-vous';
        $mail->Body = "
            <h3>Bonjour,</h3>
            <p>Votre rendez-vous a été confirmé :</p>
            <p><strong>Date :</strong> {$rdv['date_rdv']}</p>
            <p><strong>Heure :</strong> {$rdv['heure_rdv']}</p>
        ";

        $mail->send();

    } catch (Exception $e) {
        echo "Erreur mail: {$mail->ErrorInfo}";
    }

    header("Location: ?url=rendezvous/index");
    exit;
}
    header("Location: ?url=rendezvous/index");
    exit;
}
}




}

