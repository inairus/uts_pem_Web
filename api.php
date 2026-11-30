<?php
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

$method = $_SERVER["REQUEST_METHOD"];

if ($method === "OPTIONS") {
    http_response_code(200);
    exit;
}

$fileData = __DIR__ . "/data_crud.json";

$dataAwal = [
    [
        "id" => 1,
        "judul" => "Peluncuran Biji Kopi Single Origin Jawa Barat",
        "kategori" => "Produk Baru",
        "tanggal" => "1 November 2026",
        "ringkasan" => "PT. Kopi Pilihan menghadirkan varian biji kopi arabika pilihan hasil panen petani lokal dataran tinggi Parahyangan.",
        "konten" => "PT. Kopi Pilihan resmi memperkenalkan lini biji kopi single origin terbaru dengan proses sangrai medium untuk menjaga cita rasa alami buah dan karamel. Produk ini sudah tersedia untuk pemesanan mitra kedai maupun pelanggan ritel."
    ],
    [
        "id" => 2,
        "judul" => "Pembukaan Gerai & Roastery Baru di Bandung",
        "kategori" => "Ekspansi Bisnis",
        "tanggal" => "10 Oktober 2026",
        "ringkasan" => "Memperluas jangkauan layanan dengan membuka pusat sangrai dan ruang seduh baru di kawasan pusat kota Bandung.",
        "konten" => "Untuk memenuhi permintaan pasar yang terus meningkat, PT. Kopi Pilihan membuka fasilitas roastery modern yang dilengkapi ruang edukasi seduh manual bagi komunitas kopi dan calon mitra usaha."
    ],
    [
        "id" => 3,
        "judul" => "Program Kemitraan Kedai Kopi enakeun 2026",
        "kategori" => "Kemitraan",
        "tanggal" => "5 Oktober 2026",
        "ringkasan" => "Membuka peluang kerja sama pasokan bahan baku, pelatihan barista.",
        "konten" => "Melalui program kemitraan ini, PT. Kopi Pilihan mendukung pelaku UMKM kuliner mendapatkan pasokan biji kopi segar secara berkala beserta pendampingan standar penyeduhan dan manajemen stok."
    ]
];

if (!file_exists($fileData)) {
    file_put_contents($fileData, json_encode($dataAwal, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

$items = json_decode(file_get_contents($fileData), true);
if (!is_array($items)) {
    $items = $dataAwal;
}

$input = json_decode(file_get_contents("php://input"), true);

if ($method === "GET") {
    if (isset($_GET["id"])) {
        $idCari = (int) $_GET["id"];
        foreach ($items as $item) {
            if ((int) $item["id"] === $idCari) {
                echo json_encode([
                    "status" => "success",
                    "data" => $item
                ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
                exit;
            }
        }
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Data dengan ID $idCari tidak ditemukan"
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    echo json_encode([
        "status" => "success",
        "total" => count($items),
        "data" => $items
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === "POST") {
    if (!$input || empty($input["judul"]) || empty($input["kategori"]) || empty($input["tanggal"])) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "Field judul, kategori, dan tanggal wajib diisi"
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    $maxId = 0;
    foreach ($items as $item) {
        if ((int) $item["id"] > $maxId) {
            $maxId = (int) $item["id"];
        }
    }

    $dataBaru = [
        "id" => $maxId + 1,
        "judul" => $input["judul"],
        "kategori" => $input["kategori"],
        "tanggal" => $input["tanggal"],
        "ringkasan" => isset($input["ringkasan"]) ? $input["ringkasan"] : "",
        "konten" => isset($input["konten"]) ? $input["konten"] : ""
    ];

    $items[] = $dataBaru;
    file_put_contents($fileData, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    http_response_code(201);
    echo json_encode([
        "status" => "success",
        "message" => "Data berhasil ditambahkan",
        "data" => $dataBaru
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === "PUT") {
    $idTarget = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($input["id"]) ? (int) $input["id"] : 0);

    if ($idTarget <= 0 || !$input) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "ID dan data pembaruan wajib dikirim"
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    foreach ($items as $index => $item) {
        if ((int) $item["id"] === $idTarget) {
            $items[$index]["judul"] = isset($input["judul"]) ? $input["judul"] : $item["judul"];
            $items[$index]["kategori"] = isset($input["kategori"]) ? $input["kategori"] : $item["kategori"];
            $items[$index]["tanggal"] = isset($input["tanggal"]) ? $input["tanggal"] : $item["tanggal"];
            $items[$index]["ringkasan"] = isset($input["ringkasan"]) ? $input["ringkasan"] : $item["ringkasan"];
            $items[$index]["konten"] = isset($input["konten"]) ? $input["konten"] : $item["konten"];

            file_put_contents($fileData, json_encode($items, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

            echo json_encode([
                "status" => "success",
                "message" => "Data ID $idTarget berhasil diperbarui",
                "data" => $items[$index]
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            exit;
        }
    }

    http_response_code(404);
    echo json_encode([
        "status" => "error",
        "message" => "Data dengan ID $idTarget tidak ditemukan"
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

if ($method === "DELETE") {
    $idTarget = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($input["id"]) ? (int) $input["id"] : 0);

    if ($idTarget <= 0) {
        http_response_code(400);
        echo json_encode([
            "status" => "error",
            "message" => "ID wajib dikirim untuk menghapus data"
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    $ditemukan = false;
    $sisaData = [];
    foreach ($items as $item) {
        if ((int) $item["id"] === $idTarget) {
            $ditemukan = true;
        } else {
            $sisaData[] = $item;
        }
    }

    if (!$ditemukan) {
        http_response_code(404);
        echo json_encode([
            "status" => "error",
            "message" => "Data dengan ID $idTarget tidak ditemukan"
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        exit;
    }

    file_put_contents($fileData, json_encode(array_values($sisaData), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

    echo json_encode([
        "status" => "success",
        "message" => "Data ID $idTarget berhasil dihapus"
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

http_response_code(405);
echo json_encode([
    "status" => "error",
    "message" => "Method tidak diizinkan"
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);