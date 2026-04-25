<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Flowers Ukraine — Доставка квітів'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Flowers Ukraine — квіткова майстерня. Доставка букетів, троянд, композицій по всій Україні.'); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>


<header class="site-header">
    <div class="header-top">
        <a href="<?php echo e(route('home')); ?>" class="header-logo">
            🌸 Flowers <span>Ukraine</span>
        </a>
        <nav class="header-nav">
            <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'active' : ''); ?>">Головна</a>
            <a href="<?php echo e(route('home')); ?>#promotions">Акції</a>
            <a href="<?php echo e(route('home')); ?>#products">Каталог</a>
            <a href="<?php echo e(route('home')); ?>#reviews">Відгуки</a>
            <a href="<?php echo e(route('contacts')); ?>" class="<?php echo e(request()->routeIs('contacts') ? 'active' : ''); ?>">Контакти</a>
        </nav>
        <div class="header-right">
            <a href="tel:+380678293030" class="header-phone">+38 (067) 829 30 30</a>
            <a href="tel:+380678293030" class="btn btn-primary btn-sm">Подзвонити</a>
        </div>
        <button class="hamburger" onclick="toggleMobileMenu()" aria-label="Меню">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>


<div class="mobile-menu" id="mobileMenu">
    <div class="mobile-menu-header">
        <h3>Меню</h3>
        <button class="mobile-menu-close" onclick="toggleMobileMenu()">✕</button>
    </div>
    <div class="mobile-menu-phone">
        <a href="tel:+380678293030">+38 (067) 829 30 30</a>
        <a href="tel:+380678293030" class="btn btn-primary btn-sm">Подзвонити</a>
    </div>
    <nav class="mobile-nav">
        <a href="<?php echo e(route('home')); ?>" onclick="toggleMobileMenu()">Головна</a>
        <a href="<?php echo e(route('home')); ?>#promotions" onclick="toggleMobileMenu()">Акції</a>
        <a href="<?php echo e(route('home')); ?>#products" onclick="toggleMobileMenu()">Каталог</a>
        <a href="<?php echo e(route('home')); ?>#reviews" onclick="toggleMobileMenu()">Відгуки</a>
        <a href="<?php echo e(route('contacts')); ?>" onclick="toggleMobileMenu()">Контакти</a>
    </nav>
    <div class="mobile-menu-socials">
        <a href="#" class="social-circle" aria-label="Viber">📱</a>
        <a href="#" class="social-circle" aria-label="Instagram">📸</a>
        <a href="#" class="social-circle" aria-label="Telegram">✈️</a>
        <a href="#" class="social-circle" aria-label="Facebook">👤</a>
    </div>
</div>


<main>
    <?php echo $__env->yieldContent('content'); ?>
</main>


<footer class="site-footer">
    <div class="footer-grid">
        <div class="footer-brand">
            <div class="logo">🌸 Flowers <span>Ukraine</span></div>
            <p>Квіткова майстерня з багаторічним досвідом. Доставляємо свіжі квіти по всій Україні щодня.</p>
            <div class="footer-socials">
                <a href="#" class="social-circle" aria-label="Viber">📱</a>
                <a href="#" class="social-circle" aria-label="Instagram">📸</a>
                <a href="#" class="social-circle" aria-label="Telegram">✈️</a>
                <a href="#" class="social-circle" aria-label="Facebook">👤</a>
            </div>
        </div>
        <div>
            <h4 class="footer-heading">Інформація</h4>
            <ul class="footer-links">
                <li><a href="<?php echo e(route('home')); ?>">Головна</a></li>
                <li><a href="<?php echo e(route('home')); ?>#promotions">Акції</a></li>
                <li><a href="<?php echo e(route('home')); ?>#products">Каталог</a></li>
                <li><a href="<?php echo e(route('contacts')); ?>">Контакти</a></li>
            </ul>
        </div>
        <div>
            <h4 class="footer-heading">Служба підтримки</h4>
            <ul class="footer-links">
                <li><a href="<?php echo e(route('home')); ?>#reviews">Відгуки</a></li>
                <li><a href="<?php echo e(route('contacts')); ?>">Зворотній зв'язок</a></li>
                <li><a href="#">Доставка та оплата</a></li>
            </ul>
        </div>
        <div>
            <h4 class="footer-heading">Контакти</h4>
            <div class="footer-contact-item">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M3.654 1.328a.678.678 0 0 0-1.015-.063L1.605 2.3c-.483.484-.661 1.169-.45 1.77a17.568 17.568 0 0 0 4.168 6.608 17.569 17.569 0 0 0 6.608 4.168c.601.211 1.286.033 1.77-.45l1.034-1.034a.678.678 0 0 0-.063-1.015l-2.307-1.794a.678.678 0 0 0-.58-.122l-2.19.547a1.745 1.745 0 0 1-1.657-.459L5.482 8.062a1.745 1.745 0 0 1-.46-1.657l.548-2.19a.678.678 0 0 0-.122-.58L3.654 1.328z"/></svg>
                +38 (067) 829 30 30
            </div>
            <div class="footer-contact-item">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M0 4a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V4zm2-1a1 1 0 0 0-1 1v.217l7 4.2 7-4.2V4a1 1 0 0 0-1-1H2zm13 2.383-4.758 2.855L15 11.114V5.383zm-.034 6.878L9.271 8.82 8 9.583 6.728 8.82l-5.694 3.44A1 1 0 0 0 2 13h12a1 1 0 0 0 .966-.739zM1 11.114l4.758-2.876L1 5.383v5.731z"/></svg>
                flowers.ukraine2014@gmail.com
            </div>
            <div class="footer-contact-item">
                <svg width="16" height="16" fill="currentColor" viewBox="0 0 16 16"><path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71V3.5z"/><path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16zm7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0z"/></svg>
                Пн–Нд: 8:00–22:00
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <span>© <?php echo e(date('Y')); ?> Flowers Ukraine. Всі права захищені.</span>
        <span>Розроблено з ❤️ для вас</span>
    </div>
</footer>

<script>
function toggleMobileMenu() {
    const menu = document.getElementById('mobileMenu');
    menu.classList.toggle('open');
    document.body.style.overflow = menu.classList.contains('open') ? 'hidden' : '';
}
document.addEventListener('keydown', e => {
    if (e.key === 'Escape') {
        document.getElementById('mobileMenu').classList.remove('open');
        document.body.style.overflow = '';
    }
});
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\OSPanel\home\flowers\resources\views/layouts/app.blade.php ENDPATH**/ ?>