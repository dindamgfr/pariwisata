<?php
session_start();
include '../koneksi.php';

$top = mysqli_query($koneksi, "SELECT * FROM destinasi WHERE is_top = 1 LIMIT 1");
$top_data = mysqli_fetch_assoc($top);

$dest = mysqli_query($koneksi, "SELECT * FROM destinasi ORDER BY id_destinasi DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ExploreID - Beranda</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>
    <?php include 'navbar.php'; ?>

    <div class="hero">
    <div>
        <h1>Wonderfull<br>Southeast Sulawesi</h1>
        <button class="btn-explore">Explore</button>
    </div>
</div>

<div class="container">
    <div class="section-title">Top Destinations</div>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="dest-card">
                <img src="../images/image1.jpg">
                <div class="dest-info">
                    <h5>Wakatobi</h5>
                    <p>Surga bawah laut Indonesia</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dest-card">
                <img src="../images/image1.jpg">
                <div class="dest-info">
                    <h5>Kolam Air Panas</h5>
                    <p>Wisata alam Kolaka</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dest-card">
                <img src="../images/image1.jpg">
                <div class="dest-info">
                    <h5>Air Terjun Moramo</h5>
                    <p>Destinasi populer Konawe</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="dest-card">
                <img src="../images/image1.jpg">
                <div class="dest-info">
                    <h5>Pantai Toronipa</h5>
                    <p>Pasir putih dan sunrise</p>
                </div>
            </div>
        </div>

    </div>

    <div class="section-title">Travel and Enjoy<br>Your Holiday</div>

    <div class="row travel-box align-items-center">
        <div class="col-md-6">
            <img src="../images/image1.jpg" class="img-fluid rounded-3">
        </div>
        <div class="col-md-6">
            <p class="travel-text">
                Southeast Sulawesi merupakan salah satu daerah dengan keindahan alam paling memukau di Indonesia.
            </p>
        </div>
    </div>

    <div class="row travel-box align-items-center">
        <div class="col-md-6">
            <p class="travel-text">
                Dikenal dengan panorama laut biru jernih, pulau-pulau eksotis serta biota bawah laut yang kaya, wilayah ini menawarkan pengalaman berwisata yang tak terlupakan.
            </p>
        </div>
        <div class="col-md-6">
            <img src="../images/image1.jpg" class="img-fluid rounded-3">
        </div>
    </div>

    <div class="row travel-box align-items-center">
        <div class="col-md-6">
            <img src="../images/image1.jpg" class="img-fluid rounded-3">
        </div>
        <div class="col-md-6">
            <p class="travel-text">
                Mulai dari Wakatobi yang terkenal sebagai surga penyelam dunia hingga pesona alam daratannya yang masih asri.
            </p>
        </div>
    </div>

    <div class="section-title">Recommended Places</div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="rec-card">
                <img src="../images/image1.jpg">
                <p class="mt-2 fw-semibold">Air Terjun Moramo</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="rec-card">
                <img src="../images/image1.jpg">
                <p class="mt-2 fw-semibold">Benteng Keraton Buton</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="rec-card">
                <img src="../images/image1.jpg">
                <p class="mt-2 fw-semibold">Pantai Toronipa</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="rec-card">
                <img src="../images/image1.jpg">
                <p class="mt-2 fw-semibold">Labengki</p>
            </div>
        </div>
    </div>

</div>
</body>
</html>

<?php include "footer.php"; ?>