<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta content="width=device-width, initial-scale=1" name="viewport" />
  <title>
    SI KILAT
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&amp;display=swap" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" rel="stylesheet" />
  <style>
    body {
      font-family: 'Poppins', sans-serif;
    }
  </style>
  <nav>
    <!DOCTYPE html>
    <html lang="id">

    <head>
      <meta charset="UTF-8" />
      <meta name="viewport" content="width=device-width, initial-scale=1.0" />
      <title>Navbar dengan Logout</title>
      <style>
        html {
          scroll-behavior: smooth;
        }

        body {
          margin: 0;
          font-family: Arial, sans-serif;
        }

        .navbar {
          display: flex;
          justify-content: space-between;
          align-items: center;
          background-color: #333;
          padding: 10px 20px;
        }

        .navbar a {
          color: white;
          text-decoration: none;
          margin-left: 20px;
        }

        .logout-button {
          background-color: #f44336;
          border: none;
          color: white;
          padding: 8px 16px;
          text-decoration: none;
          cursor: pointer;
          border-radius: 4px;
          transition: background-color 0.3s ease;
        }

        .logout-button:hover {
          background-color: #d32f2f;
        }
      </style>
    </head>

<body>

  <div class="navbar">
    <div class="navbar-left">
      <a href="index.php">Beranda</a>
      <!-- Tambahkan menu lain di sini -->
    </div>
    <div class="navbar-right">
      <form action="logout.php" method="post" style="margin: 0;">
        <button type="submit" class="logout-button">Logout</button>
      </form>
    </div>
  </div>

</body>

</html>

</nav>

</head>

<body class="bg-gray-50">
  <!-- Hero Section -->
  <section class="relative bg-indigo-600 text-white">
    <img alt="Fashion hero image with models wearing modern clothing in urban setting" class="w-full h-60 sm:h-96 object-cover" height="600" src="https://storage.googleapis.com/a1aa/image/1f69dd0d-1e68-4055-e828-fbe85c4ccd6f.jpg" width="1920" />
    <div class="absolute inset-0 bg-indigo-850 bg-opacity-60 flex flex-col justify-center items-center px-4 text-center">
      <h1 class="text-3xl sm:text-5xl font-extrabold mb-4">
        Temukan Gaya Terbaikmu
      </h1>
      <p class="text-lg sm:text-2xl max-w-xl mb-6">
        Koleksi pakaian terbaru untuk pria, wanita, dan anak-anak dengan harga terbaik.
      </p>
      <a class="bg-white text-indigo-700 font-semibold px-6 py-3 rounded-md hover:bg-gray-100 transition" href="#products">
        Belanja Sekarang
      </a>
    </div>
  </section>
  <!-- Categories -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
    <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">
      Kategori Pilihan
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
      <a class="group block rounded-lg overflow-hidden shadow-lg bg-white hover:shadow-xl transition" href="#">
        <img alt="Pakaian pria casual modern with models wearing casual men clothes" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" height="400" src="https://storage.googleapis.com/a1aa/image/10129735-f7f0-4260-9dee-4b45a6255e12.jpg" width="600" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-600">
            Pakaian Pria
          </h3>
          <p class="text-gray-600 mt-1">
            Tampil stylish dengan koleksi pakaian pria terbaru.
          </p>
        </div>
      </a>
      <a class="group block rounded-lg overflow-hidden shadow-lg bg-white hover:shadow-xl transition" href="#">
        <img alt="Pakaian wanita trendy with models wearing fashionable women clothes" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" height="400" src="https://storage.googleapis.com/a1aa/image/d26e392b-90ac-4669-3d23-07d9f3c147fa.jpg" width="600" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-600">
            Pakaian Wanita
          </h3>
          <p class="text-gray-600 mt-1">
            Koleksi pakaian wanita yang elegan dan modern.
          </p>
        </div>
      </a>
      <a class="group block rounded-lg overflow-hidden shadow-lg bg-white hover:shadow-xl transition" href="#">
        <img alt="Pakaian anak-anak colorful with kids wearing colorful clothes playing outside" class="w-full h-48 object-cover group-hover:scale-105 transition-transform duration-300" height="400" src="https://storage.googleapis.com/a1aa/image/9cd2adf5-2e32-44dc-838d-4edcf1a31371.jpg" width="600" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800 group-hover:text-indigo-600">
            Pakaian Anak-anak
          </h3>
          <p class="text-gray-600 mt-1">
            Pakaian nyaman dan lucu untuk si kecil.
          </p>
        </div>
      </a>
    </div>
  </section>
  <!-- Featured Products -->
  <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-16 mb-16" id="products">
    <h2 class="text-2xl font-bold text-gray-800 mb-8 text-center">
      Produk Unggulan
    </h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Kaos pria putih simple with front view of white men t-shirt on hanger" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/b8f16a86-de16-47d1-a965-8f1611e12ac6.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Kaos Pria
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 120.000
          </p>
          <button
            class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/kaos.php'">
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Dress wanita merah elegant with front view of red women dress on mannequin" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/864a9d80-04d7-4a35-787d-6ce326796a3c.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Dress Wanita Merah
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 350.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/dress.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Jaket anak-anak hoodie with front view of colorful kids hoodie on hanger" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/e6f8a23a-3f91-4980-5fee-fc1ad4374fa2.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Jaket Hoodie
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 180.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/jaket.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Celana pria jeans with front view of blue men jeans folded" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/6f13f257-4b2e-435a-de83-4ac25fa82cdd.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Celana Pria Jeans
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 250.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/jeans.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Blouse wanita putih with front view of white women blouse on hanger" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/35a78d26-f578-48cb-625f-04f22cd6ed73.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Blouse Wanita Putih
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 200.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/Blouse.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Rok wanita flare with front view of blue flare skirt on mannequin" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/de176b1c-ccba-4706-7b42-b6e87ebd23cd.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Rok Wanita Flare
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 180.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/Rok Wanita Flare.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Kaos anak-anak with front view of colorful kids t-shirt on hanger" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/59eba999-001b-4c9f-3702-990708ab2ec0.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Kaos Anak-anak
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 90.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location.href='item/kaosanakanak.php'" ;>
            Tambah ke Keranjang
          </button>
        </div>
      </article>
      <article class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-xl transition">
        <img alt="Sepatu pria casual with side view of brown men casual shoes" class="w-full h-64 object-cover" height="500" src="https://storage.googleapis.com/a1aa/image/7ea8270f-3d00-4b23-6d08-c5c8edaf31f8.jpg" width="400" />
        <div class="p-4">
          <h3 class="text-lg font-semibold text-gray-800">
            Sepatu Pria Casual
          </h3>
          <p class="text-indigo-600 font-bold mt-2">
            Rp 400.000
          </p>
          <button class="mt-4 w-full bg-indigo-600 text-white py-2 rounded-md hover:bg-indigo-700 transition"
            type="button"
            onclick="location='item/sepatupriacasual.php';">
            Tambah ke Keranjang
          </button>
        </div>
      </article>
    </div>
  </section>
  <!-- Footer -->
  <footer class="bg-white border-t border-gray-200 py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-2 gap-8">
      <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
          SI KILAT
        </h3>
        <p class="text-gray-600">
          Toko pakaian online terbaik dengan koleksi lengkap untuk seluruh keluarga dan dengan pengiriman yang super Cepat Kilat.
        </p>
        <div class="flex space-x-4 mt-4">
          <a aria-label="Facebook" class="text-gray-600 hover:text-indigo-600" href="#">
            <i class="fab fa-facebook fa-lg">
            </i>
          </a>
          <a aria-label="Instagram" class="text-gray-600 hover:text-indigo-600" href="#">
            <i class="fab fa-instagram fa-lg">
            </i>
          </a>
          <a aria-label="Twitter" class="text-gray-600 hover:text-indigo-600" href="#">
            <i class="fab fa-twitter fa-lg">
            </i>
          </a>
        </div>
      </div>
      <div>
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
          Kontak Kami
        </h3>
        <p class="text-gray-600">
          @chkall_
        </p>
        <p class="text-gray-600 mt-2">
          Email: muhammadhaikalr56@gmail.com
        </p>
        <p class="text-gray-600 mt-2">
          Telepon: +62 21 1234 5678
        </p>
      </div>
    </div>
    <div class="mt-8 text-center text-gray-500 text-sm">
      © 2025 Skilat. All rights reserved.
    </div>
  </footer>
</body>

</html>