<?php $__env->startSection('title', 'Flowers Ukraine — Доставка квітів по всій Україні'); ?>

<?php $__env->startSection('content'); ?>


<section class="hero" id="hero">
    <div class="hero-inner">
        <div class="hero-main">
            <div class="hero-main-content">
                <?php if($about): ?>
                    <h1><?php echo e($about->title); ?></h1>
                    <p style="color:#666;font-size:15px;margin-bottom:24px;line-height:1.6;">
                        <?php echo e(Str::limit($about->content, 120)); ?>

                    </p>
                <?php else: ?>
                    <h1>Квіти з <span>душею</span> — доставка по всій Україні</h1>
                <?php endif; ?>
                <a href="#products" class="btn btn-primary">Переглянути каталог</a>
            </div>
        </div>
        <div class="hero-categories">
            <div class="hero-cat-card large" style="background:linear-gradient(135deg,#e8d5de,#f0e8ec);">
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:80px;">🌹</div>
                <div class="cat-label">Троянди</div>
            </div>
            <div class="hero-cat-card" style="background:linear-gradient(135deg,#c8b8c0,#ddd0d6);">
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:50px;">🎁</div>
                <div class="cat-label">Подарунки</div>
            </div>
            <div class="hero-cat-card" style="background:linear-gradient(135deg,#d4c5cc,#e8dde3);">
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:50px;">🧺</div>
                <div class="cat-label">Подарункові кошики</div>
            </div>
            <div class="hero-cat-card" style="background:linear-gradient(135deg,#e0d0d8,#f2e8ec);">
                <div style="position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:50px;">📦</div>
                <div class="cat-label">Квіти в коробці</div>
            </div>
        </div>
    </div>
</section>


<div class="advantages-band">
    <div class="advantages-band-inner">
        <?php $__empty_1 = true; $__currentLoopData = $advantages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $adv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="adv-item">
                <div class="adv-icon"><?php echo e($adv->icon); ?></div>
                <h4><?php echo e($adv->title); ?></h4>
                <p><?php echo e($adv->description); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="adv-item">
                <div class="adv-icon">📸</div>
                <h4>Фото доставки</h4>
                <p>Надсилаємо фото ваших букетів перед доставкою</p>
            </div>
            <div class="adv-item">
                <div class="adv-icon">🎥</div>
                <h4>Відео відліку моментів</h4>
                <p>Записуємо відео вручення квітів на пам'ять</p>
            </div>
            <div class="adv-item">
                <div class="adv-icon">🎁</div>
                <h4>Подарунок кожному клієнту</h4>
                <p>Приємний бонус при кожному замовленні</p>
            </div>
        <?php endif; ?>
    </div>
</div>


<?php if($promotions->count() > 0): ?>
<section class="section" id="promotions">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Акції</h2>
        </div>
        <div class="promo-grid">
            <?php $__currentLoopData = $promotions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $promo): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="promo-card">
                    <h3><?php echo e($promo->title); ?></h3>
                    <p><?php echo e($promo->text); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>


<section class="section section-alt" id="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Наші квіти</h2>
        </div>
        <?php if($products->count() > 0): ?>
            <div class="products-grid">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="product-card">
                        <div class="product-img">
                            <?php if($product->image): ?>
                                <img src="<?php echo e($product->image_url); ?>" alt="<?php echo e($product->name); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="product-img-placeholder">🌺</div>
                            <?php endif; ?>
                        </div>
                        <div class="product-body">
                            <div class="product-name"><?php echo e($product->name); ?></div>
                            <?php if($product->description): ?>
                                <div class="product-desc"><?php echo e($product->description); ?></div>
                            <?php endif; ?>
                            <div class="product-footer">
                                <?php if($product->price): ?>
                                    <div class="product-price">
                                        <?php echo e(number_format($product->price, 0, '.', ' ')); ?> <span>грн</span>
                                    </div>
                                <?php endif; ?>
                                <a href="#contacts" class="btn btn-primary quick-buy">Замовити</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <div style="text-align:center;padding:60px 0;color:#999;">
                <div style="font-size:64px;margin-bottom:16px;">🌸</div>
                <p>Каталог товарів поповнюється. Зверніться до нас для замовлення.</p>
            </div>
        <?php endif; ?>
    </div>
</section>


<section class="section about-section" id="about">
    <div class="container">
        <div class="about-inner">
            <div class="about-text">
                <h2><?php echo e($about->title ?? 'Про нас'); ?></h2>
                <p><?php echo e($about->content ?? 'Ми — флористична майстерня з багаторічним досвідом. Щодня ми створюємо букети, які передають емоції та роблять моменти незабутніми.'); ?></p>
                <br>
                <a href="<?php echo e(route('contacts')); ?>" class="btn btn-primary" style="margin-top:8px;">Зв'язатись з нами</a>
            </div>
            <div class="about-image">
                <div style="width:100%;height:300px;background:linear-gradient(135deg,#f0e8ec,#e8d5de);display:flex;align-items:center;justify-content:center;font-size:100px;border-radius:12px;">
                    🌷
                </div>
            </div>
        </div>
    </div>
</section>


<section class="section section-alt" id="contacts">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Контакти</h2>
        </div>
        <div class="contacts-grid">
            <div class="contact-info">
                <h3>Як з нами зв'язатись?</h3>
                <?php if($contact): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-text">
                            <label>Телефон</label>
                            <strong><a href="tel:<?php echo e(preg_replace('/\D/', '', $contact->phone)); ?>"><?php echo e($contact->phone); ?></a></strong>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div class="contact-text">
                            <label>Email</label>
                            <strong><a href="mailto:<?php echo e($contact->email); ?>"><?php echo e($contact->email); ?></a></strong>
                        </div>
                    </div>
                    <?php if($contact->address): ?>
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-text">
                            <label>Адреса</label>
                            <strong><?php echo e($contact->address); ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>
                    <?php if($contact->work_hours): ?>
                    <div class="contact-item">
                        <div class="contact-icon">🕐</div>
                        <div class="contact-text">
                            <label>Графік роботи</label>
                            <strong><?php echo e($contact->work_hours); ?></strong>
                        </div>
                    </div>
                    <?php endif; ?>
                <?php endif; ?>
                <div style="margin-top:24px;display:flex;gap:12px;">
                    <a href="#" class="social-circle" style="background:#7360f2;" aria-label="Viber">📱</a>
                    <a href="#" class="social-circle" style="background:#e1306c;" aria-label="Instagram">📸</a>
                    <a href="#" class="social-circle" style="background:#229ed9;" aria-label="Telegram">✈️</a>
                    <a href="#" class="social-circle" style="background:#1877f2;" aria-label="Facebook">👤</a>
                </div>
            </div>
            <div class="feedback-form">
                <h3>Зворотній зв'язок</h3>
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('feedback.store')); ?>" novalidate>
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label for="name">Ваше ім'я *</label>
                        <input type="text" id="name" name="name" class="form-control <?php echo e($errors->has('name') ? 'is-invalid' : ''); ?>"
                               value="<?php echo e(old('name')); ?>" placeholder="Введіть ваше ім'я" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control <?php echo e($errors->has('email') ? 'is-invalid' : ''); ?>"
                               value="<?php echo e(old('email')); ?>" placeholder="your@email.com" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="form-group">
                        <label for="message">Повідомлення *</label>
                        <textarea id="message" name="message" class="form-control <?php echo e($errors->has('message') ? 'is-invalid' : ''); ?>"
                                  placeholder="Напишіть ваше повідомлення або замовлення..." required><?php echo e(old('message')); ?></textarea>
                        <?php $__errorArgs = ['message'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="invalid-feedback"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Надіслати повідомлення</button>
                </form>
            </div>
        </div>
    </div>
</section>


<?php if($reviews->count() > 0): ?>
<section class="section" id="reviews">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Відгуки клієнтів</h2>
        </div>
        <div class="reviews-grid">
            <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="review-card">
                    <div class="review-author"><?php echo e($review->author_name); ?></div>
                    <div class="review-stars">
                        <?php for($i = 0; $i < $review->rating; $i++): ?> ★ <?php endfor; ?>
                        <?php for($i = $review->rating; $i < 5; $i++): ?> ☆ <?php endfor; ?>
                    </div>
                    <div class="review-text"><?php echo e($review->content); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\OSPanel\home\flowers\resources\views/pages/home.blade.php ENDPATH**/ ?>