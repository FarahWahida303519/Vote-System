<?php
session_start();
include('header.php');
include('connection.php');
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $notel      = mysqli_real_escape_string($condb, $_POST['notel']);
    $katalaluan = mysqli_real_escape_string($condb, $_POST['katalaluan']);

    $query = "SELECT notel, nama, jenis_pengguna 
              FROM pengguna 
              WHERE notel = '$notel' AND katalaluan = '$katalaluan'";
    $result = mysqli_query($condb, $query);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION['notel']          = $row['notel'];
        $_SESSION['jenis_pengguna'] = $row['jenis_pengguna'];

        echo "<script> alert('Login berjaya!'); window.location='homepage.php'; </script>";
        exit;
    } else {
        $err = "<div class='error-msg'>Login Gagal! Semak No Telefon dan Katalaluan</div>";
    }
}
?>

<style>
.main-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: calc(100vh - 220px); 
    padding: 20px;
}

.login-square {
    background: white;
    width: 100%;
    max-width: 450px; 
    padding: 50px 40px;
    border-radius: 25px; 
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
    color: #333;
}

.login-square h3 {
    font-size: 1.8rem;
    margin-bottom: 10px;
    color: #2d3436;
}

.login-square p {
    color: #636e72;
    margin-bottom: 30px;
    font-size: 0.9rem;
}


.input-group {
    text-align: left;
    margin-bottom: 20px;
}

.input-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
    color: #2d3436;
    font-size: 0.85rem;
}

.input-group input {
    width: 100%;
    padding: 14px;
    border: 2px solid #f1f2f6;
    border-radius: 12px;
    box-sizing: border-box;
    font-family: 'Poppins', sans-serif;
    background: #f9f9fb;
    transition: 0.3s;
}

.input-group input:focus {
    outline: none;
    border-color: #764ba2;
    background: white;
}


.btn-submit {
    width: 100%;
    padding: 15px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 10px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
}

.error-msg {
    color: #e74c3c;
    font-size: 0.85rem;
    margin-top: 15px;
    font-weight: 500;
}
</style>

<div class="main-wrapper">
    <div class="login-square">
        <h3>Log Masuk Pengguna</h3>
        <p>Sila Lengkapkan Maklumat di bawah</p>

        <form action='' method='POST'>
            <div class="input-group">
                <label>No Telefon</label>
                <input type='text' name='notel' placeholder="Masukkan No Telefon" required>
            </div>

            <div class="input-group">
                <label>Katalaluan</label>
                <input type='password' name='katalaluan' placeholder="Masukkan Katalaluan" required>
            </div>

            <input type='submit' class="btn-submit" value='Daftar Masuk'>
            
            <?php if (!empty($err)) echo $err; ?>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>