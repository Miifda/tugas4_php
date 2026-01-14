<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Mahasiswa</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            min-height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            width: 480px;
            background: #ffffff;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 20px 40px rgba(30,64,175,0.35);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-top: 14px;
            font-weight: bold;
            color: #1e40af;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #93c5fd;
            font-size: 14px;
        }

        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.35);
        }

        .radio-group,
        .checkbox-group {
            margin-top: 6px;
            color: #1e3a8a;
        }

        .radio-group input,
        .checkbox-group input {
            margin-right: 5px;
        }

        button {
            margin-top: 22px;
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 10px;
            font-size: 15px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        button:hover {
            background: linear-gradient(135deg, #1d4ed8, #1e40af);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(37,99,235,0.45);
        }

        .hasil {
            margin-top: 25px;
            background: #eff6ff;
            padding: 18px;
            border-radius: 10px;
            border-left: 6px solid #2563eb;
        }

        .hasil h3 {
            margin-top: 0;
            color: #1e40af;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pendaftaran</h2>

    <form method="GET" action="">
        <label>Nama Lengkap</label>
        <input type="text" name="nama" required>

        <label>NIM</label>
        <input type="text" name="nim" required>

        <label>Jenis Kelamin</label>
        <div class="radio-group">
            <input type="radio" name="jk" value="Laki-laki" required> Laki-laki
            <input type="radio" name="jk" value="Perempuan"> Perempuan
        </div>

        <label>Program Studi</label>
        <select name="prodi" required>
            <option value="">-- Pilih Program Studi --</option>
            <option value="Teknologi">Teknologi</option>
            <option value="Desain">Desain</option>
            <option value="Digital Marketing">Digital Marketing</option>
            <option value="PPL">PPL</option>
        </select>

        <label>Hobi</label>
        <div class="checkbox-group">
            <input type="checkbox" name="hobi[]" value="Ngoding"> Ngoding <br>
            <input type="checkbox" name="hobi[]" value="Membaca"> Membaca <br>
            <input type="checkbox" name="hobi[]" value="Desain"> Desain
        </div>

        <label>Alamat</label>
        <textarea name="alamat" rows="3" required></textarea>

        <button type="submit">Klik Daftar</button>
    </form>

    <?php
    if (isset($_GET['nama'])) {
        $nama   = $_GET['nama'];
        $nim    = $_GET['nim'];
        $jk     = $_GET['jk'];
        $prodi  = $_GET['prodi'];
        $alamat = $_GET['alamat'];
        $hobi   = isset($_GET['hobi']) ? implode(", ", $_GET['hobi']) : "Tidak ada";

        echo "
        <div class='hasil'>
            <h3>Hasil Pendaftaran</h3>
            <p><b>Nama Lengkap:</b> $nama</p>
            <p><b>NIM:</b> $nim</p>
            <p><b>Jenis Kelamin:</b> $jk</p>
            <p><b>Program Studi:</b> $prodi</p>
            <p><b>Hobi:</b> $hobi</p>
            <p><b>Alamat:</b> $alamat</p>
        </div>
        ";
    }
    ?>
</div>

</body>
</html>
