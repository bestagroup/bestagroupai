@if($item->media)<picture class="cover">
@if(str_starts_with($item->media->path,'assets/images/'))<source media="(max-width:760px)" srcset="/{{ str_replace('.webp','-sm.webp',$item->media->path) }}">@endif
<img loading="lazy" src="{{ asset($item->media->path) }}" alt="{{ $item->media->alt }}" width="1200" height="800">
</picture>@endif
