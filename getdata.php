<?php
header('Content-Type: application/json'); // Asegura que la respuesta sea JSON puro

include 'database.php';

if (!empty($_POST['id'])) { // Verifica si 'id' está presente en la solicitud
    $id = $_POST['id'];
    
    $pdo = Database::connect();
    $sql = 'SELECT * FROM esp32_table_test WHERE id = ?';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    Database::disconnect();
    
    if ($row) {
        echo json_encode($row); // Devuelve solo un JSON limpio
    } else {
        echo json_encode(["error" => "No data found"]);
    }
} else {
    echo json_encode(["error" => "No ID provided"]);
}
?>

