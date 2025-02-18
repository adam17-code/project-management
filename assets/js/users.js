document.addEventListener("DOMContentLoaded", function () {
    loadUsers(); // Muat daftar user saat halaman dimuat

    document.getElementById("addUserForm").addEventListener("submit", function (event) {
        event.preventDefault();
        submitUserForm("addUserForm", "add");
    });

    document.getElementById("editUserForm").addEventListener("submit", function (event) {
        event.preventDefault();
        submitUserForm("editUserForm", "update");
    });
});

// 🔹 Muat data user
function loadUsers() {
    fetch("actions.php?action=get_users")
        .then(response => response.json())
        .then(data => {
            let userTable = document.getElementById("userTableBody");
            userTable.innerHTML = "";

            if (data.length === 0) {
                userTable.innerHTML = `<tr><td colspan="5">No users found.</td></tr>`;
                return;
            }

            data.forEach(user => {
                let row = `
                    <tr>
                        <td><img src="${user.avatar || 'default.png'}" class="user-avatar" alt="Avatar"></td>
                        <td>${user.name}</td>
                        <td>${user.email}</td>
                        <td>${user.role}</td>
                        <td>
                            <button onclick="openEditModal(${user.id}, '${user.name}', '${user.email}', '${user.role_id}')">Edit</button>
                            <button onclick="deleteUser(${user.id})" class="btn-delete">Delete</button>
                        </td>
                    </tr>
                `;
                userTable.innerHTML += row;
            });
        })
        .catch(error => console.error("Error loading users:", error));
}

// 🔹 Kirim Form (Tambah / Edit)
function submitUserForm(formId, action) {
    let formData = new FormData(document.getElementById(formId));
    formData.append("action", action);

    fetch("actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        closeModal(`${action}UserModal`);
        loadUsers();
    })
    .catch(error => console.error("Error:", error));
}

// 🔹 Hapus User
function deleteUser(userId) {
    if (!confirm("Are you sure you want to delete this user?")) return;

    fetch("actions.php", {
        method: "POST",
        body: JSON.stringify({ action: "delete", id: userId }),
        headers: { "Content-Type": "application/json" }
    })
    .then(response => response.text())
    .then(data => {
        alert(data);
        loadUsers();
    })
    .catch(error => console.error("Error deleting user:", error));
}

// 🔹 Modal Edit User
function openEditModal(id, name, email, role, job_title = "", phone = "") {
    console.log("🔍 Opening edit modal for user:", id);

    // Pastikan elemen form ada
    let form = document.getElementById("editUserForm");
    if (!form) {
        console.error("❌ Edit form tidak ditemukan!");
        return;
    }

    // Masukkan data ke dalam form
    form.querySelector("[name='id']").value = id;
    form.querySelector("[name='name']").value = name || "";
    form.querySelector("[name='email']").value = email || "";
    form.querySelector("[name='role_id']").value = role || "";
    form.querySelector("[name='job_title']").value = job_title || "";
    form.querySelector("[name='phone']").value = phone || "";

    // Buka modal setelah semua data dimasukkan
    openModal("editUserModal");
}

// 🔹 Modal Handler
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


// 🔹 Tutup modal jika klik di luar modal-content
document.addEventListener("click", function (event) {
    document.querySelectorAll(".modal").forEach(modal => {
        if (event.target === modal) {
            closeModal(modal.id);
        }
    });
});

