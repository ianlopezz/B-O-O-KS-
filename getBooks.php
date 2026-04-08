<?php
// getBooks.php
// ENTRADA: peticions GET
// SORTIDA: JSON amb array de llibres (id, title, author, year)

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");

$host = "localhost";
$user = "root";
$password = "";
$database = "books_db";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["status" => "KO", "error" => "Connection failed"]);
    exit;
}

$result = $conn->query("SELECT id, title, author, year FROM books");
$books = $result->fetch_all(MYSQLI_ASSOC);

echo json_encode($books);

$conn->close();
