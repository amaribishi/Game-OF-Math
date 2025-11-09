<?php
// config.php
$host = 'localhost';
$dbname = 'math_challenge';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Lidhja me databazën dështoi: " . $e->getMessage());
}

$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "math_challenge";

// Krijo lidhjen
$conn = new mysqli($servername, $username, $password, $dbname);

// Kontrollo lidhjen
if ($conn->connect_error) {
    die("Lidhja dështoi: " . $conn->connect_error);
}

// Vendos encoding
$conn->set_charset("utf8mb4");

// Kontrollo nëse përdoruesi është i loguar
$logged_in = false;
$current_user = null;

if (isset($_SESSION['user_id'])) {
    $logged_in = true;
    $user_id = $_SESSION['user_id'];
    
    // Merr të dhënat e përdoruesit
    $stmt = $conn->prepare("SELECT id, username, email FROM users WHERE id = ?");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $current_user = $result->fetch_assoc();
    }
    $stmt->close();
}
?>