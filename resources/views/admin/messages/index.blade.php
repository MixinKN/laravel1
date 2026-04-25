@extends('layouts.admin')
@section('title', 'Повідомлення')
@section('page_title', 'Повідомлення від клієнтів')

@section('content')
<div class="admin-table-wrap">
    <div class="admin-table-header">
        <h2>Повідомлення ({{ $messages->total() }})</h2>
    </div>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Ім'я</th>
                <th>Email</th>
                <th>Повідомлення</th>
                <th>Дата</th>
                <th>Дії</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr>
                    <td style="color:#aaa;font-size:12px;">{{ $msg->id }}</td>
                    <td><strong>{{ $msg->name }}</strong></td>
                    <td style="font-size:13px;">
                        <a href="mailto:{{ $msg->email }}" style="color:var(--color-primary);">{{ $msg->email }}</a>
                    </td>
                    <td style="font-size:13px;color:#555;max-width:320px;">
                        <div style="white-space:pre-wrap;word-break:break-word;">{{ Str::limit($msg->message, 100) }}</div>
                        @if(strlen($msg->message) > 100)
                            <details style="margin-top:4px;">
                                <summary style="font-size:12px;color:var(--color-primary);cursor:pointer;">Читати повністю</summary>
                                <div style="margin-top:6px;white-space:pre-wrap;">{{ $msg->message }}</div>
                            </details>
                        @endif
                    </td>
                    <td style="font-size:12px;color:#888;white-space:nowrap;">
                        {{ $msg->created_at->format('d.m.Y') }}<br>
                        <span style="opacity:0.7;">{{ $msg->created_at->format('H:i') }}</span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}"
                              onsubmit="return confirm('Видалити повідомлення від {{ $msg->name }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">🗑️ Видалити</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;padding:50px;color:#aaa;">
                        <div style="font-size:40px;margin-bottom:12px;">📭</div>
                        Повідомлень поки немає
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    @if($messages->hasPages())
        <div class="pagination">{{ $messages->links() }}</div>
    @endif
</div>
@endsection
