document.addEventListener('DOMContentLoaded', function() {
    const chartContainer = document.getElementById('appointmentChart').parentElement;
    
    // Show loading state
    chartContainer.innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Loading appointment data...</p>
        </div>
    `;
    
    fetch('get_appointments.php')
        .then(response => {
            const contentType = response.headers.get('content-type');
            if (!contentType || !contentType.includes('application/json')) {
                return response.text().then(text => {
                    throw new Error(`Invalid response: ${text.substring(0, 100)}...`);
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.error) {
                throw new Error(data.error);
            }
            
            chartContainer.innerHTML = '<canvas id="appointmentChart"></canvas>';
            createAppointmentChart(data);
        })
        .catch(error => {
            console.error('Error:', error);
            chartContainer.innerHTML = `
                <div class="alert alert-danger">
                    <h5>Failed to load data</h5>
                    <p>${error.message}</p>
                    <button onclick="window.location.reload()" class="btn btn-warning mt-2">Retry</button>
                </div>
            `;
        });

    function createAppointmentChart(data) {
        try {
            const ctx = document.getElementById('appointmentChart');
            if (!ctx) throw new Error('Chart canvas not found');
            
            // Extract dataset keys (excluding months)
            const datasetKeys = Object.keys(data).filter(key => key !== 'months');
            
            // Define colors for each service type
            const colorPalette = [
                'rgba(75, 192, 192, 0.7)',  // Manicure
                'rgba(54, 162, 235, 0.7)',  // Pedicure
                'rgba(255, 99, 132, 0.7)',  // Nail Art
                'rgba(153, 102, 255, 0.7)', // Extensions
                'rgba(255, 159, 64, 0.7)',  // Spa Manicure
                'rgba(201, 203, 207, 0.7)'  // Other
            ];
            
            // Prepare datasets
            const datasets = datasetKeys.map((key, index) => ({
                label: key.replace(/([A-Z])/g, ' $1').trim(),
                data: data[key],
                backgroundColor: colorPalette[index] || 
                    `rgba(${Math.floor(Math.random()*255)}, ${Math.floor(Math.random()*255)}, ${Math.floor(Math.random()*255)}, 0.7)`,
                borderColor: colorPalette[index] ? 
                    colorPalette[index].replace('0.7', '1') : 
                    `rgba(${Math.floor(Math.random()*255)}, ${Math.floor(Math.random()*255)}, ${Math.floor(Math.random()*255)}, 1)`,
                borderWidth: 1
            }));
            
            new Chart(ctx.getContext('2d'), {
                type: 'bar',
                data: {
                    labels: data.months,
                    datasets: datasets
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: {
                                boxWidth: 12,
                                padding: 20,
                                usePointStyle: true
                            }
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            title: {
                                display: true,
                                text: 'Number of Appointments'
                            }
                        },
                        x: {
                            title: {
                                display: true,
                                text: 'Month'
                            }
                        }
                    }
                }
            });
            
        } catch (e) {
            throw new Error(`Chart creation failed: ${e.message}`);
        }
    }
});