<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Form Pendaftaran Nilai</title>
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

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            border-radius: 8px;
            border: 1px solid #93c5fd;
            font-size: 14px;
        }

        input:focus,
        select:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37,99,235,0.35);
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
            padding: 18px;
            border-radius: 10px;
            border-left: 6px solid #2563eb;
            background: #eff6ff;
        }

        .lulus {
            color: #166534;
            font-weight: bold;
        }

        .tidak-lulus {
            color: #991b1b;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Form Pendaftaran Nilai</h2>

    <form method="POST" action="">
        <label>Username</label>
        <input type="text" name="username" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <label>Mata Kuliah</label>
        <select name="matakuliah" required>
            <option value="">-- Pilih Mata Kuliah --</option>
            <option value="Desain">Desain</option>
            <option value="DM">DM</option>
            <option value="PP">PP</option>
        </select>

        <label>Nilai</label>
        <input type="number" name="nilai" min="0" max="100" required>

        <button type="submit" name="daftar">Klik Daftar</button>
    </form>

    <?php
    if (isset($_POST['daftar'])) {
        $username   = $_POST['username'];
        $matakuliah = $_POST['matakuliah'];
        $nilai      = $_POST['nilai'];
        $kkm        = 70;

        if ($nilai > $kkm) {
            $status = "<span class='lulus'>LULUS</span>";
        } else {
            $status = "<span class='tidak-lulus'>TIDAK LULUS</span>";
        }

        echo "
        <div class='hasil'>
            <h3>Hasil Penilaian</h3>
            <p><b>Username:</b> $username</p>
            <p><b>Mata Kuliah:</b> $matakuliah</p>
            <p><b>Nilai:</b> $nilai</p>
            <p><b>Status:</b> $status</p>
        </div>
        ";
    }
    ?>
</div>

</body>
</html>
