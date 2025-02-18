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

// 🔹 Ambil label task
$stmt = $pdo->prepare("
    SELECT l.name 
    FROM labels l
    JOIN task_labels tl ON l.id = tl.label_id
    WHERE tl.task_id = ?
");
$stmt->execute([$task_id]);
$labels = $stmt->fetchAll(PDO::FETCH_COLUMN); // Ambil hanya nama label dalam array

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
    <h2><?= htmlspecialchars($task["name"]) ?></h2>
    <p><?= nl2br(htmlspecialchars($task["description"])) ?></p>
    <p><strong>Labels:</strong> 
        <?php if (!empty($labels)): ?>
            <?php foreach ($labels as $label): ?>
                <span class="label"><?= htmlspecialchars($label) ?></span>
            <?php endforeach; ?>
        <?php else: ?>
            <em>No labels</em>
        <?php endif; ?>
    </p>
    <p><strong>Assignee:</strong> <?= htmlspecialchars($task["assignee_name"] ?: "Unassigned") ?></p>
    <p><strong>Status:</strong> <?= htmlspecialchars($task["status"]) ?></p>
    <p><strong>Due Date:</strong> <?= htmlspecialchars($task["due_date"] ?: "No Due Date") ?></p>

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
                    </li>
                <?php else: ?>
                    <li><em>File tidak tersedia</em></li>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <li><em>Tidak ada attachment</em></li>
        <?php endif; ?>
    </ul>



    <h3>Edit Task</h3>
    <form action="actions.php" method="POST">
        <input type="hidden" name="id" value="<?= $task['id'] ?>">
        <label>Task Name</label>
        <input type="text" name="name" value="<?= htmlspecialchars($task['name']) ?>" required>

        <label>Description</label>
        <textarea name="description"><?= htmlspecialchars($task['description']) ?></textarea>

        <label>Status</label>
        <select name="status">
            <option value="To Do" <?= $task['status'] == "To Do" ? "selected" : "" ?>>To Do</option>
            <option value="In Progress" <?= $task['status'] == "In Progress" ? "selected" : "" ?>>In Progress</option>
            <option value="Completed" <?= $task['status'] == "Completed" ? "selected" : "" ?>>Completed</option>
        </select>

        <button type="submit" name="action" value="update_task">Update Task</button>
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

<script src="../../assets/js/showtask2.js"></script>
</body>
</html>
