<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <style>
        .error-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: var(--spacing-xl);
            background: var(--color-gray-50);
        }
        .error-code {
            font-size: 8rem;
            font-weight: 800;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            line-height: 1;
            margin-bottom: var(--spacing-md);
        }
        .error-title {
            font-size: 2rem;
            color: var(--color-gray-900);
            margin-bottom: var(--spacing-md);
        }
        .error-description {
            font-size: 1.25rem;
            color: var(--color-gray-600);
            margin-bottom: var(--spacing-2xl);
            max-width: 500px;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-code">404</div>
        <h1 class="error-title">Halaman Tidak Ditemukan</h1>
        <p class="error-description">
            Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan.
        </p>
        <a href="<?= base_url() ?>" class="btn btn-gradient btn-lg">
            <i class="fas fa-home"></i>
            Kembali ke Beranda
        </a>
    </div>
</body>
</html>
