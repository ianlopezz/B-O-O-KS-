<?php
// deleteBook.php
// ENTRADA: petició POST amb FormData {id}
// SORTIDA: JSON {"status": "OK"} o {"status": "KO"}

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");

$host = "localhost";
$user = "root";
$password = "";
$database = "books_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(["status" => "KO"]);
    exit;
}

// Les dades arriben com a FormData, es llegeixen amb $_POST
if (!isset($_POST["id"])) {
    echo json_encode(["status" => "KO"]);
    exit;
}

$id = (int) $_POST["id"];

$stmt = $conn->prepare("DELETE FROM books WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "OK"]);
} else {
    echo json_encode(["status" => "KO"]);
}

$stmt->close();
$conn->close();
