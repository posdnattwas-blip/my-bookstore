document.addEventListener("DOMContentLoaded", () => {
    // Security Guard
    const user = getCurrentUser();
    if (!user || user.role !== 'admin') {
        window.location.href = 'index.php';
        return;
    }

    // Handle Logout
    const logoutBtn = document.querySelector(".logout");
    if (logoutBtn) {
        logoutBtn.addEventListener("click", (e) => {
            e.preventDefault();
            logout();
        });
    };

    initCharts();
    loadDashboardData();
});

let revenueChart = null;
let circulationChart = null;
let stockChartInstance = null;

async function loadDashboardData() {
    try {
        // Fetch aggregated stats
        const res = await fetch('api/get_admin_stats.php');
        const result = await res.json();

        if (result.success) {
            updateStatCards(result.data);
            updateCirculationChart(result.data);
        }

        // Fetch Transactions for Revenue Trend (Line Chart)
        fetchTransactions();

    } catch (e) {
        console.error("Failed to load dashboard data", e);
    }
}

function updateStatCards(data) {
    // Animate numbers
    animateValue("totalIncome", 0, data.income_total, 1000, "$");
    animateValue("totalExpenses", 0, data.expense_total, 1000, "$");
    animateValue("totalProfit", 0, data.profit_total, 1000, "$");
    animateValue("activeBorrows", 0, data.books_out, 1000);
    animateValue("inventoryCount", 0, data.books_in_stock, 1000);
}

function updateCirculationChart(data) {
    const ctx = document.getElementById('inventoryChart');
    if (!ctx) return;

    if (circulationChart) circulationChart.destroy();

    circulationChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Books In Stock', 'Books Out (Borrowed/Sold)'],
            datasets: [{
                data: [data.books_in_stock, data.books_out],
                backgroundColor: [
                    'rgba(99, 102, 241, 0.8)', // Primary (Indigo)
                    'rgba(244, 63, 94, 0.8)'   // Rose for Out
                ],
                borderColor: [
                    'rgba(99, 102, 241, 1)',
                    'rgba(244, 63, 94, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { color: '#cbd5e1' }
                }
            }
        }
    });
}

function initCharts() {
    renderInventoryTable();
    renderUsers();

    // Initialize Stock Chart (Bar) - Optional / Placeholder logic
    // If you still want the Stock Distribution chart, we can re-add it or leave it blank/remove from HTML.
    // For now, let's keep it simple and safe.
    renderStockChart();
}

const renderInventoryTable = async () => {
    const tableBody = document.getElementById("inventoryTableBody");
    if (!tableBody) return;
    tableBody.innerHTML = "";

    const inventoryBooks = await fetchBooks();

    inventoryBooks.forEach(book => {
        const row = document.createElement("tr");
        const stock = book.stock !== undefined ? book.stock : 0;

        let statusClass = "status-instock";
        let statusText = "In Stock";
        let dueDate = "-";

        if (stock < 5) {
            statusClass = "status-low";
            statusText = "Low Stock";
        } else if (stock === 0) {
            statusClass = "status-out";
            statusText = "Out of Stock";
        }

        row.innerHTML = `
            <td>#HB-${1000 + book.id}</td>
            <td>
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div class="admin-thumb" style="${book.image ? `background-image: url(${book.image})` : ''}; background-size: cover; width: 40px; height: 40px; border-radius: 8px; background-color: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; overflow: hidden;">
                        ${!book.image ? `<i class="fas ${book.icon}" style="color: var(--primary)"></i>` : ''}
                    </div>
                    <div>
                        <div style="font-weight: 600">${book.title}</div>
                        <div style="font-size: 0.8rem; color: var(--text-muted)">${book.author}</div>
                    </div>
                </div>
            </td>
            <td>${new Date(book.created_at || Date.now()).toLocaleDateString()}</td>
            <td>${stock}</td>
            <td>-</td> 
            <td class="due-date">${dueDate}</td>
            <td><span class="status-badge ${statusClass}">${statusText}</span></td>
        `;
        tableBody.appendChild(row);
    });

    if (document.getElementById("inventoryCount")) document.getElementById("inventoryCount").innerText = inventoryBooks.length;
};

const renderUsers = async () => {
    const userTableBody = document.getElementById("userTableBody");
    if (!userTableBody) return;
    userTableBody.innerHTML = "";

    const allUsers = await fetchUsers();

    allUsers.forEach((u, index) => {
        const row = document.createElement("tr");
        row.innerHTML = `
            <td>${index + 1}</td>
            <td><div style="font-weight: 600">${u.fullname}</div></td>
            <td>${u.username}</td>
            <td>********</td>
            <td><span class="status-badge ${u.role === 'admin' ? 'status-instock' : 'status-borrowed'}">${u.role.toUpperCase()}</span></td>
        `;
        userTableBody.appendChild(row);
    });
};

function animateValue(id, start, end, duration, prefix = "") {
    const obj = document.getElementById(id);
    if (!obj) return;
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        obj.innerHTML = prefix + value.toLocaleString();
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

async function fetchTransactions() {
    try {
        const response = await fetch('api/get_transactions.php');
        const result = await response.json();
        if (result.success) {
            initSalesChart(result.data);
        }
    } catch (error) {
        console.error('Error loading transactions:', error);
    }
}

function initSalesChart(transactions) {
    const ctx = document.getElementById('salesChart');
    if (!ctx) return;

    if (revenueChart) revenueChart.destroy();

    // Process transactions into daily aggregation
    const dailyIncome = {};
    transactions.forEach(t => {
        const date = t.transaction_date.split(' ')[0];
        dailyIncome[date] = (dailyIncome[date] || 0) + parseFloat(t.amount);
    });

    const labels = Object.keys(dailyIncome).sort();
    const incomeData = labels.map(l => dailyIncome[l]);

    // Simulate Expenses (approx 45% of income + fixed base)
    const expenseData = incomeData.map(val => (val * 0.45) + 15);
    // Net Profit
    const profitData = incomeData.map((val, idx) => val - expenseData[idx]);

    revenueChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels,
            datasets: [
                {
                    label: 'Total Income',
                    data: incomeData,
                    borderColor: '#10b981',
                    backgroundColor: 'rgba(16, 185, 129, 0.1)',
                    fill: true,
                    tension: 0.4
                },
                {
                    label: 'Expenses',
                    data: expenseData,
                    borderColor: '#f43f5e',
                    borderDash: [5, 5],
                    fill: false,
                    tension: 0.4
                },
                {
                    label: 'Net Profit',
                    data: profitData,
                    borderColor: '#6366f1',
                    borderWidth: 3,
                    fill: false,
                    tension: 0.4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: {
                intersect: false,
                mode: 'index',
            },
            plugins: {
                legend: {
                    position: 'top',
                    labels: { color: '#cbd5e1', usePointStyle: true }
                }
            },
            scales: {
                y: {
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8', callback: value => '$' + value }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
}

function renderStockChart() {
    const ctx = document.getElementById('stockChart');
    if (!ctx) return;

    if (stockChartInstance) stockChartInstance.destroy();

    // Mock stock dist or fetch dynamic if needed. 
    // Keeping simple mock for layout stability.
    stockChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Fiction', 'Sci-Fi', 'Bio', 'Hist', 'Comic'],
            datasets: [{
                label: 'Avg Stock Level',
                data: [12, 19, 8, 15, 22],
                backgroundColor: '#f43f5e',
                borderRadius: 4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(255, 255, 255, 0.05)' },
                    ticks: { color: '#94a3b8' }
                },
                x: {
                    grid: { display: false },
                    ticks: { color: '#94a3b8' }
                }
            }
        }
    });
}
