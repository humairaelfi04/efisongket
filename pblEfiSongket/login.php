<?php
// Aktifkan Output Buffering
ob_start();
session_start();

// Periksa apakah form telah disubmit
if (isset($_POST['submit'])) {
  include 'koneksi.php';
  $email = $_POST['email'];
  $pass = md5($_POST['password']); // Pastikan gunakan hash lebih aman di masa depan

  // Cek login untuk admin atau customer
  $login = mysqli_query($db, "SELECT * FROM users WHERE email='$email' AND password='$pass'");
  $hasil_login = mysqli_num_rows($login);

  if ($hasil_login > 0) {
    $data_login = mysqli_fetch_assoc($login);

    // Set sesi
    $_SESSION['user'] = $data_login['email'];
    $_SESSION['user_id'] = $data_login['id'];
    $_SESSION['level'] = $data_login['level'];
    
    // Redirect sesuai level pengguna
    if ($data_login['level'] === 'admin') {
      header('Location: admin/index.php');
    } elseif ($data_login['level'] === 'customer') {
      header('Location: index.php');
    }
    exit; // Pastikan menghentikan eksekusi setelah redirect
  } else {
    // Jika login gagal
    $error_message = 'Email or Password Invalid!';
  }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="">
  <meta name="author" content="Mark Otto, Jacob Thornton, and Bootstrap contributors">
  <meta name="generator" content="Hugo 0.84.0">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <title>Log In</title>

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
      background: rgba(198, 172, 142, 0.1); /* Lightened version of #C6AC8E */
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
      color: #C6AC8E; /* Apply the color to links */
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
      color: #000000;
      background: rgba(255, 255, 255, 0.2);
      border-color: #ffffff;
    }

    .register {
      text-align: center;
      margin-top: 30px;
      color: #000000;
    }
  </style>
  <link href="css/signin.css" rel="stylesheet">
</head>

<body>
  <section>
    <div class="wrapper">
      <form action="" method="post">
        <h2>Log In</h2>
        <div class="input-field">
          <input type="email" name="email" required>
          <label>Email</label>
        </div>
        <div class="input-field">
          <input type="password" name="password" required>
          <label>Password</label>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div class="form-check">
            <input class="form-check-input" type="checkbox" value="remember-me" id="flexCheckDefault">
            <label class="form-check-label" for="flexCheckDefault">Remember me</label>
          </div>
          
        </div>

        <button type="submit" name="submit">Log In</button>
        <div class="register">
          <p>Don't have an account? <a href="register.php">Register</a></p>
        </div>
      </form>
    </div>

  </section>

</body>

</html>
