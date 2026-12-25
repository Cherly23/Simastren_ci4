<?php
$basePath = rtrim(str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php'))), '/');
$homeUrl  = ($basePath === '' ? '' : $basePath) . '/';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="<?= esc($homeUrl) ?>assets/img/favicon.svg">
    <title>404 - Halaman Tidak Ditemukan | SIMASTREN</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: #f3f4f6;
            color: #374151;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
            padding: 40px 32px;
            text-align: center;
        }
        .brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #2d6a4f;
            font-weight: 700;
            letter-spacing: 0.04em;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 24px;
        }
        .brand span.icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #2d6a4f;
            color: #fff;
            font-size: 18px;
        }
        .code {
            font-size: 72px;
            line-height: 1;
            font-weight: 800;
            color: #2d6a4f;
            margin: 0;
        }
        h1 {
            font-size: 20px;
            margin: 16px 0 8px;
            color: #111827;
        }
        p {
            margin: 0 0 8px;
            font-size: 14px;
            line-height: 1.6;
            color: #6b7280;
        }
        .detail {
            margin: 18px 0 0;
            padding: 12px 14px;
            border-radius: 8px;
            background: #f9fafb;
            border: 1px dashed #d1d5db;
            font-size: 12.5px;
            color: #4b5563;
            text-align: left;
            word-break: break-word;
        }
        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-top: 26px;
        }
        .btn {
            display: inline-block;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.15s ease, color 0.15s ease;
        }
        .btn-primary { background: #2d6a4f; color: #fff; }
        .btn-primary:hover { background: #245741; }
        .btn-outline { border: 1px solid #d1d5db; color: #374151; background: #fff; }
        .btn-outline:hover { background: #f9fafb; }
        .footer { margin-top: 28px; font-size: 11.5px; color: #9ca3af; }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand"><span class="icon">&#128214;</span> SIMASTREN</div>

        <p class="code">404</p>
        <h1>Halaman tidak ditemukan</h1>
        <p>Halaman yang Anda cari tidak ada, sudah dipindahkan, atau alamatnya salah tulis.</p>

        <?php if (ENVIRONMENT !== 'production' && ! empty($message)): ?>
            <div class="detail"><?= nl2br(esc($message)) ?></div>
        <?php endif; ?>

        <div class="actions">
            <a class="btn btn-primary" href="<?= esc($homeUrl) ?>">Kembali ke Dashboard</a>
            <a class="btn btn-outline" href="<?= esc($homeUrl) ?>login">Halaman Login</a>
        </div>

        <div class="footer">SIMASTREN &mdash; Sistem Informasi Manajemen Santri</div>
    </main>
</body>
</html>
