$(function () {
  // -----------------------------------------------------------------------
  // sales overview
  // -----------------------------------------------------------------------

  document.addEventListener('DOMContentLoaded', function () {
    if (document.querySelector('#chart-pesan')) {
      var optionsPesan = {
        series: [
          {
            name: 'Pesan Masuk',
            data: pesanValues,
          },
        ],
        chart: {
          type: 'bar',
          height: 275,
          toolbar: { show: false },
        },
        colors: ['var(--bs-primary)'],
        plotOptions: {
          bar: {
            borderRadius: 6,
            columnWidth: '40%',
          },
        },
        dataLabels: { enabled: false },
        xaxis: {
          categories: pesanLabels,
          axisBorder: { show: false },
        },
        yaxis: {
          title: { text: 'Jumlah Pesan' },
        },
        tooltip: { theme: 'dark' },
      };

      var chartPesan = new ApexCharts(document.querySelector('#chart-pesan'), optionsPesan);
      chartPesan.render();
    }
  });

  var chart_column_basic = new ApexCharts(document.querySelector('#sales-overview'), options_sales_overview);
  chart_column_basic.render();
});
