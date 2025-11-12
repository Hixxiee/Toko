<?php
session_start();
header('Content-Type: application/json');

// Koneksi ke database
$conn = new mysqli("localhost", "root", "", "toko_skilat");
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Koneksi database gagal']);
    exit;
}

// Ambil data dari request
$data = json_decode(file_get_contents("php://input"), true);

// Contoh user_id dari session, fallback ke 1 jika belum login
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1;

$nama_produk = $data['nama_produk'] ?? '';
$harga = $data['harga'] ?? 0;
$ukuran = $data['ukuran'] ?? '';
$warna = $data['warna'] ?? '';
$jumlah = $data['jumlah'] ?? 1;

// Validasi sederhana
if (!$nama_produk || !$ukuran || !$warna || !$jumlah) {
    echo json_encode(['success' => false, 'message' => 'Data tidak lengkap']);
    exit;
}

// Simpan ke tabel cart
$stmt = $conn->prepare("INSERT INTO cart (user_id, nama_produk, harga, ukuran, warna, jumlah) VALUES (?, ?, ?, ?, ?, ?)");
$stmt->bind_param("isisss", $user_id, $nama_produk, $harga, $ukuran, $warna, $jumlah);

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal simpan ke database']);
}
$stmt->close();
$conn->close();
?>

<script>
// ...existing code...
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
// ...existing code...
</script>