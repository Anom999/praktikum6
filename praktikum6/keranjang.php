
<?php
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

$judulHalaman = "Keranjang";
$halamanAktif = "keranjang.php";

$keranjang = $_SESSION["keranjang"] ?? [];

$jumlahJenisProduk = count($keranjang);

$totalBelanja = 0;

foreach ($keranjang as $kode => $jumlah) {
    $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
    $totalBelanja += $hargaAkhir * $jumlah;
}

$potongan = diskonBelanja($totalBelanja);
$totalBayar = $totalBelanja - $potongan;

require __DIR__ . '/includes/header.php';
?>

<h1 class="text-3xl font-bold mb-6">Keranjang Belanja</h1>

<?php if (empty($keranjang)): ?>

    <div class="bg-white rounded-xl shadow p-6 text-center">
        <p class="text-slate-500 mb-4">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 font-semibold">Kembali ke Katalog</a>
    </div>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-6">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b text-sm text-slate-500">
                    <th class="py-2">Produk</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($keranjang as $kode => $jumlah): ?>
                    <?php
                    $hargaAkhir = hargaSetelahDiskon($produk[$kode]["harga"], $produk[$kode]["diskon"]);
                    ?>
                    <tr class="border-b">
                        <td class="py-2"><?= $produk[$kode]["ikon"] ?> <?= $produk[$kode]["nama"] ?></td>
                        <td class="text-center">
                            <form action="keranjang-aksi.php" method="post" class="inline-flex items-center gap-2">
                                <input type="hidden" name="kode" value="<?= $kode ?>">
                                <button name="aksi" value="kurangi" class="px-2 bg-slate-200 rounded">-</button>
                                <?= $jumlah ?>
                                <button name="aksi" value="tambah" class="px-2 bg-slate-200 rounded">+</button>
                            </form>
                        </td>
                        <td class="text-right"><?= formatRupiah($hargaAkhir * $jumlah) ?></td>
                        <td class="text-right">
                            <form action="keranjang-aksi.php" method="post">
                                <input type="hidden" name="kode" value="<?= $kode ?>">
                                <button name="aksi" value="hapus" class="text-red-600 text-sm pl-3">Hapus</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <div class="mt-4 space-y-1">
            <p class="flex justify-between">
                <span>Jumlah jenis produk</span>
                <span><?= $jumlahJenisProduk ?> jenis</span>
            </p>

            <p class="flex justify-between">
                <span>Total belanja</span>
                <span><?= formatRupiah($totalBelanja) ?></span>
            </p>

            <p class="flex justify-between text-red-600">
                <span>Diskon belanja</span>
                <span>- <?= formatRupiah($potongan) ?></span>
            </p>

            <p class="flex justify-between text-xl font-bold border-t pt-2">
                <span>Total bayar</span>
                <span><?= formatRupiah($totalBayar) ?></span>
            </p>
        </div>

        <form action="keranjang-aksi.php" method="post" class="mt-4">
            <button name="aksi" value="kosongkan" class="text-sm text-slate-500 underline">Kosongkan keranjang</button>
        </form>
    </div>

<?php endif; ?>

<?php require __DIR__ . '/includes/footer.php'; ?>
