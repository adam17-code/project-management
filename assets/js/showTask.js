document.addEventListener("DOMContentLoaded", function () {
    // ✅ Sembunyikan semua modal saat halaman dimuat
    let modals = ["addProjectModal", "editProjectModal", "addTaskModal", "editTaskModal"];
    modals.forEach(id => {
        let modal = document.getElementById(id);
        if (modal) {
            modal.style.display = "none";
        }
    });

    // ✅ Inisialisasi Event untuk Upload File
    initFileUpload();

    // ✅ Event Listener untuk Form Tambah Task
    let addTaskForm = document.getElementById("addTaskForm");
    if (addTaskForm) {
        addTaskForm.addEventListener("submit", handleTaskSubmit);
    }

    // ✅ Event Listener untuk Form Edit Task
    let editTaskForm = document.getElementById("editTaskForm");
    if (editTaskForm) {
        editTaskForm.addEventListener("submit", handleTaskEdit);
    }

    // ✅ Event Listener untuk Tambah Komentar
    let commentForm = document.getElementById("commentForm");
    if (commentForm) {
        commentForm.addEventListener("submit", handleCommentSubmit);
    }

    // ✅ Event Listener untuk Upload File
    let uploadForm = document.getElementById("uploadForm");
    if (uploadForm) {
        uploadForm.addEventListener("submit", handleFileUpload);
    }
});

// ✅ Fungsi Modal Control
function openModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.style.display = "block";
        modal.classList.add("show");
    } else {
        console.error("❌ Modal tidak ditemukan:", id);
    }
}

function closeModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove("show");
        setTimeout(() => {
            modal.style.display = "none";
        }, 300);
    }
}

// ✅ Inisialisasi Drag & Drop File Upload
function initFileUpload() {
    let dropArea = document.getElementById("drop-area");
    let fileInput = document.getElementById("task-attachment");
    let uploadedFiles = [];

    if (dropArea && fileInput) {
        dropArea.addEventListener("click", () => fileInput.click());

        ["dragenter", "dragover", "dragleave", "drop"].forEach(eventName => {
            dropArea.addEventListener(eventName, (e) => e.preventDefault());
        });

        dropArea.addEventListener("dragover", () => dropArea.classList.add("dragover"));
        dropArea.addEventListener("dragleave", () => dropArea.classList.remove("dragover"));

        dropArea.addEventListener("drop", (e) => {
            dropArea.classList.remove("dragover");
            handleFiles(e.dataTransfer.files);
        });

        fileInput.addEventListener("change", function () {
            handleFiles(fileInput.files);
        });
    }

    function handleFiles(files) {
        for (let file of files) {
            uploadedFiles.push(file);
        }
        updateFileList();
    }

    function updateFileList() {
        let fileList = document.getElementById("file-list");
        fileList.innerHTML = "";
        uploadedFiles.forEach((file, index) => {
            let listItem = document.createElement("p");
            listItem.textContent = `${file.name} (${(file.size / 1024).toFixed(2)} KB)`;
            let removeBtn = document.createElement("button");
            removeBtn.textContent = "❌";
            removeBtn.onclick = function () {
                uploadedFiles.splice(index, 1);
                updateFileList();
            };
            listItem.appendChild(removeBtn);
            fileList.appendChild(listItem);
        });
    }
}

// ✅ Fungsi untuk Submit Task (Tambah dan Edit)
function handleTaskSubmit(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "add");

    let submitBtn = document.querySelector("#addTaskSubmit");
    let loadingIndicator = document.querySelector("#loadingIndicator");

    submitBtn.disabled = true;
    submitBtn.textContent = "Menambahkan...";
    loadingIndicator.style.display = "inline-block";

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert("Response dari server: " + data);
        location.reload();
    })
    .catch(error => alert("Terjadi kesalahan, silakan coba lagi."))
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.textContent = "Add Task";
        loadingIndicator.style.display = "none";
    });
}

function handleTaskEdit(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "update");

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        location.reload();
    })
    .catch(error => console.error("Error:", error));
}

// ✅ Fungsi untuk Membuka Modal Edit Task dengan Data yang Ada
function openEditModal(id, name, description, assignedTo, dueDate, status) {
    document.querySelector("#editTaskForm input[name='id']").value = id;
    document.querySelector("#editTaskForm input[name='name']").value = name;
    document.querySelector("#editTaskForm textarea[name='description']").value = description;
    document.querySelector("#editTaskForm select[name='status']").value = status;
    document.querySelector("#editTaskForm input[name='due_date']").value = dueDate;

    let assigneeSelect = document.querySelector("#editTaskForm select[name='assigned_to']");
    for (let i = 0; i < assigneeSelect.options.length; i++) {
        assigneeSelect.options[i].selected = assignedTo.includes(assigneeSelect.options[i].value);
    }

    openModal('editTaskModal');
}

// ✅ Fungsi untuk Menghapus Task
function deleteTask(id) {
    if (confirm("Are you sure you want to delete this task?")) {
        fetch("../../modules/mywork/tasks/actions.php", {
            method: "POST",
            body: JSON.stringify({ action: "delete", id: id }),
            headers: { "Content-Type": "application/json" }
        })
        .then(response => response.json())
        .then(data => {
            alert(data.success || data.error || "Gagal menghapus task.");
            location.reload();
        })
        .catch(error => console.error("❌ Fetch Error:", error));
    }
}

// ✅ Fungsi untuk Melihat Detail Task
function viewTask(taskId) {
    fetch(`../../modules/tasks/api.php?action=get_task&id=${taskId}`)
    .then(response => response.json())
    .then(data => {
        document.getElementById("taskDetail").style.display = "block";
        document.getElementById("taskDescription").innerText = data.description || "No description available";
    })
    .catch(error => console.error("Error fetching task details:", error));
}

function closeTaskDetail() {
    document.getElementById("taskDetail").style.display = "none";
}

// ✅ Fungsi untuk Menambahkan Komentar
function handleCommentSubmit(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "add_comment");

    console.log("Mengirim komentar ke:", "../../modules/mywork/tasks/actions.php");
    console.log("Data:", Object.fromEntries(formData));

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        console.log("Response:", data);
        alert("Komentar berhasil ditambahkan!");
        location.reload();
    })
    .catch(error => console.error("Error:", error));
}


// ✅ Fungsi untuk Upload File
function handleFileUpload(event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "upload_file");

    fetch("../../modules/tasks/actions.php", { method: "POST", body: formData })
    .then(response => response.json())
    .then(data => {
        alert(data.message);
        location.reload();
    })
    .catch(error => console.error("Error:", error));
}
