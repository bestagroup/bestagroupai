@if($p->hasPages())
<nav class="actions pages" aria-label="صفحه‌بندی">
@if($p->previousPageUrl())<a href="{{ $p->previousPageUrl() }}" class="btn">قبلی</a>@endif
<span>صفحه {{ $p->currentPage() }} از {{ $p->lastPage() }}</span>
@if($p->nextPageUrl())<a href="{{ $p->nextPageUrl() }}" class="btn">بعدی</a>@endif
</nav>
@endif
