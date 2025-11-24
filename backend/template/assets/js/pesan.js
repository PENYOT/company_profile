document.addEventListener('DOMContentLoaded', function () {
  var options = {
    chart: {
      type: 'bar',
      height: 300,
      toolbar: { show: false },
    },
    series: [
      {
        name: 'Pesan Masuk',
        data: pesanValues,
      },
    ],
    xaxis: {
      categories: pesanLabels,
      title: { text: 'Minggu' },
    },
    yaxis: {
      title: { text: 'Jumlah Pesan' },
    },
    colors: ['#007bff'],
  };

  var chart = new ApexCharts(document.querySelector('#chart-pesan'), options);
  chart.render();
});
