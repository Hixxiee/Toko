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
      margin: 900;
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
      padding: 60px 80px;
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
        <h1 class="product-title" id="product-title">jaket</h1>
        <p class="product-short-desc" id="product-short-desc">
         Jaket yang berbahan premium dan impor dari luar negeri dengan desain nyaman di pakai sehari-hari.
        </p>
        <div class="price" id="product-price">Rp 120.000,-</div>

        <div>
          <div class="section-label">Ukuran</div>
          <div class="sizes" role="list" aria-label="Pilih ukuran kaos">
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="S">S</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="M">M</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="L">L</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="XL">XL</button>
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
        <p>Jaket Hoodie ini cocok untuk dipakai saat musim dingin,dengan desain dalam hoodie di lenkapi dengan 2 layer kain berbahan 330 GSM yang tidak gerah dan menyerap keringat dan memberikan kenyamanan maksimal sepanjang hari.</p>
        <h3>Spesifikasi:</h3>
        <ul class="spec-list">
          <li>Bahan: 100% 330 GSM</li>
          <li>Warna tersedia: Hitam, Putih, Merah, Biru, Hijau</li>
          <li>Ukuran: S, M, L, XL</li>
          <li>Perawatan:disarankan dicuci manual tanpa mesin cuci agar bahan awet dan tidak melar dan warna tidak lentur</li>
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
          black: 'data:image/jpeg;base64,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',
          white: 'data:image/jpeg;base64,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',
          red: 'data:image/jpeg;base64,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',
          blue: 'data:image/jpeg;base64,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',
          green: 'data:image/jpeg;base64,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'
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

