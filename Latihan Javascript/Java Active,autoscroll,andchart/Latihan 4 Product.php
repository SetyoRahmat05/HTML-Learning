<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bettani</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- jQuery -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">


  <link href="Syle.css" rel="stylesheet">

 <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>

  
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.min.js"></script>

  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">

  
  <link href="https://fonts.googleapis.com/css2?family=Pacifico&display=swap" rel="stylesheet">

  <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
  

  <link href="Syle.css" rel="stylesheet">
  <script>
    let cartCount = 0;

    function addToCart(name, price) {
      cartCount++;
      document.getElementById("cart-count").innerText = cartCount;
      alert(name + " ditambahkan ke keranjang");
    }
  </script>
</head>

<body >

<nav class="navbar navbar-expand-lg navbar-dark bg-primary navmid ">
  <img src="Stylized Betta Fish Logo Design.png" alt="Gambar dalam folder" width="120">
  <a class="navbar-brand" href="Latihan 4.php" style="font-size: 35PX; font-family: pacifico ;">Bettani</a>
  <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarSupportedContent">
    <ul class="navbar-nav mx-auto">
      <li class="nav-item ">
        
        <a class="nav-link fontmenu" href="Latihan 4.php" style="font-size: 20px;">Home <span class="sr-only">(current)</span></a>
      </li>
      <li class="nav-item active">
        <a class="nav-link fontmenu" href="Latihan 4 Product.php" style="font-size: 20px;">Product</a>
      </li>
      <li class="nav-item dropdown">
        <a class="nav-link fontmenu"  style="font-size: 20px;" href="About u.php">
          About
        </a>
      </li>
      <li class="nav-item">
        <a class="nav-link fontmenu" href="#" style="font-size: 20px;">Contact</a>
      </li>
    </ul>
    <form class="form-inline my-2 my-lg-0">
      <input class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
      <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Search</button>
    </form>
  </div>
</nav>


<div class="container-fluid p-0" >
  <img src="Cupang img/ChatGPT Image Dec 11, 2025, 09_28_58 AM.png"
       class="img-fluid w-100 ">
</div>

<div class="yeah Backgroundlek">

<div class="container py-10"  >

  <h3 class="text-center mb-4" id="produk-unggulan"style="color:#ccc;" >
    Temukan Betta Anda
  </h3>

 <div class="row justify-content-center">


    <!-- PRODUCT 1 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang1.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Halfmoon</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 150.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang halfmoon premium dengan sirip lebar dan warna cerah.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Halfmoon',150000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 2 -->
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang2.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6>Cupang Plakat</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 120.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang plakat kuat dan agresif, cocok kontes.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Plakat',120000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 3 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang3.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Koi</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 200.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang koi corak eksklusif bernilai tinggi.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Koi',200000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 1 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang1.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Halfmoon</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 150.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang halfmoon premium dengan sirip lebar dan warna cerah.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Halfmoon',150000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 2 -->
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang2.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6>Cupang Plakat</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 120.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang plakat kuat dan agresif, cocok kontes.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Plakat',120000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 3 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang3.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Koi</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 200.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang koi corak eksklusif bernilai tinggi.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Koi',200000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>
    <!-- PRODUCT 1 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang1.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Halfmoon</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 150.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang halfmoon premium dengan sirip lebar dan warna cerah.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Halfmoon',150000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 2 -->
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang2.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6>Cupang Plakat</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 120.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang plakat kuat dan agresif, cocok kontes.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Plakat',120000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 3 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang3.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Koi</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 200.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang koi corak eksklusif bernilai tinggi.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Koi',200000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>
    <!-- PRODUCT 1 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang1.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Halfmoon</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 150.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang halfmoon premium dengan sirip lebar dan warna cerah.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Halfmoon',150000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 2 -->
    <div class="col-md-3 col-sm-6 mb-4">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang2.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6>Cupang Plakat</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 120.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang plakat kuat dan agresif, cocok kontes.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Plakat',120000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>

    <!-- PRODUCT 3 -->
    <div class="col-md-3 col-sm-6 mb-4 ">
      <div class="card h-100"
           style="background:#081a33;color:#fff;border:none;">
        <img src="Cupang img/cupang3.jpg"
             class="card-img-top"
             style="height:220px;object-fit:cover;">
        <div class="card-body d-flex flex-column">
          <h6 >Cupang Koi</h6>
          <p style="font-weight:bold;color:#8ac7ff;">
            Rp 200.000
          </p>
          <p style="font-size:14px;color:#ccc;">
            Cupang koi corak eksklusif bernilai tinggi.
          </p>
          <button class="btn mt-auto"
                  style="background:#004aad;color:white;"
                  onclick="addToCart('Cupang Koi',200000)">
            Tambah ke Keranjang
          </button>
        </div>
      </div>
    </div>


  </div>
</div>


<div style="
     position:fixed;
     bottom:25px;
     right:25px;
     width:60px;
     height:60px;
     background:#004aad;
     color:white;
     border-radius:50%;
     display:flex;
     align-items:center;
     justify-content:center;
     font-size:24px;
     z-index:9999;
     cursor:pointer;
     box-shadow:0 4px 10px rgba(0,0,0,0.5);
     ">
  <i class="fas fa-shopping-cart"></i>
  <span id="cart-count"
        style="
        position:absolute;
        top:-6px;
        right:-6px;
        background:red;
        color:white;
        font-size:12px;
        padding:4px 7px;
        border-radius:50%;
        ">
    0
  </span>
  </div>
  </div>

<div class="footer">
      <div class="container">
          <div class="row">

              <div class="col-md-4 mb-4">
                  <h5>Popular Links</h5>
                  <a href="#">Golden Crown</a>
                  <a href="#">hoo</a>
                  <a href="#">hoo</a>
                  <a href="#">hoo</a>
              </div>

              <div class="col-md-4 mb-4">
                  <h5>Dukungan</h5>
                  <a href="#">FAQs</a>
                  <a href="#">Toko Offline</a>
                  <a href="#">Aquarium dan Aksesoris</a>
                  <a href="#">Status Pembelian</a>
              </div>

              <div class="col-md-4 mb-4">
                  <h5>Kontak</h5>
                  <p>VIP Hotline: 001-830-321-60635</p>
                  <p>Senin - Minggu 09:00–18:00</p>
                  <br>
                  <p>Hotline: 0800-1-503258</p>
                  <p>Senin - Minggu 09:00–18:00</p>
              </div>
          </div>
      </div>
  </div>


</body>
</html>