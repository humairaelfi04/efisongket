<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Efi Songket</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f7f8fa;
        }

        .header-section {
            background-image: url('img/aboutusbg.jpg'); /* Ganti dengan path gambar Anda */
            background-size: cover;
            background-position: center;
            color: white;
            padding: 3rem 0;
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
            background: rgba(0, 0, 0, 0.5); /* Overlay gelap */
            z-index: 1;
        }

        .header-section h2, .header-section p {
            position: relative;
            z-index: 2;
        }

        .about-us-content h3 {
            color: #5a2d82;
            font-weight: 700;
        }

        .mission-list {
            list-style: none;
            padding: 0;
        }

        .mission-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
        }

        .mission-list li::before {
            content: "✔";
            color: #5a2d82;
            font-size: 1.2rem;
            margin-right: 10px;
        }

        .footer {
            background-color: #C6AC8E;
            color: #fff;
            padding: 20px;
            text-align: center;
        }

        .img-fluid {
    max-height: 400px; /* Atur tinggi maksimum */
    object-fit: cover; /* Potong gambar agar sesuai tanpa distorsi */
    width: 100%; /* Pastikan gambar memenuhi lebar kolom */
    border-radius: 5px; /* Tambahkan sedikit pembulatan sudut */
}

.img-fluid {
    max-height: 400px;
    object-fit: cover;
    width: 100%;
    border-radius: 5px;
}
.container h3 {
    color: #5a2d82;
    font-weight: 700;
    margin-bottom: 15px;
}
.container p {
    line-height: 1.8;
    color: #333;
}

    </style>
    <style>
    .section-divider {
        border-top: 2px solid #FFD700; /* Warna emas */
        margin: 30px 0;
    }

    button.btn {
    margin-bottom: 20px; /* Atur jarak bawah sesuai kebutuhan */
}

</style>



</head>
<body>

    <!-- Navbar -->
    <?php include 'nav.php'; ?>

    <!-- Header Section -->
    <div class="header-section">
        <h2>About Us</h2>
        <p>Merging Minangkabau Cultural Heritage with a Unique Modern Twist</p>
    </div>


    <!-- About Us Content -->
    <div class="container mt-5 about-us-content">
        <div class="row align-items-center">
            <div class="col-md-6">
                <h3>Who We Are</h3>
                <p>
                    At Efi Songket, we believe that every piece of fabric we produce should reflect excellence in every aspect—from material selection and craftsmanship to the final result.
                    We utilize the finest silk threads and the best gold thread to ensure that each of our products boasts unmatched softness and strength.
                </p>
                <p>
                    More than just fabric, Efi Songket embodies an art form that connects the past with the present, serving as a symbol of our commitment to preserving the rich culture and traditions of Minangkabau.
                </p>
            </div>
            <div class="col-md-6">
                <img src="img/efisongket2bg.jpg" alt="Efi Songket" class="img-fluid rounded shadow-sm">
            </div>
        </div>

        <!-- Mission Section -->
        <div class="mt-5">
            <h3>Our Mission</h3>
            <ul class="mission-list">
                <li>To produce high-quality songket products that meet international standards, utilizing traditional techniques and modern materials.</li>
                <li>To provide a platform for artisans to develop their skills and showcase their creativity, ensuring the sustainability of traditional songket weaving techniques.</li>
                <li>To build strong relationships with customers, partners, and suppliers based on trust, transparency, and mutual respect.</li>
                <li>To continuously innovate and enhance our products, processes, and services to meet the evolving needs of our customers.</li>
                <li>To promote cultural exchange and understanding by sharing the art of songket weaving with local and international communities.</li>
                <li>To contribute to local economic development by creating job opportunities and stimulating local economic growth.</li>
            </ul>
        </div>
    </div>

    <!-- About Songket Section -->
    
<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h3>About Songket</h3>
            <p>
                Minangkabau Songket is more than just a garment—it's a timeless piece of art that reflects Indonesia's rich cultural heritage. 
                At Efi Songket, each handcrafted piece tells a story of tradition, where every pattern is infused with history and meaning.
            </p>
            <p>
                Our unique blend of intricate weaving techniques and modern designs ensures that you wear not only a part of history but 
                also a statement of luxury and style. With limited collections, owning an Efi Songket means possessing a rare piece of 
                craftsmanship that transcends fashion trends.
            </p>
            <p>
                Embrace a luxury that endures through time and wear your heritage with pride.
            </p>
        </div>
        <div class="col-md-6">
            <img src="img/songketbiru.jpg" alt="About Songket" class="img-fluid rounded shadow-sm">
        </div>
    </div>
</div>
    
    <div class="container mt-5">
    <div class="row">
        <div class="col-md-6">
            <img src="img/songket-weaving.jpg" alt="The Art of Songket Making" class="img-fluid rounded shadow-sm">
        </div>
        <div class="col-md-6">
            <h3>The Art of Songket Making</h3>
            <p>
                Songket Pandai Sikek is meticulously handwoven, with each strand of thread carefully arranged by skilled artisans. 
                The motifs are self-taught creations, crafted using traditional wooden and bamboo looms. With over 50 unique patterns, 
                each product, such as songket and shawls, carries its own distinctive charm.
            </p>
            <p>
                Various types of threads, including silk and cotton, are used to create different motifs and textures. The unique 
                techniques of <strong>tabur</strong> and <strong>balapak</strong> are employed, ensuring they are not mixed within a single fabric. 
                The color palette ranges from soft cream to vibrant red and rich maroon.
            </p>
            <p>
                Songket can be transformed into garments such as skirts or blouses, tailored to specific designs. Additionally, there are 
                Kotogadang shawls featuring three types of embroidery: <strong>pin head embroidery</strong>, <strong>liquid gold embroidery</strong>, and 
                <strong>machine embroidery</strong>. Each product boasts its own quality and uniqueness, making Songket Pandai Sikek perfect for 
                a wide range of needs.
            </p>
        </div>
    </div>
</div>
</div>


    

    <!-- Location Section -->
<div class="mt-5">
    <div class="text-center">
        <h3>Visit Our Store</h3>
        <p class="text-muted">
            Come and experience the elegance of our handcrafted songket pieces at our boutique. Here's where you can find us:
        </p>
    </div>
    <div class="map-container mt-4 mx-auto" style="max-width: 900px;">
        <div class="ratio ratio-16x9 rounded shadow-sm border">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d12774.451617685605!2d100.4002825549313!3d-0.9043399972202264!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMMKwNTQnMTUuNiJTIDEwMMKwMjQnMDEuMCJF!5e0!3m2!1sen!2sid!4v1699545961000!5m2!1sen!2sid" 
                allowfullscreen 
                loading="lazy"
                style="border:0;">
            </iframe>
        </div>
        <div class="text-center mt-3">
        <a href="https://www.google.com/maps/place/Efi+Songket+Pandai+Sikek/@-0.9044408,100.397189,871m/data=!3m2!1e3!4b1!4m6!3m5!1s0x2fd4b95543f9a49f:0xa07ab24f09fafa87!8m2!3d-0.9044408!4d100.3997639!16s%2Fg%2F11qm63p7lp?entry=ttu&g_ep=EgoyMDI0MTIxMS4wIKXMDSoASAFQAw%3D%3D" 
                class="btn mb-4" 
                style="background-color: #FFD700; color: black;" 
                target="_blank">
                    Get Directions <i class="bi bi-arrow-right"></i>
                </a>

<div>

</div>
        </div>
    </div>
</div>


    <!-- Footer -->
    <!-- Footer -->
<footer class="footer py-3 text-center" style="background-color: #C6AC8E; color: black;">
    <p>&copy; 2024 Efi Songket. All Rights Reserved.</p>
</footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
