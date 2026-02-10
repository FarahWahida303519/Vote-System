<?php
session_start();
include('header.php');
include('connection.php');

$query = "SELECT Media_Social, COUNT(*) as jumlah FROM undian_social_media GROUP BY Media_Social";
$result = mysqli_query($condb, $query);

$labels = [];
$counts = [];

while ($row = mysqli_fetch_assoc($result)) {
    $labels[] = $row['Media_Social'];
    $counts[] = $row['jumlah'];
}

$labels_json = json_encode($labels);
$counts_json = json_encode($counts);
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .chart-container {
        max-width: 600px;
        margin: 50px auto;
        padding: 30px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        text-align: center;
    }
    h2 { color: white; text-align: center; margin-top: 30px; }
</style>

<h2>KEPUTUSAN UNDIAN SEMASA</h2>

<div class="chart-container">
    <canvas id="myChart"></canvas>
</div>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'pie',
    data: {
        labels: <?php echo $labels_json; ?>,
        datasets: [{
            label: 'Jumlah Undian',
            data: <?php echo $counts_json; ?>,
            backgroundColor: [
                '#E1306C', 
                '#000000', 
                '#1DA1F2', 
                '#4267B2'  
            ],
            hoverOffset: 15
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false, 
        plugins: {
            legend: {
                position: 'bottom',
            },
            title: {
                display: true,
                text: 'Media Sosial Paling Popular'
            }
        }
    }
});
</script>

<?php include('footer.php'); ?>