<?php
require_once __DIR__ . "/../../../config/auth.php";
require_once __DIR__ . "/../../../config/database.php";
require_once __DIR__ . "/../../../config/email.php";

// Aktifkan error reporting untuk debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Tetapkan header; untuk sebagian operasi kita mengembalikan teks (atau JSON) sesuai kebutuhan.
header("Content-Type: text/plain");

// Pastikan user sudah login
if (!isset($_SESSION["user_id"])) {
    die("Error: User belum login.");
}

$user_id = $_SESSION["user_id"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Jika $_POST kosong, coba decode input JSON
    $jsonInput = json_decode(file_get_contents("php://input"), true);
    if (empty($_POST) && is_array($jsonInput)) {
        $data = $jsonInput;
    } else {
        $data = $_POST;
    }
    $action = $data["action"] ?? "";
    
    // Log data yang diterima
    error_log("Request Received: " . print_r($data, true));


    // add attachments
    // if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_FILES["attachment"])) {
    //     $upload_dir = __DIR__ . "/../../../uploads/tasks/";
    //     $filename = time() . "_" . basename($_FILES["attachment"]["name"]);
    //     $target_file = $upload_dir . $filename;

    //     if (move_uploaded_file($_FILES["attachment"]["tmp_name"], $target_file)) {
    //         echo json_encode(["success" => true, "filename" => $filename]);
    //     } else {
    //         echo json_encode(["success" => false, "message" => "Failed to upload file."]);
    //     }
    // } else {
    //     echo json_encode(["success" => false, "message" => "No file received."]);
    // }

    // --- Tambah Task Baru ---
if ($action === "add") {
    try {
        if (!isset($data["project_id"], $data["name"], $data["assigned_to"], $data["status"], $data["due_date"])) {
            error_log("❌ Error: Data tidak lengkap.");
            die(json_encode(["success" => false, "message" => "Error: Data tidak lengkap."]));
        }

        // Cek apakah project_id valid
        $stmt = $pdo->prepare("SELECT id FROM projects WHERE id = ?");
        $stmt->execute([$data["project_id"]]);
        if ($stmt->rowCount() === 0) {
            error_log("❌ Error: Project ID tidak valid.");
            die(json_encode(["success" => false, "message" => "Error: Project ID tidak valid."]));
        }

        // Cek apakah assigned_to valid
        $stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
        $stmt->execute([$data["assigned_to"]]);
        if ($stmt->rowCount() === 0) {
            error_log("❌ Error: Assigned user tidak valid.");
            die(json_encode(["success" => false, "message" => "Error: Assigned user tidak valid."]));
        }

        // Insert task ke database
        $stmt = $pdo->prepare("
            INSERT INTO tasks (project_id, name, description, assigned_to, status, due_date, created_by, created_at, updated_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())
        ");
        $result = $stmt->execute([
            $data["project_id"],
            $data["name"],
            $data["description"] ?? "",
            $data["assigned_to"],
            $data["status"],
            $data["due_date"],
            $user_id
        ]);

        if (!$result) {
            $errorInfo = $stmt->errorInfo();
            error_log("❌ Gagal menambahkan task. Error: " . implode(" | ", $errorInfo));
            die(json_encode(["success" => false, "message" => "Task gagal ditambahkan.", "error" => $errorInfo]));
        }

        $task_id = $pdo->lastInsertId();
        error_log("✅ Task berhasil ditambahkan dengan ID: $task_id");

        // 🔹 Upload attachments jika ada
        // 🔍 LOGGING AWAL UNTUK CEK DATA FILES
        error_log("📝 DEBUG: Mulai proses upload file...");
        error_log(print_r($_FILES, true));

        // 🔹 Periksa apakah ada file yang dikirim
        if (!isset($_FILES['attachment']) || empty($_FILES['attachment']['name'][0])) {
            error_log("❌ Tidak ada file yang dikirim.");
            die(json_encode(["success" => false, "message" => "Tidak ada file yang diunggah."]));
        }

        // 🔹 Cek apakah folder tujuan ada dan memiliki izin tulis
        $upload_dir = __DIR__ . "/../../../uploads/tasks/";
        if (!is_dir($upload_dir)) {
            error_log("⚠️ Folder tujuan tidak ditemukan. Membuat folder...");
            if (!mkdir($upload_dir, 0775, true)) {
                error_log("❌ Gagal membuat folder: $upload_dir");
                die(json_encode(["success" => false, "message" => "Gagal membuat folder upload."]));
            } else {
                error_log("✅ Folder berhasil dibuat: $upload_dir");
            }
        }

        // 🔹 Proses Upload File
        foreach ($_FILES['attachment']['name'] as $key => $file_name) {
            if (!empty($file_name)) {
                $tmp_name = $_FILES['attachment']['tmp_name'][$key];
                $file_error = $_FILES['attachment']['error'][$key];

                error_log("📂 Mencoba mengunggah file: $file_name (tmp: $tmp_name) ...");

                // 🔹 Cek apakah ada error pada file
                if ($file_error !== UPLOAD_ERR_OK) {
                    error_log("❌ Error pada file ($file_name): " . $file_error);
                    continue;
                }

                // 🔹 Cek apakah file tersedia di tmp_name
                if (!file_exists($tmp_name)) {
                    error_log("❌ File sementara tidak ditemukan: $tmp_name");
                    continue;
                }

                // 🔹 Coba pindahkan file ke folder tujuan
                $filename = time() . "_" . basename($file_name);
                $target_file = $upload_dir . $filename;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    error_log("✅ Berhasil mengunggah file: $filename");

                    // 🔹 Simpan path file ke database
                    $db_path = "uploads/tasks/" . $filename;
                    $stmt = $pdo->prepare("INSERT INTO attachments (task_id, file_path, created_at) VALUES (?, ?, NOW())");
                    if ($stmt->execute([$task_id, $db_path])) {
                        error_log("✅ Berhasil menyimpan attachment ke database: $db_path");
                    } else {
                        $errorInfo = $stmt->errorInfo();
                        error_log("❌ Gagal menyimpan ke database. Error: " . implode(" | ", $errorInfo));
                    }
                } else {
                    error_log("❌ Gagal memindahkan file: $file_name ke $target_file");
                }
            }
        }


        sendTaskEmail($pdo, $task_id, "New Task Assigned");
        echo json_encode(["success" => true, "message" => "Task added successfully"]);
        
    } catch (Exception $e) {
        error_log("❌ Error: " . $e->getMessage());
        die(json_encode(["success" => false, "message" => "Gagal menambahkan task."]));
    }
}

// --- Edit Task ---
if ($action === "update") {
    try {
        if (!isset($data["id"], $data["name"], $data["description"], $data["assigned_to"], $data["status"], $data["due_date"])) {
            die(json_encode(["success" => false, "message" => "Error: Data tidak lengkap."]));
        }

        // 🔍 Ambil assigned_to lama sebelum update
        $stmt = $pdo->prepare("SELECT assigned_to FROM tasks WHERE id = ?");
        $stmt->execute([$data["id"]]);
        $old_task = $stmt->fetch(PDO::FETCH_ASSOC);
        $old_assigned_to = $old_task ? $old_task["assigned_to"] : null;

        // 🔹 Update Task
        $stmt = $pdo->prepare("UPDATE tasks SET name = ?, description = ?, assigned_to = ?, status = ?, due_date = ?, updated_at = NOW() WHERE id = ?");
        $result = $stmt->execute([
            $data["name"],
            $data["description"],
            $data["assigned_to"],
            $data["status"],
            $data["due_date"],
            $data["id"]
        ]);

        if ($result) {
            error_log("✅ Task berhasil diperbarui: " . $data["id"]);

            // 🔹 Upload attachments jika ada
            if (isset($_FILES['attachments']) && !empty($_FILES['attachments']['name'][0])) {
                $upload_dir = __DIR__ . "/../../../uploads/tasks/";

                foreach ($_FILES['attachments']['name'] as $key => $file_name) {
                    if (!empty($file_name)) {
                        $filename = time() . "_" . basename($file_name);
                        $target_file = $upload_dir . $filename;

                        if (move_uploaded_file($_FILES['attachments']['tmp_name'][$key], $target_file)) {
                            $db_path = "uploads/tasks/" . $filename;
                            $stmt = $pdo->prepare("INSERT INTO attachments (task_id, file_path, created_at) VALUES (?, ?, NOW())");
                            $stmt->execute([$data["id"], $db_path]);
                            error_log("✅ Berhasil menyimpan attachment: $filename");
                        } else {
                            error_log("❌ Gagal mengunggah file: $file_name");
                        }
                    }
                }
            }

            // 📧 Kirim email HANYA jika assignee berubah
            if ($old_assigned_to !== $data["assigned_to"]) {
                sendTaskEmail($pdo, $data["id"], "Task Updated");
            }

            echo json_encode(["success" => true, "message" => "Task updated successfully"]);
        } else {
            error_log("❌ Gagal memperbarui task.");
            die(json_encode(["success" => false, "message" => "Task gagal diperbarui."]));
        }
    } catch (Exception $e) {
        error_log("❌ Error: " . $e->getMessage());
        die(json_encode(["success" => false, "message" => "Gagal mengupdate task."]));
    }
}



    // --- Hapus Task ---
    if ($action === "delete") {
        // Sudah menggunakan $data dari JSON (atau $_POST jika ada)
        error_log("🔹 Delete Task Request: " . print_r($data, true));
        if (!isset($data["id"])) {
            error_log("❌ Error: Task ID tidak ditemukan dalam request.");
            echo json_encode(["error" => "Task ID tidak ditemukan"]);
            exit;
        }
        try {
            $stmt = $pdo->prepare("DELETE FROM tasks WHERE id = ?");
            $result = $stmt->execute([$data["id"]]);
            if ($result && $stmt->rowCount() > 0) {
                error_log("✅ Task berhasil dihapus: " . $data["id"]);
                echo json_encode(["success" => "Task deleted successfully"]);
            } else {
                error_log("❌ Gagal menghapus task atau task tidak ditemukan.");
                echo json_encode(["error" => "Task gagal dihapus atau tidak ditemukan"]);
            }
        } catch (Exception $e) {
            error_log("❌ Error saat menghapus task: " . $e->getMessage());
            echo json_encode(["error" => "Gagal menghapus task: " . $e->getMessage()]);
        }
        exit;
    }

    // --- Tambahkan Label ke Task ---
    if ($action === "add_label") {
        if (!isset($data["task_id"], $data["label_id"])) {
            die("Error: Data tidak lengkap.");
        }
        $stmt = $pdo->prepare("INSERT INTO task_labels (task_id, label_id) VALUES (?, ?)");
        $stmt->execute([$data["task_id"], $data["label_id"]]);
        echo "Label added to task successfully";
    }

    // --- Tambahkan Komentar ke Task ---
    if ($action === "add_comment") {
    if (!isset($_POST["task_id"], $_POST["content"])) {
        die(json_encode(["error" => "Data tidak lengkap."]));
    }

    $task_id = (int) $_POST["task_id"];
    $content = trim($_POST["content"]);
    $user_id = $_SESSION["user_id"]; // Pastikan ada session user

    if (empty($content)) {
        die(json_encode(["error" => "Komentar tidak boleh kosong."]));
    }

    $stmt = $pdo->prepare("INSERT INTO comments (task_id, user_id, content) VALUES (?, ?, ?)");
    if ($stmt->execute([$task_id, $user_id, $content])) {
        echo json_encode(["success" => "Comment added successfully"]);
    } else {
        echo json_encode(["error" => "Gagal menambahkan komentar."]);
    }
}


    // --- Upload File ke Task ---
    if ($action === "upload_file" && isset($_FILES["file"])) {
        $file = $_FILES["file"];
        $filePath = "../../uploads/tasks/" . basename($file["name"]);
        if (move_uploaded_file($file["tmp_name"], $filePath)) {
            $stmt = $pdo->prepare("INSERT INTO task_files (task_id, file_path) VALUES (?, ?)");
            $stmt->execute([$data["task_id"], $filePath]);
            echo "File uploaded successfully";
        } else {
            echo "Error uploading file.";
        }
    }
}

// Fungsi Kirim Email ke Assignee
function sendTaskEmail($pdo, $task_id, $subject) {
    try {
        $stmt = $pdo->prepare("
            SELECT t.name, t.description, t.due_date, u.email 
            FROM tasks t
            JOIN users u ON t.assigned_to = u.id
            WHERE t.id = ?
        ");
        $stmt->execute([$task_id]);
        $task = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($task) {
            $to = $task["email"];
            $message = "
                <h3>$subject</h3>
                <p><strong>Task:</strong> {$task['name']}</p>
                <p><strong>Description:</strong> {$task['description']}</p>
                <p><strong>Due Date:</strong> {$task['due_date']}</p>
                <p>Check your project management system for more details.</p>
            ";
            error_log("📧 Mengirim email ke: $to dengan subjek: $subject");
            if (sendEmail($to, $subject, $message)) {
                error_log("✅ Email berhasil dikirim ke $to");
            } else {
                error_log("❌ Gagal mengirim email ke $to");
            }
        } else {
            error_log("❌ Gagal mendapatkan data task untuk email.");
        }
    } catch (Exception $e) {
        error_log("Error saat mengirim email: " . $e->getMessage());
    }
}
?>
