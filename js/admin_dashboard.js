let incomeExpensesChart, expensesCategoryChart, incomeCategoryChart;

function normalizeExpenseStatus(status) {
    const value = String(status || "").trim().toLowerCase();

    if (value === "approve" || value === "approved") {
        return "Approved";
    }

    if (value === "reject" || value === "rejected") {
        return "Rejected";
    }

    return "Pending";
}

function formatPeso(value) {
    return "\u20b1" + Number(value || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
}

function getCategoryLabels(data) {
    return data.map(item => item.category_name || "Unknown");
}

function getCategoryValues(data) {
    return data.map(item => parseFloat(item.total_amount) || 0);
}

function getPercentageValues(values) {
    const total = values.reduce((sum, value) => sum + value, 0);

    if (total <= 0) {
        return [];
    }

    return values.map(value => Number(((value / total) * 100).toFixed(2)));
}

function getCategoryColor(categoryName) {
    const colors = ["#dc3545", "#0d6efd", "#ffc107", "#198754", "#6f42c1", "#fd7e14", "#8b5e3c"];
    const key = String(categoryName || "Unknown").trim().toLowerCase();
    let hash = 0;

    for (let i = 0; i < key.length; i++) {
        hash = ((hash << 5) - hash) + key.charCodeAt(i);
        hash |= 0;
    }

    return colors[Math.abs(hash) % colors.length];
}

function getCategoryColorsByLabel(labels) {
    return labels.map(label => getCategoryColor(label));
}

const doughnutPercentageLabelPlugin = {
    id: "doughnutPercentageLabelPlugin",
    afterDatasetsDraw(chart) {
        if (chart.config.type !== "doughnut") {
            return;
        }

        const dataset = chart.data.datasets[0];
        const meta = chart.getDatasetMeta(0);
        const values = dataset?.data || [];

        if (!meta || !values.length) {
            return;
        }

        const { ctx } = chart;
        ctx.save();
        ctx.textAlign = "center";
        ctx.textBaseline = "middle";
        ctx.font = "600 12px Segoe UI";

        meta.data.forEach((arc, index) => {
            const value = Number(values[index] || 0);

            if (value <= 0 || value < 4) {
                return;
            }

            const position = arc.tooltipPosition();
            ctx.fillStyle = "#ffffff";
            ctx.strokeStyle = "rgba(0, 0, 0, 0.35)";
            ctx.lineWidth = 3;
            ctx.strokeText(`${value}%`, position.x, position.y);
            ctx.fillText(`${value}%`, position.x, position.y);
        });

        ctx.restore();
    }
};

$(document).ready(function(){
    console.log("Dashboard script loaded successfully");

    function loadDashboard(){
        $.getJSON("php/get_dashboard_summary.php", function(data){
            console.log("Dashboard Summary:", data);
            $("#totalIncome").text("\u20b1" + data.totalIncome);
            $("#totalExpenses").text("\u20b1" + data.totalExpenses);
            $("#totalBudget").text("\u20b1" + data.totalBudget);
        }).fail(function(error) {
            console.error("Error loading dashboard summary:", error);
        });

        function loadRecentRequests() {
            $.getJSON("php/get_recent_requests.php", function(requests){
                console.log("Recent Requests loaded:", requests);
                let rows = "";

                if(requests && Array.isArray(requests) && requests.length > 0){
                    requests.slice(0, 5).forEach(r => {
                        const normalizedStatus = normalizeExpenseStatus(r.status);
                        let statusBadge = "badge-pending";

                        if(normalizedStatus === "Approved") statusBadge = "badge-approved";
                        if(normalizedStatus === "Rejected") statusBadge = "badge-rejected";

                        rows += `<tr>
                            <td><strong>#${r.request_id}</strong></td>
                            <td>${r.category_name || "N/A"}</td>
                            <td>${formatPeso(r.amount)}</td>
                            <td>${r.description}</td>
                            <td><span class="badge-status ${statusBadge}">${normalizedStatus}</span></td>
                            <td>${new Date(r.date_requested).toLocaleDateString("en-PH")}</td>
                        </tr>`;
                    });
                } else {
                    rows = '<tr><td colspan="6" class="text-center text-muted py-3">No expense requests yet</td></tr>';
                }

                $("#tblRecentRequests").html(rows);
            }).fail(function(error) {
                console.error("Error loading recent requests:", error);
                $("#tblRecentRequests").html('<tr><td colspan="6" class="text-center text-danger py-3">Error loading requests</td></tr>');
            });
        }

        loadRecentRequests();
        setInterval(loadRecentRequests, 5000);
        loadCharts();
    }

    function loadCharts(){
        console.log("Loading charts...");

        if (typeof Chart === "undefined") {
            console.error("Chart.js is not loaded!");
            return;
        }

        $.getJSON("php/get_income_vs_expenses.php", function(data){
            console.log("Income vs Expenses Data:", data);

            if(data.error) {
                console.error("API Error:", data.error);
                return;
            }

            if(incomeExpensesChart) incomeExpensesChart.destroy();

            const ctx = document.getElementById("incomeExpensesChart");
            if(!ctx) {
                console.warn("Chart canvas not found");
                return;
            }

            incomeExpensesChart = new Chart(ctx.getContext("2d"), {
                type: "line",
                data: {
                    labels: data.months || [],
                    datasets: [
                        {
                            label: "Income",
                            data: data.income || [],
                            borderColor: "#27ae60",
                            backgroundColor: "rgba(39, 174, 96, 0.1)",
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: "#27ae60",
                            pointBorderColor: "#fff",
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        },
                        {
                            label: "Expenses",
                            data: data.expenses || [],
                            borderColor: "#e74c3c",
                            backgroundColor: "rgba(231, 76, 60, 0.1)",
                            fill: true,
                            tension: 0.4,
                            borderWidth: 3,
                            pointBackgroundColor: "#e74c3c",
                            pointBorderColor: "#fff",
                            pointBorderWidth: 2,
                            pointRadius: 5,
                            pointHoverRadius: 7
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: "bottom",
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: {
                                    size: 12,
                                    weight: "600"
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return formatPeso(value);
                                }
                            },
                            grid: {
                                color: "rgba(0,0,0,0.05)"
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }).fail(function(error) {
            console.error("Error loading income vs expenses chart:", error);
        });

        $.getJSON("php/get_expenses_by_category.php", function(data){
            console.log("Expenses by Category Data:", data);

            if(data.error) {
                console.error("API Error:", data.error);
                return;
            }

            if(expensesCategoryChart) expensesCategoryChart.destroy();

            const categoryData = Array.isArray(data) ? data : [];
            const labels = getCategoryLabels(categoryData);
            const values = getCategoryValues(categoryData);
            const percentageValues = getPercentageValues(values);

            const ctx = document.getElementById("expensesCategoryChart");
            if(!ctx) {
                console.warn("Chart canvas for expenses not found");
                return;
            }

            expensesCategoryChart = new Chart(ctx.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: labels.length > 0 ? labels : ["No Data"],
                    datasets: [{
                        data: percentageValues.length > 0 ? percentageValues : [1],
                        backgroundColor: values.length > 0 ? getCategoryColorsByLabel(labels) : ["#bdc3c7"],
                        borderColor: "#fff",
                        borderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: {
                                padding: 15,
                                usePointStyle: true,
                                font: {
                                    size: 11,
                                    weight: "600"
                                },
                                generateLabels: function(chart) {
                                    const chartLabels = chart.data.labels || [];
                                    return chartLabels.map((label, index) => ({
                                        text: percentageValues.length > 0 ? `${label} (${percentageValues[index]}%)` : label,
                                        fillStyle: chart.data.datasets[0].backgroundColor[index],
                                        strokeStyle: chart.data.datasets[0].backgroundColor[index],
                                        lineWidth: 0,
                                        hidden: false,
                                        index: index
                                    }));
                                }
                            }
                        }
                    }
                },
                plugins: [doughnutPercentageLabelPlugin]
            });
        }).fail(function(error) {
            console.error("Error loading expenses by category chart:", error);
        });

        $.getJSON("php/get_income_by_category.php", function(data){
            console.log("Income by Category Data:", data);

            if(data.error) {
                console.error("API Error:", data.error);
                return;
            }

            if(incomeCategoryChart) incomeCategoryChart.destroy();

            const categoryData = Array.isArray(data) ? data : [];
            const labels = getCategoryLabels(categoryData);
            const values = getCategoryValues(categoryData);

            const ctx = document.getElementById("incomeCategoryChart");
            if(!ctx) {
                console.warn("Chart canvas for income category not found");
                return;
            }

            incomeCategoryChart = new Chart(ctx.getContext("2d"), {
                type: "bar",
                data: {
                    labels: labels.length > 0 ? labels : ["No Data"],
                    datasets: [{
                        label: "Income by Category",
                        data: values.length > 0 ? values : [0],
                        backgroundColor: values.length > 0 ? getCategoryColorsByLabel(labels) : ["#bdc3c7"],
                        borderRadius: 8,
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return formatPeso(context.parsed.y);
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return formatPeso(value);
                                }
                            },
                            grid: {
                                color: "rgba(0,0,0,0.05)"
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });
        }).fail(function(error) {
            console.error("Error loading income by category chart:", error);
        });
    }

    loadDashboard();
    setInterval(loadDashboard, 300000);
});
