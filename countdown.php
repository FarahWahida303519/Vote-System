<?php
// 1. Start session first
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 2. CHECK REDIRECT BEFORE INCLUDING HEADER.PHP
// This must happen before any HTML (like the header) is loaded.
if (!isset($_SESSION['notel'])) {
    header("Location: login.php");
    exit;
}

// 3. Now include your files
include('header.php');
include('connection.php');

// SET TARGET DATE
$tarikh = "2026-03-01 00:00:00";
$current_date = date("Y-m-d H:i:s");
$is_open = (strtotime($current_date) < strtotime($tarikh));
?>

<style>
.home-container {
    max-width: 900px;
    margin: 40px auto;
    padding: 20px;
    text-align: center;
    color: white;
}

/* COUNTDOWN SECTION - Matching your theme */
.countdown-box {
    background: rgba(255, 255, 255, 0.15);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.2);
    padding: 25px;
    border-radius: 25px;
    margin-bottom: 40px;
    display: inline-block;
    min-width: 320px;
}

.countdown-box h2 {
    font-size: 1.1rem;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
    color: #ffeaa7; 
}

#countdown {
    font-size: 1.8rem;
    font-weight: 800;
    font-family: 'Courier New', monospace; 
    text-shadow: 0 2px 10px rgba(0,0,0,0.3);
}

.social-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 20px;
    margin: 30px auto;
    max-width: 550px;
}

.social-card {
    background: white;
    padding: 35px 15px;
    border-radius: 20px;
    color: #2d3436;
    transition: 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
}

.social-card:hover { transform: scale(1.05); }

.ig { color: #E1306C; font-size: 2.2rem; font-weight: bold; }
.tt { color: #000000; font-size: 2.2rem; font-weight: bold; }
.tw { color: #1DA1F2; font-size: 2.2rem; font-weight: bold; }
.fb { color: #4267B2; font-size: 2.2rem; font-weight: bold; }

.btn-vote {
    display: inline-block;
    margin-top: 40px;
    padding: 18px 60px;
    background: linear-gradient(135deg, #ff7675 0%, #d63031 100%);
    color: white;
    text-decoration: none;
    border-radius: 50px;
    font-weight: bold;
    font-size: 1.2rem;
    box-shadow: 0 10px 20px rgba(214, 48, 49, 0.3);
    transition: 0.3s;
}

.btn-disabled {
    background: #636e72 !important;
    cursor: not-allowed;
    opacity: 0.8;
}
</style>

<div class="home-container">
    <div class="welcome-section">
        <h1>Hi, <?php echo $_SESSION['notel']; ?>! 👋</h1>
        <p>Sila buat pilihan sebelum tarikh akhir di bawah.</p>
    </div>

    <div class="countdown-box">
        <h2>⏱️ Masa Mengundi Berbaki:</h2>
        <div id="countdown">Loading...</div>
    </div>

    <div class="social-grid">
        <div class="social-card">
            <div class="ig">IG</div>
            <h3>Instagram</h3>
        </div>
        <div class="social-card">
            <div class="tt">TT</div>
            <h3>TikTok</h3>
        </div>
        <div class="social-card">
            <div class="tw">TW</div>
            <h3>Twitter</h3>
        </div>
        <div class="social-card">
            <div class="fb">FB</div>
            <h3>Facebook</h3>
        </div>
    </div>

    <?php if ($is_open): ?>
        <a href="jom_undi.php" id="voteBtn" class="btn-vote">Mula Mengundi</a>
    <?php else: ?>
        <a href="#" class="btn-vote btn-disabled">Undian Ditutup</a>
    <?php endif; ?>
</div>

<script>
const countDownDate = new Date("<?php echo $tarikh; ?>").getTime();
const countdownEl = document.getElementById("countdown");
const voteBtn = document.getElementById("voteBtn");

const x = setInterval(() => {
    const now = new Date().getTime();
    const distance = countDownDate - now;

    if (distance < 0) {
        clearInterval(x);
        countdownEl.innerHTML = "🛑 Undian Telah Ditutup!";
        if(voteBtn) {
            voteBtn.innerHTML = "Masa Tamat";
            voteBtn.classList.add("btn-disabled");
            voteBtn.href = "#";
        }
        return;
    }

    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

    countdownEl.innerHTML = `${days}d ${hours}h ${minutes}m ${seconds}s`;
}, 1000);
</script>

<?php include('footer.php'); ?>