<script>
function giro_line() {
var url = './Utama/chart_giro';
$.ajax({
  async: true,
  url: url,
  // dataType: 'json',
  type: "GET",
  beforeSend: function(output) {
    loadmenu('65');
      $('#output_giro').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
  },
  success: function(output) {
    tab_line();
    loadmenu('75');
    var xx = JSON.parse(output);
    var label = [];
    var value = [];
    for (var i in xx) {
        label.push(xx[i].periode);
        value.push(xx[i].saldo);
    }
      $('#output_giro').html('<h6 class="font-size-16">Giro : <b>'+get_number(xx.h1)+'</b> '+xx.html+'</h6><canvas id="giro-chart" height="50"> </canvas>');
var ctx = document.getElementById('giro-chart').getContext('2d');
var warna1 = ctx.createLinearGradient(0, 0, 0, 700);
warna1.addColorStop(0, '#258391');
warna1.addColorStop(1, '#13aba4');
var warna2 = ctx.createLinearGradient(0, 0, 0, 600);
warna2.addColorStop(0, 'orange');
warna2.addColorStop(1, 'purple');
var warna3 = ctx.createLinearGradient(0, 0, 0, 600);
warna3.addColorStop(0, 'red');
warna3.addColorStop(1, 'blue');
var chart = new Chart(ctx, {
    // The type of chart we want to create
    type: 'line',
    data: {
        labels: label,
        datasets: [{
            label: 'Saldo',
            data: value,
            fill: false,
            // borderColor: 'rgb(75, 192, 192)',
            borderColor: warna2,
            tension: 0.3
        }]
    },
    // Configuration options go here
    options: {
        responsive: true,
        maintainAspectRatio: true,
        legend: {
            display: false
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem, chart){
                    var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                    return datasetLabel + ' ' + get_number(tooltipItem.yLabel);
                }
            }
        },
        scales: {
            xAxes: [{
                display: false //this will remove all the x-axis grid lines
            }],
            yAxes: [{
                display: false //this will remove all the x-axis grid lines
            }]
        }

    }
})},
  error: function(output) {
    // alert('Gagal Silahkan Coba Lagi!');
    $('#output_giro').html("<center>Gagal Silahkan Refresh Browser!</center>");
    doneLoading();
    
  }
});}
</script>
