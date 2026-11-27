const canvas = document.getElementById('reports-chart');
const data = window.reportChart;

if (canvas && data) {
    const line = (label, values, color) => ({
        label,
        data: values,
        borderColor: color,
        backgroundColor: color,
        tension: 0.35,
        pointRadius: 4,
        pointHoverRadius: 5,
    });

    new Chart(canvas, {
        type: 'line',
        data: {
            labels: data.labels,
            datasets: [
                line('Page A views', data.viewA, '#2563eb'),
                line('Page B views', data.viewB, '#16a34a'),
                line('Buy a cow clicks', data.buyCow, '#ea580c'),
                line('Download clicks', data.download, '#9333ea'),
            ],
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
            },
            scales: {
                x: {
                    title: {
                        display: true,
                        text: 'Date',
                    },
                },
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Event count',
                    },
                    ticks: {
                        precision: 0,
                    },
                },
            },
        },
    });
}
