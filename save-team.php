<?php
session_start(); // Start the session

// Database connection
$host = 'localhost';
$db = 'team_db';
$user = 'root'; 
$pass = ''; 
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    die("Databaseverbinding mislukt: " . $e->getMessage());
}

// Process the form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $teamnaam = $_POST['teamnaam'] ?? '';
    $leden = $_POST['leden'] ?? '';

    if (!empty($teamnaam) && !empty($leden)) {
        // Save teamnaam to session
        $_SESSION['teamnaam'] = $teamnaam; 

        // Save to the database
        $stmt = $pdo->prepare("INSERT INTO teams (teamnaam, leden) VALUES (?, ?)");
        $stmt->execute([$teamnaam, $leden]);

        echo "✅ Team succesvol opgeslagen!";
    } else {
        echo "⚠️ Vul alle velden in.";
    }
} else {
    echo "Formulier niet verzonden.";
}
?>
