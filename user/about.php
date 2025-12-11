<?php
include '../koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="about.css">
</head>
<style>
    .about-hero {
        width: 100%;
        height: 320px;
        background: url('../images/image1.jpg') center/cover no-repeat;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .about-hero-overlay {
        position: absolute;
        inset: 0;
        background: rgba(0, 0, 0, 0.45);
    }

    .about-hero h2 {
        position: relative;
        color: #fff;
        font-size: 26px;
        font-weight: 600;
        z-index: 3;
    }
    .about-container {
        max-width: 750px;
        margin: auto;
        text-align: center;
        margin-top: 30px;
        padding: 0 15px;
    }
    .btn-more {
        background: #fff;
        border: 1px solid #000;
        border-radius: 20px;
        padding: 5px 18px;
        font-size: 12px;
        font-weight: 600;
    }
    .about-box {
        margin-top: 20px;
        background: #e9ecef;
        border-radius: 10px;
        padding: 20px 25px;
        font-size: 14px;
        line-height: 1.7;
        color: #333;
        text-align: left;
    }
    .faq-title {
        margin-top: 40px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
    }
    .accordion {
        margin-top: 20px;
    }

    .accordion-button {
        font-size: 14px;
        padding: 12px 15px;
    }

    footer {
        margin-top: 40px;
    }
</style>
<body>
<?php include 'navbar.php'; ?>

 <div class="about-hero">
    <div class="about-hero-overlay"></div>
    <h2>Wonderful Southeast Sulawesi</h2>
</div>

<div class="about-container">
    <button class="btn-more">MORE ABOUT</button>
    <div class="about-box">
        Wonderful Southeast Sulawesi adalah gerbang pertama menuju pesona alam dan budaya Sulawesi Tenggara. 
        Dari pantai berpasir putih, gugusan pulau eksotis, pegunungan hijau, hingga warisan budaya yang autentik—semuanya dapat ditemukan di sini.
        <br><br>
        Melalui website ini, kami menghadirkan informasi lengkap, inspirasi perjalanan, dan rekomendasi wisata terbaik yang dapat membantu pengalaman wisata Anda semakin berkesan.
        <br><br>
        <strong>Temukan keindahan. Rasakan petualangan.</strong><br>
        Jadikan Sulawesi Tenggara destinasi impianmu.
    </div>
    <div class="faq-title">PERTANYAAN UMUM</div>
    
    <div class="accordion" id="faqAccordion">

        <div class="accordion-item mt-2">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                    Apa itu Wonderful Southeast Sulawesi?
                </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse">
                <div class="accordion-body">
                    Wonderful Southeast Sulawesi adalah platform informasi wisata Sulawesi Tenggara.
                </div>
            </div>
        </div>

        <div class="accordion-item mt-2">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                    Apa saja destinasi populer di Sulawesi Tenggara?
                </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse">
                <div class="accordion-body">
                    Beberapa destinasi terkenal yaitu Wakatobi, Pulau Labengki, Air Terjun Moramo, dan Pantai Toronipa.
                </div>
            </div>
        </div>

        <div class="accordion-item mt-2">
            <h2 class="accordion-header">
                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                    Apakah website ini menyediakan layanan booking perjalanan?
                </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse">
                <div class="accordion-body">
                    Saat ini website hanya menyediakan informasi destinasi, namun fitur booking akan tersedia di masa mendatang.
                </div>
            </div>
        </div>

    </div>

</div>

<?php include "footer.php"; ?>
</body>
</html>