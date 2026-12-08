<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $trip->title }}｜{{ $prefecture->name }}旅行 | 47Memories</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/trips.css') }}">
</head>
<body>
  <header class="topbar">
    <a class="brand" href="{{ $homeUrl ?? url('/') }}"><span class="brand-mark">47</span><span>47Memories</span></a>
    <nav class="nav" aria-label="メインナビゲーション">
      <a href="{{ $prefectureIndexUrl ?? '#' }}">都道府県一覧</a>
      <a href="{{ $wishlistUrl ?? '#' }}">{{ $prefecture->name }}の行きたい場所</a>
      <a class="active" href="{{ $tripIndexUrl ?? '#' }}">旅の記録</a>
    </nav>
    <a class="back-link" href="{{ $tripEditUrl ?? '#' }}">記録を編集 ↗</a>
  </header>

  <main class="site-main">
    <div class="crumbs">
      <a href="{{ $prefectureIndexUrl ?? '#' }}">47都道府県</a><span>/</span>
      <a href="{{ $tripIndexUrl ?? '#' }}">{{ $prefecture->name }}</a><span>/</span>
      <span>{{ $trip->title }}</span>
    </div>

    <section class="show-heading">
      <div class="trip-meta">
        <span class="pref-badge">{{ $prefecture->name }}</span>
        @isset($visitCount)<span class="visit-count">TRIP NO. {{ str_pad($visitCount, 2, '0', STR_PAD_LEFT) }}</span>@endisset
      </div>
      <p class="eyebrow">A JOURNAL OF PLACES &amp; LITTLE MOMENTS</p>
      <h1>{{ $trip->title }}</h1>
      <p class="date-line">
        {{ optional($trip->start_date)->format('Y.m.d') ?? $trip->start_date }}
        <span>—</span>
        {{ optional($trip->end_date)->format('Y.m.d') ?? $trip->end_date }}
      </p>
    </section>

    <section class="journal-book" aria-label="{{ $prefecture->name }}旅行のアルバム">
      <article class="book-page">
        <div class="page-top"><span class="eyebrow">FIELD NOTES — {{ strtoupper($prefecture->name) }}</span><span>{{ $trip->photos->count() }} PHOTOS</span></div>
        <div class="section-title-row"><div><span class="section-kicker">COLLECTED MOMENTS</span><h2>旅のかけら</h2></div><span class="soft-note">{{ $trip->photos->count() }} 枚の写真</span></div>
        <div class="photo-grid">
          @forelse($trip->photos as $photo)
            <figure class="photo-item">
              <div class="photo-frame"><img src="{{ asset('storage/' . $photo->path) }}" alt="{{ $photo->caption ?? $trip->title }}" loading="lazy"></div>
              <figcaption>{{ $photo->caption ?? $trip->title }}@isset($photo->note)<small>{{ $photo->note }}</small>@endisset</figcaption>
            </figure>
          @empty
            <p class="empty-state">写真を追加すると、ここに旅の景色が並びます。</p>
          @endforelse
        </div>
        <div class="page-foot"><span>47MEMORIES</span><span>01 — {{ str_pad((string) $trip->photos->count(), 2, '0', STR_PAD_LEFT) }}</span></div>
      </article>

      <article class="book-page journal-page">
        <span class="bookmark">{{ strtoupper($prefecture->name) }} · {{ optional($trip->start_date)->format('Y') ?? '' }}</span>
        <div class="page-top"><span class="eyebrow">PERSONAL TRAVEL JOURNAL</span><span>{{ optional($trip->start_date)->format('M Y') ?? '' }}</span></div>
        <div class="section-title-row journal-title"><div><span class="section-kicker">NOTES FROM THE ROAD</span><h2>旅の日記</h2></div></div>
        <div class="diary">
          @if(filled($trip->diary))<p>{{ $trip->diary }}</p>@else<p class="soft-note">この旅の日記は、まだ書かれていません。</p>@endif
        </div>
        <p class="journal-sign">— {{ $trip->title }}</p>

        <div class="detail-columns">
          @if(filled($trip->ticket_name ?? null))
            <section><h3 class="mini-heading">01　TICKET STUB</h3><div class="ticket"><small>{{ $trip->ticket_label ?? 'A MEMORY TO KEEP' }}</small><strong>{{ $trip->ticket_name }}</strong><span>{{ $trip->ticket_note ?? '' }}</span><em>KEPT</em></div></section>
          @endif
          @if($trip->places->isNotEmpty())
            <section><h3 class="mini-heading">02　PLACES WALKED</h3><ul class="place-list">@foreach($trip->places as $place)<li>{{ $place->name }}</li>@endforeach</ul></section>
          @endif
        </div>

        @if($tripTodos->isNotEmpty())
          <section class="checklist"><div class="checklist-heading"><h3 class="mini-heading">03　TRAVEL CHECKLIST</h3><span>{{ $tripTodos->count() }} ITEMS</span></div>
            <ul>@foreach($tripTodos as $todo)<li><span class="todo-check"></span>{{ is_string($todo) ? $todo : $todo->title }}</li>@endforeach</ul>
          </section>
        @endif
        <div class="page-foot"><span>NOTES TO REMEMBER</span><span>47 — M</span></div>
      </article>
    </section>

    <nav class="bottom-nav" aria-label="旅行記録ナビゲーション">
      <a href="{{ $previousTripUrl ?? $tripIndexUrl ?? '#' }}">← 前の旅</a>
      <span>Collect moments, not things.</span>
      <a href="{{ $nextTripUrl ?? $tripIndexUrl ?? '#' }}">次の旅 →</a>
    </nav>
  </main>
</body>
</html>
