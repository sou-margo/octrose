<?php
require 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $story = $_POST["story"];

    // Insert into database (default as 'pending')
    $sql = "INSERT INTO stories (name, email, story) VALUES (:name, :email, :story)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':name' => $name,
        ':email' => $email,
        ':story' => $story
    ]);

    echo "<p>✅ Thank you! Your story has been submitted for review.</p>";
    echo "<a href='sharestories.html'>Submit Another</a> | <a href='index.html'>Go Home</a>";
} else {
    header("Location: sharestories.html");
    exit;
}
