<?php

    use App\Eventos\Model\Participantes;
    $object = new Participantes();

    if (isset($_GET['type'])) {

        // Se verifica si el tipo de vista es 'list' y se llama al método correspondiente

        if ($_GET['type'] == 'list') {

            $result = $object->getAllParticipantes();
            
            include 'app/view/listView.php';
        } 
// Se verifica si el tipo de vista es 'register' y se llama al método correspondiente
        
        elseif ($_GET['type'] == 'register') {

            if (isset($_POST['cedula']) && isset($_POST['nombre']) && isset($_POST['email'])) {
                $id = isset($_POST['id']) ? $_POST['id'] : 0;
                $estado = isset($_POST['estado']) ? $_POST['estado'] : '1';
                
                $result = $object->addParticipantes($id, $_POST['nombre'], $_POST['cedula'], $_POST['email'], $estado);
            }

            include 'app/view/registerView.php';
        }
        // Se verifica si el tipo de vista es 'update'
        elseif ($_GET['type'] == 'update') {
            $id = isset($_GET['id']) ? (int)$_GET['id'] : (isset($_POST['id']) ? (int)$_POST['id'] : 0);

            if (isset($_POST['cedula']) && isset($_POST['nombre']) && isset($_POST['email'])) {
                $estado = isset($_POST['estado']) ? $_POST['estado'] : '1';
                $result = $object->updateParticipante($id, $_POST['nombre'], $_POST['cedula'], $_POST['email'], $estado);
            }

            // Buscamos los datos actuales para mostrarlos en el formulario
            $userData = $object->getParticipanteById($id);
            include 'app/view/registerView.php';
        }
        // Se verifica si el tipo de vista es 'main' y se llama al método correspondiente
        
        elseif ($_GET['type'] == 'main') {

            if(isset($_POST["getParticipantes"])) {
                
                $result = $object->getAllParticipantes();
                header('Content-Type: application/json');
                echo json_encode($result);
                die();
            }

            if(isset($_POST["deleteParticipantes"])) {
                $result = $object->deleteParticipantes($_POST["idParticipantes"]);
                header('Content-Type: application/json');
                echo json_encode($result);
                die();
            }
            
            include 'app/view/participantesView.php';
        }

        // Si el tipo de vista no es válido, se muestra un mensaje de error
        
        else {
            echo "Error: Tipo de vista no válido.";
        }
    } else {
        include 'app/view/welcomeView.php';
    }

    
?>