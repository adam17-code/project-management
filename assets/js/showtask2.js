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

document.addEventListener("DOMContentLoaded", function () {
    let editBtn = document.getElementById("edit-btn");
    let saveBtn = document.getElementById("save-btn");
    let cancelBtn = document.getElementById("cancel-btn");
    let editElements = document.querySelectorAll(".edit-mode");

    editBtn.addEventListener("click", function () {
        toggleEditMode(true);
    });

    cancelBtn.addEventListener("click", function () {
        toggleEditMode(false);
    });

    saveBtn.addEventListener("click", function () {
        saveTask();
    });

    function toggleEditMode(enable) {
        editElements.forEach(el => el.style.display = enable ? "block" : "none");
        document.getElementById("task-name-text").style.display = enable ? "none" : "block";
        document.getElementById("task-desc-text").style.display = enable ? "none" : "block";
        document.getElementById("task-label-text").style.display = enable ? "none" : "inline";
        document.getElementById("task-label-input").style.display = enable ? "inline-block" : "none";
        document.getElementById("task-assignee-text").style.display = enable ? "none" : "inline";
        document.getElementById("task-status-text").style.display = enable ? "none" : "inline";
        document.getElementById("task-due-text").style.display = enable ? "none" : "inline";

        editBtn.style.display = enable ? "none" : "block";
        saveBtn.style.display = enable ? "block" : "none";
        cancelBtn.style.display = enable ? "block" : "none";
    }

    function saveTask() {
        let formData = new FormData();
        formData.append("action", "update");
        formData.append("id", document.getElementById("edit-btn").dataset.taskId);
        formData.append("name", document.getElementById("task-name-input").value);
        formData.append("description", document.getElementById("task-desc-input").value);
        formData.append("label_id", document.getElementById("task-label-input").value);
        formData.append("assigned_to", document.getElementById("task-assignee-input").value);
        formData.append("status", document.getElementById("task-status-input").value);
        formData.append("due_date", document.getElementById("task-due-input").value);

        console.log("Data yang dikirim:", Object.fromEntries(formData));

        fetch("../../modules/mywork/tasks/actions.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            console.log("Response dari server:", data);
            if (data.success) {
                alert(data.message);
                location.reload();
            } else {
                alert(data.message);
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Failed to update task.");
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

// add atachments
document.addEventListener("DOMContentLoaded", function () {
    let uploadForm = document.getElementById("uploadAttachmentForm");

    if (uploadForm) {
        uploadForm.addEventListener("submit", function (event) {
            event.preventDefault(); // ✅ Mencegah form mengarah ke URL lain

            let formData = new FormData(uploadForm);
            formData.append("action", "upload_attachment");

            console.log("🔹 Data yang dikirim:");
            for (var pair of formData.entries()) {
                console.log(pair[0]+ ':', pair[1]); // Debugging
            }

            fetch("../../modules/mywork/tasks/actions.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())  // 🔹 Cek raw response dulu
            .then(data => {
                console.log("🔹 Raw response dari server:", data); // Debugging
                try {
                    let jsonData = JSON.parse(data);
                    console.log("🔹 Parsed JSON response:", jsonData);
                    if (jsonData.success) {
                        alert(jsonData.message);
                        location.reload();
                    } else {
                        alert(jsonData.message);
                    }
                } catch (error) {
                    console.error("❌ JSON Parsing Error:", error);
                    alert("Terjadi kesalahan saat mengupload file.");
                }
            })
            .catch(error => console.error("❌ Fetch Error:", error));
        });
    }
});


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
