@extends('layouts.admin')
@section('title', isset($promotion) ? 'Редагувати акцію' : 'Додати акцію')
@section('page_title', isset($promotion) ? 'Редагувати акцію' : 'Додати акцію')

@section('content')
<div style="margin-bottom:16px;">
    <a href="{{ route('admin.promotions.index') }}" style="color:var(--color-primary);font-size:14px;">← Назад до списку</a>
</div>
<div class="admin-form-card">
    <h2>{{ isset($promotion) ? 'Редагувати акцію' : 'Нова акція' }}</h2>
    <form method="POST"
          action="{{ isset($promotion) ? route('admin.promotions.update', $promotion) : route('admin.promotions.store') }}">
        @csrf
        @if(isset($promotion)) @method('PUT') @endif

        <div class="form-group">
            <label for="title">Заголовок акції *</label>
            <input type="text" id="title" name="title"
                   class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}"
                   value="{{ old('title', $promotion->title ?? '') }}"
                   placeholder="Наприклад: Знижка 20% на троянди" required>
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="text">Текст акції *</label>
            <textarea id="text" name="text"
                      class="form-control {{ $errors->has('text') ? 'is-invalid' : '' }}"
                      placeholder="Детальний опис акції..." required>{{ old('text', $promotion->text ?? '') }}</textarea>
            @error('text')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label class="form-check">
                <input type="checkbox" name="is_active" value="1"
                       {{ old('is_active', $promotion->is_active ?? true) ? 'checked' : '' }}>
                Акція активна (відображається на сайті)
            </label>
        </div>

        <div style="display:flex;gap:10px;margin-top:8px;">
            <button type="submit" class="btn btn-primary">
                {{ isset($promotion) ? '💾 Зберегти' : '➕ Додати' }}
            </button>
            <a href="{{ route('admin.promotions.index') }}" class="btn btn-outline">Скасувати</a>
        </div>
    </form>
</div>
@endsection
