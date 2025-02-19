<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]);

if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("❌ Error: Invalid task ID.");
}
$task_id = (int) $_GET["id"];

// 🔹 Ambil detail task
$stmt = $pdo->prepare("SELECT t.*, u.name AS assignee_name FROM tasks t 
                       LEFT JOIN users u ON t.assigned_to = u.id 
                       WHERE t.id = ?");
$stmt->execute([$task_id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    die("❌ Error: Task not found.");
}

// 🔹 Ambil label task dari `task_labels`
$stmt = $pdo->prepare("
    SELECT l.id, l.name 
    FROM labels l
    JOIN task_labels tl ON l.id = tl.label_id
    WHERE tl.task_id = ?
");
$stmt->execute([$task_id]);
$selected_labels = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Ambil semua label untuk dropdown
$stmt = $pdo->query("SELECT id, name FROM labels ORDER BY name ASC");
$all_labels = $stmt->fetchAll(PDO::FETCH_ASSOC);


// 🔹 Ambil komentar
$stmt = $pdo->prepare("SELECT c.*, u.name AS user_name FROM comments c 
                       JOIN users u ON c.user_id = u.id 
                       WHERE c.task_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$task_id]);
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Ambil attachments
$stmt = $pdo->prepare("SELECT * FROM attachments WHERE task_id = ?");
$stmt->execute([$task_id]);
$attachments = $stmt->fetchAll(PDO::FETCH_ASSOC);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Detail - <?= htmlspecialchars($task['name']) ?></title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/showtask.css">
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2 id="task-name-text"><?= htmlspecialchars($task["name"]) ?></h2>
    <input type="text" id="task-name-input" value="<?= htmlspecialchars($task["name"]) ?>" class="edit-mode" style="display: none;">

    <p id="task-desc-text"><?= nl2br(htmlspecialchars($task["description"])) ?></p>
    <textarea id="task-desc-input" class="edit-mode" style="display: none;"><?= htmlspecialchars($task["description"]) ?></textarea>

    <p><strong>Label:</strong> 
        <span id="task-label-text">
            <?php if (!empty($selected_labels)): ?>
                <?php foreach ($selected_labels as $label): ?>
                    <span class="label"><?= htmlspecialchars($label["name"]) ?></span>
                <?php endforeach; ?>
            <?php else: ?>
                <em>No label</em>
            <?php endif; ?>
        </span>

        <select id="task-label-input" class="edit-mode" style="display: none;">
            <option value="">No label</option>
            <?php foreach ($all_labels as $label): ?>
                <option value="<?= $label["id"] ?>" 
                    <?php if (in_array($label["id"], array_column($selected_labels, 'id'))) echo "selected"; ?>>
                    <?= htmlspecialchars($label["name"]) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </p>

    <p><strong>Assignee:</strong> <span id="task-assignee-text"><?= htmlspecialchars($task["assignee_name"] ?: "Unassigned") ?></span></p>
    <select id="task-assignee-input" class="edit-mode" style="display: none;">
        <option value="">Unassigned</option>
        <?php
        $stmt = $pdo->query("SELECT id, name FROM users ORDER BY name ASC");
        while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $selected = ($user["id"] == $task["assigned_to"]) ? "selected" : "";
            echo "<option value='{$user["id"]}' $selected>" . htmlspecialchars($user["name"]) . "</option>";
        }
        ?>
    </select>

    <p><strong>Status:</strong> <span id="task-status-text"><?= htmlspecialchars($task["status"]) ?></span></p>
    <select id="task-status-input" class="edit-mode" style="display: none;">
        <option value="To Do" <?= $task['status'] == "To Do" ? "selected" : "" ?>>To Do</option>
        <option value="In Progress" <?= $task['status'] == "In Progress" ? "selected" : "" ?>>In Progress</option>
        <option value="Completed" <?= $task['status'] == "Completed" ? "selected" : "" ?>>Completed</option>
    </select>

    <p><strong>Due Date:</strong> <span id="task-due-text"><?= htmlspecialchars($task["due_date"] ?: "No Due Date") ?></span></p>
    <input type="date" id="task-due-input" value="<?= htmlspecialchars($task["due_date"]) ?>" class="edit-mode" style="display: none;">

    <button id="edit-btn" data-task-id="<?= $task['id'] ?>">Edit</button>
    <button id="save-btn" class="edit-mode" style="display: none;">Save</button>
    <button id="cancel-btn" class="edit-mode" style="display: none;">Cancel</button>

    <!-- 📂 Attachments Section -->
    <h3 class="attachments">Attachments</h3>
    <ul class="attachments">
        <?php if (!empty($attachments)): ?>
            <?php foreach ($attachments as $file): ?>
                <?php if (!empty($file["file_path"])): ?>
                    <?php
                    $file_path = htmlspecialchars($file["file_path"]);
                    $file_name = basename($file_path);
                    $file_extension = strtolower(pathinfo($file_path, PATHINFO_EXTENSION));
                    $image_extensions = ["jpg", "jpeg", "png", "gif", "bmp", "webp"];
                    ?>

                    <li>
                        <?php if (in_array($file_extension, $image_extensions)): ?>
                            <img src="../../<?= $file_path ?>" alt="<?= $file_name ?>">
                            <a href="../../<?= $file_path ?>" target="_blank" class="view-btn">View</a>
                        <?php endif; ?>

                        <a href="../../<?= $file_path ?>" download class="download-btn">
                            Download <?= $file_name ?>
                        </a>
                        <button class="delete-attachment" data-attachment-id="<?= $file['id'] ?>">❌ Hapus</button>
                    </li>
                <?php else: ?>
                    <li><em>File tidak tersedia</em></li>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <li><em>Tidak ada attachment</em></li>
        <?php endif; ?>
    </ul>

    <!-- 📤 Upload Attachments -->
    <h3>Upload More Attachments</h3>
    <form id="uploadAttachmentForm" enctype="multipart/form-data">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>"> <!-- ✅ Memastikan task_id dikirim -->
        <input type="file" name="attachments[]" multiple>
        <button type="submit">Upload</button>
    </form>


    <h3>Comments</h3>
    <ul>
        <?php foreach ($comments as $comment): ?>
            <li><strong><?= htmlspecialchars($comment["user_name"]) ?>:</strong> <?= htmlspecialchars($comment["content"]) ?></li>
        <?php endforeach; ?>
    </ul>

    <form id="commentForm" action="../../modules/mywork/tasks/actions.php" method="POST">
        <input type="hidden" name="task_id" value="<?= $task['id'] ?>">
        <textarea name="content" placeholder="Add a comment..." required></textarea>
        <button type="submit">Submit</button>
    </form>

    <button onclick="deleteTask(<?= $task['id'] ?>)">Delete Task</button>
</main>

<script src="../../assets/js/sidebar.js"></script>
<script src="../../assets/js/showtask2.js"></script>
</body>
</html>
