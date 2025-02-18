document.addEventListener("DOMContentLoaded", function () {
    // ✅ Event Listener untuk Form Edit Task
    let editTaskForm = document.getElementById("editTaskForm");
    if (editTaskForm) {
        editTaskForm.addEventListener("submit", handleTaskEdit);
    }

    // ✅ Event Listener untuk Form Tambah Komentar
    let commentForm = document.getElementById("commentForm");
    if (commentForm) {
        commentForm.addEventListener("submit", handleCommentSubmit);
    }

    // ✅ Event Listener untuk Hapus Task
    let deleteBtn = document.getElementById("deleteTaskBtn");
    if (deleteBtn) {
        deleteBtn.addEventListener("click", function () {
            let taskId = this.dataset.taskId;
            deleteTask(taskId);
        });
    }
});

// ✅ Fungsi Edit Task
function handleTaskEdit(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "update_task");

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert("Task berhasil diperbarui!");
        location.reload();
    })
    .catch(error => alert("Terjadi kesalahan, silakan coba lagi."));
}

// ✅ Fungsi Tambah Komentar
function handleCommentSubmit(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "add_comment");

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        location.reload();
    })
    .catch(error => console.error("Error:", error));
}

// ✅ Fungsi Hapus Task
function deleteTask(taskId) {
    if (confirm("Apakah Anda yakin ingin menghapus task ini?")) {
        fetch("../../modules/mywork/tasks/actions.php", {
            method: "POST",
            body: JSON.stringify({ action: "delete", id: taskId }),
            headers: { "Content-Type": "application/json" }
        })
        .then(response => response.json())
        .then(data => {
            alert(data.success || data.error || "Gagal menghapus task.");
            window.location.href = "show.php";
        })
        .catch(error => console.error("❌ Error:", error));
    }
}
