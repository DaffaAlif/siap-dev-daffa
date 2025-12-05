<script>
function npf_chart() {
var url = './Utama/npf_chart';
$.ajax({
  async: true,
  url: url,
  // dataType: 'json',
  type: "GET",
  beforeSend: function(output) {
      $('#output_npf').html('<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" style="margin:auto;display:block;" width="120px" height="120px" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid"> <g transform="translate(25 50)"> <circle cx="0" cy="0" r="8" fill="#13aba4"> <animateTransform attributeName="transform" type="scale" begin="-0.2544529262086514s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(50 50)"><circle cx="0" cy="0" r="8" fill="#45b586"> <animateTransform attributeName="transform" type="scale" begin="-0.1272264631043257s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g><g transform="translate(75 50)"><circle cx="0" cy="0" r="8" fill="#f9ad3c"> <animateTransform attributeName="transform" type="scale" begin="0s" calcMode="spline" keySplines="0.3 0 0.7 1;0.3 0 0.7 1" values="0;1;0" keyTimes="0;0.5;1" dur="0.7633587786259541s" repeatCount="indefinite"></animateTransform></circle></g></svg>');
  },
  success: function(output) {
   $('#output_npf').html('<h6 class="font-size-16">NPF LOB</h6><canvas id="npf-akad"> </canvas>');
    var xx = JSON.parse(output);
    var label = [];
    var value1 = [];
    for (var i in xx) {
        label.push(xx[i].akad);
        value1.push(xx[i].npf);
    }
var ctx = document.getElementById('npf-akad').getContext('2d');
var warna1 = ctx.createLinearGradient(0,0,0,100);
    warna1.addColorStop(0, 'red');
    warna1.addColorStop(1, 'green');
var chart = new Chart(ctx, {
// The type of chart we want to create
type: 'pie',
data: {
    labels: label,
    datasets: [{
        label: 'OS',
        data: value1,
        backgroundColor: ['#1ba49d', '#34c38f', '#50a5f1', '#f1b44c', '#f46a6a', '#343a40', '#74788d']
    }]
},
// Configuration options go here
options: {
    // cornerRadius: 50,
    responsive: true,
    maintainAspectRatio: true,
    plugins: {

        legend: {
            display: false,
            position: 'top',
            labels: {
                boxWidth: 10,
                fontSize: 8,
                fontStyle: 'bold',
                fontColor: '#222'
            }
        },
        title: {
            display: false,
        }
    }
}
})},
  error: function(output) {
    // alert('Gagal Silahkan Coba Lagi!');
    // $('#output_npf').html("Gagal Silahkan Coba Lagi!");
    $('#output_npf').html("<center>Gagal Silahkan Refresh Browser!</center>");
    

  }
});}
</script>