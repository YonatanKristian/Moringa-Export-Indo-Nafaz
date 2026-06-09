@include('partials.header')

<!-- HERO -->
<section class="news-hero">
    <h1>Our <span>News</span>.</h1>
    <p>Insights, updates, and industry knowledge</p>
</section>

<!-- CONTENT -->
<section class="news-page">

    <div class="news-grid">

        @foreach ($news as $id => $item)
            <article class="news-card">
                <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] }}">

                <div class="news-content">
                    <h3>{{ $item['title'] }}</h3>
                    <p>{{ $item['excerpt'] }}</p>

                    <a href="{{ route('news.detail', $id) }}" class="news-link">
                        Show More →
                    </a>
                </div>
            </article>
        @endforeach

    </div>

</section>

@include('partials.footer')