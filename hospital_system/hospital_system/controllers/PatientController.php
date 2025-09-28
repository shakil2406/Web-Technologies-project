<?php
require_once __DIR__.'/../models/Patient.php';

$patient = new Patient();
$action = $_GET['action'] ?? '';

switch($action){
    case 'list':
        $data = $patient->getAll();
        include __DIR__.'/../views/patients/list.php';
        break;

    case 'search':
        $q = $_GET['q'] ?? '';
        $results = $patient->search($q);
        header('Content-Type: application/json');
        echo json_encode($results);
        break;

    case 'create':
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $res = $patient->create($_POST);
            echo json_encode(['status'=>$res ? 'success' : 'error']);
        }
        break;

    case 'update':
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $id = $_POST['id'];
            $res = $patient->update($id, $_POST);
            echo json_encode(['status'=>$res ? 'success' : 'error']);
        }
        break;

    case 'delete':
        $id = $_GET['id'] ?? 0;
        $res = $patient->delete($id);
        echo json_encode(['status'=>$res ? 'success' : 'error']);
        break;

    default:
        echo "Invalid action";
        break;
}
?>
