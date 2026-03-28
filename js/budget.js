let editModal = new bootstrap.Modal(document.getElementById('editModal'));
let deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
let isAddingBudget = false;
let isUpdatingBudget = false;
let isDeletingBudget = false;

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

    clearTimeout(window.budgetMessageTimeout);
    window.budgetMessageTimeout = setTimeout(() => {
        $box.addClass("d-none").text("");
    }, 3000);
}

function formatPeso(value) {
    return "\u20b1" + Number(value || 0).toLocaleString('en-PH', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function setBudgetMode(mode) {
    $(".mode-btn").removeClass("active");
    $(`.mode-btn[data-mode='${mode}']`).addClass("active");

    $(".date-section").removeClass("active");

    if (mode === "monthly") {
        $("#monthly-section").addClass("active");
        $("#budget_month").prop("required", true);
        $("#start_date, #end_date").prop("required", false).val("");
    } else {
        $("#range-section").addClass("active");
        $("#budget_month").prop("required", false);
        $("#start_date, #end_date").prop("required", true);
    }
}

function resetBudgetForm() {
    $("#budget-frm")[0].reset();
    $("#category_name").val("");
    setBudgetMode("monthly");

    const today = new Date();
    const year = today.getFullYear();
    const month = String(today.getMonth() + 1).padStart(2, '0');
    $("#budget_month").val(`${year}-${month}`);
}

function formatMonth(monthStr) {
    if (!monthStr) return "N/A";

    const [year, month] = monthStr.split('-');
    const months = [
        "January","February","March","April","May","June",
        "July","August","September","October","November","December"
    ];

    return `${months[parseInt(month, 10) - 1]} ${year}`;
}

function formatDateRange(start, end) {
    if (!start || !end) return "N/A";

    const months = [
        "Jan","Feb","Mar","Apr","May","Jun",
        "Jul","Aug","Sep","Oct","Nov","Dec"
    ];

    const startDate = new Date(start);
    const endDate = new Date(end);

    if (isNaN(startDate) || isNaN(endDate)) return "N/A";

    const startMonth = months[startDate.getMonth()];
    const endMonth = months[endDate.getMonth()];
    const startDay = startDate.getDate();
    const endDay = endDate.getDate();
    const year = startDate.getFullYear();

    if (startMonth === endMonth) {
        return `${startMonth} ${startDay}-${endDay}, ${year}`;
    }

    return `${startMonth} ${startDay} - ${endMonth} ${endDay}, ${year}`;
}

function getPeriodDisplay(budget) {
    if (budget.budget_month) {
        return formatMonth(budget.budget_month);
    }

    return formatDateRange(budget.start_date, budget.end_date);
}

function openEdit(id, amount, periodType, periodValue, startDate, endDate){
    $("#edit_id").val(id);
    $("#edit_amount").val(amount);

    if (periodType === "monthly") {
        $("#edit-monthly-section").show();
        $("#edit-range-section").hide();
        $("#edit_month").val(periodValue).prop("required", true);
        $("#edit_start, #edit_end").prop("required", false).val("");
    } else {
        $("#edit-monthly-section").hide();
        $("#edit-range-section").show();
        $("#edit_start").val(startDate).prop("required", true);
        $("#edit_end").val(endDate).prop("required", true);
        $("#edit_month").prop("required", false).val("");
    }

    editModal.show();
}

function updateBudget(){
    if (isUpdatingBudget) {
        return;
    }

    const data = {
        budget_id: $("#edit_id").val(),
        allocated_amount: $("#edit_amount").val()
    };

    if ($("#edit_monthly-section").is(":visible")) {
        data.budget_month = $("#edit_month").val();
    } else {
        data.start_date = $("#edit_start").val();
        data.end_date = $("#edit_end").val();
    }

    isUpdatingBudget = true;
    const $button = $("#editBudgetForm button[type='submit']");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $.post("php/update_budget.php", data, function(res){
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Budget updated successfully.");

        if (res.status === "success") {
            editModal.hide();
            getBudget();
        }
    }, "json").fail(function(err){
        console.error("Budget update error:", err.responseText);
        showPageMessage("danger", "Failed to update budget.");
    }).always(function() {
        isUpdatingBudget = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function openDelete(id){
    $("#delete_id").val(id);
    deleteModal.show();
}

function deleteBudget(){
    if (isDeletingBudget) {
        return;
    }

    const id = $("#delete_id").val();
    isDeletingBudget = true;

    const $button = $("#confirmDelete");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Deleting...');

    $.post("php/delete_budget.php", { budget_id: id }, function(res){
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Budget deleted successfully.");

        if (res.status === "success") {
            deleteModal.hide();
            getBudget();
        }
    }, "json").fail(function(err){
        console.error("Budget delete error:", err.responseText);
        showPageMessage("danger", "Failed to delete budget.");
    }).always(function() {
        isDeletingBudget = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function addBudget() {
    if (isAddingBudget) {
        return;
    }

    const data = {
        allocated_amount: $("#allocated_amount").val(),
        category_name: $("#category_name").val().trim(),
        budget_mode: $("#monthly-section").hasClass("active") ? "monthly" : "range"
    };

    if (!data.category_name) {
        showPageMessage("warning", "Please enter a category name.");
        return;
    }

    if (data.budget_mode === "monthly") {
        data.budget_month = $("#budget_month").val();

        if (!data.budget_month) {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0');
            data.budget_month = `${year}-${month}`;
            $("#budget_month").val(data.budget_month);
        }
    } else {
        data.start_date = $("#start_date").val();
        data.end_date = $("#end_date").val();
    }

    isAddingBudget = true;
    const $buttons = $("#budget-frm button[type='submit']");
    const originalHtml = $buttons.first().html();
    $buttons.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Saving...');

    $.post("php/add_budget.php", data, function(res) {
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Budget added successfully.");

        if (res.status === "success") {
            resetBudgetForm();
            getBudget();
        }
    }, "json").fail(function(err){
        console.error("Budget add error:", err.responseText);
        showPageMessage("danger", "Failed to add budget.");
    }).always(function() {
        isAddingBudget = false;
        $buttons.prop("disabled", false).html(originalHtml);
    });
}

function getBudget() {
    $.getJSON("php/get_budget.php", function(budgets){
        let rows = "";

        if (budgets && budgets.length > 0) {
            budgets.forEach(b => {
                const allocated = parseFloat(b.allocated_amount);
                const spent = parseFloat(b.spent || 0);
                const remaining = parseFloat(b.remaining ?? (allocated - spent));
                const periodDisplay = getPeriodDisplay(b);

                rows += `
                    <tr>
                        <td><strong>${b.category_name}</strong></td>
                        <td><span class="month-badge">${periodDisplay}</span></td>
                        <td>${formatPeso(allocated)}</td>
                        <td>${formatPeso(spent)}</td>
                        <td><strong>${formatPeso(remaining)}</strong></td>
                        <td>
                            <button class="btn btn-edit btn-sm me-1"
                                onclick="openEdit(${b.budget_id}, ${b.allocated_amount}, '${b.budget_month ? 'monthly' : 'range'}', '${b.budget_month || ''}', '${b.start_date || ''}', '${b.end_date || ''}')">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-delete btn-sm"
                                onclick="openDelete(${b.budget_id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
            });
        } else {
            rows = '<tr><td colspan="7" class="text-center text-muted py-4">No budgets found</td></tr>';
        }

        $("#tbl_budget").html(rows);
    }).fail(function(err){
        console.error("Budget load error:", err.responseText);
        $("#tbl_budget").html('<tr><td colspan="7" class="text-center text-danger py-3">Error loading budgets</td></tr>');
    });
}

$(document).ready(function() {
    getBudget();
    resetBudgetForm();

    $(".mode-btn").off("click").on("click", function(e){
        e.preventDefault();
        setBudgetMode($(this).data("mode"));
    });

    $("#budget-frm").off("submit").on("submit", function(e) {
        e.preventDefault();
        addBudget();
    });

    $("#editBudgetForm").off("submit").on("submit", function(e){
        e.preventDefault();
        updateBudget();
    });

    $("#confirmDelete").off("click").on("click", function(){
        deleteBudget();
    });
});
