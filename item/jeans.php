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
        <h1 class="product-title" id="product-title">Celana Jeans</h1>
        <p class="product-short-desc" id="product-short-desc">
          Celana Jeans yang berbahan berkualitas tinggi dengan desain nyaman dipakai sehari-hari.
        </p>
        <div class="price" id="product-price">Rp 250.000,-</div>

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
        <p>Celana Jeans ini cocok untuk dipakai saat santai maupun acara kasual. Bahan yang adem dan elastis memberikan kenyamanan maksimal sepanjang hari.</p>
        <h3>Spesifikasi:</h3>
        <ul class="spec-list">
          <li>Bahan: 100% Kain Premium</li>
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
          black: 'https://niagatani.id/public/uploads/all/YcJNPufzHcgc49grdWLEYSIRCfjcHZDH4b0MyXVF.jpg',
          white: 'data:image/jpeg;base64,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',
          };

        img.src = images[color] || images.black;
        img.alt = `Celana Jeans Warna ${color.charAt(0).toUpperCase() + color.slice(1)}`;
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

