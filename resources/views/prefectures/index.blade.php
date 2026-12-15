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
    @viteReactRefresh
    @vite([
        'resources/css/app.css',
        'resources/js/app.jsx',
    ])
</head>
<body>
    <header class="site-header">
        <nav class="site-nav" aria-label="メインナビゲーション">
            <a class="active" href="{{ route('prefecture.index') }}">都道府県一覧</a>
        </nav>
    </header>

    <main class="page">

        <section class="list-heading" aria-labelledby="prefecture-list-title">
            <div>
                <p class="eyebrow">CHOOSE YOUR DESTINATION</p>
            </div>
            <span class="list-count">{{ $prefectures->count() }} <small>PLACES</small></span>
        </section>
        
        <section class="prefecture-map-section">
            <div id="prefecture-map"></div>
        </section>

        @php
            $prefectureData = $prefectures->map(function ($prefecture) {
                $representativePhotos = $prefecture->trips
                    ->flatMap(function ($trip) {
                        return $trip->photos;
                    })
                    ->take(2)
                    ->map(function ($photo) {
                        return asset('storage/' . $photo->path);
                    })
                    ->values();

                return [
                    'id' => $prefecture->id,
                    'name' => $prefecture->name,
                    'trip_count' => $prefecture->trips_count,
                    'index' => $representativePhotos,
                ];
            })->values();
        @endphp

<script>
    window.prefectureData = {{ Illuminate\Support\Js::from($prefectureData) }};
</script>


        <footer class="page-footer">
            <span>47MEMORIES</span>
            <span>Collect moments, not things.</span>
        </footer>
    </main>
</body>
</html>