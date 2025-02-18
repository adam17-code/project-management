document.addEventListener("DOMContentLoaded", function () {
    // ✅ EDIT LABEL NAME
    document.querySelectorAll(".btn-edit").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let cell = row.querySelector(".editable");

            if (cell.contentEditable === "true") {
                cell.contentEditable = "false";
                updateLabel(row.dataset.id, cell.innerText, row.querySelector(".label-color").value);
            } else {
                cell.contentEditable = "true";
                cell.focus();
            }
        });
    });

    // ✅ UPDATE WARNA
    document.querySelectorAll(".label-color").forEach(input => {
        input.addEventListener("input", function () {
            let row = this.closest("tr");
            updateLabel(row.dataset.id, row.querySelector(".editable").innerText, this.value);
        });
    });

    // ✅ DELETE LABEL
    document.querySelectorAll(".btn-delete").forEach(button => {
        button.addEventListener("click", function () {
            let row = this.closest("tr");
            let id = row.dataset.id;
            if (confirm("Hapus label ini?")) {
                fetch("../../modules/labels/actions.php", {
                    method: "POST",
                    body: new URLSearchParams({ action: "delete", id })
                }).then(() => row.remove());
            }
        });
    });

    // ✅ CREATE LABEL
    document.querySelector(".btn-save").addEventListener("click", function () {
        let newName = document.querySelector(".new-label").innerText.trim();
        let newColor = document.querySelector(".new-color").value;
        if (newName) {
            fetch("../../modules/labels/actions.php", {
                method: "POST",
                body: new URLSearchParams({ action: "add", name: newName, color: newColor })
            }).then(() => location.reload());
        }
    });

    function updateLabel(id, name, color) {
        fetch("../../modules/labels/actions.php", {
            method: "POST",
            body: new URLSearchParams({ action: "update", id, name, color })
        }).then(response => response.text()).then(console.log);
    }
});
