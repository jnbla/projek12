<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Input Data Mahasiswa</title>
    <link rel="stylesheet" href="style/tambahDataMhs.css"> 
</head>
<body>
    <div class="container"> 
        <h2>Form Input Mahasiswa</h2>
        <form action="simpanDataMhs.php" method="POST">
            
            <div class="form-group">
                NIM: <input type="text" name="nim" required>
            </div>
            
            <div class="form-group">
                Nama: <input type="text" name="nama" required>
            </div>
            
            <div class="form-group">
                Tempat Lahir: <input type="text" name="tempatlahir" required>
            </div>
            
            <div class="form-group">
                Tanggal Lahir: <input type="date" name="tanggallahir" required>
            </div>
            
            <div class="form-group">
                Jumlah Saudara: <input type="number" name="jmlSaudara" required>
            </div>
            
            <div class="form-group">
                Alamat:<br>
                <textarea rows="5" cols="50" name="alamat"></textarea>
            </div>
            
            <div class="form-group">
                Kota:
                <select name="kota">
                    <option>Semarang</option>
                    <option>Solo</option>
                    <option>Brebes</option>
                    <option>Kudus</option>
                    <option>Demak</option>
                    <option>Salatiga</option>
                </select>
            </div>
            
            <div class="form-group radio-group">
                Jenis Kelamin
                <label><input type="radio" name="jk" value="L" required> Laki-Laki</label>
                <label><input type="radio" name="jk" value="P" required> Perempuan</label>
            </div>
            
            <div class="form-group radio-group">
                Status:
                <label><input type="radio" name="statusKeluarga" value="K" required> Kawin</label>
                <label><input type="radio" name="statusKeluarga" value="B" required> Belum Kawin</label>
            </div>
            
            <div class="form-group checkbox-group">
                Hobi (boleh lebih dari satu):<br>
                <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label> 
                <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label> 
                <label><input type="checkbox" name="hobi[]" value="Musik"> Musik</label> 
                <label><input type="checkbox" name="hobi[]" value="Traveling"> Traveling</label> 
            </div>
            
            <div class="form-group">
                Email: <input type="email" name="email" required>
            </div>
            
            <div class="form-group">
                Password: <input type="password" name="password" required>
            </div>
            
            <input type="submit" value="Simpan">
        </form>
    </div>
</body>
</html>