let isSubmittingExpense = false;
let isRejectingExpense = false;
let isUndoingExpense = false;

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

    clearTimeout(window.expenseMessageTimeout);
    window.expenseMessageTimeout = setTimeout(() => {
        $box.addClass("d-none").text("");
    }, 3000);
}

function normalizeStatus(status){
    const value = String(status || "").trim().toLowerCase();

    if(value === "approve" || value === "approved"){
        return "Approved";
    }

    if(value === "reject" || value === "rejected"){
        return "Rejected";
    }

    return "Pending";
}

function getStatusBadgeClass(status){
    if(status === "Approved"){
        return "status-approved";
    }

    if(status === "Rejected"){
        return "status-rejected";
    }

    return "status-pending";
}

function loadCategories(){
    $.getJSON("php/get_categories.php", function(categories){
        let options = '<option value="">Select Category</option>';

        if(Array.isArray(categories)){
            categories.forEach(c => {
                options += `<option value="${c.category_id}">${c.category_name}</option>`;
            });
        }

        $("#category_id").html(options);
    }).fail(function(err){
        console.error("Category load error:", err.responseText);
    });
}

function submitRequest(){
    if (isSubmittingExpense) {
        return;
    }

    const data = {
        category_id: $("#category_id").val(),
        amount: $("#amount").val(),
        description: $("#description").val()
    };

    if(!data.category_id || !data.amount || !data.description){
        showPageMessage("warning", "Please fill all required fields.");
        return;
    }

    isSubmittingExpense = true;
    const $button = $("#expense-request-frm button[type='submit']");
    const originalHtml = $button.html();
    $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Submitting...');

    $.post("php/add_expenses_request.php", data, function(res){
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Expense request added successfully.");

        if(res.status === "success"){
            $("#expense-request-frm")[0].reset();
            getRequests();
        }
    }, "json").fail(function(err){
        console.error("Submit expense error:", err.responseText);
        showPageMessage("danger", "Failed to submit expense request.");
    }).always(function() {
        isSubmittingExpense = false;
        $button.prop("disabled", false).html(originalHtml);
    });
}

function getRequests(){
    $.getJSON("php/get_expenses_request.php", function(requests){
        let rows = "";

        if(!Array.isArray(requests)){
            $("#tbl_requests").html('<tr><td colspan="7" class="text-center text-danger py-4">Invalid expense data</td></tr>');
            return;
        }

        requests.forEach(r => {
            const normalizedStatus = normalizeStatus(r.status);
            let actions = '';

            if(normalizedStatus === 'Pending'){
                const approveDisabled = r.can_approve === false ? 'disabled' : '';
                const approveTitle = r.can_approve === false ? (r.budget_message || 'Cannot approve') : 'Approve request';
                const budgetHint = r.can_approve === false
                    ? `<div class="text-danger small mt-1">${r.budget_message}</div>`
                    : '';

                actions = `
                    <button class="btn btn-success btn-sm" onclick="approveRequest(${r.request_id})" ${approveDisabled} title="${approveTitle}">Approve</button>
                    <button class="btn btn-danger btn-sm" onclick="openRejectModal(${r.request_id})">Reject</button>
                    ${budgetHint}
                `;
            } else {
                actions = `
                    <button class="btn btn-secondary btn-sm" onclick="undoRequest(${r.request_id})">Undo</button>
                `;
            }

            rows += `
                <tr>
                    <td>${r.request_id}</td>
                    <td>${r.category_name}</td>
                    <td>${r.amount}</td>
                    <td>${r.description}</td>
                    <td>${r.date_requested}</td>
                    <td>${r.approved_date || '-'}</td>
                    <td><span class="status-badge ${getStatusBadgeClass(normalizedStatus)}">${normalizedStatus}</span></td>
                    <td>${actions}</td>
                </tr>
            `;
        });

        $("#tbl_requests").html(rows || '<tr><td colspan="8" class="text-center text-muted py-4">No expense requests found</td></tr>');
    }).fail(function(err){
        console.error("Load requests error:", err.responseText);
        $("#tbl_requests").html('<tr><td colspan="8" class="text-center text-danger py-4">Error loading expense requests</td></tr>');
    });
}

function processRequest(id, action){
    $.post("php/approve_expenses.php", { request_id: id, action: action }, function(res){
        showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Expense request updated.");

        if(res.status === "success"){
            getRequests();
        }
    }, "json").fail(function(err){
        console.error("Expense action error:", err.responseText);
        showPageMessage("danger", "Failed to update expense request.");
    });
}

function approveRequest(id){
    processRequest(id, 'approve');
}

function rejectRequest(id){
    processRequest(id, 'reject');
}

function openRejectModal(id){
    $("#reject_id").val(id);
    $("#reject_reason").val("");
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
}

window.undoRequest = function(request_id){
    $("#undo_request_id").val(request_id);
    new bootstrap.Modal(document.getElementById('undoModal')).show();
};

$(document).ready(function() {
    loadCategories();
    getRequests();

    $("#expense-request-frm").off("submit").on("submit", function(e){
        e.preventDefault();
        submitRequest();
    });

    $("#btnConfirmReject").off("click").on("click", function(){
        if (isRejectingExpense) {
            return;
        }

        const id = $("#reject_id").val();
        const reason = $("#reject_reason").val();

        if(!reason){
            showPageMessage("warning", "Please enter a reason.");
            return;
        }

        isRejectingExpense = true;
        const $button = $(this);
        const originalHtml = $button.html();
        $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Rejecting...');

        $.post("php/approve_expenses.php", {
            request_id: id,
            action: "reject",
            reason: reason
        }, function(res){
            showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Expense request rejected.");

            if(res.status === "success"){
                bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
                getRequests();
            }
        }, "json").fail(function(err){
            console.error("Reject expense error:", err.responseText);
            showPageMessage("danger", "Failed to reject expense request.");
        }).always(function() {
            isRejectingExpense = false;
            $button.prop("disabled", false).html(originalHtml);
        });
    });

    $("#btnConfirmUndo").off("click").on("click", function(){
        if (isUndoingExpense) {
            return;
        }

        const request_id = $("#undo_request_id").val();

        if(!request_id){
            showPageMessage("warning", "No request selected.");
            return;
        }

        isUndoingExpense = true;
        const $button = $(this);
        const originalHtml = $button.html();
        $button.prop("disabled", true).html('<i class="fas fa-spinner fa-spin"></i> Undoing...');

        $.post("php/undo_expenses.php", { request_id }, function(res){
            showPageMessage(res.status === "success" ? "success" : "danger", res.message || "Expense request returned to pending.");

            if(res.status === "success"){
                getRequests();
                bootstrap.Modal.getInstance(document.getElementById('undoModal')).hide();
            }
        }, "json").fail(function(err){
            console.error("Undo expense error:", err.responseText);
            showPageMessage("danger", "Failed to undo expense request.");
        }).always(function() {
            isUndoingExpense = false;
            $button.prop("disabled", false).html(originalHtml);
        });
    });
});
