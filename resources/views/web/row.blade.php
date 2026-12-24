<a href="{{ $item->path() }}" class="line">
<div><small>{{ $item->category?->title??(App\Models\Content::GROUPS[$item->group]??'بستا') }} @if(in_array($item->kind,['article','news'])) · {{ App\Support\Dates::fa($item->published_at??$item->created_at) }} @endif</small>
<h3>{{ $item->title }}</h3></div><svg><use href="#arrow"/></svg></a>
