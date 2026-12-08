<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>新しい旅を記録 | 47Memories</title>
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
      <a href="{{ $wishlistUrl ?? '#' }}">行きたい場所</a>
      <a class="active" href="{{ $tripIndexUrl ?? '#' }}">旅の記録</a>
    </nav>
    <a class="back-link" href="{{ $tripIndexUrl ?? '#' }}">一覧へ戻る</a>
  </header>

  <main class="site-main form-main">
   @php($selectedPrefectureId = old('prefecture_id', $selectedPrefectureId ?? null))
    <div class="crumbs"><a href="{{ $tripIndexUrl ?? '#' }}">旅の記録</a><span>/</span><span>新しい旅</span></div>
    <section class="form-heading">
      <p class="eyebrow">A NEW PAGE IN YOUR JOURNAL</p>
      <h1>旅を記録する</h1>
      <p>旅先のこと、見た景色、心に残ったことを綴りましょう。</p>
    </section>

    <form class="trip-form" action="{{ $tripStoreUrl ?? '#' }}" method="POST" enctype="multipart/form-data">
      @csrf
      <div class="form-section">
        <div class="form-section-heading"><span>01</span><div><h2>旅の基本情報</h2><p>いつ、どこへ行ったかを記録します。</p></div></div>
        <div class="form-fields">
          <label class="field field-wide">
            <span>旅のタイトル <b>必須</b></span>
            <input type="text" name="title" value="{{ old('title') }}" placeholder="例：秋の京都、朝の寺町さんぽ" required maxlength="120">
            @error('title')<small class="field-error">{{ $message }}</small>@enderror
          </label>
          <div class="field-date-row">
            <label class="field"><span>出発日 <b>必須</b></span><input type="date" name="start_date" value="{{ old('start_date') }}" required>@error('start_date')<small class="field-error">{{ $message }}</small>@enderror</label>
            <span class="date-separator">—</span>
            <label class="field"><span>帰着日 <b>必須</b></span><input type="date" name="end_date" value="{{ old('end_date') }}" required>@error('end_date')<small class="field-error">{{ $message }}</small>@enderror</label>
          </div>
        </div>
      </div>

      <div class="form-section">
        <div class="form-section-heading"><span>02</span><div><h2>旅の日記</h2><p>短いメモでも、あとから大切な思い出になります。</p></div></div>
        <label class="field field-wide">
          <span>日記</span>
          <textarea name="diary" rows="7" placeholder="旅先で感じたこと、印象に残った景色など">{{ old('diary') }}</textarea>
          @error('diary')<small class="field-error">{{ $message }}</small>@enderror
        </label>
      </div>

      <div class="form-section">
        <div class="form-section-heading"><span>03</span><div><h2>写真と旅のかけら</h2><p>写真やチケットなど、旅の記憶を添えて。</p></div></div>
        <label class="field field-wide">
          <span>写真</span>
          <input class="file-input" type="file" name="photos[]" accept="image/*" multiple>
          <small class="field-help">複数の写真を選択できます。</small>
          @error('photos.*')<small class="field-error">{{ $message }}</small>@enderror
        </label>
        <div class="form-fields optional-fields">
          <label class="field"><span>チケット・場所の名前</span><input type="text" name="ticket_name" value="{{ old('ticket_name') }}" placeholder="例：美術館の入館券"></label>
          <label class="field"><span>チケットのメモ</span><input type="text" name="ticket_note" value="{{ old('ticket_note') }}" placeholder="例：10月2日 11:00"></label>
        </div>
      </div>

      <div class="form-actions">
        <a class="button button-light" href="{{ $tripIndexUrl ?? '#' }}">キャンセル</a>
        <button class="button button-dark" type="submit">旅の記録を保存 <span>↗</span></button>
      </div>
    </form>
  </main>
</body>
</html>


