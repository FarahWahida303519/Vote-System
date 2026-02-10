<?php
$tarikh = "2025-09-30 23:59:59"; // tarikh akhir mengundi 
?>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Righteous&display=swap"
    rel="stylesheet">

<style>
    :root {
        --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        --accent-color: #ffeaa7;
    }

    body {
        margin: 0;
        padding-top: 220px;
        font-family: 'Poppins', sans-serif;
        background: var(--primary-gradient);
        background-attachment: fixed;
    }

    .header-wrapper {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        background: var(--primary-gradient);
        z-index: 1000;
        padding-bottom: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
    }

    .header-section {
        text-align: center;
        padding-top: 30px;
    }

    .brand-title {
        font-family: 'Righteous', cursive;
        font-size: 3rem;
        margin: 0;
        background: linear-gradient(to bottom, #ffffff, #d1d8ff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.1));
    }

    .brand-subtitle {
        color: white;
        font-size: 1rem;
        letter-spacing: 3px;
        text-transform: uppercase;
        opacity: 0.9;
        margin-bottom: 15px;
    }

    .nav-bar {
        margin: 0 auto;
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
        padding: 12px 20px;
        border-top: 1px solid rgba(255, 255, 255, 0.2);
        border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 800px;
    }

    .nav-bar a {
        color: white;
        text-decoration: none;
        font-weight: 600;
        font-size: 0.85rem;
        transition: 0.3s;
        text-transform: uppercase;
    }

    .nav-bar a:hover {
        color: var(--accent-color);
    }

    .nav-bar span {
        color: rgba(255, 255, 255, 0.3);
    }
</style>

<div class="header-wrapper">
    <div class="header-section">
        <h1 class="brand-title">Votex</h1>
        <div class="brand-subtitle">Media Sosial Yang Sering Di Gunakan Oleh Pelajar 4 SK</div>

        <nav class="nav-bar">
    <?php 
    if (!empty($_SESSION['jenis_pengguna']) && $_SESSION['jenis_pengguna'] == "pengundi") { 
    ?>
        <a href='homepage.php'>Laman Utama</a> <span>|</span>
        <a href='daftarpengundi.php'>Daftar Pengundi</a> <span>|</span>
        <a href='undisocialmedia.php'>Jom Undi</a> <span>|</span>
        <a href='hasil_undian.php'>Hasil Undian</a> <span>|</span>
        <a href='logout.php' style="color: #ff7675;">Logout</a>

    <?php 
    } else { 
    ?>
        <a href='login.php'>Log Masuk</a> <span>|</span>
        <a href='signup.php'>Daftar Sini</a>
    <?php } ?>
</nav>
    </div>
</div>