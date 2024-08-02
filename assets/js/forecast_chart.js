document.addEventListener('DOMContentLoaded', function() {
    const chartElement = document.getElementById('forecastChart');

    if (!chartElement.hasAttribute('data-forecastChart-rendered')) {
        const dailyCommandCountsData = chartElement.dataset.dailyCommandCounts;
        let dailyCommandCounts = JSON.parse(dailyCommandCountsData);

        const categories = Object.keys(dailyCommandCounts);
        const seriesData = Object.values(dailyCommandCounts);

        const options = {
            chart: {
                type: 'area',
                height: 350
            },
            series: [{
                name: 'Commands',
                data: seriesData
            }],
            xaxis: {
                categories: categories
            },
            yaxis: {
                title: {
                    text: 'Number of Commands'
                }
            },
            tooltip: {
                y: {
                    formatter: function(val) {
                        return val + " commands";
                    }
                }
            }
        };

        const chart = new ApexCharts(chartElement, options);
        chart.render();
        chartElement.setAttribute('data-forecastChart-rendered', 'true');
    }
});
