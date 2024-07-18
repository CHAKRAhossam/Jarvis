document.addEventListener('DOMContentLoaded', (event) => {
    const statusChartElement = document.getElementById('statusChart');

    // Check if the chart has already been rendered
    if (!statusChartElement.hasAttribute('data-chart-rendered')) {
        // Get the data from the data attributes
        const doneCount = parseInt(statusChartElement.dataset.doneCount);
        const inProgressCount = parseInt(statusChartElement.dataset.inProgressCount);
        const rejectedCount = parseInt(statusChartElement.dataset.rejectedCount);

        var options = {
            chart: {
                type: 'donut',
            },
            series: [doneCount, inProgressCount, rejectedCount],
            labels: ['Done', 'In Progress', 'Rejected'],
            colors: ['#5d87ff', '#5bc0de', '#d9534f'],
            legend: {
                show: false
            }
        };

        var chart = new ApexCharts(statusChartElement, options);
        chart.render();

        // Mark the chart as rendered
        statusChartElement.setAttribute('data-chart-rendered', 'true');
    }
});
