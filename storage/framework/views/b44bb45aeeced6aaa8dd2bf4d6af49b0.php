<?php $__env->startSection('title', 'Дашборд'); ?>
<?php $__env->startSection('page_title', 'Дашборд'); ?>

<?php $__env->startSection('content'); ?>
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon">🌺</div>
        <div class="stat-info">
            <label>Товарів</label>
            <strong><?php echo e($stats['products']); ?></strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏷️</div>
        <div class="stat-info">
            <label>Акцій</label>
            <strong><?php echo e($stats['promotions']); ?></strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✉️</div>
        <div class="stat-info">
            <label>Повідомлень</label>
            <strong><?php echo e($stats['messages']); ?></strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3cd;">🔔</div>
        <div class="stat-info">
            <label>Непрочитаних</label>
            <strong style="<?php echo e($stats['unread'] > 0 ? 'color:#dc3545' : ''); ?>"><?php echo e($stats['unread']); ?></strong>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h2>Швидкі дії</h2>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:10px;">
            <a href="<?php echo e(route('admin.products.create')); ?>" class="btn btn-primary">➕ Додати товар</a>
            <a href="<?php echo e(route('admin.promotions.create')); ?>" class="btn btn-outline">➕ Додати акцію</a>
            <a href="<?php echo e(route('admin.messages.index')); ?>" class="btn btn-outline">✉️ Переглянути повідомлення</a>
        </div>
    </div>
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h2>Останні повідомлення</h2>
            <a href="<?php echo e(route('admin.messages.index')); ?>" style="font-size:13px;color:var(--color-primary);">Всі →</a>
        </div>
        <?php $lastMessages = \App\Models\Message::latest()->take(4)->get(); ?>
        <?php $__empty_1 = true; $__currentLoopData = $lastMessages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $msg): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div style="padding:12px 20px;border-bottom:1px solid var(--color-border);font-size:13px;">
                <strong><?php echo e($msg->name); ?></strong>
                <span style="color:#888;margin-left:8px;"><?php echo e($msg->email); ?></span>
                <p style="color:#555;margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?php echo e(Str::limit($msg->message, 60)); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div style="padding:24px 20px;text-align:center;color:#aaa;font-size:13px;">Повідомлень немає</div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\flowers\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>