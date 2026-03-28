let isAddingIncome = false;
let isUpdatingIncome = false;
let isDeletingIncome = false;

function showPageMessage(type, message) {
    let $box = $("#pageMessage");

    if (!$box.length) {
        $("#main-content").prepend('<div id="pageMessage" class="alert d-none" role="alert"></div>');
        $box = $("#pageMessage");
    }

    const alertClass = type === "success" ? "alert-success" : type === "warning" ? "alert-warning" : "alert-danger";
    $box.removeClass("d-none alert-success alert-danger alert-warning")
        .addClass(alertClass)
        .text(message);

    clearTimeout(window.incomeMessageTimeout);
    window.incomeMessageTimeout = setTimeout(() => {
        $box.addClass("d-none").text("");
    }, 3000);
}

function loadCategories() {
    $.getJSON("php/get_categories.php", function (categories) {
        $("#category_id, #edit_category_id").html('<option value="">Select Category</option>');

        if (Array.isArray(categories)) {
            categories.forEach(c => {
                $("#category_id, #edit_category_id").append(
                    `<option value="${c.category_id}">${c.category_name}</option>`
                );
            });
        }
    }).fail(function (err) {
        console.error("Error loading categories:", err.responseText);
    });
}

function getIncome() {
    $.getJSON("php/get_income.php", function (incomes) {
        let rows = "";

        if (Array.isArray(incomes) && incomes.length > 0) {
            incomes.forEach(i => {
                rows += `
                <tr>
                    <td><input type="checkbox" class="rowCheckbox" data-id="${i.income_id}"></td>
                    <td>${i.income_id}</td>
                    <td>${i.category_name}</td>
                    <td>${i.source}</td>
                    <td>${i.amount}</td>
                    <td>${i.date}</td>
                    <td>
                        <button class="btn btn-warning btn-sm" onclick="openEditModal(${i.income_id})">Edit</button>
                        <button class="btn btn-danger btn-sm" onclick="openDeleteModal(${i.income_id})">Delete</button>
                    </td>
                </tr>`;
            });
        } else {
            rows = '<tr><td colspan="7" class="text-center text-muted py-4">No income records found</td></tr>';
        }

        $("#tbl_income").html(rows);
    }).fail(function (err) {
        console.error("Get income error:", err.responseText);
        $("#tbl_income").html('<tr><td colspan="7" class="text-center text-danger py-4">Error loading income records</td></tr>');
    });
}

function addIncome() {
    if (isAddingIncome) {
        return;
    }

    const data = {
        category_id: $("#category_id").val(),
        source: $("#source").val(),
        amount: $("#amount").val(),
        date_received: $("#date_received").val()
    };

    if (!data.category_id || !data.source || !data.amount || !data.date_received) {
        showPageMessage("warning", "All fields are required.");
        return;
    }

    isAddingIncome = true;
    const $button = $("#income-frm button[type='submit']");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $.post("php/add_income.php", data, function (res) {
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Income added successfully.");

        if (res.status === "success") {
            $("#income-frm")[0].reset();
            refreshData();
        }
    }, "json").fail(function (err) {
        console.error("Add income error:", err.responseText);
        showPageMessage("danger", "Failed to add income.");
    }).always(function() {
        isAddingIncome = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function openDeleteModal(id) {
    $("#txt_deleteID").val(id);
    new bootstrap.Modal(document.getElementById('deleteModal')).show();
}

function confirmDelete() {
    if (isDeletingIncome) {
        return;
    }

    const income_id = $("#txt_deleteID").val();
    isDeletingIncome = true;

    const $button = $("#btnConfirmDelete");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

    $.post("php/delete_income.php", { income_id }, function (res) {
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Income deleted successfully.");

        if (res.status === "success") {
            bootstrap.Modal.getInstance(document.getElementById('deleteModal')).hide();
            refreshData();
        }
    }, "json").fail(function (err) {
        console.error("Delete income error:", err.responseText);
        showPageMessage("danger", "Failed to delete income.");
    }).always(function() {
        isDeletingIncome = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function openEditModal(id) {
    $("#txt_editID").val(id);

    $.post("php/get_income_by_id.php", { income_id: id }, function (i) {
        if (i.status === "error") {
            showPageMessage("danger", i.message);
            return;
        }

        $("#edit_category_id").val(i.category_id);
        $("#edit_source").val(i.source);
        $("#edit_amount").val(i.amount);
        $("#edit_date").val(i.date);

        new bootstrap.Modal(document.getElementById('editModal')).show();
    }, "json").fail(function (err) {
        console.error("Edit load error:", err.responseText);
        showPageMessage("danger", "Failed to load income record.");
    });
}

function updateIncome() {
    if (isUpdatingIncome) {
        return;
    }

    const data = {
        income_id: $("#txt_editID").val(),
        category_id: $("#edit_category_id").val(),
        source: $("#edit_source").val(),
        amount: $("#edit_amount").val(),
        date_received: $("#edit_date").val()
    };

    isUpdatingIncome = true;
    const $button = $("#editIncomeForm button[type='submit']");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $.post("php/update_income.php", data, function (res) {
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Income updated successfully.");

        if (res.status === "success") {
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            refreshData();
        }
    }, "json").fail(function (err) {
        console.error("Update income error:", err.responseText);
        showPageMessage("danger", "Failed to update income.");
    }).always(function() {
        isUpdatingIncome = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function refreshData() {
    getIncome();
    loadCategories();
}

$(document).ready(function () {
    loadCategories();
    getIncome();

    $("#income-frm").off("submit").on("submit", function (e) {
        e.preventDefault();
        addIncome();
    });

    $("#editIncomeForm").off("submit").on("submit", function (e) {
        e.preventDefault();
        updateIncome();
    });

    $("#btnConfirmDelete").off("click").on("click", function () {
        confirmDelete();
    });

    $(document).on("change", "#selectAll", function () {
        $(".rowCheckbox").prop("checked", this.checked);
    });
});
