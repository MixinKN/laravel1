@extends('layouts.app')

@section('title', 'Flowers Ukraine — Доставка квітів по всій Україні')

@section('content')

{{-- SECTION 1: HERO BANNER --}}
<section class="hero" id="hero">
    <div class="hero-inner">
        <div class="hero-main">
            <div class="hero-main-content">
                @if($about)
                    <h1>{{ $about->title }}</h1>
                    <p style="color:#666;font-size:15px;margin-bottom:24px;line-height:1.6;">
                        {{ Str::limit($about->content, 120) }}
                    </p>
                @else
                    <h1>Квіти з <span>душею</span> — доставка по всій Україні</h1>
                @endif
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

{{-- ADVANTAGES BAND --}}
<div class="advantages-band">
    <div class="advantages-band-inner">
        @forelse($advantages as $adv)
            <div class="adv-item">
                <div class="adv-icon">{{ $adv->icon }}</div>
                <h4>{{ $adv->title }}</h4>
                <p>{{ $adv->description }}</p>
            </div>
        @empty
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
        @endforelse
    </div>
</div>

{{-- SECTION 2: PROMOTIONS --}}
@if($promotions->count() > 0)
<section class="section" id="promotions">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Акції</h2>
        </div>
        <div class="promo-grid">
            @foreach($promotions as $promo)
                <div class="promo-card">
                    <h3>{{ $promo->title }}</h3>
                    <p>{{ $promo->text }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- SECTION 3: PRODUCTS --}}
<section class="section section-alt" id="products">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Наші квіти</h2>
        </div>
        @if($products->count() > 0)
            <div class="products-grid">
                @foreach($products as $product)
                    <div class="product-card">
                        <div class="product-img">
                            @if($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
                            @else
                                <div class="product-img-placeholder">🌺</div>
                            @endif
                        </div>
                        <div class="product-body">
                            <div class="product-name">{{ $product->name }}</div>
                            @if($product->description)
                                <div class="product-desc">{{ $product->description }}</div>
                            @endif
                            <div class="product-footer">
                                @if($product->price)
                                    <div class="product-price">
                                        {{ number_format($product->price, 0, '.', ' ') }} <span>грн</span>
                                    </div>
                                @endif
                                <a href="#contacts" class="btn btn-primary quick-buy">Замовити</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div style="text-align:center;padding:60px 0;color:#999;">
                <div style="font-size:64px;margin-bottom:16px;">🌸</div>
                <p>Каталог товарів поповнюється. Зверніться до нас для замовлення.</p>
            </div>
        @endif
    </div>
</section>

{{-- SECTION 4: ABOUT --}}
<section class="section about-section" id="about">
    <div class="container">
        <div class="about-inner">
            <div class="about-text">
                <h2>{{ $about->title ?? 'Про нас' }}</h2>
                <p>{{ $about->content ?? 'Ми — флористична майстерня з багаторічним досвідом. Щодня ми створюємо букети, які передають емоції та роблять моменти незабутніми.' }}</p>
                <br>
                <a href="{{ route('contacts') }}" class="btn btn-primary" style="margin-top:8px;">Зв'язатись з нами</a>
            </div>
            <div class="about-image">
                <div style="width:100%;height:300px;background:linear-gradient(135deg,#f0e8ec,#e8d5de);display:flex;align-items:center;justify-content:center;font-size:100px;border-radius:12px;">
                    🌷
                </div>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 5: CONTACTS --}}
<section class="section section-alt" id="contacts">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Контакти</h2>
        </div>
        <div class="contacts-grid">
            <div class="contact-info">
                <h3>Як з нами зв'язатись?</h3>
                @if($contact)
                    <div class="contact-item">
                        <div class="contact-icon">📞</div>
                        <div class="contact-text">
                            <label>Телефон</label>
                            <strong><a href="tel:{{ preg_replace('/\D/', '', $contact->phone) }}">{{ $contact->phone }}</a></strong>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">✉️</div>
                        <div class="contact-text">
                            <label>Email</label>
                            <strong><a href="mailto:{{ $contact->email }}">{{ $contact->email }}</a></strong>
                        </div>
                    </div>
                    @if($contact->address)
                    <div class="contact-item">
                        <div class="contact-icon">📍</div>
                        <div class="contact-text">
                            <label>Адреса</label>
                            <strong>{{ $contact->address }}</strong>
                        </div>
                    </div>
                    @endif
                    @if($contact->work_hours)
                    <div class="contact-item">
                        <div class="contact-icon">🕐</div>
                        <div class="contact-text">
                            <label>Графік роботи</label>
                            <strong>{{ $contact->work_hours }}</strong>
                        </div>
                    </div>
                    @endif
                @endif
                <div style="margin-top:24px;display:flex;gap:12px;">
                    <a href="#" class="social-circle" style="background:#7360f2;" aria-label="Viber">📱</a>
                    <a href="#" class="social-circle" style="background:#e1306c;" aria-label="Instagram">📸</a>
                    <a href="#" class="social-circle" style="background:#229ed9;" aria-label="Telegram">✈️</a>
                    <a href="#" class="social-circle" style="background:#1877f2;" aria-label="Facebook">👤</a>
                </div>
            </div>
            <div class="feedback-form">
                <h3>Зворотній зв'язок</h3>
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('feedback.store') }}" novalidate>
                    @csrf
                    <div class="form-group">
                        <label for="name">Ваше ім'я *</label>
                        <input type="text" id="name" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                               value="{{ old('name') }}" placeholder="Введіть ваше ім'я" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ old('email') }}" placeholder="your@email.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="message">Повідомлення *</label>
                        <textarea id="message" name="message" class="form-control {{ $errors->has('message') ? 'is-invalid' : '' }}"
                                  placeholder="Напишіть ваше повідомлення або замовлення..." required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Надіслати повідомлення</button>
                </form>
            </div>
        </div>
    </div>
</section>

{{-- SECTION 6: REVIEWS --}}
@if($reviews->count() > 0)
<section class="section" id="reviews">
    <div class="container">
        <div class="section-header">
            <h2 class="section-title">Відгуки клієнтів</h2>
        </div>
        <div class="reviews-grid">
            @foreach($reviews as $review)
                <div class="review-card">
                    <div class="review-author">{{ $review->author_name }}</div>
                    <div class="review-stars">
                        @for($i = 0; $i < $review->rating; $i++) ★ @endfor
                        @for($i = $review->rating; $i < 5; $i++) ☆ @endfor
                    </div>
                    <div class="review-text">{{ $review->content }}</div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@endsection
