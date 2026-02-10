<?php
session_start();
include('header.php');
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if the user is logged in
    if (!isset($_SESSION['No_KP'])) {
        echo "<script>alert('Sila daftar maklumat anda terlebih dahulu.'); window.location.href='register.php';</script>";
        exit;
    }

    $no_kp = $_SESSION['No_KP'];
    
    // This is the correct variable name we are getting from the form
    $pilihan = mysqli_real_escape_string($condb, $_POST['social_media']);

    // Checking if the user has already voted in table 'undian_social_media'
    $check = mysqli_query($condb, "SELECT * FROM undian_social_media WHERE No_KP = '$no_kp'");
    
    if (mysqli_num_rows($check) > 0) {
        echo "<script>alert('Maaf, anda hanya boleh mengundi sekali sahaja!'); window.location.href='homepage.php';</script>";
    } else {
        // FIXED: Using '$pilihan' here instead of '$media_social'
        $query = "INSERT INTO undian_social_media (No_KP, Media_Social) VALUES ('$no_kp', '$pilihan')";
        
        if (mysqli_query($condb, $query)) {
            // FIXED: Using '$pilihan' in the alert message
            echo "<script>alert('Terima kasih! Undian $pilihan anda telah disimpan.'); window.location.href='homepage.php';</script>";
        } else {
            // This will show exactly what went wrong in the database
            echo "<script>alert('Ralat Simpan: " . mysqli_error($condb) . "');</script>";
        }
    }
}
?>

<style>
.voting-container {
    max-width: 850px; 
    margin: 40px auto;
    text-align: center;
    padding-bottom: 150px; 
}

.voting-container h2 { 
    color: white; 
    margin-bottom: 40px; 
    font-weight: 800;
    text-shadow: 0 4px 10px rgba(0,0,0,0.3);
    text-transform: uppercase;
    letter-spacing: 2px;
}

.social-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); 
    gap: 35px; 
    padding: 20px;
}

.vote-card {
    background: white;
    border-radius: 30px; 
    padding: 60px 70px; 
    cursor: pointer;
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    border: none;
    width: 100%;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.vote-card:hover {
    transform: translateY(-15px);
    box-shadow: 0 25px 50px rgba(0,0,0,0.3);
}

.vote-card h1 { 
    font-size: 4.5rem; 
    margin: 0 0 15px 0; 
    font-weight: 900; 
}

.vote-card h3 { 
    color: #2d3436; 
    margin: 0 0 8px 0; 
    font-size: 1.6rem; 
    font-weight: 800;
}

.vote-card p { 
    color: #636e72; 
    margin: 0;
    font-size: 1rem; 
}

/* Branding accents at the bottom of each box */
.vote-card::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 100%;
    height: 10px;
}

.vote-card:nth-child(1)::after { background: #E1306C; } /* IG */
.vote-card:nth-child(2)::after { background: #000000; } /* TT */
.vote-card:nth-child(3)::after { background: #1DA1F2; } /* TW */
.vote-card:nth-child(4)::after { background: #4267B2; } /* FB */

.ig-text { color: #E1306C; }
.tt-text { color: #000000; }
.tw-text { color: #1DA1F2; }
.fb-text { color: #4267B2; }

@media (max-width: 650px) {
    .social-grid { grid-template-columns: 1fr; }
    .vote-card { padding: 40px 20px; }
}
</style>

<div class="voting-container">
    <h2>Pilih Media Sosial Anda</h2>
    
    <form id="voteForm" action="" method="POST">
        <input type="hidden" name="social_media" id="selected_media" value="">
        
        <div class="social-grid">
            <button type="button" class="vote-card" onclick="submitVote('Instagram')">
                <h1 class="ig-text">IG</h1>
                <h3>Instagram</h3>
                <p>Visual & Estetik</p>
            </button>

            <button type="button" class="vote-card" onclick="submitVote('TikTok')">
                <h1 class="tt-text">TT</h1>
                <h3>TikTok</h3>
                <p>Kreatif & Hiburan</p>
            </button>

            <button type="button" class="vote-card" onclick="submitVote('Twitter')">
                <h1 class="tw-text">TW</h1>
                <h3>Twitter / X</h3>
                <p>Informasi Pantas</p>
            </button>

            <button type="button" class="vote-card" onclick="submitVote('Facebook')">
                <h1 class="fb-text">FB</h1>
                <h3>Facebook</h3>
                <p>Komuniti & Berita</p>
            </button>
        </div>
    </form>
</div>

<script>
function submitVote(platform) {
    if(confirm("Adakah anda pasti mahu mengundi " + platform + "?")) {
        document.getElementById('selected_media').value = platform;
        document.getElementById('voteForm').submit();
    }
}
</script>

<?php include('footer.php'); ?>