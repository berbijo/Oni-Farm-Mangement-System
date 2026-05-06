$(document).ready( function() {

  retrieveData();

  function retrieveData() {
    $.ajax({
      url: "dashboard-server.php?action=fetchData",
      type: "POST",
      dataType: "json",
      success: function(response) {
        var data = response.data;
          $('#sales-val').html(data.total_sales)
          $('#profit-val').html(data.profit)
          $('#area-val').html(data.total_land_area)
          $('#crops-val').html(data.crops_count)
        }
    });
  }
});

var ctx = document.getElementById('oni-lineChart').getContext('2d');
var myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['February', 'April', 'June','August', 'November', 'December'],
        datasets: [{
            label: 'Sales',
            data: [110000, 40000, 150000, 350000, 133000, 180000],
            backgroundColor: '#0d9488',
            borderColor: '#0d9488',
            borderWidth: 1
        }]
    },
    options: {
        title: {
            display: true,
            text: 'Peak Sales by Month'
        },
        scales: {
            yAxes: [{
                ticks: {
                    beginAtZero: true
                }
            }]
        }
    }
});

    var ctx1 = document.getElementById('oni-polarChart').getContext('2d');
    var myChart = new Chart(ctx1, {
        type: 'polarArea',
        data: {
            labels: ['Dragon Fruit', 'Papaya', "Chilli"],
            datasets: [{
                label: 'Total Sales',
                data: [230000, 165000, 180000],
                backgroundColor: [
                    '#0d948946',
                    '#bc98d65d',
                    '#6b728082'
                ],
                borderColor: [
                    '#0d9488',
                    '#bc98d6',
                    '#6b7280'
                ],
                borderWidth: 2
              }]
                },
                options: {
                    plugins: {
                        title: {
                            display: true,
                            text: 'Top 3 Crops By Sales',
                            font: {
                              size: 30
                            }
                        }
                    },
                    scales: {
                    }
                }
              });



              $(document).ready(function() {
                
                
              });