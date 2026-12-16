<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @viteReactRefresh
    @vite([
    'resources/css/app.css',
    'resources/js/app.jsx',
    'resources/js/visitedPlace.js',
    'resources/js/photoAlbum.js'
    ])

    <title>{{ $trip->title }}｜{{ $prefecture->name }}旅行 | 47Memories</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&display=swap"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">


</head>

<body>
    <x-header :prefecture="$prefecture" active="trips" />

    <main class="travel-main">

        {{-- 旅行タイトル --}}
        <section class="travel-hero">
            <div class="travel-hero-copy">

                <div class="travel-meta">
                    <span class="travel-prefecture">{{ $prefecture->name }}</span>

                    <span>
                        @if ($trip->start_date)
                            {{ \Illuminate\Support\Carbon::parse($trip->start_date)->format('Y.m.d') }}
                        @endif

                        @if ($trip->end_date)
                            — {{ \Illuminate\Support\Carbon::parse($trip->end_date)->format('Y.m.d') }}
                        @endif
                    </span>
                </div>

                <h1>{{ $trip->title }}</h1>
            </div>

            <a
                class="travel-edit-button"
                href="{{ route('trip.edit', ['trip' => $trip->id]) }}"
            >
                <span aria-hidden="true">✎</span>
                記録を編集
            </a>
        </section>

        <div class="memory-layout">

            {{-- 01 写真アルバム --}}
            
            <section class="memory-card memory-album" data-photo-album>
                <p class="memory-kicker">01 / ALBUM</p>

                <div class="memory-section-heading">
                    <h2>旅のアルバム</h2>

                    <span class="memory-count">
                        {{ $photos->count() }} PHOTOS
                    </span>
                </div>

                {{-- 写真カテゴリー --}}
                <div class="album-index" aria-label="写真カテゴリー">
                    <button
                        type="button"
                        class="index-tab index-tab-all is-active"
                        data-album-category=""
                        aria-pressed="true"
                    >
                        ALL
                    </button>

                    @foreach ($photoCategories as $category)
                        <button
                            type="button"
                            class="index-tab"
                            data-album-category="{{ $category->id }}"
                            aria-pressed="false"
                        >
                            {{ $category->name }}
                        </button>
                    @endforeach
                </div>

                <div class="album-book">
                    <div class="album-paper">
                        <div class="photo-slideshow">

                            {{-- 写真一覧 --}}
                        <div class="album-spread" data-album-spread>
                            @foreach ($photos as $photo)
                                <figure
                                    class="slideshow-slide"
                                    data-album-photo
                                    data-photo-category-id="{{ $photo->photo_category_id ?? '' }}"
                                >
                                    <div class="slideshow-photo">
                                        <img
                                            src="{{ asset('storage/' . $photo->path) }}"
                                            alt="{{ $photo->caption ?: '旅行の写真' }}"
                                            loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                                        >

                                        {{-- 写真削除フォーム --}}
                                        <form
                                            action="{{ route('trip.photodelete', [
                                                'trip' => $trip->id,
                                                'photo' => $photo->id,
                                            ]) }}"
                                            method="POST"
                                            class="photo-delete-form"
                                            onsubmit="return confirm('この写真を削除しますか？');"
                                        >
                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="photo-delete-button"
                                                aria-label="写真を削除"
                                            >
                                                ×
                                            </button>
                                        </form>
                                    </div>

                                    <figcaption class="slideshow-caption">
                                        {{ $photo->caption ?: '旅の写真' }}
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>
                            

                            {{-- 写真がない場合 --}}
                            <p class="album-empty" data-album-empty hidden>
                                写真を添えると、旅のページができあがります。
                            </p>

                            {{-- ページ送り --}}
                            <div class="slideshow-controls" data-album-controls>
                                <button
                                    class="album-turn"
                                    type="button"
                                    data-album-prev
                                    aria-label="前のページ"
                                >‹</button>

                                <span class="album-page-label" aria-live="polite">
                                    <span data-album-current>1</span>
                                    /
                                    <span data-album-total>1</span>
                                </span>

                                <button
                                    class="album-turn"
                                    type="button"
                                    data-album-next
                                    aria-label="次のページ"
                                >›</button>
                            </div>

                        </div>
                    </div>
                </div>
            </section>


            {{-- 右側 --}}
            <aside class="memory-side">

                {{-- 02 旅のかけら --}}
                <section class="memory-card memory-ticket">
                    <p class="memory-kicker">02 / KEEPSAKES</p>
                    <h2>旅のかけら</h2>

                    @php
                        $keepsakeSlides = $trip->memorabilia->chunk(2);
                    @endphp

                    <div class="keepsake-slideshow" data-keepsake-slideshow>
                        @forelse ($keepsakeSlides as $slide)
                            <div class="slideshow-slide {{ $loop->first ? 'is-active' : '' }}">
                                <div class="ticket-grid">

                                    @foreach ($slide as $item)
                                        <figure class="ticket-item">
                                            <div class="ticket-image">
                                                <img
                                                    src="{{ asset('storage/' . $item->path) }}"
                                                    alt="{{ $item->caption ?: '旅のチケット' }}"
                                                    loading="{{ $loop->parent->first ? 'eager' : 'lazy' }}"
                                                >

                                                {{-- チケット削除フォーム --}}
                                                <form
                                                    action="{{ route('trip.memorabiliadelete', [
                                                        'trip' => $trip->id,
                                                        'memorabilia' => $item->id,
                                                    ]) }}"
                                                    method="POST"
                                                    class="ticket-delete-form"
                                                    onsubmit="return confirm('このチケットを削除しますか？');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button
                                                        type="submit"
                                                        class="ticket-delete-button"
                                                        aria-label="チケットを削除"
                                                    >
                                                        ×
                                                    </button>
                                                </form>
                                            </div>

                                            <figcaption>
                                                {{ $item->caption ?: '旅のかけら' }}
                                            </figcaption>
                                        </figure>
                                    @endforeach

                                </div>
                            </div>
                        @empty
                            <p class="memory-note">
                                旅のかけらは、ここに並びます。
                            </p>
                        @endforelse

                        
                    <div class="slideshow-controls">
                        <button
                            class="album-turn"
                            type="button"
                            data-keepsake-prev
                            aria-label="前のページ"
                        >‹</button>

                        <span class="album-page-label" aria-live="polite">
                            <span data-keepsake-current>1</span>
                            /
                            <span data-keepsake-total>{{ $keepsakeSlides->count() }}</span>
                        </span>

                        <button
                            class="album-turn"
                            type="button"
                            data-keepsake-next
                            aria-label="次のページ"
                        >›</button>
                    </div>

                    </div>
                </section>

                <div class="memory-side-bottom">

                    {{-- 03 ToDoリスト --}}
                    <section class="memory-card memory-todo">
                        <p class="memory-kicker">03 / LITTLE NOTES</p>
                        <h2>ToDoリスト</h2>

                        <form
                            action="{{ route('todo.store', ['prefecture' => $prefecture->id, 'trip' => $trip->id]) }}"
                            method="POST"
                            class="todo-form"
                        >
                            @csrf

                            <input
                                type="text"
                                name="body"
                                placeholder="✈行きたい場所ややりたいこと"
                                value="{{ old('body') }}"
                                required
                                maxlength="255"
                            >

                            <button type="submit">＋ 追加</button>
                        </form>

                        <p class="memory-kicker">TO DO</p>

                        <ul class="memory-checklist">
                            @foreach ($tripTodos->where('isdone', false) as $todo)
                                <li>
                                    <form
                                        action="{{ route('todo.done', [
                                            'prefecture' => $prefecture->id,
                                            'trip' => $trip->id,
                                            'todo' => $todo->id,
                                        ]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" aria-label="完了にする">
                                            □
                                        </button>
                                    </form>

                                    <span>{{ $todo->body }}</span>

                                    <form
                                        action="{{ route('todo.destroy', [
                                            'prefecture' => $prefecture->id,
                                            'trip' => $trip->id,
                                            'todo' => $todo->id,
                                        ]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" aria-label="削除する">×</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>

                        <p class="memory-kicker">DONE ✓</p>

                        <ul class="memory-checklist">
                            @foreach ($tripTodos->where('isdone', true) as $todo)
                                <li>
                                    <form
                                        action="{{ route('todo.done', [
                                            'prefecture' => $prefecture->id,
                                            'trip' => $trip->id,
                                            'todo' => $todo->id,
                                        ]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit" aria-label="未完了に戻す">
                                            ✓
                                        </button>
                                    </form>

                                    <span>{{ $todo->body }}</span>

                                    <form
                                        action="{{ route('todo.destroy', [
                                            'prefecture' => $prefecture->id,
                                            'trip' => $trip->id,
                                            'todo' => $todo->id,
                                        ]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" aria-label="削除する">×</button>
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </section>

                    {{-- 05 市区町村マップ --}}
                    
                    <section
                        class="memory-card memory-map"
                        id="municipality-section"
                        data-search-url="{{ route('trip.visitedPlaces.search', $trip) }}"
                        data-store-url="{{ route('trip.visitedPlaces.store', $trip) }}"
                        data-csrf-token="{{ csrf_token() }}"
                        data-selected-place-ids="{{ $trip->visitedPlaces->pluck('id')->values()->toJson() }}"
                    >
                        <p class="memory-kicker">05 / PLACES</p>
                        <h2>歩いた軌跡 🐾</h2>

                        <div class="municipality-search">
                            <label for="municipality-search">
                                訪れた市区町村
                            </label>

                            <div class="municipality-search-form">
                                <input
                                    type="search"
                                    id="municipality-search"
                                    placeholder="市区町村名を検索..."
                                    autocomplete="off"
                                >

                                <button type="button" id="municipality-search-button">
                                    検索
                                </button>
                            </div>

                            <p id="municipality-search-message"></p>

                            <div id="municipality-search-results"
                                class="municipality-search-results">
                            </div>
                        </div>

                        <div class="selected-municipalities">
                            <p>訪れた街</p>

                            <div id="selected-municipalities-list">
                                @forelse ($trip->visitedPlaces as $place)
                                    <span class="municipality-tag">
                                        {{ $place->name }}
                                    </span>
                                @empty
                                    <p>まだ訪問先が登録されていません。</p>
                                @endforelse
                            </div>
                        </div>

                        @php
                            $visitedPlacesForMap = $trip->visitedPlaces->map(function ($place) {
                                return [
                                    'name' => $place->name,
                                    'latitude' => $place->latitude,
                                    'longitude' => $place->longitude,
                                ];
                            })->values();
                        @endphp

                        <div
                            id="visited-place-map-root"
                            class="municipality-map"
                            data-prefecture="{{ $prefecture->name }}"
                            data-visited-places="{{ json_encode($visitedPlacesForMap, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"
                            aria-label="訪問した市区町村の地図"
                        ></div>

                        <p class="map-caption">📍 訪れた街の記録</p>
                    </section>


                </div>
            </aside>

            
{{-- 歩数：日記の上に横線を配置 --}}
@php
    $steps = (int) ($trip->steps ?? 0);

    // 50,000歩を100%とする
    $stepsPercentage = min(100, ($steps / 50000) * 100);

    // 1,000歩につき足跡を1つ表示
    $pawCount = $steps > 0
        ? (int) ceil(min($steps, 50000) / 1000)
        : 0;
@endphp

<section class="memory-distance" aria-label="歩いた歩数">

    <div class="distance-heading">
        <span class="memory-kicker">WALKED STEPS</span>
        <strong>{{ number_format($steps) }} 歩</strong>
    </div>

    <div class="distance-journey">
        <div class="distance-track"
            role="progressbar"
            aria-label="歩いた歩数"
            aria-valuemin="0"
            aria-valuemax="50000"
            aria-valuenow="{{ min($steps, 50000) }}"
        >
            <span
                class="distance-fill"
                style="width: {{ $stepsPercentage }}%"
            ></span>

            @for ($i = 0; $i < $pawCount; $i++)
                <span
                    class="distance-footprint {{ $i % 2 === 0 ? 'paw-top' : 'paw-bottom' }}"
                    style="left: {{ ($i + 1) / $pawCount * $stepsPercentage }}%"
                    aria-hidden="true"
                >🐾</span>
            @endfor
        </div>

        <div class="distance-scale" aria-hidden="true">
            <span>0 歩</span>
            <span>50,000 歩</span>
        </div>
    </div>

</section>


            {{-- 04 日記 --}}
            <section class="memory-card memory-diary">
                <p class="memory-kicker">04 / MY JOURNAL</p>
                <h2>旅の日記 ✎</h2>

                <div class="diary-paper">
                    @if ($trip->diary)
                        <p>{{ $trip->diary }}</p>
                    @else
                        <p class="memory-note">
                            この旅の日記はまだありません。
                        </p>
                    @endif
                </div>

                <p class="diary-sign">
                    記憶をページに綴じて。
                </p>
            </section>

        </div>
    </main>
</body>
</html>
