document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll("canvas[id^='chart-']").forEach((canvas) => {
        const completed = parseInt(canvas.dataset.completed, 10);  
        const inProgress = parseInt(canvas.dataset.inprogress, 10);
        const toDo = parseInt(canvas.dataset.todo, 10);
        const total = completed + inProgress + toDo; // Total dihitung dari jumlah sebenarnya

        console.log(`Chart ${canvas.id} -> Done: ${completed}, In Progress: ${inProgress}, To Do: ${toDo}, Total: ${total}`);

        // Pastikan tidak bagi nol
        let completedPercentage = total > 0 ? Math.round((completed / total) * 100) : 0;
        let inProgressPercentage = total > 0 ? Math.round((inProgress / total) * 100) : 0;
        let toDoPercentage = total > 0 ? Math.round((toDo / total) * 100) : 100;

        console.log(`Percentage -> Done: ${completedPercentage}%, In Progress: ${inProgressPercentage}%, To Do: ${toDoPercentage}%`);

        new Chart(canvas.getContext("2d"), {
            type: "doughnut",
            data: {
                labels: ["Done", "In Progress", "To Do"],
                datasets: [{
                    data: [completedPercentage, inProgressPercentage, toDoPercentage],
                    backgroundColor: ["#4CAF50", "#FF9800", "#BDBDBD"],
                    hoverBackgroundColor: ["#388E3C", "#F57C00", "#9E9E9E"]
                }]
            },
            options: {
                cutout: "70%",
                responsive: true,
                plugins: { legend: { display: false } }
            }
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    let evalButtons = document.querySelectorAll(".btn-evaluate");

    evalButtons.forEach(button => {
        button.addEventListener("click", function () {
            let projectId = this.dataset.projectId;
            window.location.href = `../../modules/history/evaluate.php?project_id=${projectId}`;
        });
    });

    // Jika tidak ada proyek untuk dievaluasi, sembunyikan widget
    if (evalButtons.length === 0) {
        document.getElementById("evaluationWidget").style.display = "none";
    }
});

function goToProject(id) {
    window.location.href = `../projects/show.php?id=${id}`;
}

