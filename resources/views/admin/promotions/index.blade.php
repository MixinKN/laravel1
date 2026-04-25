@extends('layouts.admin')
@section('title', 'Акції')
@section('page_title', 'Акції')

@section('content')
<div class="admin-table-wrap">
    <div class="admin-table-header">
        <h2>Акції ({{ $promotions->total() }})</h2>
        <a href="{{ route('admin.promotions.create') }}" class="btn btn-primary btn-sm">➕ Додати акцію</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Заголовок</th>
                <th>Текст</th>
                <th>Статус</th>
                <th>Дата</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse($promotions as $promo)
                <tr>
                    <td style="color:#aaa;font-size:12px;">{{ $promo->id }}</td>
                    <td><strong>{{ $promo->title }}</strong></td>
                    <td style="color:#666;font-size:13px;">{{ Str::limit($promo->text, 60) }}</td>
                    <td>
                        <span class="badge {{ $promo->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $promo->is_active ? 'Активна' : 'Прихована' }}
                        </span>
                    </td>
                    <td style="font-size:12px;color:#888;">{{ $promo->created_at->format('d.m.Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.promotions.edit', $promo) }}" class="btn btn-outline btn-sm">✏️ Ред.</a>
                            <form method="POST" action="{{ route('admin.promotions.destroy', $promo) }}"
                                  onsubmit="return confirm('Видалити акцію?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:40px;color:#aaa;">
                        Акцій немає. <a href="{{ route('admin.promotions.create') }}" style="color:var(--color-primary);">Додати першу</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($promotions->hasPages())
        <div class="pagination">{{ $promotions->links() }}</div>
    @endif
</div>
@endsection
