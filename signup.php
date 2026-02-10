<?php
include('header.php');
include('connection.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama       =   mysqli_real_escape_string($condb, $_POST['nama']);
    $notel      =   mysqli_real_escape_string($condb, $_POST['notel']);
    $katalaluan =   mysqli_real_escape_string($condb, $_POST['katalaluan']);

    # Data validation : had atas
    if(strlen($notel) > 12){
        die("<script>
                alert('No Telefon Lebih 12 Digit');
                location.href='signup.php';
            </script>" ); }

    # Data validation : had bawah
    if(strlen($notel) < 10){
        die("<script>
                alert('No Telefon Kurang 10 Digit');
                location.href='signup.php';
            </script>" ); }

     # Semak notel dah wujud atau belum
    $sql_semak  =   "select notel from pengguna where notel = '$notel' ";
    $laksana_semak  =   mysqli_query($condb,$sql_semak);
    if(mysqli_num_rows($laksana_semak)==1){
        die("<script>
                alert('No Telefon telah digunakan. Sila tukar No Telefon yang lain');
                location.href='signup.php';
            </script>"); }

    // Simpan data pengguna baru
    $query = "INSERT INTO pengguna
    (notel, nama, katalaluan, jenis_pengguna) 
     VALUES ('$notel', '$nama', '$katalaluan', 'pengundi')";
   if (mysqli_query($condb, $query)) {
        echo "<script>
                  alert('Pendaftaran Berjaya');
                   location.href='login.php';
               </script>";
        } else {
            echo "<script>alert('Pendaftaran gagal. Sila cuba lagi.');</script>";
            echo mysqli_error($condb);
        }
}
?>

<style>
/* Memastikan kotak berada di tengah tanpa terlalu labuh */
.main-wrapper {
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 70vh; /* Dikurangkan supaya footer lebih nampak */
    padding: 10px;
}

/* KOTAK PUTIH - Saiz dilaraskan lebih kompak */
.login-square {
    background: white;
    width: 100%;
    max-width: 420px; /* Lebar dikecilkan sedikit */
    padding: 30px 35px; /* Padding dikurangkan dari 50px ke 30px */
    border-radius: 25px; 
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    text-align: center;
    color: #333;
}

.login-square h3 {
    font-size: 1.6rem; /* Kecilkan sedikit font */
    margin-bottom: 5px;
    color: #2d3436;
}

.login-square p {
    color: #636e72;
    margin-bottom: 20px; /* Jarak dikurangkan */
    font-size: 0.85rem;
}

/* Input Group Styling - Lebih rapat */
.input-group {
    text-align: left;
    margin-bottom: 15px; /* Jarak antara input dikurangkan dari 20px ke 15px */
}

.input-group label {
    display: block;
    font-weight: 600;
    margin-bottom: 5px;
    color: #2d3436;
    font-size: 0.8rem;
}

.input-group input {
    width: 100%;
    padding: 12px; /* Padding input dikecilkan sedikit */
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

/* Submit Button Styling */
.btn-submit {
    width: 100%;
    padding: 12px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-weight: bold;
    font-size: 1rem;
    cursor: pointer;
    transition: 0.3s;
    margin-top: 5px;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
}

.error-msg {
    color: #e74c3c;
    font-size: 0.85rem;
    margin-top: 10px;
    font-weight: 500;
}
</style>

<div class="main-wrapper">
    <div class="login-square">
        <h3>Daftar Pengguna Baru</h3>
        <p>Sila Lengkapkan Maklumat di bawah</p>

        <form action='' method='POST'>
            <div class="input-group">
                <label>No Telefon</label>
                <input type='text' name='notel' placeholder="Contoh: 0123456789" required>
            </div>

            <div class="input-group">
                <label>Nama Penuh</label>
                <input type='text' name='nama' placeholder="Masukkan nama penuh anda" required>
            </div>

            <div class="input-group">
                <label>Katalaluan</label>
                <input type='password' name='katalaluan' placeholder="••••••••" required>
            </div>

            <input type='submit' class="btn-submit" value='Daftar Sekarang'>
            
            <?php if (!empty($err)) echo $err; ?>
        </form>
    </div>
</div>

<?php include('footer.php'); ?>