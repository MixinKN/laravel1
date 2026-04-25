@if ($paginator->hasPages())
<nav class="pagination">
    @if ($paginator->onFirstPage())
        <span style="opacity:0.4;">‹ Назад</span>
    @else
        <a href="{{ $paginator->previousPageUrl() }}">‹ Назад</a>
    @endif

    @if ($paginator->hasMorePages())
        <a href="{{ $paginator->nextPageUrl() }}">Далі ›</a>
    @else
        <span style="opacity:0.4;">Далі ›</span>
    @endif
</nav>
@endif
