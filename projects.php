<?php
header('Content-Type: application/json');

$host = "localhost";
$user = "root";
$password = "";
$dbname = "my_portfolio";

$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Database connection failed"]);
    exit;
}

$project_title = $_POST['project_title'] ?? '';
$project_description = $_POST['project_description'] ?? '';
$project_link = $_POST['project_link'] ?? '';
$file = $_FILES['file'] ?? null; // ✅ match HTML name="file"

if ($project_title === '' || $project_description === '' || $file === null || $project_link === '') {
    echo json_encode(["success" => false, "message" => "Missing fields"]);
    exit;
}

// ✅ Handle file upload
$uploadDir = 'uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$targetFile = $uploadDir . basename($file['name']);
if (!move_uploaded_file($file['tmp_name'], $targetFile)) {
    echo json_encode(["success" => false, "message" => "File upload failed"]);
    exit;
}

// ✅ Insert into DB
$stmt = $conn->prepare("
    INSERT INTO projects (project_title, project_description, file, project_link)
    VALUES (?, ?, ?, ?)
");

$stmt->bind_param("ssss", $project_title, $project_description, $targetFile, $project_link);

if ($stmt->execute()) {
    echo json_encode(["success" => true, "message" => "Project uploaded successfully"]);
} else {
    echo json_encode(["success" => false, "message" => "Insert failed: " . $stmt->error]);
}

$stmt->close();
$conn->close();
?>
