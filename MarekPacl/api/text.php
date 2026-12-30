<?php
echo 'Ahoj';
<?php
header('Content-Type: application/json');
 
//echo $_SERVER['REQUEST_METHOD'];
 
try {
    // Vytvoření spojení s databázi
    $pdo = new PDO('mysql:dbname=d268405_vyuka;host=md417.wedos.net;charset=utf8', 'a268405_vyuka', '693wnngQ.');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

} catch (PDOException $e) {

    // Při chybném vytvoření spojení s databázi nebo při chybném zadání SQL dotazu se na obrazovku vypíše chybová hláška 
    echo $e->getMessage();
    exit;
}
 
switch ($_SERVER['REQUEST_METHOD']) {
 
    case 'GET':
    $id = $_GET['id'] ?? null;

    if ($id === null) {
        // bez ID vrátí všechny filmy
        $query = $pdo->prepare('SELECT * FROM filmy_pacl');
        $query->execute();
    } else {
        // s ID vrátí jen jeden film
        $query = $pdo->prepare('SELECT * FROM filmy_pacl WHERE id = ?');
        $query->execute([$id]);
    }

    echo json_encode($query->fetchAll(PDO::FETCH_ASSOC), JSON_UNESCAPED_UNICODE);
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