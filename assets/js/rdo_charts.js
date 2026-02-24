// Gráfico de RDOs
document.addEventListener('DOMContentLoaded', function() {
    const chartCanvas = document.getElementById('rdoChart');
    if (!chartCanvas) return;
    
    const ctx = chartCanvas.getContext('2d');

    // Buscar dados via AJAX
    fetch('../api/rdo_chart.php')
        .then(response => response.json())
        .then(data => {
            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: data.labels,
                    datasets: [{
                        label: 'RDOs Criados',
                        data: data.values,
                        backgroundColor: 'rgba(102, 126, 234, 0.8)',
                        borderColor: 'rgba(102, 126, 234, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 1
                            }
                        }
                    }
                }
            });
        })
        .catch(error => console.error('Error loading chart data:', error));
});
