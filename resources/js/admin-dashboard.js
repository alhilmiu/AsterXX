const initDashboardChart = async () => {
    const canvas = document.getElementById('financialChart');
    if (!canvas) return;

    const revenue = Number(canvas.dataset.revenue || 0);
    const pending = Number(canvas.dataset.pending || 0);
    const expenses = Number(canvas.dataset.expenses || 0);

    const { Chart, BarController, BarElement, CategoryScale, LinearScale, Tooltip } = await import('chart.js');
    Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: ['Pendapatan Lunas', 'Piutang / Pending', 'Pengeluaran Disetujui'],
            datasets: [{
                label: 'Nominal (IDR)',
                data: [revenue, pending, expenses],
                backgroundColor: [
                    'rgba(16, 185, 129, 0.7)',
                    'rgba(245, 158, 11, 0.7)',
                    'rgba(244, 63, 94, 0.7)',
                ],
                borderColor: [
                    'rgb(16, 185, 129)',
                    'rgb(245, 158, 11)',
                    'rgb(244, 63, 94)',
                ],
                borderWidth: 1,
                borderRadius: 8,
            }],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: false,
            plugins: {
                legend: { display: false },
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { color: '#94a3b8' },
                    grid: { color: 'rgba(148, 163, 184, 0.1)' },
                },
                x: {
                    ticks: { color: '#cbd5e1' },
                    grid: { display: false },
                },
            },
        },
    });
};

const scheduleChart = () => {
    setTimeout(() => {
        initDashboardChart();
    }, 1000);
};

if (document.readyState === 'complete') {
    scheduleChart();
} else {
    window.addEventListener('load', scheduleChart, { once: true });
}
