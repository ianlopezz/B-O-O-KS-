<?php
// editBook.php
// ENTRADA: petició POST amb JSON {id, title, author, year}
// SORTIDA: JSON {"status": "OK"} o {"status": "KO"}

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

$host = "localhost";
$user = "root";
$password = "";
$database = "books_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    echo json_encode(["status" => "KO"]);
    exit;
}

// Llegir el JSON del cos de la petició
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data["id"], $data["title"], $data["author"], $data["year"])) {
    echo json_encode(["status" => "KO"]);
    exit;
}

$id     = (int) $data["id"];
$title  = $data["title"];
$author = $data["author"];
$year   = (int) $data["year"];

$stmt = $conn->prepare("UPDATE books SET title = ?, author = ?, year = ? WHERE id = ?");
$stmt->bind_param("ssii", $title, $author, $year, $id);

if ($stmt->execute()) {
    echo json_encode(["status" => "OK"]);
} else {
    echo json_encode(["status" => "KO"]);
}

$stmt->close();
$conn->close();
