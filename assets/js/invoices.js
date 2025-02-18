document.addEventListener("DOMContentLoaded", function () {
    loadInvoices();

    // Tambah Invoice
    document.getElementById("addInvoiceForm")?.addEventListener("submit", function (event) {
        event.preventDefault();
        let formData = new FormData(this);
        formData.append("action", "add");

        fetch("../../modules/invoices/actions.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then((data) => {
            alert(data);
            loadInvoices();
        })
        .catch(error => console.error("Error:", error));
    });

    // Edit Invoice
    document.getElementById("editInvoiceForm")?.addEventListener("submit", function (event) {
        event.preventDefault();
        let formData = new FormData(this);
        formData.append("action", "update");

        fetch("../../modules/invoices/actions.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.text())
        .then((data) => {
            alert(data);
            loadInvoices();
        })
        .catch(error => console.error("Error:", error));
    });
});

// ** Ambil data invoice dari database **
function loadInvoices() {
    fetch("../../modules/invoices/actions.php")
    .then(response => response.json())
    .then(data => {
        let tableBody = document.querySelector("#invoiceTable tbody");
        tableBody.innerHTML = "";
        data.forEach(invoice => {
            let row = `
                <tr>
                    <td>${invoice.number}</td>
                    <td>${invoice.status}</td>
                    <td>${invoice.amount}</td>
                    <td>${invoice.due_date}</td>
                    <td>
                        <button onclick="openEditModal('${invoice.id}', '${invoice.number}', '${invoice.status}', '${invoice.amount}', '${invoice.due_date}')">Edit</button>
                        <button onclick="deleteInvoice('${invoice.id}')">Delete</button>
                    </td>
                </tr>
            `;
            tableBody.innerHTML += row;
        });
    })
    .catch(error => console.error("Error loading invoices:", error));
}

// ** Hapus Invoice **
function deleteInvoice(id) {
    if (confirm("Are you sure you want to delete this invoice?")) {
        fetch("../../modules/invoices/actions.php", {
            method: "POST",
            body: JSON.stringify({ action: "delete", id: id }),
            headers: { "Content-Type": "application/json" }
        })
        .then(response => response.text())
        .then((data) => {
            alert(data);
            loadInvoices();
        })
        .catch(error => console.error("Error:", error));
    }
}

// ** Buka Modal Edit Invoice **
function openEditModal(id, number, status, amount, due_date) {
    document.querySelector("#editInvoiceForm input[name='id']").value = id;
    document.querySelector("#editInvoiceForm input[name='number']").value = number;
    document.querySelector("#editInvoiceForm select[name='status']").value = status;
    document.querySelector("#editInvoiceForm input[name='amount']").value = amount;
    document.querySelector("#editInvoiceForm input[name='due_date']").value = due_date;

    document.getElementById("editInvoiceModal").style.display = "flex";
}

document.addEventListener("DOMContentLoaded", function () {
    // Hide modals on page load
    document.getElementById("addProjectModal").style.display = "none";
    document.getElementById("editProjectModal").style.display = "none";
});

function openModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.style.display = "flex";
    }
}

function closeModal(id) {
    let modal = document.getElementById(id);
    if (modal) {
        modal.style.display = "none";
    }
}

function downloadInvoice(invoiceId) {
    window.open(`modules/invoices/generate_pdf.php?id=${invoiceId}`, "_blank");
}
