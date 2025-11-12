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
     .button {
      background: #3498db;
      color: white;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      font-size: 1em;
      margin-right: 10px;
      transition: background 0.3s ease;
     }
    
     button:hover {
      background: #2980b9;
    } 
  </style>
</head>
<body>

    <div class="bg-red-500 text-white px-4 py-2 rounded">
      <button onclick="history.back()">Back</button>
      <button onclick="window.loccation.href='home.php'"></button>
    </div>

  <div class="container" role="main" aria-label="Detail produk pakaian">
    <section class="image-section">
      <img src="https://images.unsplash.com/photo-1526170375885-4d8ecf77b99f?auto=format&fit=crop&w=600&q=80" alt="Kaos anak anak" id="product-image" />
    </section>
    <section class="info-section">
      <div>
        <h1 class="product-title" id="product-title">Kaos anak anak</h1>
        <p class="product-short-desc" id="product-short-desc">
          Kaos berbahan katun berkualitas tinggi dengan desain nyaman dipakai sehari-hari.
        </p>
        <div class="price" id="product-price">Rp 90.000,-</div>

        <div>
          <div class="section-label">Ukuran</div>
          <div class="sizes" role="list" aria-label="Pilih ukuran kaos">
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="S">S</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="M">M</button>
        </div>
        </div>

        <div>
          <div class="section-label">Warna</div>
          <div class="colors" role="list" aria-label="Pilih warna kaos">
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="black" aria-label="Warna Hitam"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="white" aria-label="Warna Putih"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="red" aria-label="Warna Merah"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="blue" aria-label="Warna Biru"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="green" aria-label="Warna Hijau"></button>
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
        <p>Kaos lengan panjang ini cocok untuk dipakai saat santai maupun acara kasual. Bahan katun yang mudah menyerap keringat dan elastis memberikan kenyamanan maksimal sepanjang hari.</p>
        <h3>Spesifikasi:</h3>
        <ul class="spec-list">
          <li>Bahan: 100% Katun Premium</li>
          <li>Warna tersedia: Hitam, Putih, Merah, Biru, Hijau</li>
          <li>Ukuran: S, M, L, XL</li>
          <li>Perawatan: Cuci dengan air dingin, jangan gunakan pemutih</li>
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
          black: 'https://images.tokopedia.net/img/cache/500-square/VqbcmM/2022/4/28/58a1c537-3356-404f-947c-b322ab9fc199.jpg',
          white: 'https://png.pngtree.com/png-clipart/20231001/original/pngtree-isolated-regular-plain-white-t-shirt-png-image_13029518.png',
          red: 'data:image/jpeg;base64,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',
          blue: 'data:image/jpeg;base64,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',
          green: 'https://png.pngtree.com/png-vector/20240628/ourmid/pngtree-dark-green-t-shirt-design-mock-up-template-png-image_12785630.png'
        };

        img.src = images[color] || images.black;
        img.alt = `Kaos Lengan Panjang Warna ${color.charAt(0).toUpperCase() + color.slice(1)}`;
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

