<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dompet Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f3f3f9; }
        .samping { background: #fff; width: 240px; }
        @media (min-width: 992px) { .samping { min-height: 100vh; position: sticky; top: 0; height: 100vh; } }
        .merek { background: linear-gradient(120deg, #a8649f, #ec407a); color: #fff; font-weight: 700; padding: 26px; font-size: 1.1rem; }
        .menu a { display: block; padding: 14px 26px; color: #333; text-decoration: none; }
        .menu a:hover { background: #f3f3f9; }
        .card { border: 0; box-shadow: 0 4px 16px rgba(60,60,120,.08); }
        .kartu { color: #fff; border-radius: 10px; padding: 24px; text-shadow: 0 1px 3px rgba(0,0,0,.25); }
        .kartu h4 { font-weight: 700; margin: 6px 0 0; }
        .w0 { background: linear-gradient(135deg, #3b86e6, #1fd6f9); }
        .w1 { background: linear-gradient(135deg, #ff9a9e, #ff5c8a); }
        .w2 { background: linear-gradient(135deg, #ff8a4c, #ffb776); }
        .w3 { background: linear-gradient(135deg, #5b86ff, #2355ff); }
        .w4 { background: linear-gradient(135deg, #8148f5, #7d8cff); }
        .w5 { background: linear-gradient(135deg, #b66bd6, #f0609e); }
        .w6 { background: linear-gradient(135deg, #8ea6ff, #24459f); }
        .w7 { background: linear-gradient(135deg, #e99be0, #6b6cf5); }
        .table-responsive { background: #fff; border-radius: 10px; padding: 8px 16px; }
    </style>
</head>
<body>
<div class="d-lg-flex">
    <aside class="samping offcanvas-lg offcanvas-start" tabindex="-1" id="menu">
        <div class="d-block w-100">
            <div class="merek">Dompet Mahasiswa</div>
            <nav class="menu pt-2">
                <a href="<?= site_url() ?>">Dashboard</a>
                <a href="<?= site_url() ?>#transaksi">Data Transaksi</a>
                <a href="<?= site_url('transaksi/tambah') ?>">Tambah Transaksi</a>
            </nav>
        </div>
    </aside>
    <main class="flex-grow-1 p-3 p-lg-4" style="min-width: 0">
        <button class="btn btn-light d-lg-none mb-3" data-bs-toggle="offcanvas" data-bs-target="#menu">&#9776; Menu</button>
