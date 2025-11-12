<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspirasi Gaya dengan Songket - Efi Songket</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f9f9f9;
        }

        .header-section {
            background-image: url('img/bginspo.jpg'); /* Ganti dengan gambar latar inspirasi */
            background-size: cover;
            background-position: center;
            color: white;
            padding: 4rem 0;
            text-align: center;
            position: relative;
        }

        .header-section::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6); /* Overlay gelap */
            z-index: 1;
        }

        .header-section h1, .header-section p {
            position: relative;
            z-index: 2;
        }

        .gallery-item {
            overflow: hidden;
            border-radius: 8px;
            margin-bottom: 30px;
            position: relative;
        }

        .gallery-item img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Memastikan gambar memenuhi kotak tanpa distorsi */
    border-radius: 8px;
    transition: transform 0.3s ease;
}


        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-item .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
            border-radius: 8px;
        }

        .gallery-item:hover .overlay {
            opacity: 1;
        }

        .gallery-item .overlay h4 {
            margin: 0;
            font-size: 1.2rem;
        }

        .section-title {
            text-align: center;
            color: #5a2d82;
            margin-bottom: 40px;
        }

        .section-title h2 {
            font-weight: 700;
            font-size: 2rem;
        }

        .btn-view-more {
            background-color: #FFD700;
            color: black;
            border: none;
            padding: 10px 20px;
            border-radius: 20px;
            font-size: 1rem;
        }

        .btn-view-more:hover {
            background-color: #e6c200;
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <?php include 'nav.php'; ?>

    <!-- Header Section -->
    <div class="header-section">
        <h1>Inspirasi Gaya dengan Songket</h1>
        <p>Eksplorasi cara kreatif untuk tampil elegan dan memukau dengan songket</p>
    </div>

    <!-- Content Section -->
    <div class="container my-5">
        <div class="section-title">
            <h2>Gaya Modern & Tradisional</h2>
            <p>Berbagai inspirasi gaya yang memadukan keindahan tradisi dengan sentuhan modern</p>
        </div>
        <div class="row">
            <!-- Gallery Item 1 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/casual.jpg" alt="Casual Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Casual Style</h4>
                    </div>
                </div>
            </div>
            <!-- Gallery Item 2 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/formal.jpg" alt="Formal Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Formal Style</h4>
                    </div>
                </div>
            </div>
            <!-- Gallery Item 3 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/modern.jpg" alt="Modern Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Modern Style</h4>
                    </div>
                </div>
            </div>
        </div>
        <div class="row mt-4">
            <!-- Gallery Item 4 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/evening.jpg" alt="Evening Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Evening Style</h4>
                    </div>
                </div>
            </div>
            <!-- Gallery Item 5 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/party.jpg" alt="Party Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Party Style</h4>
                    </div>
                </div>
            </div>
            <!-- Gallery Item 6 -->
            <div class="col-md-4">
                <div class="gallery-item">
                    <img src="img/tradisional.jpg" alt="Traditional Style" class="img-fluid">
                    <div class="overlay">
                        <h4>Traditional Style</h4>
                    </div>
                </div>
            </div>
        </div>
        
    </div>

    <!-- Footer -->
<footer class="footer py-3 text-center" style="background-color: #C6AC8E; color: black;">
    <p>&copy; 2024 Efi Songket. All Rights Reserved.</p>
</footer>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
