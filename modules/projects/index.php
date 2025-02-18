<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]);

// Ambil data project dari database
$stmt = $pdo->query("
    SELECT p.*, 
    p.client_company_name AS client_name, 
    project_dept.name AS department_name,
    COUNT(t.id) AS total_tasks,
    SUM(CASE WHEN t.status = 'Completed' THEN 1 ELSE 0 END) AS completed_tasks,
    DATEDIFF(NOW(), p.created_at) AS days_running, -- Lama berjalan
    DATEDIFF(p.due_date, NOW()) AS days_remaining  -- Sisa hari menuju deadline
FROM projects p
LEFT JOIN project_dept ON p.department_id = project_dept.id
LEFT JOIN tasks t ON p.id = t.project_id
GROUP BY p.id, p.name

");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);



?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Staedtler</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/projects.css">
    
</head>
<body>

<?php include __DIR__ . "/../../includes/sidebar.php"; ?>
<main class="content">
    <h2>Projects</h2>
    <button class="btn-add" onclick="openModal('addProjectModal')">+ Add Project</button>

  <div class="projects-container">
    <?php foreach ($projects as $project): ?>
        <div class="project-card" data-id="<?= $project['id'] ?>">
            <h3><?= htmlspecialchars($project['name']) ?></h3>
            <p class="client-name"><?= htmlspecialchars($project['client_name'] ?: 'Unknown Client') ?></p>
            <p class="description"><?= htmlspecialchars($project['description'] ?: 'No description available.') ?></p>
            <p class="department">Department: <?= htmlspecialchars($project['department_name'] ?: 'No Department') ?></p>
            <p class="due-date">Due: <?= htmlspecialchars($project['due_date'] ?: 'No deadline') ?></p>

            <!-- Progress Bar -->
            <?php 
                $totalTasks = $project['total_tasks'];
                $completedTasks = $project['completed_tasks'];
                $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
            ?>
            <div class="progress-bar-container">
                <div class="progress-bar" style="width: <?= $progress ?>%;"></div>
            </div>
            <p class="progress-text"><?= $completedTasks ?> / <?= $totalTasks ?> tasks completed (<?= $progress ?>%)</p>

            <!-- Lama Berjalan -->
            <p class="project-duration">Running for: <?= $project['days_running'] ?> days</p>

            <!-- Sisa Waktu -->
            <?php if ($project['days_remaining'] > 0): ?>
                <p class="project-remaining">Time Left: <?= $project['days_remaining'] ?> days</p>
            <?php else: ?>
                <p class="project-remaining overdue">Overdue by <?= abs($project['days_remaining']) ?> days</p>
            <?php endif; ?>

            <!-- Tombol Edit & Hapus -->
            <div class="project-actions">
                <button class="btn-edit" onclick="event.stopPropagation(); openEditModal(<?= $project['id'] ?>)">✏️ Edit</button>
                <button class="btn-delete" onclick="event.stopPropagation(); deleteProject(<?= $project['id'] ?>)">🗑️ Delete</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>



</main>

<!-- MODAL TAMBAH PROJECT -->
<div id="addProjectModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('addProjectModal')" style="float: right; cursor: pointer;">&times;</span>
        <h2>Add Project</h2>
        <form id="addProjectForm">
            <div class="form-group">
                <label for="project_name">Project Name</label>
                <input type="text" id="project_name" name="name" placeholder="Enter project name" required>
            </div>

            <div class="form-group">
                <label for="client_company">Client Company Name</label>
                <input type="text" id="client_company" name="client_company_name" placeholder="Enter client company name" required>
            </div>

            <div class="form-group">
                <label for="description">Project Description</label>
                <textarea id="description" name="description" placeholder="Enter project description"></textarea>
            </div>

            <div class="form-group">
                <label for="department">Department</label>
                <select id="department" name="department_id">
                    <option value="">Select Department</option>
                    <?php
                    $departments = $pdo->query("SELECT id, name FROM project_dept")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($departments as $dept) {
                        echo "<option value='{$dept['id']}'>{$dept['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="due_date">Due Date</label>
                <input type="date" id="due_date" name="due_date">
            </div>


            <button type="submit">Add</button>
        </form>
    </div>
</div>

<!-- MODAL EDIT PROJECT -->
<div id="editProjectModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal('editProjectModal')" style="float: right; cursor: pointer;">&times;</span>
        <h2>Edit Project</h2>
        <form id="editProjectForm">
            <input type="hidden" name="id">

            <div class="form-group">
                <label for="edit_project_name">Project Name</label>
                <input type="text" id="edit_project_name" name="name" required>
            </div>

            <div class="form-group">
                <label for="edit_client_company">Client Company Name</label>
                <input type="text" id="edit_client_company" name="client_company_name" required>
            </div>

            <div class="form-group">
                <label for="edit_description">Project Description</label>
                <textarea id="edit_description" name="description" placeholder="Enter project description"></textarea>
            </div>

            <div class="form-group">
                <label for="edit_department">Department</label>
                <select id="edit_department" name="department_id">
                    <option value="">Select Department</option>
                    <?php
                    $departments = $pdo->query("SELECT id, name FROM project_dept")->fetchAll(PDO::FETCH_ASSOC);
                    foreach ($departments as $dept) {
                        echo "<option value='{$dept['id']}'>{$dept['name']}</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="edit_due_date">Due Date</label>
                <input type="date" id="edit_due_date" name="due_date">
            </div>

            <button type="submit">Save Changes</button>
        </form>
    </div>
</div>



<script src="../../assets/js/projects.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
