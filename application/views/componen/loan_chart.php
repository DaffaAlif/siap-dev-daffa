<script>
var url = './Utama/chart_loan';

$.ajax({
  async: true,
  url: url,
  // dataType: 'json', 
  type: "GET",
  beforeSend: function(output) {
      $('#output_loan').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
  },
  success: function(output) {
    npf_chart(); 
   $('#output_loan').html(' <canvas id="loan-chart" width="50"></canvas>');
    var xx = JSON.parse(output);
    var label = [];
    var value1 = [];
    var value2 = [];
    for (var i in xx) {
        label.push(xx[i].akad);
        value1.push(xx[i].h1);
        value2.push(xx[i].h2);
    }
var ctx = document.getElementById('loan-chart').getContext('2d');
var warna1 = ctx.createLinearGradient(0, 0, 0, 600);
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
    type: 'horizontalBar',
    data: {
        labels: label,
        datasets: [{
                label: '<?php echo $this->session->userdata("HL_2"); ?>',
                data: value1,
                backgroundColor: '#f4b619'
            },
            {
                label: '<?php echo $this->session->userdata("HL_1"); ?>',
                data: value2,
                backgroundColor: '#13aba4'
            }
        ]
    },
    // Configuration options go here
    options: {
        locale: 'en-US',
        cornerRadius: 50,
        responsive: true,
        maintainAspectRatio: true,
        scales: {
            xAxes: [{
                ticks: {
                    beginAtZero:true,
                    callback: function(value, index, values) {
                        if (value < 100) {
                            return value;
                      }
                      if(value < 1000){
                        return value;
                      }
                       if(value < 1000000){
                        var a = value / 1000;
                          return   number_format(a, 0) + 'rb'
                      }
                      if(value < 1000000000){
                        var a = value / 1000000;
                          return   number_format(a, 0) + 'jt'
                      }
                      if(value < 1000000000000){
                        var a = value / 1000000000;
                          return   number_format(a, 0) + 'M';
                      }
                      if(value < 1000000000000000){
                        var a = value / 1000000000000;
                          return  number_format(a, 0) + 'T';

                      }
                    }
                }
            }]
        },
        tooltips: {
            callbacks: {
                label: function(tooltipItem, chart){
                    var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
                    return datasetLabel + ' Rp : ' + number_format(tooltipItem.xLabel,',','.');
                }
            }
        },
        plugins: {
            legend: {
                position: 'top',
                labels: {
                    boxWidth: 10,
                    fontSize: 8,
                    fontStyle: 'bold',
                    fontColor: '#222'
                }
            },
            title: {
                display: true,
            }
        }
    }
})},
  error: function(output) {
    // alert('Gagal Silahkan Coba Lagi!');
    $('#output_loan').html("<center>Gagal Silahkan Refresh Browser!</center>");
    
  }
});

</script>
