<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>新しい旅を記録 | 47Memories</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&family=Zen+Old+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/common.css') }}">
  <link rel="stylesheet" href="{{ asset('css/trips.css') }}">
</head>

<body>
<x-header :prefecture="$prefecture" active="trips" />

  <main class="site-main form-main">
   @php($selectedPrefectureId = old('prefecture_id', $selectedPrefectureId ?? null))
    <div class="crumbs"><a href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}">旅の記録</a><span>/</span><span>新しい旅</span></div>
    <section class="form-heading">
      <p class="eyebrow">A NEW PAGE IN YOUR JOURNAL</p>
      <h1>旅を記録する</h1>
      <p>旅先のこと、見た景色、心に残ったことを綴りましょう。</p>
    </section>

    <form
    class="trip-form journal-form"
    action="{{ route('trip.store', ['prefecture' => $prefecture->id]) }}"
    method="POST"
    enctype="multipart/form-data"
>
    @csrf

    <section class="form-section journal-form-card">
        <div class="form-section-heading">
            <span>01</span>
            <div>
                <h2>旅の基本情報</h2>
                <p>いつ、どこへ行ったかを記録します</p>
            </div>
        </div>

        <div class="form-fields">
            <label class="field field-wide">
                <span>旅行タイトル <b>*</b></span>
                <input
                    type="text"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="例：秋の京都、朝の寺町さんぽ"
                    maxlength="120"
                    required
                >
                @error('title')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>旅行開始日 <b>*</b></span>
                <input type="date" name="start_date" value="{{ old('start_date') }}" required>
                @error('start_date')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>

            <label class="field">
                <span>旅行終了日</span>
                <input type="date" name="end_date" value="{{ old('end_date') }}" required>
                @error('end_date')
                    <small class="field-error">{{ $message }}</small>
                @enderror
            </label>
        </div>
    </section>

    <section class="form-section journal-form-card">
        <div class="form-section-heading">
            <span>02</span>
            <div>
                <h2>写真アルバム</h2>
                <p>写真は最大40枚。選んだ順番をあとから並べ替えられます。</p>
            </div>
        </div>

        <label class="field field-wide">
            <span>写真を選択</span>
            <input
                class="file-input"
                id="photos-input"
                type="file"
                name="photos[]"
                accept="image/*"
                multiple
            >
            <small class="field-help">選べる写真は40枚までです。</small>
            <small class="field-error" id="photos-client-error" hidden></small>
            @error('photos')
                <small class="field-error">{{ $message }}</small>
            @enderror
            @error('photos.*')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </label>

        <div class="photo-preview-list" id="photo-preview-list"></div>
    </section>

    <section class="form-section journal-form-card">
        <div class="form-section-heading">
            <span>03</span>
            <div>
                <h2>チケット・旅のかけら</h2>
                <p>チケットや旅先でもらった紙ものを残します。</p>
            </div>
        </div>

        <label class="field field-wide">
            <span>チケット類の画像</span>
            <input
                class="file-input"
                id="memorabilia-input"
                type="file"
                name="memorabilia[]"
                accept="image/*"
                multiple
            >
            <small class="field-help">最大10枚まで選択できます</small>
            <small class="field-error" id="memorabilia-client-error" hidden></small>
            @error('memorabilia')
                <small class="field-error">{{ $message }}</small>
            @enderror
            @error('memorabilia.*')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </label>
    </section>

    <section class="form-section journal-form-card">
        <div class="form-section-heading">
            <span>04</span>
            <div>
                <h2>旅のDone</h2>
                <p>やったこと、行った場所をリスト化します</p>
            </div>
        </div>

        <div class="todo-input-list" id="todo-input-list">
            <label class="field todo-input-row">
                <span>ToDo 01</span>
                <input type="text" name="todos[]" placeholder="例：朝市で海鮮丼を食べる">
            </label>
        </div>

        <button class="add-todo-button" id="add-todo-button" type="button">
            ＋ ToDoを追加
        </button>
    </section>

    <section class="form-section journal-form-card">
        <div class="form-section-heading">
            <span>05</span>
            <div>
                <h2>旅の日記</h2>
                <p>見た景色や、心に残ったことを書き留めます</p>
            </div>
        </div>

        <label class="field field-wide">
            <span>日記</span>
            <textarea
                name="diary"
                rows="7"
                placeholder="旅先で感じたこと、印象に残った景色など"
            >{{ old('diary') }}</textarea>
            @error('diary')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </label>
    </section>

    <div class="form-actions">
        <a
            class="button button-light"
            href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}"
        >キャンセル</a>

        <button class="button button-dark" type="submit">
            旅の記録を保存 <span>↗</span>
        </button>
    </div>
</form>
  </main>
</body>
</html>


