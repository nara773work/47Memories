<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>都道府県一覧 | 47Memories</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/prefectures.css') }}">
</head>
<body>
    <header class="site-header">
        <a class="brand" href="{{ url('/') }}" aria-label="47Memories トップ">
            <span class="brand-mark">47</span>
            <span>47Memories</span>
        </a>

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
                <a
                    class="prefecture-card"
                    href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}"
                >
                    <span class="card-number">
                        {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}
                    </span>

                    <span class="card-name">{{ $prefecture->name }}</span>

                    <span class="card-meta">
                        @if(isset($prefecture->trips_count))
                            旅の記録 {{ $prefecture->trips_count }} 件
                        @else
                            旅のページを見る
                        @endif
                    </span>

                    <span class="card-arrow" aria-hidden="true">↗</span>
                </a>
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