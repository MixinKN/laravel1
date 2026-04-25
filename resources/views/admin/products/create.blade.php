@extends('layouts.admin')
@section('title', isset($product) ? 'Редагувати товар' : 'Додати товар')
@section('page_title', isset($product) ? 'Редагувати товар' : 'Додати товар')

@section('content')
<div style="margin-bottom:16px;">
    <a href="{{ route('admin.products.index') }}" style="color:var(--color-primary);font-size:14px;">← Назад до списку</a>
</div>

<div class="admin-form-card">
    <h2>{{ isset($product) ? 'Редагувати: ' . $product->name : 'Новий товар' }}</h2>

    <form method="POST"
          action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data">
        @csrf
        @if(isset($product)) @method('PUT') @endif

        <div class="form-group">
            <label for="name">Назва товару *</label>
            <input type="text" id="name" name="name"
                   class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                   value="{{ old('name', $product->name ?? '') }}"
                   placeholder="Наприклад: 101 червона троянда" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="description">Короткий опис</label>
            <textarea id="description" name="description"
                      class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}"
                      style="min-height:80px;"
                      placeholder="Короткий опис товару (до 500 символів)">{{ old('description', $product->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="price">Ціна (грн)</label>
            <input type="number" id="price" name="price" step="0.01" min="0"
                   class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                   value="{{ old('price', $product->price ?? '') }}"
                   placeholder="Наприклад: 1280.00">
            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="image">Зображення товару</label>
            @if(isset($product) && $product->image)
                <div style="margin-bottom:8px;">
                    <img src="{{ $product->image_url }}" alt="Поточне зображення"
                         style="width:80px;height:70px;object-fit:cover;border-radius:6px;border:1px solid var(--color-border);">
                    <span style="display:block;font-size:12px;color:#888;margin-top:4px;">Поточне зображення</span>
                </div>
            @endif
            <input type="file" id="image" name="image"
                   class="form-control {{ $errors->has('image') ? 'is-invalid' : '' }}"
                   accept="image/jpeg,image/png,image/jpg,image/webp">
            <small style="color:#888;font-size:12px;">JPEG, PNG, WebP. Максимум 2 МБ.</small>
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="sort_order">Порядок сортування</label>
            <input type="number" id="sort_order" name="sort_order" min="0"
                   class="form-control"
                   value="{{ old('sort_order', $product->sort_order ?? 0) }}"
                   placeholder="0">
            <small style="color:#888;font-size:12px;">Менше число — вище у списку.</small>
        </div>

        <div class="form-group">
            <label class="form-check">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }}>
                Товар активний (відображається на сайті)
            </label>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">
                {{ isset($product) ? '💾 Зберегти зміни' : '➕ Додати товар' }}
            </button>
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline">Скасувати</a>
        </div>
    </form>
</div>
@endsection
