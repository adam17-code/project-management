<?php
require_once __DIR__ . "/../../../config/auth.php";  // ✅ Benar!
require_once __DIR__ . "/../../../config/database.php";
checkRole([1, 2, 3, 4]);

$user_id = $_SESSION["user_id"];

// Ambil daftar proyek dan tugas terkait
$stmt = $pdo->prepare("
    SELECT p.id AS project_id, p.name AS project_name, 
           t.id AS task_id, t.name AS task_name, t.status, t.due_date
    FROM tasks t
    JOIN projects p ON t.project_id = p.id
    WHERE t.assigned_to = ?
    ORDER BY p.name, t.due_date ASC
");
$stmt->execute([$user_id]);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Mengelompokkan tugas berdasarkan proyek
$projects = [];
foreach ($tasks as $task) {
    $projects[$task['project_id']]['name'] = $task['project_name'];
    $projects[$task['project_id']]['tasks'][] = $task;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Tasks - Staedtler</title>
    <link rel="icon" href="../../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="task.css">
    <link rel="stylesheet" href="../../../assets/css/dashboard.css">
</head>
<body>

<?php include __DIR__ . "/../../../includes/sidebar.php"; ?>

<main class="content">
    <h2>Tasks Assigned to You</h2>
    <button class="btn-add" onclick="openModal('addTaskModal')">+ Add Task</button>

    <div class="task-container">
        <?php if (!empty($projects)): ?>
            <?php foreach ($projects as $project_id => $project): ?>
                <div class="project">
                    <h3><?php echo $project['name']; ?></h3>
                    <ul>
                        <?php foreach ($project['tasks'] as $task): ?>
                            <li>
                                <span><?php echo $task['task_name']; ?></span>
                                <small>Due: <?php echo $task['due_date'] ?: 'No Due Date'; ?></small>
                                <button class="btn-edit" onclick="openEditModal(
                                    '<?php echo $task['task_id']; ?>', 
                                    '<?php echo $task['task_name']; ?>', 
                                    '<?php echo $task['due_date']; ?>'
                                )">Edit</button>
                                <button class="btn-delete" onclick="deleteTask('<?php echo $task['task_id']; ?>')">Delete</button>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>No tasks assigned at the moment.</p>
        <?php endif; ?>
    </div>
</main>

<!-- MODAL TAMBAH TASK -->
<div id="addTaskModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addTaskModal')">&times;</span>
        <h2>Add Task</h2>
        <form id="addTaskForm">
            <input type="text" name="name" placeholder="Task Name" required>
            <input type="date" name="due_date">
            <button type="submit">Add</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT TASK -->
<div id="editTaskModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editTaskModal')">&times;</span>
        <h2>Edit Task</h2>
        <form id="editTaskForm">
            <input type="hidden" name="id">
            <input type="text" name="name" required>
            <input type="date" name="due_date">
            <button type="submit">Update</button>
        </form>
    </div>
</div>

<script src="task.js"></script>
<script src="../../../assets/js/sidebar.js"></script>
</body>
</html>
