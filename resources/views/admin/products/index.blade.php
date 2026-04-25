@extends('layouts.admin')
@section('title', 'Товари')
@section('page_title', 'Товари')

@section('content')
<div class="admin-table-wrap">
    <div class="admin-table-header">
        <h2>Список товарів ({{ $products->total() }})</h2>
        <a href="{{ route('admin.products.create') }}" class="btn btn-primary btn-sm">➕ Додати товар</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Фото</th>
                <th>Назва</th>
                <th>Ціна</th>
                <th>Сортування</th>
                <th>Статус</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td style="color:#aaa;font-size:12px;">{{ $product->id }}</td>
                    <td>
                        @if($product->image)
                            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="td-img">
                        @else
                            <div class="td-img" style="display:flex;align-items:center;justify-content:center;font-size:24px;">🌺</div>
                        @endif
                    </td>
                    <td>
                        <strong>{{ $product->name }}</strong>
                        @if($product->description)
                            <br><span style="font-size:12px;color:#888;">{{ Str::limit($product->description, 50) }}</span>
                        @endif
                    </td>
                    <td>
                        @if($product->price)
                            <strong>{{ number_format($product->price, 0, '.', ' ') }} грн</strong>
                        @else
                            <span style="color:#aaa;">—</span>
                        @endif
                    </td>
                    <td style="color:#888;">{{ $product->sort_order }}</td>
                    <td>
                        <span class="badge {{ $product->is_active ? 'badge-success' : 'badge-secondary' }}">
                            {{ $product->is_active ? 'Активний' : 'Прихований' }}
                        </span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px;">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-outline btn-sm">✏️ Ред.</a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                  onsubmit="return confirm('Видалити товар?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;padding:40px;color:#aaa;">
                        Товарів немає. <a href="{{ route('admin.products.create') }}" style="color:var(--color-primary);">Додати перший</a>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($products->hasPages())
        <div class="pagination">{{ $products->links() }}</div>
    @endif
</div>
@endsection
