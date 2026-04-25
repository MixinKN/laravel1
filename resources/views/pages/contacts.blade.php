@extends('layouts.app')
@section('title', 'Контакти — Flowers Ukraine')

@section('content')
<div style="padding:40px 0;background:var(--color-section-alt);">
    <div class="container">
        <h1 style="font-size:28px;font-weight:800;margin-bottom:6px;">Контакти</h1>
        <p style="color:#777;">Зв'яжіться з нами будь-яким зручним способом</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="contacts-grid">
            <div class="contact-info">
                <h3>Наші контакти</h3>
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
            </div>
            <div class="feedback-form">
                <h3>Написати нам</h3>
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
                                  placeholder="Напишіть ваше повідомлення..." required>{{ old('message') }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">Надіслати</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
