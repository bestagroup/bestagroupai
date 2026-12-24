@forelse($events as $entry)
<div class="line"><div>{{ $entry->action }}<small>{{ $entry->actor?->name ?? 'سامانه' }} @if($entry->subject_id) · #{{ $entry->subject_id }} @endif</small>
@if($entry->detail)<small>{{ $entry->detail }}</small>@endif</div>
<bdi>{{ \App\Support\Dates::fa($entry->created_at) }} {{ $entry->created_at->format('H:i') }}</bdi></div>
@empty<p class="empty">فعالیتی ثبت نشده است.</p>@endforelse
