<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Detail Dress Wanita - E-Commerce</title>
<style>
  @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

  * {
    box-sizing: border-box;
  }

  body {
    margin: 0;
    font-family: 'Poppins', sans-serif;
    background: #fff8f9;
    color: #000000; /* text color black */
    line-height: 1.6;
    padding: 20px;
  }

  .container {
    max-width: 960px;
    margin: 0 auto;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15); /* black shadow */
    overflow: hidden;
    display: flex;
    flex-wrap: wrap;
  }

  .image-section {
    flex: 1 1 400px;
    background: #f0f0f0;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px;
    border-right: 1px solid #cccccc;
    position: relative;
  }

  .image-section img {
    max-width: 100%;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0, 0, 0, 0.3);
    cursor: zoom-in;
    transition: transform 0.3s ease;
  }

  .image-section img:hover {
    transform: scale(1.08);
  }

  .info-section {
    flex: 1 1 400px;
    padding: 30px 40px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .product-title {
    font-size: 2.2em;
    font-weight: 700;
    margin-bottom: 12px;
    color: #000000;
  }

  .product-short-desc {
    font-size: 1rem;
    margin-bottom: 25px;
    color: #222222;
  }

  .price {
    font-size: 2em;
    font-weight: 800;
    color: #000000;
    margin-bottom: 30px;
  }

  .section-label {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.85em;
    margin-bottom: 10px;
    color: #555555;
    letter-spacing: 0.06em;
  }

  .sizes, .colors {
    display: flex;
    gap: 14px;
    margin-bottom: 35px;
    flex-wrap: wrap;
  }

  .size-btn {
    padding: 12px 22px;
    border-radius: 8px;
    border: 2px solid #888888;
    background: #fff;
    cursor: pointer;
    font-weight: 700;
    color: #000000;
    transition: all 0.3s ease;
    min-width: 52px;
    text-align: center;
    user-select: none;
  }

  .size-btn:hover {
    border-color: #000000;
    color: #000000;
  }

  .size-btn.selected {
    border-color: #000000;
    background: #e0e0e0;
    color: #000000;
  }

  .color-circle {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border: 2px solid #bbbbbb;
    cursor: pointer;
    transition: border-color 0.3s ease;
    position: relative;
    user-select: none;
  }

  .color-circle:hover {
    border-color: #000000;
  }

  .color-circle.selected {
    border-color: #000000;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.8);
  }

  /* Restore vibrant color circle backgrounds as requested */
  .color-circle[data-color="pink"] { background-color: #f8bbd0; } /* pink */
  .color-circle[data-color="red"] { background-color: #e91e63; } /* red */
  .color-circle[data-color="cream"] { background-color: #fff3e0; border: 2px solid #fbc02d; } /* cream */
  .color-circle[data-color="purple"] { background-color: #ce93d8; } /* purple */
  .color-circle[data-color="blue"] { background-color: #90caf9; } /* blue */

  .quantity {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 35px;
  }

  .qty-btn {
    font-size: 1.4em;
    border: 2px solid #888888;
    background: #fff;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    cursor: pointer;
    color: #000000;
    user-select: none;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: border-color 0.3s ease, color 0.3s ease;
  }

  .qty-btn:hover {
    border-color: #000000;
    color: #000000;
  }

  .qty-display {
    min-width: 44px;
    text-align: center;
    font-weight: 700;
    font-size: 1.2em;
    color: #000000;
  }

  .add-to-cart-btn {
    background: #000000;
    color: #ffffff;
    border: none;
    padding: 17px 0;
    font-weight: 800;
    font-size: 1.3em;
    border-radius: 12px;
    cursor: pointer;
    transition: background-color 0.3s ease;
    user-select: none;
  }

  .add-to-cart-btn:hover {
    background: #333333;
  }

  .product-desc {
    background: #f0f0f0;
    padding: 24px 36px;
    border-radius: 0 0 12px 12px;
    color: #000000;
    font-size: 1rem;
    line-height: 1.5;
    border-top: 1px solid #cccccc;
    margin-top: 25px;
  }

  .spec-list {
    margin-top: 14px;
    list-style-type: disc;
    padding-left: 22px;
    color: #222222;
  }

  /* Responsive */
  @media (max-width: 750px) {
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
      border-bottom: 1px solid #cccccc;
    }
  }
</style>
</head>
<body>
  <div class="container" role="main" aria-label="Detail produk dress wanita">
    <section class="image-section">
      <img src="https://images.unsplash.com/photo-1555529669-816bd1a814ca?auto=format&fit=crop&w=600&q=80" alt="Dress Wanita Warna Pink" id="product-image" />
    </section>
    <section class="info-section">
      <div>
        <h1 class="product-title" id="product-title">Dress Wanita </h1>
        <p class="product-short-desc" id="product-short-desc">
          Dress wanita berbahan satin halus dengan desain elegan, cocok untuk acara formal dan pesta.
        </p>
        <div class="price" id="product-price">Rp 350.000,-</div>

        <div>
          <div class="section-label">Ukuran</div>
          <div class="sizes" role="list" aria-label="Pilih ukuran dress">
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="S">S</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="M">M</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="L">L</button>
            <button class="size-btn" type="button" role="listitem" aria-pressed="false" data-size="XL">XL</button>
          </div>
        </div>

        <div>
          <div class="section-label">Warna</div>
          <div class="colors" role="list" aria-label="Pilih warna dress">
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="pink" aria-label="Warna Pink"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="red" aria-label="Warna Merah"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="cream" aria-label="Warna Cream"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="purple" aria-label="Warna Ungu"></button>
            <button class="color-circle" type="button" role="listitem" aria-pressed="false" data-color="blue" aria-label="Warna Biru"></button>
          </div>
        </div>

        <div>
          <div class="section-label">Jumlah</div>
          <div class="quantity" aria-label="Pilih jumlah dress">
            <button class="qty-btn" type="button" aria-label="Kurangi jumlah" id="qty-decrease">−</button>
            <div class="qty-display" id="qty-display" aria-live="polite" aria-atomic="true">1</div>
            <button class="qty-btn" type="button" aria-label="Tambah jumlah" id="qty-increase">+</button>
          </div>
        </div>
      </div>

      <button class="add-to-cart-btn" type="button" id="add-to-cart" aria-label="Tambah ke keranjang">Tambah ke Keranjang</button>

      <div class="product-desc" aria-label="Deskripsi lengkap produk">
        <h2>Deskripsi Produk</h2>
        <p>Dress satin elegan dengan bahan lembut yang nyaman dipakai. Desain feminin dan modern cocok untuk berbagai acara spesial Anda.</p>
        <h3>Spesifikasi:</h3>
        <ul class="spec-list">
          <li>Bahan: Satin berkualitas premium</li>
          <li>Warna tersedia: Pink, Merah, Cream, Ungu, Biru</li>
          <li>Ukuran: S, M, L, XL</li>
          <li>Perawatan: Cuci tangan dengan air dingin, hindari pemutih</li>
          <li>Garansi kepuasan pelanggan 30 hari</li>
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

        // Mapping images for demo purposes
        const images = {
          pink: 'data:image/jpeg;base64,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',
          red: 'data:image/jpeg;base64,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',
          cream: 'data:image/jpeg;base64,/9j/4AAQSkZJRgABAQAAAQABAAD/2wCEAAkGBxIQEBUSEBAPFRUVEBUVFRUVEA8QFRAQFRUXFhUVFhUYHSggGBolGxUVITEhJSkrLi4uFx8zODMtNygtLisBCgoKDg0OGhAQGi0dHR8tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tLS0tKy03LS03Lf/AABEIAPgAywMBIgACEQEDEQH/xAAbAAACAwEBAQAAAAAAAAAAAAABBAIDBQAGB//EAEAQAAEDAgMECAIIBQIHAAAAAAEAAhEDIQQSMQVBYXETIjJRgZGhwbHwBhQjQlJy0eEzYoKSwhXxFkNTorKz0v/EABkBAAMBAQEAAAAAAAAAAAAAAAECAwAEBf/EAB4RAQEAAgMBAQEBAAAAAAAAAAABAhEDITESUUEi/9oADAMBAAIRAxEAPwD1IXFFRKmIEoSiVFARRACiijAdmjVUvrd1lKqLpWtuQ2aRJ1RQLpQAUwFhBEIgI5UGAKSGVdBWYV0rlyzL8HTDngHT4wF6SgwAQAAOFl5zZ38Vvj8CvS0lXAmSahUVgVbkxSOIbIuAsOs2HEDvW9XWHie2fncpZK4qwiiApAJRABTyIyis21qCK4p0kCUCFNAoaZBSQUoWgqquqVrahNVUtU1HJCmjgEYRRKwgiFy5BnLly5ZhlcuC5Zl+BH2jefsV6SivN4L+I3n7FekoK3GnmtAVbwrVW9NYBKusXEdorbxAWNiR1io5KTxUCpAIBSCURAUkAjCwLEEVyciKBRXLMipSouB3IZD3hZkaiVqdrwTLmlKv7Xglp4sCKARWFy5FBZnIIrkGcuXLlmXYP+I3mvSUF5vCnrt5r0mH0VuNPMwFW9WBQenyKSxAWNiu0VtV1jYvteCjkrPFKkFEKQSCk1SlBqKzJlBSQVEwKCKCDCFy5FEFT0m7VOVEm7VLT4rAuXBFAwsE2TNKizUyfRJOrZXN7iY9R+6FKu50NbrAjuk7/C58E01oZNr9pV6dMdVj3O7m7p0zE2HxSmCxIqsDgCNxBMlrhqCo4TbLZfTDHfZznJkkOm+ZpaNe8TPko4F7XvqvbMOe3VrmnMGgGx4Qk+t0+WGps2uXIPcAJM7tAXEkmAABc6rJrcP22/mHxXosPVHPlJ+C84xtxPf7xqvSYXRW4yZmGv8A5T6D3Qe7gfRWBB6elhCu5ZGM7XgtquFjYxvW8FHJTHwuFNqACLUgphFAIosmgignSBcigswhcUQuKzKaiTdqnXpN3aQp8UwiuARhDRiWLaXTl1aR6fsX+OVL4PEfawbSMzePeOYJPgQtF9HonNdfrOyumIgg7uYHmsXatHITZxbMgtnNT7ja/j/stlOj43VaWJ2gCTSI7YLXNdT7TSNzhbSdVZgcK2kwMYIA3ST6lI7Jxwqdt2YgWcQBI4kWlaqnhNem5c5eoMJLaTyB1Z0MjMW5mmxEi+hPmnVLoQ6JAOu4G3yE18JhdXZLZlR5PWbABEXJsLAAaNAGgA/VeuwpWPRoNcLWM7pWthrKnF10Tmu7s+1By5iLlWpQpXWLj+14LbrhYuPFx4qOSs8LAqQUYVgCURCBXQiAsy0hBTQhOkguhSQhZnQuIUgucsyh/NJx1k7UCUOqFhomtnBOADW5W3B3CS7WD371kMFwm8WTBibFpHAGWn4hCmxX18AHSQYnQG4aOA3blk4zY9WbFrhuMlvsYT+z8cXBug7I77a+62RlIid3BD07x9LY78wzOA7wBMnfJIutOhswCQHHgDuNltjDt7++PBK7Sa1jMwcdQD3wSB7ra01rGe0tMFSaHWIExOgmx4J57qdRo0aAYadZJ+6N7jyUKdPKDfQ8L/hI9UKEUMxcCIgzExzWxhisF2pPFbmFNgq8RORo01JyjTUyqVOFqwssbaGo8fZbVZY20RceKjkrj4TUlFSSikguCKzGCEFNRVU0UIU4QhBnIEKULnBZi9RKDVN1UoNUBXs1HMJnaA6sjuI948wlWajmn8YIzA6gz4EWPqlpsWRgq3VB56dwH7LSoVjIJP3nDyJ/RZOBwpEsDhw74O6PRa7cI9sTHiHNg+ISqHHVSMp5/ArH208mmWgOMlthO5zT88k+5wytJc0A9mc191oFx+qrx+GLNeHdHz5LN4zqGNy5c7SCN5a8w3uEWCZfjA42IJIgm+o38iq0IC2g+oLgtrBlYsrYwm5V40s61aamVVSVqpSRRVWNtPdzK26yxtpiw5qOSmPhAFFCUQlMkCjKAXSsxsrkSEFXSQIKSCzOQciZ4IEHggyiqkhqnK3gk2alCmWzGi0Rg3lgMl0t/lOXfrNwkqDZI7NjMEgTG660RWZEAVQdx6N3UnvIsR7JafEhhaRknM4WAABjMROvBO4x7KbScgsGm2rmkw4HwhVbNiR+Yj+2W/EFdi2ZoB30z/2ub+qBoWxeJp1rNaBDQW5gHANDm5xH5SB4pPZVMsxjw+mxravVcBfK+w6oizTEgzvbxTVZokAR2XDzt7JxwDmtqxc02u8RDh6pdbPsniaORxadx8xuVS0tqsmHcPn2WamSFa+CpCBJJ8SsdbeB0CpxkzaFOiO71Ku6MdyjSVqpSQvVphY+022Bk68Ft1Vj7VHV/q/VRyUx8ZiIQCIQMkEcyAU0A2bUSpIFW0miuRIQW0yRUSpFAlDTFqyTZqm65SrdUtFY1mYgHQ68t6upsDZDey0GJuLkk698/BL5oP8ASfQj9VJlfr5S156uoAIEyN5ndokyVwhqiA10NtDv390w65aeDx5lh9lnYSoS8yCPtDY7hqPRaLWw4Dvf/i79EIasppPTuHd7mfdaeAvRaPw28FnYxrm1iWNBJkGbWstHZ8gFp3tB8Us9NfEnMzUY3tlv9pj2WUtPB1OvVp8neDhHxafNZ1RsEjinidRW3s/QcliLa2foOSrxp5NWkrlRSV6fIkVVFk7WHV8Vr1Vk7W7HiPipZKTxjqQUUQgKSKARQpWgokKSiuggFBSUUuhEoFEoFAC1dKM1TdbRKMS300WR8/PJU/XRTqhsElwF9ABdXBZ+08OXyQSC1kgiN5/ZT5PFeL0xhK7i9ucQ4yXDeBncG+hC2xZ44Ob6gt9wsSgXl1MvM/ZAeLXEHjo1nyVs1Tcf0Hye0n0S4ny9CuwdM7kD4H/Yo9l7TuV2KZ9oHd7I8iT7qquLIgVqno8Wx257C3xBke6hj2w8/OlvafFS24Ps21B9x4PhofZDGGYduIB9j8G+a09CzoqtrZ+g5LFWxs/QclbD1HJrUT39/puTEJeimAnyLEagWTtYfZnw+IWu9Ze1R9m7l7hSyUxYQRUApBYUgiohTBWCxoFBSUXKyYLoXTwXStuMiXX0KBdwKlvQcgxWsbaFK09/NNV0rS381O+mWIinMjvEeQlCEzREOH5iPb2ScninH6X6LqtPcXDzh3+PqnsR2CR/0nEc8pIUGtGneY8d3qI8VdhmyGg/zMKSKUxibweCrcJClQM02TvYJ8kALQiCmpSz03M72kfos7Z1TpKAB1bLT88wFqsN1kYcdHiqlPc/rt8dfUIUZ+IStfAGw5LJrNhxHH03LQwNYACZ/tPsr4XtDJu0UyEjQrN4+Th7JttUd6a0sScs7ag+zdyT7nhZ+03jo3clLJTF55EKBMCe4IUawcJaZC22XKQUJUpRZpoFEqKukErpXEoIMBKDlyDlmL19ErR380zXKWo71O+mWtEmE7hsM+p1mNkAgm4GplJs19fK69FgRlYGjUC/NLlN02N1GG778ah8jgZkJqk4B9tHQ8c94+C1a9JlS1RtyIzCzv3WZisJ9Xptc6owta8AOJayzrZSCbnlqp3GztSZSrqQgAdxI8BZCqIUmm55n1M+6lUEhZi7gsnbwyPo1hufkPJ2nr8VsUhLY3hK7Vw3S4d7Rrllv5xdvqAhe4aXspjtQRoR8+hCa2ebBZ9CqKuHY8cPI6fH0T+z9Aq8V2lyzVblApoJWgmmqlTc4JLaI+zf+U/BPOSWP7Dvyn4FTyUxeVNxHBV4WjkEAk33xZWBFBk2qarBUpWBqlBUuxbRMmOZbfldVuxrfuua49wcJVvqJ6MFRJVL8RAmDoTa+nAXSL9sMBIII5teD5EIfUbTRaUSsiltqno4nnBj9U3Sx7X9mDbcQTxsh9QdJVjw+Cw6+2G0nlhaTEXmBcT7pvH417ASQwARJzdmbCRukrDxFDpHlxiT3cFLPL8V48Z/WxsvbIqV+jyRAJnNO7ujiF6xtYPbaD46d/ivF/R/BgVS7fljzc0/4laNRr6by5hIPoeY3qdts7UuMl6eppVjq4SPWd/MaLC+klcVi2nFswAkaH7zgNxiyjhvpAMrs7HAgxa4dy3jl6qjDONWrmIIAuJ3km5Rl60XXe28w3Ph/wCIVztFVHW/pHurTpKZi7HQ/gVc5sHmlMYcqZw9YObxQF5fA0RGIwxMAOcBwaSS0+E+i0tiUy2mxru01oBH8wAB9Unjx0WND91RrZ5jq+3qtfDC8bwY5j7p8oW4rrIeabm2vQTQStAJoLotcznJLaA6jvyn4JxyVxIkFSyUwfJKWNrtHaqeYdHmrmbbrAag82x8NVeGCNEOiHcubv8AXTufitv0oeO2xvhITI+kjjfo2/3pc4Udw8lE4ILbz/R/x+PVHZ4DJpU6eabTFUOG+508khWoVqf/AC2ReC2lSI46NnzV+Hw1YAPptfB0I3+B3FatIVR1alIG4FnNtm1J14+S6tOF576/VFy6eBAhM0sayoQH0ZOnVGeRN+I8F6KpRBNsokRYtkk6336fFZeP2bUEllV7iBOU9UzImHWbYR5IaFT/AKfReMwa4CbQXCQJ1B/ZU47BwTkoUnANmz3h26TAhVVMHWnKW1jYGwe8eYso0sTVpnKHHg1wzeQNx4LMW/1B7DAY1pFoOc6G9yZKLcY0z0lNpkyS0Zb8t+vetaljXv6r6LjpIDTAmdWusN6Zo4enAIohsaTTDSO8je2/JLdGmy+xAwvBZMFwBBBEFrXEnU65h5LTx1EKjCtiqASCYc8kDWYaJ77JnE6oKMVmGGYjvun8KyCPEeqi5sOB4qxphx5ygLSzddo72OP9pb/9K6dyQr18tbDz9/pafiWioP8A1FN1bFMCnHMkLPwdfK6CtWqJafNZGIYAZCWmjvpPRmk2oNWP9HfuGoUa+jwe0weDhEH1T7GCrSLCbObE9x3TyMLCw4ilDxBYXMPAg6eqTL3Z55p6/ZuJFVmYa6EfhdvCdXj9jVdHMcc/Zc38Q3Er1lN8j95XRx5fUc2eOr0m4JbEFMPSlcrVsXznLuXZFY4XPMotauZ0qg1GD8yrg1HozwWHT1+PwD3NLmPqNdmuHOdlO4wB6QsbF4OpTGapABdAJcCHHcRv3b1tYfHuj7RpcNM4kEHnon2CnWG51iC1xBkGxlp3LqcTxhZHBNUMc4ANkPGYWME5ptB1mdN69F/o1IUwwUwQLG7Q5wmT1jfyjwSuJxlZkg0abWtaXy0FzWtbLZJtcCN2iOmRwpzm9J4IvdlSCdHExY+O9XVwCHjsuLQAczQ5sy0SPOFmjHVTdrx/S1sayo/WKsgmo6RoNw8NENNtDGYSsGk9M9xsHNDXsF9OHwncsOs52hc6e4l0jwK9U3aZJaatMOLHS1wMESCDrwJUcXTp1QXS0hkuOZhzdkm0cY4W5IWCX2VThx/lY1vkncSk8HjqFIHpXhkkmXWbA46Cydr1Gvbmpua8agtIcD4hTi1K1xYFQddyk6rIgqFN0mBqhRg7RpF/1YtF2YykeTes13o5a9UXSdXEsoN6SqCGjrTHZPfyWd/xlgi3N0xdPBrfPMVrZB1XoMK2bFYmPp5HnMQBNpMWUcL9Jmv/AIIaZNiXtIHMNN/NYP0lruFVzqgdUdlaYaATl4C1hfyKW5ddDJq9vV4QBtw9pB3A6LP230TnOyP6xAc4QQDUFrd5IPpxK8dgvpA5rw1tJzH6lr+o4jkRotig6vUOaoLnfDSI3fITYy0mWcjY2M2HL1lHReT2eHMMug+hHLd5grbwGNgRUfuEHo/vTqYNxpaArYzSNu2o8rOxVYAGCJ7hcrqGHNR781d72EghsUm5YBsC3rRf7w3C5vMnbPOVoa4E/eLgQIgm1u+ByKXLf8hsdf2vJDZ7iSTGpKtZgFu1sM5gLi3qjVwNvJwkKimWnQj4LmvXrrxks6ZwwYHyEfq/D1WsMPOl+V1IYA/gd/b+yGzGnYqi1uVr3DqwQKchxiJIMT7qNba9MiOiLo3HKBbS1/JBcu156LNvHNem2NLXgcJWjSxLHg5XWEadWATGUjcNy5cg0Qxuy2VHAwWuaDIDg3MN02MwRbmUhi9jOBmnlc0xq+49II9eC5ciyFDYr3SHENM2+/mGpMg28VM7DYe1UyDfmDZPKdPIrlyLaZ209i4cgzkfMCCekIE6xOUJPCfRvBU25LPBcSHuFWm6nO5rgT1eEBBchcYP1Yg36GVC1r245zDlLSGGo5uckQWZXCYg2IvO66ztqfRrGUg+vh8Zi8zGEAPhwq7+o1whptGmvqFyW4Q33SGLftNwqUX156gzH6uwwHDQEMudQkNnfQKq9rXVKzsuWQ0s6NwbF+qQDPNcuSSbprldNbZ30F6xBFWx/G1vU3OJGn5dV6fC7Aw9KOtP47szTb7zjfd4LlybGQltNtwtAdXOHCdH0zUbraxarcPsDDNbLHOk/hqBkf0i3oguT+F2rpbNLi4Uazahbqx7TTc3gSLeirxFJ9H+LTc20yIeIBAmW6ajUb1y5H+NYiwvd2KNZ078hA8zotFtOq3I11XIXkiOtWyO1AJFhbf3wFy5BpGhSZTbFMupy0ZiAOjnvcGA6X4qqvs+mbt+rOfO95pjKTMEU94BO5Bclyxmjy2eGcDsMNh3SXuTlMtBJsBN4HmtENIt0lPzIXLlP4x9N95P/9k=',
          purple: 'data:image/jpeg;base64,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',
          blue: 'data:image/jpeg;base64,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',
        };

        img.src = images[color] || images.pink;
        const colorNameMap = {
          pink: 'Pink',
          red: 'Merah',
          cream: 'Cream',
          purple: 'Ungu',
          blue: 'Biru'
        };
        img.alt = `Dress Wanita Warna ${colorNameMap[color] || 'Pink'}`;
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

    // Set default selections (first size and first color)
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

