<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Efi Songket</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8ece0;
            color: #333;
        }

        .navbar {
            background: #C6AC8E;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #fff;
        }

        .navbar-brand:hover {
            color: #ffe5d8;
        }

        .icon-efi {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            object-fit: cover;
            transition: transform 0.3s ease-in-out;
        }

        .icon-efi:hover {
            transform: scale(1.2);
        }

        .nav-link {
            color: #fff;
            font-weight: 500;
            position: relative;
            transition: color 0.3s ease, transform 0.3s ease;
        }

        .nav-link:hover {
            color: #ffe5d8;
            transform: translateY(-2px);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 50%;
            width: 0;
            height: 2px;
            background-color: #ffe5d8;
            transition: width 0.3s ease, left 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
            left: 0;
        }

        .cart-notification {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #ff0000;
            color: white;
            font-size: 0.8rem;
            border-radius: 50%;
            padding: 3px 8px;
            font-weight: bold;
        }

        .navbar-toggler {
            border: none;
            background-color: #fff;
            padding: 6px 10px;
            border-radius: 5px;
            color: #ffc107;
        }

        .navbar-toggler:hover {
            background-color: #ff8c00;
            color: #fff;
        }

        .bi-person {
            font-size: 1.5rem;
            color: #fff;
            transition: color 0.3s;
        }

        .bi-person:hover {
            color: #ffe5d8;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <img src="icon/iconefi.png" alt="Logo EFI SONGKET" class="icon-efi me-2">
                EFI SONGKET
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <!-- Links -->
                    <li class="nav-item me-3">
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link" href="aboutus.php">About</a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link d-flex align-items-center" href="products.php">
                            <i class="bi bi-bag me-2"></i>
                            Products
                        </a>
                    </li>
                    <li class="nav-item me-3">
                        <a class="nav-link d-flex align-items-center" href="riwayat_transaksi.php">
                            <i class="bi bi-arrow-counterclockwise me-2"></i>
                            History
                        </a>
                    </li>
                    <li class="nav-item me-3 position-relative">
                        <a class="nav-link d-flex align-items-center" href="keranjang.php">
                            <i class="bi bi-cart me-2"></i>
                            Cart
                            <?php if (isset($_SESSION['cart_count']) && $_SESSION['cart_count'] > 0): ?>
                                <span class="cart-notification"><?= $_SESSION['cart_count'] ?></span>
                            <?php endif; ?>
                        </a>
                    </li>
                </ul>

                <ul class="navbar-nav">
                    <!-- Login Icon -->
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="bi bi-person"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Divider -->
    <div class="b-example-divider"></div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
