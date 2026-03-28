let reportChart, reportIncomeChart;

function formatPeso(value) {
    return "\u20b1" + Number(value || 0).toLocaleString("en-PH", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });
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
    $.getJSON("php/get_categories.php", function(categories){
        categories.forEach(c => {
            $("#reportCategory").append(`<option value="${c.category_id}">${c.category_name}</option>`);
        });
    });

    function getFilterParams() {
        return {
            startDate: $("#startDate").val(),
            endDate: $("#endDate").val(),
            category_id: $("#reportCategory").val()
        };
    }

    function loadReportSummary() {
        const params = getFilterParams();

        $.getJSON("php/get_report_summary.php", params, function(data){
            $("#summaryIncome").text(formatPeso(data.totalIncome));
            $("#summaryExpenses").text(formatPeso(data.totalExpenses));

            const netBalance = parseFloat(data.netBalance) || 0;
            $("#summaryNet").text(formatPeso(netBalance));
            $("#summaryNet").css("color", netBalance >= 0 ? "#27ae60" : "#e74c3c");
        }).fail(function(error) {
            console.error("Error loading report summary:", error);
        });
    }

    function loadCategoryDistributionCharts() {
        const params = getFilterParams();

        $.getJSON("php/get_expenses_by_category.php", params, function(data){
            if (reportChart) reportChart.destroy();

            const categoryData = Array.isArray(data) ? data : [];
            const labels = categoryData.map(d => d.category_name || "Unknown");
            const values = categoryData.map(d => parseFloat(d.total_amount) || 0);
            const percentageValues = getPercentageValues(values);

            const ctx = document.getElementById("reportChart");
            if (!ctx) {
                return;
            }

            reportChart = new Chart(ctx.getContext("2d"), {
                type: "doughnut",
                data: {
                    labels: labels.length > 0 ? labels : ["No Data"],
                    datasets: [{
                        label: "Expenses by Category",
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
        });

        $.getJSON("php/get_income_by_category.php", params, function(data){
            if (reportIncomeChart) reportIncomeChart.destroy();

            const categoryData = Array.isArray(data) ? data : [];
            const labels = categoryData.map(d => d.category_name || "Unknown");
            const values = categoryData.map(d => parseFloat(d.total_amount) || 0);

            const ctx = document.getElementById("reportIncomeChart");
            if (!ctx) {
                return;
            }

            reportIncomeChart = new Chart(ctx.getContext("2d"), {
                type: "bar",
                data: {
                    labels: labels.length > 0 ? labels : ["No Data"],
                    datasets: [{
                        label: "Income by Category",
                        data: values.length > 0 ? values : [0],
                        backgroundColor: values.length > 0 ? getCategoryColorsByLabel(labels) : ["#bdc3c7"],
                        borderRadius: 5,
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
        });

        $(".chart-container h5").eq(0).html('<i class="fas fa-chart-pie"></i> Expense Distribution');
        $(".chart-container h5").eq(1).html('<i class="fas fa-chart-bar"></i> Income by Category');
    }

    function loadMonthlyCategoryCharts() {
        const params = getFilterParams();

        $.getJSON("php/get_report_monthly_breakdown.php", params, function(data) {
            if (data.error) {
                console.error("Error loading monthly breakdown:", data.error);
                return;
            }

            if (reportChart) reportChart.destroy();
            if (reportIncomeChart) reportIncomeChart.destroy();

            const months = Array.isArray(data.months) ? data.months : [];
            const incomeValues = Array.isArray(data.income) ? data.income : [];
            const expenseValues = Array.isArray(data.expenses) ? data.expenses : [];
            const categoryName = data.category_name || "Selected Category";
            const color = getCategoryColor(categoryName);

            const expenseCtx = document.getElementById("reportChart");
            const incomeCtx = document.getElementById("reportIncomeChart");

            if (expenseCtx) {
                reportChart = new Chart(expenseCtx.getContext("2d"), {
                    type: "bar",
                    data: {
                        labels: months.length > 0 ? months : ["No Data"],
                        datasets: [{
                            label: `${categoryName} Expenses`,
                            data: expenseValues.length > 0 ? expenseValues : [0],
                            backgroundColor: color,
                            borderRadius: 5,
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
            }

            if (incomeCtx) {
                reportIncomeChart = new Chart(incomeCtx.getContext("2d"), {
                    type: "bar",
                    data: {
                        labels: months.length > 0 ? months : ["No Data"],
                        datasets: [{
                            label: `${categoryName} Income`,
                            data: incomeValues.length > 0 ? incomeValues : [0],
                            backgroundColor: color,
                            borderRadius: 5,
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
            }

            $(".chart-container h5").eq(0).html(`<i class="fas fa-chart-bar"></i> ${categoryName} Expenses by Month`);
            $(".chart-container h5").eq(1).html(`<i class="fas fa-chart-bar"></i> ${categoryName} Income by Month`);
        }).fail(function(error) {
            console.error("Error loading monthly report charts:", error);
        });
    }

    function loadReportCharts() {
        const params = getFilterParams();

        if (params.category_id) {
            loadMonthlyCategoryCharts();
        } else {
            loadCategoryDistributionCharts();
        }
    }

    function generateReportUrl(format = "csv") {
        const params = getFilterParams();
        let url = format === "csv" ? "php/download_report_csv.php" : "php/download_report_pdf.php";

        if (params.startDate) url += "?startDate=" + params.startDate;
        if (params.endDate) url += (url.includes("?") ? "&" : "?") + "endDate=" + params.endDate;
        if (params.category_id) url += (url.includes("?") ? "&" : "?") + "category_id=" + params.category_id;

        return url;
    }

    $("#btnFilterReports").click(function(){
        $(this).html('<i class="fas fa-spinner fa-spin"></i> Generating...').prop("disabled", true);

        setTimeout(() => {
            loadReportSummary();
            loadReportCharts();
            $(this).html('<i class="fas fa-search"></i> Generate Report').prop("disabled", false);
        }, 500);
    });

    $("#btnDownloadCSV").click(function(){
        window.location.href = generateReportUrl("csv");
    });

    $("#btnDownloadPDF").click(function(){
        window.location.href = generateReportUrl("pdf");
    });

    $.getJSON("php/get_report_default_dates.php", function(dateRange) {
        if (dateRange.startDate) {
            $("#startDate").val(dateRange.startDate);
        }

        if (dateRange.endDate) {
            $("#endDate").val(dateRange.endDate);
        }

        loadReportSummary();
        loadReportCharts();
    }).fail(function() {
        const today = new Date();
        const lastMonth = new Date(today.getTime() - (30 * 24 * 60 * 60 * 1000));

        $("#endDate").val(today.toISOString().split("T")[0]);
        $("#startDate").val(lastMonth.toISOString().split("T")[0]);

        loadReportSummary();
        loadReportCharts();
    });
});
