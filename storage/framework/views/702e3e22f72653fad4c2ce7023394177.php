<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Адмін-панель'); ?> — Flowers Ukraine</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>
<div class="admin-layout">
    
    <aside class="admin-sidebar">
        <div class="admin-sidebar-logo">
            🌸 Flowers <span>Ukraine</span><br>
            <small style="font-size:11px;opacity:0.6;font-weight:400;">Адмін-панель</small>
        </div>
        <nav class="admin-nav">
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="<?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                📊 Дашборд
            </a>
            <a href="<?php echo e(route('admin.products.index')); ?>" class="<?php echo e(request()->routeIs('admin.products*') ? 'active' : ''); ?>">
                🌺 Товари
            </a>
            <a href="<?php echo e(route('admin.promotions.index')); ?>" class="<?php echo e(request()->routeIs('admin.promotions*') ? 'active' : ''); ?>">
                🏷️ Акції
            </a>
            <a href="<?php echo e(route('admin.messages.index')); ?>" class="<?php echo e(request()->routeIs('admin.messages*') ? 'active' : ''); ?>">
                ✉️ Повідомлення
                <?php $unread = \App\Models\Message::where('is_read', false)->count(); ?>
                <?php if($unread > 0): ?>
                    <span class="badge-count"><?php echo e($unread); ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('home')); ?>" target="_blank" style="margin-top:20px;border-top:1px solid rgba(255,255,255,0.1);padding-top:20px;">
                🌐 На сайт ↗
            </a>
        </nav>
        <div style="padding:16px 20px;border-top:1px solid rgba(255,255,255,0.1);">
            <form method="POST" action="<?php echo e(route('admin.logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="btn btn-sm" style="background:rgba(255,255,255,0.1);color:rgba(255,255,255,0.8);width:100%;">
                    🚪 Вийти
                </button>
            </form>
        </div>
    </aside>

    
    <div class="admin-main">
        <div class="admin-topbar">
            <h1><?php echo $__env->yieldContent('page_title', 'Дашборд'); ?></h1>
            <div style="font-size:13px;color:#888;">
                Адміністратор
            </div>
        </div>
        <div class="admin-content">
            <?php if(session('success')): ?>
                <div class="alert alert-success" style="margin-bottom:16px;">✅ <?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger" style="margin-bottom:16px;">❌ <?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>
</div>
</body>
</html>
<?php /**PATH C:\OSPanel\home\flowers\resources\views/layouts/admin.blade.php ENDPATH**/ ?>