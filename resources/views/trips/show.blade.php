<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $trip->title }}｜{{ $prefecture->name }}旅行 | 47Memories</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/show.css') }}">
</head>
<body>
    <x-header :prefecture="$prefecture" active="trips" />

    <main class="travel-main">
        <div class="travel-crumbs">
            <a href="{{ route('prefecture.index') }}">都道府県一覧</a>
            <span>/</span>
            <a href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}">
                {{ $prefecture->name }}の旅
            </a>
            <span>/</span>
            <span>{{ $trip->title }}</span>
        </div>

        <section class="travel-hero">
    <div class="travel-hero-copy">
        <p class="travel-eyebrow">
            A JOURNAL OF {{ strtoupper($prefecture->name) }}
        </p>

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
        <p class="travel-lead">見た景色、歩いた道、心に残ったこと。</p>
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
            <section class="memory-card memory-ticket">
                <p class="memory-kicker">01 / ALBUM</p>
                    <h2>旅のアルバム</h2>
                <div class="memory-section-heading">
                    <div class="album-index" aria-label="アルバムのインデックス">
                        <span class="index-tab index-tab-all">ALL</span>
                            @foreach ($photoCategories as $category)
                                <span class="index-tab">
                                    {{ $category->name }}
                                </span>
                            @endforeach
                    </div>
                    <span class="memory-count">{{ $photos->total() }} PHOTOS</span>
                </div>

                <div class="album-book">
                    <div class="album-paper">
                        <div class="album-photo-grid">
                            @forelse ($photos as $photo)
                                <figure class="album-photo">
                                    <div class="album-photo-frame">
                                        <img
                                            src="{{ asset('storage/' . $photo->path) }}"
                                            alt="{{ $photo->caption ?: $trip->title }}"
                                            loading="lazy"
                                        >
                                    </div>

                                    <form
                                        class="photo-caption-form"
                                        action="{{ route('trip.photo.caption', [
                                            'trip' => $trip->id,
                                            'photo' => $photo->id,
                                        ]) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <label class="sr-only" for="caption-{{ $photo->id }}">
                                            写真のキャプション
                                        </label>

                                        <input
                                            id="caption-{{ $photo->id }}"
                                            class="photo-caption-input"
                                            type="text"
                                            name="caption"
                                            value="{{ $photo->caption }}"
                                            maxlength="50"
                                            placeholder="この写真の思い出を書く"
                                        >

                                        <button class="photo-caption-save" type="submit">保存</button>

                                        @error('caption')
                                            <small class="field-error">{{ $message }}</small>
                                        @enderror
                                    </form>
                                </figure>
                            @empty
                                <p class="album-empty">写真を添えると、旅のページができあがります。</p>
                            @endforelse
                        </div>

                        <span class="album-page-number">
                            {{ str_pad($photos->currentPage(), 2, '0', STR_PAD_LEFT) }}
                        </span>
                    </div>

                    <nav class="album-controls" aria-label="アルバムのページ送り">
                        @if ($photos->previousPageUrl())
                            <a
                                class="album-turn"
                                href="{{ $photos->previousPageUrl() }}"
                                data-page-turn="prev"
                                aria-label="前のページ"
                            >‹</a>
                        @else
                            <span class="album-turn is-disabled" aria-hidden="true">‹</span>
                        @endif

                        <span class="album-page-label">
                            {{ $photos->currentPage() }}
                            <span>/</span>
                            {{ $photos->lastPage() }} PAGE
                        </span>

                        @if ($photos->nextPageUrl())
                            <a
                                class="album-turn"
                                href="{{ $photos->nextPageUrl() }}"
                                data-page-turn="next"
                                aria-label="次のページ"
                            >›</a>
                        @else
                            <span class="album-turn is-disabled" aria-hidden="true">›</span>
                        @endif
                    </nav>
                </div>
            </section>

            <aside class="memory-side">
                <section class="memory-card memory-ticket">
                    <p class="memory-kicker">02 / KEEPSAKES</p>
                    <h2>旅のかけら</h2>

                    <div class="ticket-grid">
                        @forelse ($trip->memorabilia as $item)
                            <figure class="ticket-item">
                                <div class="ticket-image">
                                    <img
                                        src="{{ asset('storage/' . $item->path) }}"
                                        alt="{{ $item->caption ?: '旅のチケット' }}"
                                        loading="lazy"
                                    >
                                </div>
                                <figcaption>{{ $item->caption ?: '旅のかけら' }}</figcaption>
                            </figure>
                        @empty
                            <p class="memory-note">旅のかけらは、ここに並びます。</p>
                        @endforelse
                    </div>
                    <nav class="album-controls" aria-label="アルバムのページ送り">
                        @if ($photos->previousPageUrl())
                            <a
                                class="album-turn"
                                href="{{ $photos->previousPageUrl() }}"
                                data-page-turn="prev"
                                aria-label="前のページ"
                            >‹</a>
                        @else
                            <span class="album-turn is-disabled" aria-hidden="true">‹</span>
                        @endif

                        <span class="album-page-label">
                            {{ $photos->currentPage() }}
                            <span>/</span>
                            {{ $photos->lastPage() }} PAGE
                        </span>

                        @if ($photos->nextPageUrl())
                            <a
                                class="album-turn"
                                href="{{ $photos->nextPageUrl() }}"
                                data-page-turn="next"
                                aria-label="次のページ"
                            >›</a>
                        @else
                            <span class="album-turn is-disabled" aria-hidden="true">›</span>
                        @endif
                    </nav>
                </section>

                <section class="memory-card memory-todo">
                    <p class="memory-kicker">03 / LITTLE NOTES</p>
                    <h2>Doneリスト</h2>
                    <ul class="memory-checklist">
                        @forelse($tripTodos as $todo)
                            <li>{{$todo->body}}</li>                            
                        @empty
                            <li>旅の思い出をリスト化しましょう</li>
                        @endforelse
                    </ul>
                </section>
            </aside>

            {{-- 日記 --}}
            <section class="memory-card memory-diary">
                <p class="memory-kicker">04 / MY JOURNAL</p>
                <h2>旅の日記✎</h2>

                <div class="diary-paper">
                    @if ($trip->diary)
                        <p>{{ $trip->diary }}</p>
                    @else
                        <p class="memory-note">この旅の日記はまだありません。</p>
                    @endif
                </div>
                <p class="diary-sign">記憶をページに綴じて。</p>
            </section>

            {{-- 地図・場所 --}}
            <section class="memory-card memory-map">
                <p class="memory-kicker">05 / PLACES</p>
                <h2>歩いた軌跡🐾</h2>

                <div class="map-art" aria-label="地図のイメージ">
                    <span class="map-road map-road-one"></span>
                    <span class="map-road map-road-two"></span>
                    <span class="map-pin">●</span>
                    <span class="map-label">{{ $prefecture->name }}</span>
                </div>

                <p class="map-caption">📍 {{ $prefecture->name }}で過ごした時間</p>
            </section>
        </div>

        <nav class="travel-bottom-nav" aria-label="旅行記録ナビゲーション">
            <a href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}">
                ← {{ $prefecture->name }}の旅行一覧へ
            </a>
            <span>Collect moments, not things.</span>
        </nav>
    </main>

    <script>
        document.querySelectorAll('[data-page-turn]').forEach((link) => {
            link.addEventListener('click', (event) => {
                if (
                    event.button !== 0 ||
                    event.metaKey ||
                    event.ctrlKey ||
                    event.shiftKey ||
                    event.altKey
                ) {
                    return;
                }

                event.preventDefault();

                const book = link.closest('.album-book');
                const direction = link.dataset.pageTurn;

                if (!book) {
                    window.location.href = link.href;
                    return;
                }

                book.classList.add(
                    direction === 'next' ? 'is-turning-next' : 'is-turning-prev'
                );

                window.setTimeout(() => {
                    window.location.href = link.href;
                }, 320);
            });
        });
    </script>
</body>
</html>