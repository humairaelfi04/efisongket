<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - EFI SONGKET Store</title>
    <!-- Bootstrap CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <style>
        /* Global Styles */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f8fa;
            color: #333;
        }

        /* Navbar */
        .navbar {
            background-color: #5a2d82;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .navbar .nav-link {
            color: #fff !important;
            font-weight: 500;
            text-transform: uppercase;
            margin: 0 10px;
        }

        .navbar .nav-link:hover {
            color: #ffc107 !important;
        }

        /* Hero Section */
        .hero-section {
            height: 70vh;
            background-image: linear-gradient(to right, rgba(90, 45, 130, 0.8), rgba(90, 45, 130, 0.6)), url('img/home4.jpg');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
        }

        .hero-section h1 {
            font-size: 4rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .hero-section p {
            font-size: 1.5rem;
            max-width: 600px;
        }

        .hero-section .btn {
            padding: 12px 30px;
            font-size: 1.2rem;
            border-radius: 30px;
        }

        /* Featured Products */
        .featured-products {
            padding: 60px 0;
        }

        .featured-products h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 40px;
        }

        .product-card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.15);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .product-card h3 {
            font-size: 1.2rem;
            font-weight: bold;
        }

        /* Categories Section */
        .categories {
            padding: 60px 0;
            background-color: #f9f9f9;
        }

        .categories h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 40px;
        }

        .category-card {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            transition: transform 0.3s;
        }

        .category-card img {
            width: 100%;
            height: 300px;
            object-fit: cover;
        }

        .category-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            justify-content: center;
            align-items: center;
            opacity: 0;
            transition: opacity 0.3s;
        }

        .category-card:hover .category-overlay {
            opacity: 1;
        }

        .category-overlay h3, .category-overlay a {
            color: #fff;
        }

        /* Footer */
        <style>
        body {
            font-family: Arial, sans-serif;
        }
        .contact-section {
            background-color: #f5f5f5;
       
            padding: 20px;
            margin-top: 20px;
        }
        .section-title {
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .icon-text {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }
        .icon-text i {
            font-size: 20px;
            margin-right: 10px;
            color: #6c757d;
        }
        .social-icons a {
            font-size: 20px;
            margin: 0 5px;
            color: #333;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #6c757d;
        }
        .map-image {
            max-width: 100%;
        }
    </style>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
        }
        .contact-section {
            background-color: #fff;
         
            padding: 20px;
            margin-top: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .section-title {
            font-weight: bold;
            font-size: 18px;
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }
        .icon-text {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
            gap: 10px; /* Menambahkan jarak antar ikon dan teks */
        }
        .icon-text i {
            font-size: 20px;
            color: #C6AC8E;
        }
        .icon-text p {
            margin: 0;
            font-size: 14px;
            color: #333;
        }
        .social-icons {
            display: flex;
            justify-content: center; /* Memastikan ikon rata tengah */
            gap: 15px; /* Memberi jarak antar ikon */
        }
        .social-icons a {
            font-size: 24px;
            color: #C6AC8E;
            transition: color 0.3s;
        }
        .social-icons a:hover {
            color: #007bff;
        }
        .contact-map iframe {
            width: 100%;
            height: 200px; /* Atur tinggi iframe */
            border: none;
            border-radius: 5px;
        }
    </style>
    <style>
.categories {
    padding: 2rem 0;
}
.category-card {
    overflow: hidden;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s;
    position: relative;
}
.category-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
}
.category-card:hover {
    transform: scale(1.05);
}
.category-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    color: #fff;
    opacity: 0;
    transition: opacity 0.3s;
}
.category-card:hover .category-overlay {
    opacity: 1;
}
.category-overlay h3 {
    font-size: 1.5rem;
    margin-bottom: 1rem;
    text-align: center;
}
.category-overlay .btn {
    font-size: 1rem;
    padding: 0.5rem 1.5rem;
}

.btn-custom {
    background-color: #C6AC8E;
    border-color: #C6AC8E;
    color: #fff;
}

.btn-custom:hover {
    background-color: #A68970; /* Warna lebih gelap untuk hover */
    border-color: #A68970;
}

.btn-custom {
    background-color: #C6AC8E;
    border-color: #C6AC8E;
    color: #fff;
}

.btn-custom:hover {
    background-color: #A68970; /* Warna lebih gelap untuk hover */
    border-color: #A68970;
}

</style>
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include 'nav.php'; ?>

    <!-- Hero Section -->
    <section class="hero-section">
        <h1>Welcome to EFI SONGKET Store</h1>
        <p>Heritage in Harmony with Contemporary Luxury</p>
      
        <a href="aboutus.php" class="btn" style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Explore More</a>

    </section>

    <!-- Featured Products -->
    <!-- Featured Products -->
<!-- Featured Articles -->
<section class="featured-products">
    <div class="container">
        <h2 class="text-center mb-5">Inspirations & Blogs</h2>
        <div class="row g-4">
            <!-- Blog Article 1 -->
            <div class="col-md-4">
                <div class="card">
                    <img src="img/FIR_8363.jpg" alt="Blog 1" class="img-fluid">
                    <div class="card-body">
                        <h4 class="card-title">Songket dalam Adat Pernikahan</h4>
                        <p class="card-text">Pelajari bagaimana songket menjadi bagian penting dalam adat pernikahan tradisional Indonesia.</p>
                        <a href="https://thekenduri.com/baju-songket-pengantin-keanggunan-tradisional-untuk-perkahwinan-anda/" 
                            class="btn btn-sm" 
                            style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Read More</a>


                    </div>
                </div>
            </div>
            <!-- Blog Article 2 -->
            <div class="col-md-4">
                <div class="card">
                    <img src="img/rawat2.jpg" alt="Blog 2" class="img-fluid">
                    <div class="card-body">
                        <h4 class="card-title">Cara Merawat Kain Songket</h4>
                        <p class="card-text">Tips dan trik menjaga keindahan kain songket agar tetap awet untuk digunakan dalam berbagai acara.</p>
                       
                        <a href="https://www.empatpilar.com/tips-perawatan-kain-songket/" 
   class="btn btn-sm" 
   style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Read More</a>

                    </div>
                </div>
            </div>
            <!-- Blog Article 3 -->
            <div class="col-md-4">
                <div class="card">
                    <img src="img/inspo.jpg" alt="Blog 3" class="img-fluid">
                    <div class="card-body">
                        <h4 class="card-title">Inspirasi Gaya dengan Songket</h4>
                        <p class="card-text">Gabungkan songket dalam gaya modern Anda untuk tampil elegan dan memukau di setiap acara.</p>
                     
                        <a href="insposongket.php?id=3" 
   class="btn btn-sm" 
   style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Read More</a>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



    <!-- Categories Section -->
    <section class="categories">
    <div class="container">
        <h2 class="text-center mb-4">Shop by Categories</h2>
        <div class="row g-4">
            <div class="col-lg-4 col-md-6">
                <div class="category-card position-relative">
                    <img src="img/songket.jpg" alt="Songket" class="img-fluid">
                    <div class="category-overlay d-flex flex-column align-items-center justify-content-center">
                        <h3 class="mb-3">Songket</h3>
                        <a href="songket.php" class="btn btn-sm" 
   style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Explore</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="category-card position-relative">
                    <img src="img/batik.jpg" alt="Batik" class="img-fluid">
                    <div class="category-overlay d-flex flex-column align-items-center justify-content-center">
                        <h3 class="mb-3">Batik</h3>
                        <a href="batik.php" class="btn btn-sm" 
   style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Explore</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="category-card position-relative">
                    <img src="img/bordirkat.jpg" alt="Bordir" class="img-fluid">
                    <div class="category-overlay d-flex flex-column align-items-center justify-content-center">
                        <h3 class="mb-3">Bordir</h3>
                        <a href="bordir.php" class="btn btn-sm" 
   style="background-color: #C6AC8E; border-color: #C6AC8E; color: #fff;">Explore</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- Footer -->
    <?php include('footer.php'); ?>
    <footer class="footer py-3 text-center" style="background-color: #C6AC8E; color: black;">
    <p>&copy; 2024 Efi Songket. All Rights Reserved.</p>
</footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>