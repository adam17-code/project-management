<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]);

// 🔹 Validasi ID proyek sebelum query
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("❌ Error: Invalid project ID.");
}
$project_id = (int) $_GET["id"];

// 🔹 Ambil detail proyek
$stmt = $pdo->prepare("SELECT * FROM projects WHERE id = ?");
$stmt->execute([$project_id]);
$project = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$project) {
    die("❌ Error: Project not found.");
}

// 🔹 Ambil daftar task dalam proyek ini
$stmt = $pdo->prepare("
    SELECT t.*, GROUP_CONCAT(l.name SEPARATOR ', ') AS labels, u.name AS assignee_name
    FROM tasks t
    LEFT JOIN task_labels tl ON t.id = tl.task_id
    LEFT JOIN labels l ON tl.label_id = l.id
    LEFT JOIN users u ON t.assigned_to = u.id
    WHERE t.project_id = ?
    GROUP BY t.id
    ORDER BY FIELD(t.status, 'To Do', 'In Progress', 'Completed'), t.due_date ASC
");
$stmt->execute([$project_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Kelompokkan tasks berdasarkan status
$tasks_by_status = [
    "To Do" => [],
    "In Progress" => [],
    "Completed" => []
];

foreach ($tasks as $task) {
    $tasks_by_status[$task["status"]][] = $task;
}

// 🔹 Ambil daftar komentar proyek
$stmt = $pdo->prepare("
    SELECT c.*, u.name AS user_name 
    FROM comments c
    JOIN users u ON c.user_id = u.id
    WHERE c.task_id IN (SELECT id FROM tasks WHERE project_id = ?)
    ORDER BY c.created_at DESC
");
$stmt->bindParam(1, $project_id, PDO::PARAM_INT);
$stmt->execute();
$comments = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 🔹 Ambil daftar pengguna untuk dropdown Assignee
$stmt = $pdo->query("SELECT id, name FROM users ORDER BY name ASC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Detail - <?= htmlspecialchars($project['name']) ?></title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/show.css">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>

<main class="content">
    <h2><?= htmlspecialchars($project["name"]) ?></h2>
    <p><?= nl2br(htmlspecialchars($project["description"])) ?></p>

    <button class="btn-add" onclick="openModal('addTaskModal')">+ Add Task</button>

    <?php foreach ($tasks_by_status as $status => $tasks): ?>
        <section class="task-section">
            <h3><?= htmlspecialchars($status) ?></h3>
            <ul class="task-list">
                <?php if (empty($tasks)): ?>
                    <li><em>No tasks in this category.</em></li>
                <?php else: ?>
                    <?php foreach ($tasks as $task): ?>
                        <li class="<?= strtolower(str_replace(' ', '-', $status)) ?>">
                            <a href="showTask.php?id=<?= $task['id'] ?>">
                                <strong><?= htmlspecialchars($task["name"]) ?></strong>
                            </a>
                            <small>Labels: <?= htmlspecialchars($task["labels"] ?: '-') ?></small>
                            <small>Assignee: <?= htmlspecialchars($task["assignee_name"] ?: 'Unassigned') ?></small>
                            <small>Due Date: <?= htmlspecialchars($task["due_date"] ?: 'No Due Date') ?></small>

                            <button onclick="openEditModal(
                                '<?= $task['id'] ?>',
                                '<?= htmlspecialchars($task['name']) ?>',
                                '<?= htmlspecialchars($task['description']) ?>',
                                '<?= $task['assigned_to'] ?>',
                                '<?= $task['due_date'] ?>',
                                '<?= $task['status'] ?>'
                            )">Edit</button>
                        </li>
                    <?php endforeach; ?>
                <?php endif; ?>
            </ul>
        </section>
    <?php endforeach; ?>
</main>


    <!-- 📌 Modal Tambah Task -->
    <div id="addTaskModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addTaskModal')">&times;</span>
            <h2>Add Task</h2>
            <form id="addTaskForm">
    <input type="hidden" name="project_id" value="<?= $project_id ?>">
    <input type="hidden" name="action" value="add">

    <div class="form-group">
        <label for="task-name">Task Name</label>
        <input type="text" id="task-name" name="name" placeholder="Task Name" required>
    </div>

    <div class="form-group">
        <label for="task-description">Task Description</label>
        <textarea id="task-description" name="description" placeholder="Task Description"></textarea>
    </div>

    <div class="form-group">
        <label for="task-assignee">Assignee:</label>
        <select id="task-assignee" name="assigned_to">
            <option value="">Select User</option>
            <?php foreach ($users as $user): ?>
                <option value="<?= $user["id"] ?>"><?= htmlspecialchars($user["name"]) ?></option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label for="task-due-date">Due Date:</label>
        <input type="date" id="task-due-date" name="due_date">
    </div>

    <div class="form-group" style="display: none;">
        <input type="hidden" id="task-status" name="status" value="To Do">
    </div>


  <div class="form-group">
    <label for="task-attachment">Upload Attachments</label>
    <div id="drop-area" class="drop-area">
        <p>Drag & drop files here or click to upload</p>
        <input type="file" id="task-attachment" name="attachment[]" multiple hidden>
        <div id="file-list"></div>
    </div>
</div>


    <button id="addTaskSubmit" type="submit">Add Task</button>
    <span id="loadingIndicator" style="display: none;">⏳ Menambahkan...</span>


</form>


        </div>
    </div>

    <!-- 📌 Modal Edit Task -->
  <div id="editTaskModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editTaskModal')">&times;</span>
        <h2>Edit Task</h2>
        <form id="editTaskForm">
            <input type="hidden" id="edit-task-id" name="id">

            <div class="form-group">
                <label for="edit-task-name">Task Name</label>
                <input type="text" id="edit-task-name" name="name" required>
            </div>

            <div class="form-group">
                <label for="edit-task-description">Task Description</label>
                <textarea id="edit-task-description" name="description"></textarea>
            </div>

            <div class="form-group">
                <label for="edit-task-assignee">Assignee:</label>
                <select id="edit-task-assignee" name="assigned_to">
                    <option value="">Select User</option>
                    <?php foreach ($users as $user): ?>
                        <option value="<?= $user["id"] ?>"><?= htmlspecialchars($user["name"]) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="edit-task-due-date">Due Date:</label>
                <input type="date" id="edit-task-due-date" name="due_date">
            </div>

            <div class="form-group">
                <label for="edit-task-status">Status:</label>
                <select id="edit-task-status" name="status">
                    <option value="To Do">To Do</option>
                    <option value="In Progress">In Progress</option>
                    <option value="Completed">Completed</option>
                </select>
            </div>

            <button type="submit">Update Task</button>
        </form>
    </div>
</div>



<script src="../../assets/js/showTask.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
