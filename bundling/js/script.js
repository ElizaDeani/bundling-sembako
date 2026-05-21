const ctx =
document.getElementById('confidenceChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: chartLabels,

        datasets: [{

            label: 'Confidence (%)',

            data: chartData,

            borderWidth: 1

        }]
    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true,

                max: 100

            }
        }
    }
});