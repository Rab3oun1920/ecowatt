// =================================
// Dashboard Module
// =================================

document.addEventListener('DOMContentLoaded', async () => {
    // Check authentication
    if (!checkAuth()) return;

    // Load user info
    loadUserInfo();

    // Setup logout button
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', logout);
    }

    // Load dashboard data
    await loadDashboardData();

    // Setup auto-refresh every 30 seconds
    setInterval(loadDashboardData, 30000);
});

function loadUserInfo() {
    const user = JSON.parse(localStorage.getItem('user') || '{}');
    const userNameElement = document.getElementById('userName');
    if (userNameElement && user.firstName) {
        userNameElement.textContent = `${user.firstName} ${user.lastName}`;
    }
}

async function loadDashboardData() {
    try {
        await Promise.all([
            loadCurrentConsumption(),
            loadConsumptionStats(),
            loadActiveDevices(),
            loadWeeklyChart()
        ]);
    } catch (error) {
        console.error('Error loading dashboard:', error);
    }
}

async function loadCurrentConsumption() {
    try {
        const data = await api.getCurrentConsumption();
        document.getElementById('currentConsumption').textContent = data.current.toFixed(2);
        document.getElementById('activeDevicesCount').textContent = data.activeDevices;
    } catch (error) {
        console.error('Error loading current consumption:', error);
    }
}

async function loadConsumptionStats() {
    try {
        const stats = await api.getConsumptionStats();

        document.getElementById('todayConsumption').textContent = `${stats.today.toFixed(2)} kWh`;
        document.getElementById('weekConsumption').textContent = `${stats.week.toFixed(2)} kWh`;
        document.getElementById('monthConsumption').textContent = `${stats.month.toFixed(2)} kWh`;

        const estimatedCost = stats.month * stats.pricePerKwh;
        document.getElementById('estimatedCost').textContent = `${estimatedCost.toFixed(2)} €`;
    } catch (error) {
        console.error('Error loading stats:', error);
    }
}

async function loadActiveDevices() {
    try {
        const devices = await api.getDevices();
        const activeDevicesList = document.getElementById('activeDevicesList');

        if (!activeDevicesList) return;

        activeDevicesList.innerHTML = '';

        devices.forEach(device => {
            const deviceCard = document.createElement('div');
            deviceCard.className = `device-card ${device.status === 'ON' ? 'active' : ''}`;
            deviceCard.innerHTML = `
                <div class="device-name">${device.name}</div>
                <div class="device-type">${device.type}</div>
                <span class="device-status ${device.status.toLowerCase()}">${device.status}</span>
            `;
            activeDevicesList.appendChild(deviceCard);
        });
    } catch (error) {
        console.error('Error loading devices:', error);
    }
}

async function loadWeeklyChart() {
    try {
        const data = await api.getWeekConsumption();

        if (!data.daily || !window.Chart) return;

        const ctx = document.getElementById('consumptionChart');
        if (!ctx) return;

        // Destroy existing chart if any
        if (window.dashboardChart) {
            window.dashboardChart.destroy();
        }

        window.dashboardChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.daily.map(d => d.day),
                datasets: [{
                    label: 'Consommation (kWh)',
                    data: data.daily.map(d => d.consumption),
                    borderColor: '#2ecc71',
                    backgroundColor: 'rgba(46, 204, 113, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: 'kWh'
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Error loading chart:', error);
    }
}
