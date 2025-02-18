document.addEventListener("DOMContentLoaded", function () {
    let editForm = document.getElementById("editProjectForm");
    let addForm = document.getElementById("addProjectForm");

    if (editForm) {
        editForm.addEventListener("submit", function (event) {
            event.preventDefault();
            console.log("✅ Mengirim form edit...");

            let formData = new FormData(this);
            formData.append("action", "update");

            fetch("../../modules/projects/actions.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.json())
            .then((data) => {
                console.log("✅ Respon server (update):", data);
                alert(data.message);
                location.reload();
            })
            .catch(error => console.error("❌ Error:", error));
        });
    }

    if (addForm) {
        addForm.addEventListener("submit", function (event) {
            event.preventDefault();
            console.log("✅ Mengirim form tambah...");

            let formData = new FormData(this);
            formData.append("action", "add");

            fetch("../../modules/projects/actions.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text()) // Ambil dulu dalam bentuk teks
            .then(text => {
                console.log("🔍 Response dari server:", text); // Debugging
                return JSON.parse(text); // Lalu ubah ke JSON
            })

            .then((data) => {
                console.log("✅ Respon server (add):", data);
                alert(data.message);
                location.reload();
            })
            .catch(error => console.error("❌ Error:", error));
        });
    }
});

/* ✅ FIX: Menghindari Konflik Tombol dalam Card */
document.querySelectorAll(".project-card").forEach(card => {
    card.addEventListener("click", function () {
        goToProject(this.dataset.projectId);
    });

    let editBtn = card.querySelector(".btn-edit");
    let deleteBtn = card.querySelector(".btn-delete");

    if (editBtn) editBtn.addEventListener("click", (event) => event.stopPropagation());
    if (deleteBtn) deleteBtn.addEventListener("click", (event) => event.stopPropagation());
});

/* ✅ FIX: Fetch Project Data */
function openEditModal(projectId) {
    fetch(`actions.php?action=get_project&id=${projectId}`)
        .then(response => response.json())
        .then(data => {
            if (!data.success || !data.data) {
                alert("Error: Project not found!");
                return;
            }

            let project = data.data;
            document.querySelector("#editProjectForm input[name='id']").value = project.id;
            document.querySelector("#editProjectForm input[name='name']").value = project.name;
            document.querySelector("#editProjectForm textarea[name='description']").value = project.description;
            document.querySelector("#editProjectForm input[name='client_company_name']").value = project.client_company_name;

            if (project.department_id) {
                document.querySelector("#editProjectForm select[name='department_id']").value = project.department_id;
            } else {
                document.querySelector("#editProjectForm select[name='department_id']").value = "";
            }

            if (project.due_date) {
                document.querySelector("#editProjectForm input[name='due_date']").value = project.due_date;
            } else {
                document.querySelector("#editProjectForm input[name='due_date']").value = "";
            }

            openModal('editProjectModal');
        })
        .catch(error => console.error("❌ Error fetching project data:", error));
}

/* ✅ FIX: Modal Visibility */
function openModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.classList.add("show");
    }
}

function closeModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove("show");
        setTimeout(() => { modal.style.display = "none"; }, 300);
    }
}


// Fungsi membuka modal edit
function openEditModal(projectId) {

    fetch(`actions.php?action=get_project&id=${projectId}`)
    .then(response => response.text()) // Ubah dulu ke text() untuk debugging
    .then(text => {
        return JSON.parse(text); // Baru ubah ke JSON setelah dicek
    })
    .then(data => {
        if (!data.success || !data.data) {
            alert("Error: Project not found!");
            return;
        }

        let project = data.data;

        document.querySelector("#editProjectForm input[name='id']").value = project.id;
        document.querySelector("#editProjectForm input[name='name']").value = project.name;
        document.querySelector("#editProjectForm textarea[name='description']").value = project.description;
        document.querySelector("#editProjectForm input[name='client_company_name']").value = project.client_company_name;

        if (project.department_id) {
            document.querySelector("#editProjectForm select[name='department_id']").value = project.department_id;
        } else {
            document.querySelector("#editProjectForm select[name='department_id']").value = "";
        }

        if (project.due_date) {
            document.querySelector("#editProjectForm input[name='due_date']").value = project.due_date;
        } else {
            document.querySelector("#editProjectForm input[name='due_date']").value = "";
        }

        openModal('editProjectModal');
    })
    .catch(error => console.error("❌ Error fetching project data:", error));

}




// Fungsi menghapus project
function deleteProject(id) {
    if (confirm("Apakah Anda yakin ingin menghapus project ini?")) {
        let formData = new FormData();
        formData.append("action", "delete");
        formData.append("id", id);

        fetch("../../modules/projects/actions.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then((data) => {
            console.log("✅ Respon server (delete):", data);
            alert(data);
            location.reload();
        })
        .catch(error => console.error("❌ Error:", error));
    }
}

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".project-card").forEach(card => {
        card.addEventListener("click", function () {
            let projectId = this.dataset.id;
            if (projectId) {
                window.location.href = `show.php?id=${projectId}`;
            } else {
                console.error("❌ Project ID is undefined!");
            }
        });
    });
});


