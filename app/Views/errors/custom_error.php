<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Terjadi Kesalahan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8d7da;
            color: #721c24;
            padding: 50px;
        }
        .container {
            background: #f5c6cb;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #f5c2c7;
            max-width: 600px;
            margin: auto;
        }
        h1 {
            margin-top: 0;
        }
        code {
            background: #fff3cd;
            padding: 3px 6px;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Terjadi Kesalahan</h1>
        <p>Maaf, ada masalah saat memuat halaman ini.</p>
        <?php if (isset($message)) : ?>
            <p><strong>Pesan:</strong> <code><?= esc($message) ?></code></p>
        <?php endif; ?>
        <p>Silakan kembali atau hubungi administrator sistem.</p>
    </div>
</body>
</html>
