<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вхід в адмін-панель — Flowers Ukraine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div style="font-size:48px;margin-bottom:12px;">🌸</div>
        <h1>Flowers Ukraine</h1>
        <p>Адмін-панель. Введіть пароль для входу.</p>

        <?php if($errors->any()): ?>
            <div class="alert alert-danger" style="margin-bottom:16px;text-align:left;">
                <?php echo e($errors->first()); ?>

            </div>
        <?php endif; ?>

        <form method="POST" action="<?php echo e(route('admin.login.post')); ?>">
            <?php echo csrf_field(); ?>
            <div class="form-group" style="text-align:left;">
                <label for="password">Пароль</label>
                <input type="password" id="password" name="password"
                       class="form-control" placeholder="Введіть пароль" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary btn-block" style="margin-top:8px;">
                Увійти
            </button>
        </form>
        <p style="margin-top:20px;font-size:12px;color:#aaa;">
            Пароль за замовчуванням: <code>admin123</code><br>
            Змініть у <code>.env</code> → <code>ADMIN_PASSWORD</code>
        </p>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\OSPanel\home\flowers\resources\views/admin/login.blade.php ENDPATH**/ ?>