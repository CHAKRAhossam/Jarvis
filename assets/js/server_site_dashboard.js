document.addEventListener('DOMContentLoaded', function() {
    const chartElement = document.getElementById('server_site');
    const serverSiteCountsData = chartElement.dataset.serverSiteCounts;
    let serverSiteCounts = JSON.parse(serverSiteCountsData);
    if (!chartElement.hasAttribute('data-server_site-rendered')) {
        initializeServer_Site_Graph(serverSiteCounts);
        chartElement.setAttribute('data-server_site-rendered', 'true');    
    }
});

function initializeServer_Site_Graph(serverSiteCounts) {
    var categories = serverSiteCounts.map(server => server.host);
    var seriesData = serverSiteCounts.map(server => server.site_count);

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
                text: 'Number of sites'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " sites";
                }
            }
        },
        series: [{
            name: 'sites',
            data: seriesData
        }]
    };

    var chart = new ApexCharts(document.querySelector("#server_site"), options);
    chart.render();
}
