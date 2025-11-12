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
        <h1 class="product-title" id="product-title">Kaos pria</h1>
        <p class="product-short-desc" id="product-short-desc">
          Kaos berbahan katun berkualitas tinggi dengan desain nyaman dipakai sehari-hari.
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

      <button class="add-to-cart-btn" type="submit" name="connect_" id="add-to-cart" aria-label="Tambah ke keranjang">BUY NOW</button>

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
          red: 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxASEBAQEBAPEBASFQ8QEA8QDw8PDw8PFRIWFxURFRUYHSggGBolGxUVITEhJSkrLi4uFx8zODUvNygtLisBCgoKDg0OGhAQFysdHR0tLS0tKy0tLS0tLS0tLS4tLS0tLS0tLS0rLS0tLSstLSsrLS0tMC0tLS0tLS0tLSstK//AABEIAOEA4QMBEQACEQEDEQH/xAAcAAEAAgIDAQAAAAAAAAAAAAAAAwQCBQEGBwj/xABJEAACAgEBBQQGBQYLCAMAAAAAAQIDEQQFEiExQQYHUWETIlJxgZEyobHB0WJyc7LC0hQjJEKCkpOz4eLwQ1NUY4Oio8MXMzX/xAAbAQEAAwEBAQEAAAAAAAAAAAAAAQIDBAUGB//EADwRAQACAQMCAwMKBAMJAAAAAAABAgMEESESMQVBUTJh0QYTFCJxgZGhseFicsHwFiQ0FSMzQkNSU2Px/9oADAMBAAIRAxEAPwD3EAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAQX6yqDhGdlcJTe7XGc4xlOXsxT5vyRG8LRS0xMxG8R3TkqgAABT2jtXT6dReouqpUniPpJxhvPyyRNojvLXFgy5d/m6zbb0hPRqITW9XOE4+1CSkvmiYndS1bVna0bJQqAAAAAAAAAAAAAAAAAAAAAp6/aunoWbrq61+VNJ/Bc2Vm0R3lti02XLO2Osy6btjvU0deVRGeokuX+yrz+c1n6jKc8eXL1cXgeWectorH4z8PzdO1/eBrtQpYsVEeOIU+q175vizC2a0+57Wm8K0uOu/T1T7/AIdnT+0mutt3JzsnKUZJqTlJtPo8viVrO88tNXStccRWIiN+3k7x2V7ydXVCMNRFamCwlOUty5L87DUvjx8zWM8x35cGXwXHmjqpPRP4x+zu2n7yNDJesr4Pwde99cWaRqKPPt4Dqo7bT9/xZz7xdnpcJXSfgqZL7cE/SKKx4Fq/OIj74aHa3eg8OOmow+llsstf0F+JlbU+kPQwfJ6I5zX390fGfg892jtK3UWytvsdk8c28qK5YXRLyRhNptzL3MWHFijoxxERH98tfHaV1c80WWVy8a5zrfx3XxLRvDDN03naaxb7Y3dz2J3i62hRjbKOpilxVvqz+E196Zeue0e9x5/BdNkj6v1J93b8P3d82J3h6G/EbJPTWP8Am2/Qz5WLh88G9c1Z9zw9R4PqMXNY6493w7u2wmpJOLUk+Kaaaa8mbPLmJjiWQQAAAAAAAAAAAAAAAUdr7Wp01bsumorjiPOUn4JFbXisby6NNpcuov0Y43/SHjfaTvF1moslCmb09PKMa21bJflT/DBy3y2t7n0+l8MwYZ2tHXb39vuj4uq21WzblOUpN9ZScpP4sx3etGO/2Q4jpPIbpjCnroKta0Y6rS70JR69Pf0JidpZ5sXXWaodm53cPKa4NeDJt3U00fU2nvC697o18Y/4lXTtPqjcZ+1H+r/iOEdNvX8mEqW+cpPyXAI6J85V72o+rFY9p9W+iyWhhkmK8VYQio8Xxk+XkhPKtK9PM95SLPUhry5UQmK+jc9n9uarTSTounCK51tuVT98Hw+XEtXJavaWGfQ4dRG2Wu/vjv8Ai9Z7J9t6dW1TYlTqfYbe5b5wl+y+PvOzHli/2vk9f4Vk0v1o+tT1+Lthq8oAAAAAAAAAAAADTdpO0NWkhmTUrGvUr6vzfgjPJkikO/Q6DJqrccVjvP8Afm8Z29tq3VO6ycs4TeeiXgl0RwzabTvL7PFp6afF0Y422dX0fGWfmTPZTBzbdvLppY9yKO+ZQel4hG7OLCw2ESxlQs7y4Pr4P3jdXp53hw7UubSCeuI7jsj4oJ6oV79Rjl8yYhlfJsrqp8G+cuKXl4k7sYpPEz5p4Vr4lW9awlUEQ0iIRWNxlhkqTPTO0p1y8CGsIne1ODi2nwnCS4SjKL4ST8eGS0cOe+156Z5iYe2dgO1i1lXo7Wlqqkt9clbDkrI/euj96O7Fk64974vxTw+dLk3r7E9vg7aavLAAAAAAAAAADrPa/tbXo4OMcTva9WHNQ85fgY5MsV4ju9Xw7wy2pnqtxSPP1+x5BtDX2XSlZZJylLjJvxOKZmZ3l9rixVx0itI2iFNJ/wAHtxzlw+vALxvVH/B1XGPmsPHtLmO6tKxSuyRvMN59EQ0343Yaf1uPRElZ35SRlnOCFokjHiDZNPkQtMNXrGsl4cmXZDGfRJsKRPpys6bSuTzLl4ETLamKZnexqJZs8lwHkW5umhwIaw4r+lkhMd2W06voMmFcsb7IddLEEk8bzS+HUV7q57bV29VO69OUN3+bhZ8S2zmtlib1ivk3GztdZRbXqKZbtlb3ovo11i/FNcGRW01neG2p09M+KaW7S9y7J9paddT6Sv1bI4V1La3q5/fF9H1PQpeLRvD4LV6S+mv027eU+reF3KAAAAAAAAdO7adsY6ZSpoalfyclhqr8ZeXQwy5uniO72/DPCpz7ZMsbU9PX9nk2psnbNzsk228tt5bZxzL6+mOIiIiNohzOOIkNHOl4IhMRwg2hH1f6ba9zSLQxvCDUvFSXjgR3LztTZjOzcgl1YJt012TaZYjxIaU7JocyFmGqm1lIQi0z5KUdLl5k/gW3Y/Nb82WYVpciGsREdme/jJC26pUuLZZjWOd0pDRlDmQtC9ZDeRC8w0G1Z+vu9Ir62aV7PN1d977eivp1xJllhjndtapcCj0qzvCbZu1LtJfG+iW7Nc1zjOPWEl1TNKWmOYcGs01M1em8cT+T3Psh2qo19W9D1Lo49LQ360H4rxi+jO2l4tD43WaO+mvtbmJ7T6/u35dxgAAAAAdJ7a9so0qVGnknbxU7E/8A6/yV+V9hz5c23FX0HhXhPzu2XNH1fKPX9v1eV36neeXlt5eX1ficb6yNo4hhCTfQLQz9E3xbCdmdfgRK0Fte9F+K4oQreGr2jYsxiunMvEObNbtCvXLfnnoh2hSk9d/sbOBV1w5g+IS4vfEIlgkAkwS4S4A8mFaCtYZMhYgEw2EHwIaOubVWLZ/D5YNa9nkarjJKPTkyYV+tmbupLK5ZQgyV3qk2JtK3TXRuplu2R5eEl1jJdU/A0i01neHHfBTNSceSOJ/vh752V7R1a6lWQxGyOFbVnMq5fen0Z20vF43h8brdFfS5Om3byn1bsu4wAAA65262jfRpXKmL9Z7s7FzqT6r3+PQyzWmK8PU8JwYs2fbJPbtHr/fp5vG5wcm28vxZwPt6xw5jp0GmyTCRCUFlngSMoRwsshMJao54+PAItPDre0ZfxkvJ4NI7PNz2+sz0K4MiWunjhsKnwKuuGWeIPNzZzCWLCHDAMDGIRDiTAyrRC0QuxZDRqtu0fRkuvD7195ekuHW494i0NZpZF7OPBZfgyjuqliyGkTvCHKySx8212Bte7S3RvpliS4STzu2Q6wkuqLVvNZ3hXUabHqcU48n/AMn1e69mdv062lW18JL1bK39Kufg/FdU+p3UvFo3h8NrNJk0uTov90+sNuXcoAAwuqjOMoSSlGScZRaymnzTE8praazFonaYeVdsezL0rUqk3p5N4fWuT/mP7n5HDlxdPMdn2nhfiUamOm/F4/P3/F1WUzB7UI7JcCRFSuPEEJrLItY6EJY+l3XDP0ZNRT8JdAi0x5ut6yXrz/Ol9prDyss/WlZ0PJlZdOn9lbpZV00lN1C3mTA4A4A4AciBhBZZKI5lMQulsnjBC27HacM1+aw170TXuzzRvSXW28SyuTw18TbyeNv033jtLYVS4Gcu+kpUG0OcIG0NhsHY92quVNEcyfGTfCNcc8ZyfgWrSbTtDn1Opx6bH15PujzmXufZjs7ToqvR1renLDttaW9ZL7ks8Ed1KRSNofEazW5NVk67/dHlDcl3IAAAEWq00LISrsipQknGUX1RExExtK+PJbHaL1naYeL9rdgT0dzTy6p5dNnivZf5SODJjmkvu/D9fXVY9+1o7x/X7GilIzejuwigmE/pIVxdk/ox+bfghHKmW8UrvKhtbXZsoilhb0Z+/qvsLRDlzX+tWvrLS3v1n739pZx5O6/s6PBlbO3Tx9VLpmRLXHKyQ1GEjCGIGWAlFZIKSzrXAiVqwkhw4sLQwpbnPyQVrPVK1qllNEQvMbw6xro4lj4m9ezxdTERfZY0r4FbOjDPC3FFXVEbuwdluzF+unitbtUXiy+Se5D8le1Ly+eC+PHN3HrvEMWkr9bm09o/vtD2rs/sKjR1KqmOOs5vjOyXtSf+sHdWsVjaHxeq1WTU368k/CPsbMs5gAAAAAKO2tlVaqmVNqzF8U19KElykn4lbVi0bS6NNqb6fJGSneHie3Ni26bUOmxcuMJpPdsg+Ul+HQ4L0ms7S+70erpqcfzlPvj0lB6DBm7Isr6zTKcVBrPHhFJuUnjlFLi35E1334Z5vm+iZv2aXWUTjqKq5wnCcIxUoTi4zTcc+snxTw1zNO0S86sxfJjmvMbKeo+k/exCmX2m10EMQbKT3ejhjaiPSviyZVxTvK4VdAwOAM6oZITEIrrOOESra3kjSCqwuCIaR2VrrG+CJZ2tvxC3pPViRLWkbQzy5e4hZo76t65+7JrE7VeXkp159vcmjBLnwS69CJbVrs772L7A2apRv1O9VpnhxjxjbevFezHz5vp4m2PBvzZ5Gv8AGa4t8eDm3r5R8f0evaLSV01xqqhGuuCxGEVhJHXEbcQ+Vve17Ta07zKclQAAAAAAAA123Nj1aqvcsXFcYTx60JeK/ApekWjaXVpNXk01+un3x6vHNo7D1sNVHSupytm8VtZVdkfbUukV18DinFbq6X2dPE9POD56J4jvHnv6PS+x3Y2vRJ22SV2qksStxiNcfYri+S5ZfN4+B2Y8cUfJ6/xHJqrc8V8oeSdo4/y7W6ixre9LdGC90nHP1I47zvaX1ujxxTDS38Mbfg6lN5l72S57c2bzG7UZ+b1fZoq6HqybMcHqulXS4CHKQSk1EtyOOrIhN56YUq1niSxr6pUg0ZWvgiE2nhDGJKkQs1MhrCzjESF2w7Ldj1r6dVZVPc1VE4Kveb9FZCUG3XLwy19LodWOnVSXzXiGtnTaqlvLbn8XcOx/dnGuUdRtDdttTUoaaLzTU1yc3/tJcvJeZrjwxXmXka/xW+eZrTir0hG7yAAAAAAAAAAAAcYXPr4gcgfO3bL1dTql/wA67+8Z51val9/jt/lafyx+jrmlrzNEz2ZYa9V232m92uKKV7u/PO1UGhjwEq4I2qsshu4An08epErVVNoWccExDDNblxBcEFq9mZCzi3oSWYgTUcyJWqtWv1SGkvQe5mGIa38+n57j/E7tN2l8b8oeM1I939XpB0PngAAAAAAAAAAAAAAD547fL+Walf8ANt/XZwW9uX3eHnS4v5Y/RpNnQ9ZFLOjTV5WNuS4xQqtqp7Q50yxFES1xxtVMQu4QFqHBNvoQu0zlvTyX7Q4t+q62irpcpgcTYJcICSt8SF691x8SGj0ruerxp9VLxvx8FVD8Tu03svivlDO+piPSP6y7+dDwQAAAAAAAAAAAAAAD557fP+W6n9Lb+szz7e3L7vB/pcX8sNXsiHrFLOzTxwh2vLNuCa9mWone8Qs1cirpr2ZsLMqo5eAmGe0LMR3V4EQjJO1Wq0i5svLlwx5rZV0iA53W2DaXMlgJnhzp454kSmnK9DkQ1el9z9qel1C6x1Es/GuB36f2HxHj8f5mJ93xd9N3hgAAAAAAAAAAAAAAHzr2znva7Vfprl/3s8+/tS+903+nxx/DH6K2yI8W/Azl3YezW6h71z95fycd56sq9HkUdkdnIStaZYTkyJXjiGuttc999C0Q5rW6omUOjfAmyuCeFr0y6plW/XDOF2eURstFt/Jk28hO/KCx5lhBnPM7QtyagkupXu23isbMqLM73uGy0S9B7krsw10fCyqWPfGS/ZO7T9nxfj3OWs+6f1emnQ8EAAAAAAAAAAAAAAA+eu0eP4Xqv01/95I82/tS/RNLEfMY/wCWv6INFhRk/BMo6o4ho9Pxm2aT2efi5vMr8ORR2x2ZxWWEwz2lbuwUVzYrG8ozX6aqdccVMt5sojbGw0i4CUYey1WuJVvEcpZz3U/EhaZ2Q6qTWPFomFMk7JNHVurfkRMrY69MbyqSt37GW22hj19d12eIQfiyveXRb6tXdu427+N1sPGNMvlKS+87cHm+P8ajik/b/R66dDwAAAAAAAAAAAAAAAD5z23bnV6j9Ld/eSPNv3l+i6f/AIdI/hr+kId7FNj+BWO7e87UlraFuxz4lpcmOOmu63UvVKuqvZPpV63uEr17tfrbN+zHRFo4hx5bdd9li2OK2RHd0XjbGg030SZZ4ey7pY9fArLoogb37EuiY7Qz36r7JtRDMl5EQveN7Qr7Q1WFuotWGOoy7RtCHZ0OORZXTR5rGrszwIiG2a3Gzt/cnbjX3R9rTzf9Wyv8Trwd3zHjEf7mJ9J/pL2w6XzYAAAAAAAAAAAAAAB81bSlnU3+dln6zPNs/RMPase6P0Z6qOK1Dq+LKw6MkfV2a25/RiWhy37xVac8JIq6ZnaEu9uVyk+b5DvKZnppMqOiry8vqWtLmwV3ndc13CGCte7ozcUVdP8ARJlli9leT3a2/Er5uj2aodBHmyZUwx5udZZuoQZbdMNO3vM0eZMzey7VJpcCku2kzWvBGHNsJiszE2l2rufvUdqxXt1Xw/Vl+ydGH2nz/i3OCfdMf1e8nW+ZAAAAAAAAAAAAAAYWyxGT8E39QTWN52fMtk83Tl4yk/rPNl+iY+LbJZ5bKt7bzLXyfrl/Jxz7a9TDLKOqld5Y7TsziK5E1U1E77VT6Cnr4ETLbFXaFfaNmcomrHPbfhjp45whKcccRC3tB8IwRENMvbZlRHESJXrG0NTtC/LwaVh5+pybzsw01YmVcNPNZwVdLK6XqMR3WyTtjbTu1nu7U0k/Gbh/WhJfgb45+vDxNbi6tLe3p8X0Ydj5IAAAAAAAAAAAAABV2pZu0XS9muyXyg2RbtLXDHVkrHrMfq+Z636zZ50v0CvtStp8GVdHk19MczLz2cVI6rtpJKK4szd87RCmo79iS5It2hz7dd+PJf1VirhjqVjmW+S0Uq0yecs0cMTvvLZbMr45fQpLrwxxu5t9aYWnmzDW3bscCI3VzZIpVpU8s1eT7Vl+lGcu+kcFkgWsXv1CY7mSfqNl2Us9HqtHPw1Gnb93pY5+rJas7Xhhnx76TJH8M/o+kj0HwQAAAAAAAAAAAAADUdr7dzZ+tl4UX497raX2lMnsy69BXq1OOP4o/V84wfE4JfcVnlab9VlXRPsq+k4NstLDDG07rFkd7nnJDaa9S/pdPGCz18Sszu1rSKw1G0NRvS8kXrDiz36p2RVrJMopG7c0Q3YebM5d9a9NUE5KKbZPdSZisby0mqvc5cDSI2eVmyzktwz09WOYmVsNOeVpPBR19nGMslWY3lnZXwwiIaWpvG0Ja5uGJLnBqS98Xn7hvzutNN6TX1jZ9Maa1ThCa5SjGS9zWT035vaNpmEoQAAAAAAAAAAAAB13vDnjZms86935yS+8zy+xLv8ADI31dPtfP0K3zOGZfaVrMcpZPgQ2t2ZbPjxFjDC7CjMk+nUru36ed2G1NRuxwupNYZ58nTVo+bNHmxvMr+hryylndgq2VrwijqmdoaLV2uct1cjWI2eXmvOS3TCxp9GorL5kTZtjwRSN5RxeWwrWd5lI0Q0YNEqTE+SaMirWJcyQaPoPsVqfSbO0c+voa4v3xW6/sPRpO9Yfnuup0ai9ffLdl3KAAAAAAAAAAAAB1jvJ/wDzdQvH0S/8sTLN7EvT8HjfWUj7f0l4dbXhHA+5tXaEEyWcrGig0s4IlrijaFuNjxyKtd2u18W3ll4cmeu6mocS27CKctvoasLLx8zOXfjrtCHaNjfBNfMmrPPMzG0INFTFcW1kmZZ4Mdaxus2tY4P7SG99tmujzLOKPaSut+XzIa9MuVWwdMuXW/8ATC3RLmOeqfwCazMcTD27up1G9s2Ec5ddl0H5Jzcl9UjtwT9R8Z41Tp1dp9YifydxNnkgAAAAAAAAAAAAaDtzoLb9FZVTFyscqmoppNpWRb58ORnlrNq7Q9HwrPjwaqt8k7RG/wCjynU9iNpvlpZ/2lP7xyRhv6Pqr+MaOe2T8p+DGjsDtN4zp5L320r9on5m/ozjxjRx/wA8z90thT3e7R/3da8pXR+4fR7p/wBvaOPO0/d+6X/442g/+GXvvn90GT9Hupb5QaTyi34R8WFndZr5Y/jNGv8Aq3P/ANZaNPb1c+Tx7TW7Vt+XxS0d0Op5z1Wnj5Rrsn9baLfR59XLPjtInjH+f7NzV3VrdSlq5f0aV98iPo0eq0/KTJ2jHH4ygs7o03w1svjQv3ifo8erOflBkn/px+MkO6NLg9bL4aeP7xP0ePVH+IcsRtFK/muU91GmUcT1OplL2oqmC+Ti/tH0evqr/iHUf9tfz+Knd3P1ZzDWWrylVCX2ND6PHqivjuTfeaR+aOXdLPprV8aP8xX6N73RHyinzx/n+zFd0tn/ABkP7B/vD6N70x8ov/V+f7JId00uusXwo/zD6N7yflHPlij8f2ZS7pfDWP8AsF+8Po3vV/xFb/xx+LtvYvs09BVZU7fS79npM7m5j1UsYy/A2x06I2eT4hrfpeSL9PTtGzsJo4QAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAB//2Q==',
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

      // Ambil data produk
      const nama_produk = document.getElementById('product-title').textContent;
      const harga = 120000; // Atau ambil dari elemen harga
      const ukuran = selectedSize.getAttribute('data-size');
      const warna = selectedColor.getAttribute('data-color');
      // quantity sudah ada di variabel quantity

      // Kirim ke backend
      fetch('item/add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({
          nama_produk,
          harga,
          ukuran,
          warna,
          jumlah: quantity
        })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Produk berhasil ditambahkan ke keranjang!');
        } else {
          alert('Gagal menambah ke keranjang: ' + (data.message || 'Unknown error'));
        }
      });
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

