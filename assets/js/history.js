document.addEventListener("DOMContentLoaded", function () {
    // ✅ 1️⃣ Event: Manajer Menutup Proyek
    document.querySelectorAll(".btn-complete").forEach(button => {
        button.addEventListener("click", function () {
            let projectId = this.dataset.projectId;
            if (!confirm("Are you sure you want to complete this project?")) return;

            fetch("../../modules/history/actions.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({ action: "complete_project", project_id: projectId })
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                location.reload();
            })
            .catch(error => console.error("Error:", error));
        });
    });

    // ✅ 2️⃣ Event: User Mengisi Evaluasi
    let evalForm = document.getElementById("evaluationForm");
    if (evalForm) {
        evalForm.addEventListener("submit", function (event) {
            event.preventDefault();
            let formData = new FormData(this);
            formData.append("action", "submit_evaluation");

            fetch("../../modules/history/actions.php", {
                method: "POST",
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                window.location.href = "index.php";
            })
            .catch(error => console.error("Error:", error));
        });
    }
});
