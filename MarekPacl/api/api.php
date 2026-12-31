<?php
try {
    // Vytvoření spojení s databázi
    $pdo = new PDO('mysql:host=localhost;dbname=skola;charset=utf8', 'root', '');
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
    // přečte JSON poslaný z Postmana
    $data = json_decode(file_get_contents('php://input'), true);

    $query = $pdo->prepare('INSERT INTO filmy_pacl (nazev, zanr, rok, delka, hodnoceni) VALUES (?, ?, ?, ?, ?)');
    $query->execute([$data['nazev'], $data['zanr'], $data['rok'], $data['delka'], $data['hodnoceni']]);

    echo json_encode(['message' => 'Film přidán'], JSON_UNESCAPED_UNICODE);
    break;
    
    case 'PUT':
    $id = $_GET['id'] ?? null;
    if (!$id) {
        echo json_encode(['message' => 'Chybí ID'], JSON_UNESCAPED_UNICODE);
        break;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $query = $pdo->prepare('UPDATE filmy_pacl SET nazev = ?, zanr = ?, rok = ?, delka = ?, hodnoceni = ? WHERE id = ?');
    $query->execute([$data['nazev'], $data['zanr'], $data['rok'], $data['delka'], $data['hodnoceni'], $id]);

    echo json_encode(['message' => 'Film upraven'], JSON_UNESCAPED_UNICODE);
    break;

    case 'DELETE':
    $id = $_GET['id'] ?? null;
    if (!$id) {
        echo json_encode(['message' => 'Chybí ID'], JSON_UNESCAPED_UNICODE);
        break;
    }

    $query = $pdo->prepare('DELETE FROM filmy_pacl WHERE id = ?');
    $query->execute([$id]);

    echo json_encode(['message' => 'Film smazán'], JSON_UNESCAPED_UNICODE);
    break;
}