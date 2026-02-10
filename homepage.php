<?php
session_start();

if (!isset($_SESSION['notel'])) {
    header("Location: login.php");
    exit;
}

include('header.php');
include('connection.php');

$deadline = "2026-03-01 00:00:00"; 
$current_date = date("Y-m-d H:i:s");
$is_open = (strtotime($current_date) < strtotime($deadline));
?>

<style>
.home-container {
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    text-align: center;
    color: white;
}

.welcome-section h1 { font-size: 2.5rem; margin-bottom: 10px; }

.timer-box {
    background: rgba(0, 0, 0, 0.4);
    padding: 20px;
    border-radius: 20px;
    margin-bottom: 30px;
    display: inline-block;
    border: 1px solid rgba(255,255,255,0.2);
    min-width: 300px;
}

#countdown {
    display: block;
    font-size: 1.5rem;
    font-weight: bold;
    color: #ff7675; 
    margin-top: 10px;
    font-family: 'monospace';
}

.social-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 25px;
    margin: 30px auto;
    max-width: 600px; 
}

.social-card {
    background: white;
    padding: 40px 20px;
    border-radius: 25px;
    color: #333;
    transition: 0.3s;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
}

.social-card:hover { transform: translateY(-8px); }

.ig { color: #E1306C; font-size: 2.5rem; font-weight: bold; }
.tt { color: #000000; font-size: 2.5rem; font-weight: bold; }
.tw { color: #1DA1F2; font-size: 2.5rem; font-weight: bold; }
.fb { color: #4267B2; font-size: 2.5rem; font-weight: bold; }

.btn-vote {
    display: inline-block;
    margin-top: 30px;
    padding: 18px 60px;
    background: linear-gradient(135deg, #ff7675, #d63031);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: bold;
    font-size: 1.3rem;
    transition: 0.3s;
}

.btn-closed {
    background: #636e72;
    cursor: not-allowed;
    opacity: 0.7;
}
</style>

<div class="home-container">
    <div class="welcome-section">
        <h1>Hello, <?php echo $_SESSION['notel']; ?>!</h1>
        <p>Sila buat undian yang tepat sebelum masa tamat.</p>
        
        <div class="timer-box">
            <span style="color: #fab1a0;">⏳ Tarikh Akhir: <?php echo date("d M Y", strtotime($deadline)); ?></span>
            <div id="countdown">Memuatkan masa...</div>
        </div>
    </div>

    <div class="social-grid">
        <div class="social-card"><div class="ig">IG</div><h3>Instagram</h3></div>
        <div class="social-card"><div class="tt">TT</div><h3>TikTok</h3></div>
        <div class="social-card"><div class="tw">TW</div><h3>Twitter</h3></div>
        <div class="social-card"><div class="fb">FB</div><h3>Facebook</h3></div>
    </div>

    <?php if ($is_open): ?>
        <a href="daftarpengundi.php" id="voteBtn" class="btn-vote">Mula Mengundi Sekarang!</a>
    <?php else: ?>
        <a href="#" class="btn-vote btn-closed">Tempoh Undian Tamat</a>
    <?php endif; ?>
</div>

<script>
const countDownDate = new Date("<?php echo $deadline; ?>").getTime();
const countdownEl = document.getElementById("countdown");
const voteBtn = document.getElementById("voteBtn");

const x = setInterval(function() {
    const now = new Date().getTime();
    const distance = countDownDate - now;

    if (distance < 0) {
        clearInterval(x);
        countdownEl.innerHTML = "🛑 Masa Mengundi Tamat!";
        countdownEl.style.color = "#bdc3c7";
        if(voteBtn) {
            voteBtn.innerHTML = "Undian Ditutup";
            voteBtn.classList.add("btn-closed");
            voteBtn.href = "#";
        }
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdownEl.innerHTML = days + " hari " + hours + " jam " + minutes + " minit " + seconds + " saat ";
}, 1000);
</script>

<?php include('footer.php'); ?>