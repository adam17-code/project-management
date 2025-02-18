<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
header('Content-Type: application/json');
require_once __DIR__ . "/../../config/database.php";

if (!isset($_SESSION["user_id"])) {
    die(json_encode(["success" => false, "message" => "Error: User belum login."]));
}

$created_by = $_SESSION["user_id"];

// Pastikan user ID valid
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$created_by]);
$userExists = $stmt->fetchColumn();

if (!$userExists) {
    die(json_encode(["success" => false, "message" => "Error: User ID tidak valid."]));
}

// Handle GET request
if ($_SERVER["REQUEST_METHOD"] === "GET" && isset($_GET["action"]) && $_GET["action"] === "get_project") {
    if (!isset($_GET["id"]) || empty($_GET["id"])) {
        echo json_encode(["success" => false, "message" => "Project ID is missing"]);
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT projects.*, projects.client_company_name, project_dept.id AS department_id, project_dept.name AS department_name
        FROM projects
        LEFT JOIN project_dept ON projects.department_id = project_dept.id
        WHERE projects.id = ?
    ");
    $stmt->execute([$_GET["id"]]);
    $project = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($project) {
        echo json_encode(["success" => true, "data" => $project]);
    } else {
        echo json_encode(["success" => false, "message" => "Project not found"]);
    }
    exit;
}



// Handle POST request
if ($_POST["action"] === "add") {
    $stmt = $pdo->prepare("INSERT INTO projects (name, client_company_name, description, department_id, due_date, created_by) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST["name"],
        $_POST["client_company_name"],
        $_POST["description"],
        $_POST["department_id"],
        $_POST["due_date"],
        $created_by // Tambahkan user_id yang login sebagai creator
    ]);

    echo json_encode(["success" => true, "message" => "Project added successfully"]);
    exit;
}
 elseif ($_POST["action"] === "update") {
    $stmt = $pdo->prepare("UPDATE projects SET name = ?, client_company_name = ?, description = ?, department_id = ?, due_date = ? WHERE id = ?");
    $stmt->execute([
        $_POST["name"],
        $_POST["client_company_name"],
        $_POST["description"],
        $_POST["department_id"],
        $_POST["due_date"],
        $_POST["id"]
    ]);

    echo json_encode(["success" => true, "message" => "Project updated successfully"]);
} elseif ($_POST["action"] === "delete") {
        $project_id = filter_var($_POST["id"], FILTER_VALIDATE_INT);
        if (!$project_id) {
            die(json_encode(["success" => false, "message" => "Error: ID proyek tidak valid."]));
        }
        $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ?");
        $stmt->execute([$project_id]);
        echo "Project deleted successfully";
    }
    exit;

