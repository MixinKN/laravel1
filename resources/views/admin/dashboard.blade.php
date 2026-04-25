@extends('layouts.admin')
@section('title', 'Дашборд')
@section('page_title', 'Дашборд')

@section('content')
<div class="stat-cards">
    <div class="stat-card">
        <div class="stat-icon">🌺</div>
        <div class="stat-info">
            <label>Товарів</label>
            <strong>{{ $stats['products'] }}</strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">🏷️</div>
        <div class="stat-info">
            <label>Акцій</label>
            <strong>{{ $stats['promotions'] }}</strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon">✉️</div>
        <div class="stat-info">
            <label>Повідомлень</label>
            <strong>{{ $stats['messages'] }}</strong>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef3cd;">🔔</div>
        <div class="stat-info">
            <label>Непрочитаних</label>
            <strong style="{{ $stats['unread'] > 0 ? 'color:#dc3545' : '' }}">{{ $stats['unread'] }}</strong>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h2>Швидкі дії</h2>
        </div>
        <div style="padding:20px;display:flex;flex-direction:column;gap:10px;">
            <a href="{{ route('admin.products.create') }}" class="btn btn-primary">➕ Додати товар</a>
            <a href="{{ route('admin.promotions.create') }}" class="btn btn-outline">➕ Додати акцію</a>
            <a href="{{ route('admin.messages.index') }}" class="btn btn-outline">✉️ Переглянути повідомлення</a>
        </div>
    </div>
    <div class="admin-table-wrap">
        <div class="admin-table-header">
            <h2>Останні повідомлення</h2>
            <a href="{{ route('admin.messages.index') }}" style="font-size:13px;color:var(--color-primary);">Всі →</a>
        </div>
        @php $lastMessages = \App\Models\Message::latest()->take(4)->get(); @endphp
        @forelse($lastMessages as $msg)
            <div style="padding:12px 20px;border-bottom:1px solid var(--color-border);font-size:13px;">
                <strong>{{ $msg->name }}</strong>
                <span style="color:#888;margin-left:8px;">{{ $msg->email }}</span>
                <p style="color:#555;margin-top:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ Str::limit($msg->message, 60) }}</p>
            </div>
        @empty
            <div style="padding:24px 20px;text-align:center;color:#aaa;font-size:13px;">Повідомлень немає</div>
        @endforelse
    </div>
</div>
@endsection
