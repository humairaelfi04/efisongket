<?php
// Aktifkan session dan koneksi ke database
session_start();
include 'koneksi.php'; // Pastikan file koneksi Anda benar

if (isset($_POST['submit'])) {
    // Ambil data dari form
    $fullname = mysqli_real_escape_string($db, $_POST['name']);
    $email = mysqli_real_escape_string($db, $_POST['email']);
    $password = md5(mysqli_real_escape_string($db, $_POST['password'])); // Gunakan md5 untuk hashing
    $hp = mysqli_real_escape_string($db, $_POST['hp']);
    $level = 'customer'; // Default level

    // Cek apakah email sudah terdaftar
    $check_email_query = "SELECT * FROM users WHERE email = '$email'";
    $result = mysqli_query($db, $check_email_query);

    if ($result && mysqli_num_rows($result) > 0) {
        // Jika email sudah terdaftar
        echo "<script>
                alert('Akun sudah terdaftar. Apakah anda ingin Login.');
                window.history.back(); // Kembali ke halaman sebelumnya
              </script>";
    } else {
        // Jika email belum terdaftar, lakukan proses insert
        $query = "INSERT INTO users (fullname, email, password, level, hp) 
                  VALUES ('$fullname', '$email', '$password', '$level', '$hp')";

        if (mysqli_query($db, $query)) {
            echo "<script>
                    alert('Registrasi berhasil!');
                    window.location.href = 'login.php'; // Redirect ke halaman login
                  </script>";
        } else {
            echo "<script>
                    alert('Registrasi gagal. Silakan coba lagi.');
                    window.history.back(); // Kembali ke halaman sebelumnya
                  </script>";
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        @import url("https://fonts.googleapis.com/css2?family=Open+Sans:wght@200;300;400;500;600;700&display=swap");

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Open Sans", sans-serif;
        }

        body {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            width: 100%;
            padding: 0 10px;
        }

        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background-position: center;
            background-size: cover;
            z-index: -1;
            filter: blur(10px);
            opacity: 0.6;
        }

        .wrapper {
            width: 400px;
            border-radius: 15px;
            padding: 40px;
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(78, 0, 0, 0.2);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.37);
            transition: all 0.3s ease;
        }

        .wrapper:hover {
            box-shadow: 0 12px 48px rgba(255, 255, 255, 0.5);
        }

        form {
            display: flex;
            flex-direction: column;
        }

        h2 {
            font-size: 2.2rem;
            margin-bottom: 25px;
            color: #000000;
            letter-spacing: 1px;
        }

        .input-field {
            position: relative;
            border-bottom: 2px solid rgba(0, 0, 0, 0.3);
            margin: 15px 0;
        }

        .input-field label {
            position: absolute;
            top: 50%;
            left: 0;
            transform: translateY(-50%);
            color: #000000;
            font-size: 16px;
            pointer-events: none;
            transition: 0.3s ease;
        }

        .input-field input {
            width: 100%;
            height: 40px;
            background: transparent;
            border: none;
            outline: none;
            font-size: 16px;
            color: #474747;
            padding: 0 10px;
        }

        .input-field input:focus~label,
        .input-field input:valid~label {
            font-size: 0.9rem;
            top: 10px;
            transform: translateY(-150%);
            color: #969696;
        }

        .forget {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 25px 0 35px 0;
            color: #000000;
        }

        #remember {
            accent-color: #ff001e;
        }

        .forget label {
            display: flex;
            align-items: center;
        }

        .forget label p {
            margin-left: 8px;
        }

        .wrapper a {
            color: #C6AC8E; /* Changed to the new color */
            text-decoration: none;
        }

        .wrapper a:hover {
            text-decoration: underline;
        }

        button {
            background-color: #C6AC8E;
            color: #ffffff;
            font-weight: 600;
            border: none;
            padding: 15px 20px;
            cursor: pointer;
            border-radius: 25px;
            font-size: 16px;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        button:hover {
            color: #A68970;
            background: rgba(255, 255, 255, 0.2);
            border-color: #A68970;
        }

        .register {
            text-align: center;
            margin-top: 30px;
            color: #C6AC8E; /* Changed to the new color */
        }

        .login {
            text-align: center;
            margin-top: 30px;
            color: #000000;
        }
    </style>
</head>

<body>
    <div class="wrapper">
        <form action="register.php" method="post">
            <h2>Sign Up</h2>
            <div class="input-field">
                <input type="text" name="name" required>
                <label>Nama Lengkap</label>
            </div>
            <div class="input-field">
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            <div class="input-field">
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-field">
                <input type="text" name="hp" required>
                <label>No HP</label>
            </div>
            <button type="submit" name="submit">Daftar</button>
            <div class="login">
                <p>Already have an account? <a href="login.php">Sig in</a></p>
            </div>
        </form>
    </div>

</body>

</html>
