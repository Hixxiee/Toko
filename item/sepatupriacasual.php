<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Detail Pakaian - E-Commerce</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

    * {
      box-sizing: border-box;
    }

    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #f8f9fa;
      color: #333;
      line-height: 1.6;
      padding: 20px;
    }

    .container {
      max-width: 960px;
      margin: 0 auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
      overflow: hidden;
      display: flex;
      flex-wrap: wrap;
    }

    .image-section {
      flex: 1 1 400px;
      background: #fff;
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 30px;
      border-right: 1px solid #eee;
      position: relative;
    }

    .image-section img {
      max-width: 100%;
      border-radius: 8px;
      cursor: zoom-in;
      transition: transform 0.3s ease;
    }

    .image-section img:hover {
      transform: scale(1.05);
    }

    .info-section {
      flex: 1 1 400px;
      padding: 30px 40px;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .product-title {
      font-size: 2em;
      font-weight: 600;
      margin-bottom: 10px;
      color: #222;
    }

    .product-short-desc {
      font-size: 1rem;
      margin-bottom: 20px;
      color: #555;
    }

    .price {
      font-size: 1.8em;
      font-weight: 700;
      color: #e63946;
      margin-bottom: 25px;
    }

    .section-label {
      font-weight: 600;
      text-transform: uppercase;
      font-size: 0.85em;
      margin-bottom: 8px;
      color: #666;
      letter-spacing: 0.05em;
    }

    .sizes, .colors {
      display: flex;
      gap: 12px;
      margin-bottom: 30px;
      flex-wrap: wrap;
    }

    .size-btn {
      padding: 10px 18px;
      border-radius: 6px;
      border: 2px solid #ddd;
      background: #fff;
      cursor: pointer;
      font-weight: 600;
      color: #555;
      transition: all 0.3s ease;
      min-width: 48px;
      text-align: center;
      user-select: none;
    }

    .size-btn:hover {
      border-color: #e63946;
      color: #e63946;
    }

    .size-btn.selected {
      border-color: #e63946;
      background: #ffe6e6;
      color: #e63946;
    }

    .color-circle {
      width: 32px;
      height: 32px;
      border-radius: 50%;
      border: 2px solid #ddd;
      cursor: pointer;
      transition: border-color 0.3s ease;
      position: relative;
      user-select: none;
    }

    .color-circle:hover {
      border-color: #e63946;
    }

    .color-circle.selected {
      border-color: #e63946;
      box-shadow: 0 0 8px rgba(230,57,70,0.7);
    }

    .color-circle[data-color="black"] { background-color: #1a1a1a;}
    .color-circle[data-color="white"] { background-color: #fcfcfc; border: 2px solid #ccc;}
    .color-circle[data-color="red"] { background-color: #e63946;}
    .color-circle[data-color="blue"] { background-color: #457b9d;}
    .color-circle[data-color="green"] { background-color: #2a9d8f;}

    .quantity {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 30px;
    }

    .qty-btn {
      font-size: 1.3em;
      border: 2px solid #ddd;
      background: #fff;
      width: 36px;
      height: 36px;
      border-radius: 6px;
      cursor: pointer;
      color: #555;
      user-select: none;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: border-color 0.3s ease, color 0.3s ease;
    }

    .qty-btn:hover {
      border-color: #e63946;
      color: #e63946;
    }

    .qty-display {
      min-width: 40px;
      text-align: center;
      font-weight: 600;
      font-size: 1.1em;
    }

    .add-to-cart-btn {
      background: #e63946;
      color: #fff;
      border: none;
      padding: 15px 0;
      font-weight: 700;
      font-size: 1.2em;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.3s ease;
      user-select: none;
    }

    .add-to-cart-btn:hover {
      background: #d62828;
    }

    .product-desc {
      background: #fafafa;
      padding: 20px 30px;
      border-radius: 0 0 8px 8px;
      color: #444;
      font-size: 1rem;
      line-height: 1.4;
      border-top: 1px solid #eee;
      margin-top: 20px;
    }

    .spec-list {
      margin-top: 12px;
      list-style-type: disc;
      padding-left: 20px;
      color: #555;
    }

    /* Responsive */
    @media (max-width: 700px) {
      .container {
        flex-direction: column;
        padding: 0;
      }

      .image-section, .info-section {
        flex: 1 1 100%;
        padding: 20px;
        border-right: none;
      }

      .image-section {
        border-bottom: 1px solid #eee;
      }
    }
  </style>
</head>
<body>
  <div class="container" role="main" aria-label="Detail produk pakaian">
    <section class="image-section">
      <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=600&q=80" alt="Kaos Hitam Lengan Panjang" id="product-image" />
    </section>
    <section class="info-section">
      <div>
        <h1 class="product-title" id="product-title">Sepatu pria Casual</h1>
        <p class="product-short-desc" id="product-short-desc">
        Sepatu Pria Casual – Nyaman & Stylish untuk Aktivitas Sehari-hari  
        </p>
        <div class="price" id="product-price">Rp 400.000,-</div>

        <div>
          <div class="section-label">Ukuran</div>
          <div class="sizes" role="list" aria-label="Pilih ukuran kaos">
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="S">37</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="M">38</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="L">39</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="XL">40</button>
          </div>
        </div>

        <div>
          <div class="section-label">Warna</div>
          <div class="colors" role="list" aria-label="Pilih warna sepatu">
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="brown" aria-label="Warna coklat"></button>
            </div>
        </div>

        <div>
          <div class="section-label">Jumlah</div>
          <div class="quantity" aria-label="Pilih jumlah kaos">
            <button class="qty-btn" type="button" aria-label="Kurangi jumlah" id="qty-decrease">−</button>
            <div class="qty-display" id="qty-display" aria-live="polite" aria-atomic="true">1</div>
            <button class="qty-btn" type="button" aria-label="Tambah jumlah" id="qty-increase">+</button>
          </div>
        </div>
      </div>

      <button class="add-to-cart-btn" type="button" id="add-to-cart" aria-label="Tambah ke keranjang">Tambah ke Keranjang</button>

      <div class="product-desc" aria-label="Deskripsi lengkap produk">
        <h2>Deskripsi Produk</h2>
        <p>Tampil santai namun tetap stylish dengan sepatu pria casual ini. Dirancang khusus untuk pria aktif yang menginginkan kenyamanan maksimal tanpa mengabaikan tampilan. Cocok digunakan untuk kegiatan harian, nongkrong, jalan-jalan, hingga ke kantor bergaya kasual.</p>
        <h3>Spesifikasi:</h3>
        <ul class="spec-list">
          <li>Sepatu ini memiliki desain low-cut dengan siluet ramping dan sol fleksibel. Dilengkapi jahitan rapi dan detail minimalis yang membuatnya mudah dipadukan dengan jeans, chino, atau celana pendek. Bagian dalam dilapisi dengan bahan lembut dan breathable, sehingga nyaman dipakai seharian.</li>
          <li>Upper: Kanvas premium berkualitas tinggi, ringan dan tahan lama.

Insole: Bantalan empuk (foam EVA) yang mendukung kenyamanan saat berjalan.

Outsole: Karet anti-slip yang lentur dan tahan gesek, cocok untuk berbagai permukaan.

Lining: Mesh lembut dan breathable yang menjaga kaki tetap sejuk dan tidak mudah berkeringat.</li>
          <li>Ukuran: 37, 38, 39, 40</li>
          <li>Cara Merawat Sepatu:

Bersihkan bagian luar dengan sikat lembut atau kain basah.

Jangan dicuci dengan mesin cuci.

Keringkan di tempat teduh, hindari sinar matahari langsung.

Simpan di tempat kering dan gunakan pengisi sepatu untuk menjaga bentuknya.

Untuk noda membandel, gunakan pembersih khusus sepatu kanvas.</li>
          <li>Garansi kualitas 30 hari</li>
        </ul>
      </div>
    </section>
  </div>

  <script>
    // Handle selection states for size buttons
    const sizeButtons = document.querySelectorAll('.size-btn');
    sizeButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        sizeButtons.forEach(b => {
          b.classList.remove('selected');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('selected');
        btn.setAttribute('aria-pressed', 'true');
      });
    });

    // Handle selection states for color buttons
    const colorButtons = document.querySelectorAll('.color-circle');
    colorButtons.forEach(btn => {
      btn.addEventListener('click', () => {
        colorButtons.forEach(b => {
          b.classList.remove('selected');
          b.setAttribute('aria-pressed', 'false');
        });
        btn.classList.add('selected');
        btn.setAttribute('aria-pressed', 'true');

        // Update product image depending on color
        const color = btn.getAttribute('data-color');
        const img = document.getElementById('product-image');

        // Simple mapping for demo (Unsplash images for different colors)
        const images = {
          brown: 'https://storage.googleapis.com/a1aa/image/7ea8270f-3d00-4b23-6d08-c5c8edaf31f8.jpg',
          };

        img.src = images[color] || images.black;
        img.alt = `CSepatu Casual pria ${color.charAt(0).toUpperCase() + color.slice(1)}`;
      });
    });

    // Quantity selection handlers
    const qtyDecrease = document.getElementById('qty-decrease');
    const qtyIncrease = document.getElementById('qty-increase');
    const qtyDisplay = document.getElementById('qty-display');

    let quantity = 1;

    qtyDecrease.addEventListener('click', () => {
      if(quantity > 1) {
        quantity--;
        qtyDisplay.textContent = quantity;
      }
    });

    qtyIncrease.addEventListener('click', () => {
      quantity++;
      qtyDisplay.textContent = quantity;
    });

    // Add to cart button interaction
    const addToCartBtn = document.getElementById('add-to-cart');
    addToCartBtn.addEventListener('click', () => {
      const selectedSize = [...sizeButtons].find(b => b.classList.contains('selected'));
      const selectedColor = [...colorButtons].find(b => b.classList.contains('selected'));

      if (!selectedSize) {
        alert('Mohon pilih ukuran terlebih dahulu.');
        return;
      }

      if (!selectedColor) {
        alert('Mohon pilih warna terlebih dahulu.');
        return;
      }

      alert(`Produk ditambahkan ke keranjang:
Produk: ${document.getElementById('product-title').textContent}
Ukuran: ${selectedSize.getAttribute('data-size')}
Warna: ${selectedColor.getAttribute('data-color')}
Jumlah: ${quantity}

Terima kasih telah berbelanja dengan kami!`);
    });

    // Set default selections (e.g. first size and first color)
    window.addEventListener('load', () => {
      if(sizeButtons.length > 0) {
        sizeButtons[0].click();
      }
      if(colorButtons.length > 0) {
        colorButtons[0].click();
      }
    });
  </script>
</body>
</html>