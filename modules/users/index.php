<?php
require_once __DIR__ . "/../../config/auth.php";
require_once __DIR__ . "/../../config/database.php";
checkRole([1, 2, 3, 4]); // Semua role bisa mengakses

// Ambil daftar user dan jumlah tugas mereka
$stmt = $pdo->query("
    SELECT u.*, r.name AS role_name, 
        COUNT(t.id) AS total_tasks,
        SUM(CASE WHEN t.status = 'Completed' THEN 1 ELSE 0 END) AS completed_tasks
    FROM users u
    LEFT JOIN roles r ON u.role_id = r.id
    LEFT JOIN tasks t ON u.id = t.assigned_to
    GROUP BY u.id, u.name
");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Users - Staedtler</title>
    <link rel="icon" href="../../uploads/icon/icon.png" type="image/x-icon">
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/users.css">
</head>
<body>
    <?php include __DIR__ . "/../../includes/sidebar.php"; ?>
    
    <main class="content">
        <div class="content-header">
            <h2>Users</h2>
            <button class="btn btn-add" onclick="openModal('addUserModal')">+ Add User</button>
        </div>

       <div class="users-container">
    <?php foreach ($users as $user): 
        // Hitung progress
        $totalTasks = $user['total_tasks'];
        $completedTasks = $user['completed_tasks'];
        $progress = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100) : 0;
    ?>
        <div class="user-card">
            <!-- Foto Profil -->
            <img 
                src="<?= !empty($user['avatar']) ? htmlspecialchars($user['avatar']) : 'https://img.icons8.com/?size=100&id=bzanxGcmX3R8&format=png&color=000000'; ?>" 
                alt="<?= htmlspecialchars($user['name']) ?>'s avatar" 
                class="user-avatar"
                onerror="this.onerror=null; this.src='https://img.icons8.com/?size=100&id=bzanxGcmX3R8&format=png&color=000000';"
            >

            <!-- Informasi User -->
            <div class="user-info">
                <h3 class="user-name"><?= htmlspecialchars($user['name']) ?></h3>
                <span class="role-badge"><?= htmlspecialchars($user['role_name']) ?></span>
                <?php if (!empty($user['job_title'])): ?>
                    <p class="user-job"><?= htmlspecialchars($user['job_title']) ?></p>
                <?php endif; ?>

                <!-- Progress Bar -->
                <div class="progress-bar-container">
                    <div class="progress-bar" style="width: <?= $progress ?>%; background-color: <?= $progress == 100 ? '#4CAF50' : '#ffc163' ?>;"></div>
                </div>
                <p class="progress-text"><?= $completedTasks ?> / <?= $totalTasks ?> tasks completed (<?= $progress ?>%)</p>
            </div>

            <!-- Tombol Edit & Hapus -->
            <div class="user-actions">
                <button class="btn btn-edit" onclick="openEditModal(
                    <?= $user['id'] ?>, 
                    '<?= htmlspecialchars(addslashes($user['name'])) ?>', 
                    '<?= htmlspecialchars(addslashes($user['email'])) ?>', 
                    <?= $user['role_id'] ?>, 
                    '<?= htmlspecialchars(addslashes($user['job_title'])) ?>', 
                    '<?= htmlspecialchars(addslashes($user['phone'])) ?>'
                )">Edit</button>
                <button class="btn btn-delete" onclick="deleteUser(<?= $user['id'] ?>)">Delete</button>
            </div>
        </div>
    <?php endforeach; ?>
</div>



        <!-- Modal Add User -->
        <div id="addUserModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add User</h2>
                    <span class="close" onclick="closeModal('addUserModal')">&times;</span>
                </div>
                <form id="addUserForm" class="modal-form">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <select name="role_id" required>
                            <option value="">Select Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>">
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" name="job_title" placeholder="Job Title">
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Phone Number">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-add">Add User</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Edit User -->
        <div id="editUserModal" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit User</h2>
                    <span class="close" onclick="closeModal('editUserModal')">&times;</span>
                </div>
                <form id="editUserForm" class="modal-form">
                    <input type="hidden" name="id" id="editUserId">
                    <div class="form-group">
                        <input type="text" name="name" id="editName" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" id="editEmail" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <select name="role_id" id="editRole" required>
                            <option value="">Select Role</option>
                            <?php foreach ($roles as $role): ?>
                                <option value="<?= $role['id'] ?>">
                                    <?= htmlspecialchars($role['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <input type="text" name="job_title" id="editJobTitle" placeholder="Job Title">
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" id="editPhone" placeholder="Phone Number">
                    </div>
                    <div class="form-actions">
                        <button type="submit" class="btn btn-edit">Update User</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script src="../../assets/js/users.js"></script>
    <script src="../../assets/js/sidebar.js"></script>
</body>
</html>