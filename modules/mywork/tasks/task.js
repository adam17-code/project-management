document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("addTaskModal").style.display = "none";
    document.getElementById("editTaskModal").style.display = "none";
});

function openModal(id) {
    document.getElementById(id).style.display = "flex";
}

function closeModal(id) {
    document.getElementById(id).style.display = "none";
}

function openEditModal(id, name, due_date) {
    document.querySelector("#editTaskForm input[name='id']").value = id;
    document.querySelector("#editTaskForm input[name='name']").value = name;
    document.querySelector("#editTaskForm input[name='due_date']").value = due_date;
    
    openModal('editTaskModal');
}

document.getElementById("addTaskForm").addEventListener("submit", function (event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "add");

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(() => location.reload());
});

document.getElementById("editTaskForm").addEventListener("submit", function (event) {
    event.preventDefault();
    let formData = new FormData(this);
    formData.append("action", "update");

    fetch("../../modules/mywork/tasks/actions.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(() => location.reload());
});

function deleteTask(id) {
    if (confirm("Are you sure you want to delete this task?")) {
        fetch("../../modules/mywork/tasks/actions.php", {
            method: "POST",
            body: JSON.stringify({ action: "delete", id: id }),
            headers: { "Content-Type": "application/json" }
        })
        .then(response => response.text())
        .then(() => location.reload());
    }
}
