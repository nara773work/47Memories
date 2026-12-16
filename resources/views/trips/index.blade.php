<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>旅の記録 | 47Memories</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  <link rel="stylesheet" href="{{ asset('css/trips.css') }}">
</head>
<body>
<x-header :prefecture="$prefecture" active="trips" />

  <main class="site-main">
    <section class="page-heading">
      <div>
        <p class="eyebrow">YOUR TRAVEL JOURNAL</p>
        <h1>{{ $prefecture->name}}旅行一覧</h1>
        <p class="page-lead">訪れた場所と、忘れたくない景色を。</p>
      </div>
      <a class="button button-dark" href="{{ route('trip.create', ['prefecture' => $prefecture->id]) }}">旅を記録する <span>↗</span></a>
    </section>

    <section class="filter-bar" aria-label="旅行記録の絞り込み">
      <div><span class="filter-label">ALL JOURNEYS</span><span class="filter-count">{{ $trips->count() }} TRIPS</span></div>
    </section>

    <section class="trip-grid" aria-label="旅行記録一覧">
      @forelse($trips as $trip)
        
        <article class="trip-card">
            <a class="trip-card-link"
              href="{{ route('trip.show', [
                  'prefecture' => $prefecture->id,
                  'trip' => $trip->id
              ]) }}">

                <div class="trip-card-image">
                    @if($trip->photos->isNotEmpty())
                        <img src="{{ asset('storage/' . $trip->photos->first()->path) }}"
                            alt="{{ $trip->title }}"
                            loading="lazy">
                    @else
                        <span class="image-placeholder" aria-hidden="true">47</span>
                    @endif

                    <span class="card-region">
                        {{ $trip->prefecture->name ?? $prefecture->name ?? '' }}
                    </span>
                </div>

                <div class="trip-card-body">
                    <div class="card-meta">
                        <span>{{ optional($trip->start_date)->format('Y.m.d') ?? $trip->start_date }}</span>
                        @isset($trip->end_date)
                            <span>— {{ optional($trip->end_date)->format('Y.m.d') ?? $trip->end_date }}</span>
                        @endisset
                    </div>

                    <h2>{{ $trip->title }}</h2>
                </div>
            </a>

            {{-- 旅行削除ボタン --}}
            <form action="{{ route('trip.delete', [
                'prefecture' => $prefecture->id,
                'trip' => $trip->id
            ]) }}"
            method="POST"
            onsubmit="return confirm('この旅行記録を削除しますか？');">

                @csrf
                @method('DELETE')

                <button type="submit" class="trip-delete-button">
                    削除
                </button>
            </form>
        </article>

      @empty
        <div class="empty-panel">
          <span class="empty-mark">47</span>
          <h2>これから旅のページを綴りましょう</h2>
          <p>旅先で見つけた景色や思い出を、ここに残せます。</p>
          <a class="button button-dark" href="{{ route('trip.create',['prefecture' => $prefecture->id]) }}">最初の旅を記録する <span>↗</span></a>
        </div>
      @endforelse
    </section>

    @if(method_exists($trips, 'links'))
      <div class="pagination">{{ $trips->links() }}</div>
    @endif
  </main>
</body>
</html>
