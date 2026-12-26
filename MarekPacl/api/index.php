<?php
 
header('Content-Type: application/json');
 
//echo $_SERVER['REQUEST_METHOD'];
 
// Databáze
 
switch ($_SERVER['REQUEST_METHOD']) {
 
    case 'GET':
        // $query = $pdo->prepare('Select * from table');
        // $query->execute();
        //isset($_get['id'])
        //if(ctype_digit(id))
        //
        //{$new query = $pdo->prepare('select * from table Where id === ?')
        //}
        //else
        //{echo chybová hláška}
        // $data = $query->fetchAll();
 
        // echo json_encode($data);s
 
        break;
 
    case 'POST':
 
        // DATA
        $_POST;
 
        break;
 
    case 'PUT':
 
        $id = $_GET['id'] ?? null;
        if (!$id) {
            echo json_encode([
               
                'status' => 'error',
                'message' => 'Chybí ID'
            ]);
        }
 
        // DATA
        $rawData = file_get_contents('php://input');
        parse_str($rawData, $data);
        // Data jsou v $data
 
        break;
 
    case 'DELETE':
        break;
 
}