{{-- Portfolio card. Needs $work; optional $cat (category name), $i (stagger index) --}}
@php $catName = $cat ?? ($work->category_name ?? ''); $detail = $workUrl($work); @endphp
<article class="card work spot rv" style="--i:{{ $i ?? 0 }}" data-cat="{{ \Illuminate\Support\Str::slug($catName) }}">
    <a href="{{ $detail }}" class="thumb {{ empty($work->main_image) ? 'noimg' : '' }}" data-initial="{{ $initials($work->title) }}" aria-label="{{ $work->title }}">
        @if (!empty($work->main_image))
            <img src="{{ asset($work->main_image) }}" alt="{{ $work->title }}" loading="lazy" onerror="this.parentNode.classList.add('noimg');this.remove()">
        @endif
        <span class="overlay"><span>View case study →</span></span>
    </a>
    <div class="body">
        @if ($catName)<span class="chip grey" style="align-self:flex-start">{{ $catName }}</span>@endif
        <h3>{{ $work->title }}</h3>
        <p>{{ $clean(!empty($work->short_description) ? $work->short_description : ($work->description ?? ''), 110) }}</p>
        <div class="links">
            <a href="{{ $detail }}" class="link-arrow">View project</a>
            @if (!empty($work->visit_website))<a href="{{ $work->visit_website }}" target="_blank" rel="noopener" class="link-arrow">Visit site</a>@endif
        </div>
    </div>
</article>
