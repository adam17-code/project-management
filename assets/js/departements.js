document.addEventListener("DOMContentLoaded", function () {
    // ✅ EDIT DATA
    document.querySelectorAll(".btn-edit").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let cell = row.querySelector(".editable");

            if (cell.contentEditable === "true") {
                cell.contentEditable = "false";
                updateDepartment(row.dataset.id, cell.innerText);
            } else {
                cell.contentEditable = "true";
                cell.focus();
            }
        });
    });

    // ✅ DELETE DATA
    document.querySelectorAll(".btn-delete").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let id = row.dataset.id;
            if (confirm("Hapus department ini?")) {
                fetch("../../modules/departements/actions.php", {
                    method: "POST",
                    body: new URLSearchParams({ action: "delete", id })
                }).then(() => row.remove());
            }
        });
    });

    // ✅ CREATE DATA
    document.querySelector(".btn-save").addEventListener("click", function () {
        let newName = document.querySelector(".new-department").innerText.trim();
        if (newName) {
            fetch("../../modules/departements/actions.php", {
                method: "POST",
                body: new URLSearchParams({ action: "add", name: newName })
            }).then(() => location.reload());
        }
    });

    function updateDepartment(id, name) {
        fetch("../../modules/departements/actions.php", {
            method: "POST",
            body: new URLSearchParams({ action: "update", id, name })
        }).then(response => response.text()).then(console.log);
    }
});
