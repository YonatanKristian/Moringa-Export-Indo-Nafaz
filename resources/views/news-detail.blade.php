@include('partials.header')

<section class="article-page">
    <div class="article-container">

        <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">

        <h1>{{ $item['title'] }}</h1>

        <div class="article-text">
            {!! nl2br(e($item['content'])) !!}
        </div>

        <div class="article-actions">
            @if ($id == 1)
                <a href="#" class="resource-btn">
                    View Related Resources →
                </a>
            @endif

            <a href="{{ route('news') }}" class="back-btn">
                ← Back to News
            </a>
        </div>

    </div>
</section>

@include('partials.footer')