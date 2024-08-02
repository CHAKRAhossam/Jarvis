document.addEventListener('DOMContentLoaded', function() {
    const chartElement = document.getElementById('chart');
    const siteCommandCountsData = chartElement.dataset.siteCommandCounts;
    let siteCommandCounts = JSON.parse(siteCommandCountsData);
    if (!chartElement.hasAttribute('data-chart-rendered')) {
        initializeChart(siteCommandCounts);
        chartElement.setAttribute('data-chart-rendered', 'true');    
    }
});

function initializeChart(siteCommandCounts) {
    var categories = siteCommandCounts.map(site => site.host);
    var seriesData = siteCommandCounts.map(site => site.command_count);

    var options = {
        chart: {
            type: 'bar',
            height: 350
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '50%',
                endingShape: 'rounded'
            },
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            show: true,
            width: 3,
            colors: ['transparent']
        },
        xaxis: {
            categories: categories,
        },
        yaxis: {
            title: {
                text: 'Number of Commands'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " commands";
                }
            }
        },
        series: [{
            name: 'Commands',
            data: seriesData
        }]
    };

    var chart = new ApexCharts(document.querySelector("#chart"), options);
    chart.render();
}
