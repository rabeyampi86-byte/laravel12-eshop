// The dashboard's bar chart, made with Chart.js (npm install chart.js).
import Chart from 'chart.js/auto';

const canvas = document.getElementById('salesChart');
if (canvas) {
    // The numbers came from Laravel in data-chart="..." as JSON text
    const { labels, totals } = JSON.parse(canvas.dataset.chart);

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels,
            datasets: [
                {
                    label: 'Sales (৳)',
                    data: totals,
                    backgroundColor: 'rgba(2, 117, 216, 1)', // the template's blue
                },
            ],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } },
        },
    });
}
