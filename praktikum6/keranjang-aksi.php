
<?php
require_once __DIR__ . '/includes/awal.php';

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

$keranjang = $_SESSION["keranjang"] ?? [];

switch ($aksi) {
    case "checkout":

        if (empty($keranjang)) {
            aturFlash("Keranjang masih kosong.", "gagal");
            pindahKe("keranjang.php");
        }

        $totalBelanja = 0;
        $daftarNota = [];

        foreach ($keranjang as $kodeProduk => $jumlah) {

            if (!isset($produk[$kodeProduk])) {
                aturFlash("Produk tidak ditemukan.", "gagal");
                pindahKe("keranjang.php");
            }

            $hargaAkhir = hargaSetelahDiskon(
                $produk[$kodeProduk]["harga"],
                $produk[$kodeProduk]["diskon"]
            );

            $subtotal = $hargaAkhir * $jumlah;
            $totalBelanja += $subtotal;

            $daftarNota[] = [
                "nama" => $produk[$kodeProduk]["nama"],
                "jumlah" => $jumlah,
                "harga" => $hargaAkhir,
                "subtotal" => $subtotal
            ];
        }

        $potongan = diskonBelanja($totalBelanja);
        $totalBayar = $totalBelanja - $potongan;

        $_SESSION["nota"] = [
            "daftar" => $daftarNota,
            "totalBelanja" => $totalBelanja,
            "potongan" => $potongan,
            "totalBayar" => $totalBayar,
            "tanggal" => date("d-m-Y H:i:s")
        ];

        $_SESSION["keranjang"] = [];

        aturFlash("Checkout berhasil. Terima kasih sudah berbelanja.");

        pindahKe("nota.php");

    case "tambah":
    case "kurangi":
    case "hapus":

        if (!isset($produk[$kode])) {
            aturFlash("Produk tidak ditemukan.", "gagal");
            pindahKe("keranjang.php");
        }

        if ($aksi === "tambah") {
            $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

            if ($jumlahBaru > $produk[$kode]["stok"]) {
                aturFlash("Stok " . $produk[$kode]["nama"] . " tidak mencukupi.", "gagal");
            } else {
                $keranjang[$kode] = $jumlahBaru;
                aturFlash($produk[$kode]["nama"] . " ditambahkan ke keranjang.");
            }

        } elseif ($aksi === "kurangi") {
            if (isset($keranjang[$kode])) {
                $keranjang[$kode]--;

                if ($keranjang[$kode] <= 0) {
                    unset($keranjang[$kode]);
                }
            }

        } elseif ($aksi === "hapus") {
            unset($keranjang[$kode]);
            aturFlash($produk[$kode]["nama"] . " dihapus dari keranjang.");
        }

        break;

    case "kosongkan":
        $keranjang = [];
        aturFlash("Keranjang dikosongkan.");
        break;

    default:
        aturFlash("Aksi tidak dikenali.", "gagal");
        break;
}

$_SESSION["keranjang"] = $keranjang;

pindahKe("keranjang.php");
