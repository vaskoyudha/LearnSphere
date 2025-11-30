<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($title) ? e($title) . ' - ' . APP_NAME : APP_NAME . ' - ' . APP_TAGLINE ?></title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Styles -->
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/navbar.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/home.css') ?>">
    
    <?= CSRF::meta() ?>
</head>
<body>
    <?php include APP_PATH . '/views/layouts/navbar.php'; ?>
    
    <main>
        <?php
        // Display flash messages
        if ($success = Session::flash('success')): ?>
            <div class="container mt-4">
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?= e($success) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if ($error = Session::flash('error')): ?>
            <div class="container mt-4">
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?= e($error) ?>
                </div>
            </div>
        <?php endif; ?>
        
        <?= $content ?? '' ?>
    </main>
    
    <?php include APP_PATH . '/views/layouts/footer.php'; ?>
    
    <script src="<?= asset('js/main.js') ?>"></script>
</body>
</html>
