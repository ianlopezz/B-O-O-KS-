<?php
// addBook.php
// ENTRADA: petició POST amb JSON {title, author, year}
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

if (!isset($data["title"], $data["author"], $data["year"])) {
    echo json_encode(["status" => "KO"]);
    exit;
}

$title  = $data["title"];
$author = $data["author"];
$year   = (int) $data["year"];

$stmt = $conn->prepare("INSERT INTO books (title, author, year) VALUES (?, ?, ?)");
$stmt->bind_param("ssi", $title, $author, $year);

if ($stmt->execute()) {
    echo json_encode(["status" => "OK"]);
} else {
    echo json_encode(["status" => "KO"]);
}

$stmt->close();
$conn->close();
