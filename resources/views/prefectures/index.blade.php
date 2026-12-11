<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>都道府県一覧 | 47Memories</title>
    <script src="{{ asset('js/prefecture-cards.js') }}" defer></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/prefectures.css') }}">
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="メインナビゲーション">
            <a class="active" href="{{ route('prefecture.index') }}">都道府県一覧</a>
        </nav>
    </header>

    <main class="page">
        <section class="hero">
            <p class="eyebrow">A JOURNEY THROUGH JAPAN</p>
            <h1>47都道府県の、思い出を。</h1>
            <p class="hero-description">
                行きたい場所を見つけて、旅の思い出をページに綴る。
            </p>

            <div class="hero-bottom">
                <span>47 PREFECTURES</span>
                <span class="hero-line" aria-hidden="true"></span>
                <span>YOUR NEXT STORY STARTS HERE</span>
            </div>
        </section>

        <section class="list-heading" aria-labelledby="prefecture-list-title">
            <div>
                <p class="eyebrow">CHOOSE YOUR DESTINATION</p>
                <h2 id="prefecture-list-title">都道府県から探す</h2>
            </div>
            <span class="list-count">{{ $prefectures->count() }} <small>PLACES</small></span>
        </section>

        <section class="prefecture-grid" aria-label="都道府県一覧">
            @forelse($prefectures as $prefecture)
                <div class="prefecture-grid">
    @foreach ($prefectures as $prefecture)
        @php
            $photo = $prefecture->trips
                ->flatMap(fn ($trip) => $trip->photos)
                ->first();
        @endphp

        <a
            class="prefecture-card"
            href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}"
            aria-label="{{ $prefecture->name }}の旅行記録"
        >
            <span
                class="prefecture-photo"
                style="--prefecture-shape: url('{{ asset('images/prefectures/' . $prefecture->id . '.svg') }}')"
            >
                @if ($photo)
                    <img
                        src="{{ asset('storage/' . $photo->path) }}"
                        alt=""
                        loading="lazy"
                    >
                @else
                    <span class="prefecture-photo-empty" aria-hidden="true">47</span>
                @endif
            </span>
        </a>
    @endforeach
</div>
            @empty
                <p class="empty-message">都道府県がまだ登録されていません。</p>
            @endforelse
        </section>

        <footer class="page-footer">
            <span>47MEMORIES</span>
            <span>Collect moments, not things.</span>
        </footer>
    </main>
</body>
</html>