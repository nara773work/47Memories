```blade
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $prefecture->name }}の旅を記録 | 47Memories</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/trips.css') }}">
</head>
<body>
    <x-header :prefecture="$prefecture" active="trips" />

    <main class="site-main form-main edit-main">
        <div class="crumbs">
            <a href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}">
                {{ $prefecture->name }}の旅
            </a>
            <span>/</span>
            <span>新しい旅を記録</span>
        </div>

        <section class="form-heading">
            <p class="eyebrow">CREATE YOUR JOURNAL</p>
            <h1>新しい旅を記録する</h1>
            <p>写真や日記と一緒に、大切な旅の思い出を残しましょう。</p>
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
                        <p>タイトルと旅行期間を入力します。</p>
                    </div>
                </div>

                <div class="form-fields">
                    <label class="field field-wide">
                        <span>旅行タイトル <b>必須</b></span>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title') }}"
                            maxlength="120"
                            required
                        >
                        @error('title')
                            <small class="field-error">{{ $message }}</small>
                        @enderror
                    </label>

                    <div class="field-date-row">
                        <label class="field">
                            <span>旅行開始日 <b>必須</b></span>
                            <input
                                type="date"
                                name="start_date"
                                value="{{ old('start_date') }}"
                                required
                            >
                            @error('start_date')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </label>

                        <label class="field">
                            <span>旅行終了日 <b>必須</b></span>
                            <input
                                type="date"
                                name="end_date"
                                value="{{ old('end_date') }}"
                                required
                            >
                            @error('end_date')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </div>
            </section>

            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>02</span>
                    <div>
                        <h2>写真アルバム</h2>
                        <p>旅先で撮影した写真を追加します。</p>
                    </div>
                </div>

                <label class="field field-wide add-photos-field">
                    <span>旅行写真</span>
                    <input
                        class="file-input"
                        id="new-photos-input"
                        type="file"
                        name="photos[]"
                        accept="image/*"
                        multiple
                    >
                    <small class="field-help">最大40枚まで登録できます。</small>
                    @error('photos')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                    @error('photos.*')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            </section>

            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>03</span>
                    <div>
                        <h2>チケット・旅のかけら</h2>
                        <p>チケットやパンフレットなど、旅の記念を残せます。</p>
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
                    <small class="field-help">最大10枚まで追加できます。</small>
                    <small class="field-error" id="memorabilia-error" hidden></small>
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
                        <h2>旅の日記</h2>
                        <p>旅先で感じたことや思い出を自由に残しましょう。</p>
                    </div>
                </div>

                <label class="field field-wide">
                    <span>日記</span>
                    <textarea name="diary" rows="8">{{ old('diary') }}</textarea>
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
```