@if($paginator->hasPages())
<nav aria-label="{{ __('Pagination') }}">
    @if($paginator->onFirstPage())<span>{{ __('Previous') }}</span>@else<a href="{{ $paginator->previousPageUrl() }}" rel="prev">← {{ __('Previous') }}</a>@endif
    <span>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
    @if($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}" rel="next">{{ __('Next') }} →</a>@else<span>{{ __('Next') }}</span>@endif
</nav>
@endif
