<?php
session_start();
include('header.php');
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama  = mysqli_real_escape_string($condb, $_POST['Nama']);
    $no_kp = mysqli_real_escape_string($condb, $_POST['No_KP']);
    $email = mysqli_real_escape_string($condb, $_POST['Email']);

    $sql_semak = "SELECT No_KP FROM pengundi WHERE No_KP = '$no_kp'";
    $res_semak = mysqli_query($condb, $sql_semak);
    
    if(mysqli_num_rows($res_semak) > 0){
        echo "<script>alert('No Kad Pengenalan ini sudah berdaftar!');</script>";
    } else {
        $query = "INSERT INTO pengundi (No_KP, Nama, Email) VALUES ('$no_kp', '$nama', '$email')";
        if (mysqli_query($condb, $query)) {
            $_SESSION['No_KP'] = $no_kp;
            echo "<script>alert('Pendaftaran Berjaya!'); window.location.href='undisocialmedia.php';</script>";
        } else {
            echo "<script>alert('Gagal menyimpan data ke database.');</script>";
        }
    }
}
?>

<style>
/* Updated to prevent crossing the footer */
.main-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 40px 20px; /* Added more padding to prevent touching footer */
    margin-bottom: 20px; /* Creates a clear gap before the footer */
}

.login-square {
    background: white;
    width: 100%;
    max-width: 420px;
    padding: 35px;
    border-radius: 25px; 
    box-shadow: 0 15px 35px rgba(0,0,0,0.1);
    text-align: center;
    z-index: 1; /* Ensures it stays above the background */
}

.login-square h3 {
    font-size: 1.6rem;
    margin-bottom: 5px;
    color: #2d3436; 
    font-weight: 800;
}

.login-square p {
    color: #636e72;
    margin-bottom: 25px;
    font-size: 0.85rem;
}

.input-group {
    text-align: left;
    margin-bottom: 18px;
}

.input-group label {
    display: block;
    font-weight: 700;
    margin-bottom: 6px;
    color: #6c5ce7; 
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.input-group input {
    width: 100%;
    padding: 14px;
    border: 2px solid #edeff2;
    border-radius: 12px;
    box-sizing: border-box;
    background: #f9f9fb;
    color: #2d3436; 
    font-size: 0.95rem;
    transition: 0.3s;
}

.input-group input:focus {
    outline: none;
    border-color: #6c5ce7;
    background: white;
}

.btn-submit {
    width: 100%;
    padding: 14px;
    background: linear-gradient(135deg, #6c5ce7 0%, #a29bfe 100%);
    color: #ffffff;
    border: none;
    border-radius: 12px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(108, 92, 231, 0.3);
}
</style>

<div class="main-wrapper">
    <div class="login-square">
        <h3>MARI MENGUNDI</h3>
        <p>Sila Lengkapkan Maklumat Anda Di Bawah</p>

        <form action='' method='POST'>
            <div class="input-group">
                <label>Nama Penuh</label>
                <input type='text' name='Nama' placeholder="Masukkan Nama" required>
            </div>

            <div class="input-group">
                <label>No Kad Pengenalan</label>
                <input type='text' name='No_KP' placeholder="050101XXXXXX" maxlength="12" required>
            </div>

            <div class="input-group">
                <label>Alamat Emel</label>
                <input type='email' name='Email' placeholder="ali@email.com" required>
            </div>

            <input type='submit' class="btn-submit" value='Simpan Maklumat'>
        </form>
        <div style="margin-top:20px; font-size: 0.7rem; color: #b2bec3;">Votex System</div>
    </div>
</div>

<?php include('footer.php'); ?>