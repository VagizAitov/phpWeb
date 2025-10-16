<?php

$host = 'MySQL-8.0';
$dbname = 'art';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    echo json_encode(['error' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

function getItems() {
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM list");
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $items;
    } catch(PDOException $e) {
        return json_encode(['error' => $e->getMessage()]);
    }
}

function getAjax() {
    global $pdo;

    try {
        $stmt = $pdo->query("SELECT * FROM list");
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($items);
    } catch(PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}

function getList($params) {
    global $pdo;
    $sql ="SELECT * FROM list WHERE list.name LIKE \"%" . $params . "%\"";

    try {
        $stmt = $pdo->query($sql);
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($items);
    } catch(PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}

function addItem() {
    global $pdo;

    $input = json_decode(file_get_contents('php://input'), true);


    try {
        $sql = "";
        if($input['type']==1){
            $sql="INSERT INTO zakaz (display_name,email,phone) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $input['display_name'],
                $input['email'],
                $input['phone']]);

        } else {
            $sql="INSERT INTO rassilka (email) VALUES (?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $input['email']]);
        }

        echo json_encode(['id' => $pdo->lastInsertId(), 'message' => 'Item added successfully']);
    } catch(PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Обновить запись
function updateItem() {
    global $pdo;

    $input = json_decode(file_get_contents('php://input'), true);

    if(!isset($input['id'])) {
        echo json_encode(['error' => 'ID is required']);
        return;
    }

    try {
        $sql = "UPDATE list SET name = ?, author = ?, description = ?, imgurl = ? WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            isset($input['name']) ? $input['name'] : null,
            isset($input['author']) ? $input['author'] : null,
            isset($input['description']) ? $input['description'] : null,
            isset($input['imgurl']) ? $input['imgurl'] : null,
            $input['id']
        ]);

        echo json_encode(['message' => 'Item updated successfully']);
    } catch(PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}

// Удалить запись
function deleteItem() {
    global $pdo;

    $input = json_decode(file_get_contents('php://input'), true);

    if(!isset($input['id'])) {
        echo json_encode(['error' => 'ID is required']);
        return;
    }

    try {
        $sql = "DELETE FROM list WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$input['id']]);

        echo json_encode(['message' => 'Item deleted successfully']);
    } catch(PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
    }
}
?>