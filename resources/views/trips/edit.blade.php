<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $trip->title }}を編集 | 47Memories</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Klee+One:wght@400;600&family=Shippori+Mincho:wght@400;500;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/trips.css') }}">
</head>

<body>
    <x-header :prefecture="$trip->prefecture" active="trips" />

    <main class="site-main form-main edit-main">

        <div class="crumbs">
            <a href="{{ route('trip.index', ['prefecture' => $trip->prefecture->id]) }}">
                {{ $trip->prefecture->name }}の旅
            </a>
            <span>/</span>
            <span>記録を編集</span>
        </div>

        <section class="form-heading">
            <p class="eyebrow">EDIT YOUR JOURNAL</p>
            <h1>旅の記録を整える</h1>
            <p>写真の順番やキャプションも、ここから編集できます。</p>
        </section>

        <form
            class="trip-form journal-form"
            action="{{ route('trip.update', ['trip' => $trip->id]) }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf
            @method('PUT')

            {{-- 01 旅の基本情報 --}}
            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>01</span>
                    <div>
                        <h2>旅の基本情報</h2>
                        <p>タイトルと旅行期間を編集します。</p>
                    </div>
                </div>

                <div class="form-fields">
                    <label class="field field-wide">
                        <span>旅行タイトル <b>必須</b></span>
                        <input
                            type="text"
                            name="title"
                            value="{{ old('title', $trip->title) }}"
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
                                value="{{ old('start_date', optional($trip->start_date)->format('Y-m-d')) }}"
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
                                value="{{ old('end_date', optional($trip->end_date)->format('Y-m-d')) }}"
                                required
                            >
                            @error('end_date')
                                <small class="field-error">{{ $message }}</small>
                            @enderror
                        </label>
                    </div>
                </div>
            </section>

            {{-- 02 写真アルバム --}}
            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>02</span>
                    <div>
                        <h2>写真アルバム</h2>
                        <p>順番、キャプション、カテゴリを写真ごとに編集します。</p>
                    </div>
                </div>

                @if ($trip->photos->isNotEmpty())
                    <div class="edit-photo-list">
                        @foreach ($trip->photos->sortBy('sort') as $photo)
                            <article class="edit-photo-card">
                                <img
                                    class="edit-photo-image"
                                    src="{{ asset('storage/' . $photo->path) }}"
                                    alt="{{ $photo->caption ?: $trip->title }}"
                                >

                                <div class="edit-photo-fields">
                                    <label class="field">
                                        <span>表示順</span>
                                        <input
                                            type="number"
                                            name="photo_updates[{{ $photo->id }}][sort]"
                                            value="{{ old('photo_updates.'.$photo->id.'.sort', $photo->sort) }}"
                                            min="0"
                                            required
                                        >
                                    </label>

                                    <label class="field">
                                        <span>キャプション</span>
                                        <input
                                            type="text"
                                            name="photo_updates[{{ $photo->id }}][caption]"
                                            value="{{ old('photo_updates.'.$photo->id.'.caption', $photo->caption) }}"
                                            maxlength="255"
                                            placeholder="例：市場で食べた朝ごはん"
                                        >
                                    </label>

                                    <label class="field">
                                        <span>アルバムのインデックス</span>
                                        <select name="photo_updates[{{ $photo->id }}][photo_category_id]">
                                            <option value="">カテゴリなし</option>

                                            @foreach ($photoCategories as $category)
                                                <option
                                                    value="{{ $category->id }}"
                                                    @selected(old('photo_updates.'.$photo->id.'.photo_category_id', $photo->photo_category_id) == $category->id)
                                                >
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </label>

                                    <label class="featured-photo-label">
                                        <input
                                            type="checkbox"
                                            name="photo_updates[{{ $photo->id }}][index]"
                                            value="1"
                                            @checked(old('photo_updates.'.$photo->id.'.index', $photo->index))
                                        >
                                        代表写真にする
                                    </label>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="edit-empty-note">まだ写真はありません。</p>
                @endif

                <label class="field field-wide add-photos-field">
                    <span>写真を追加</span>
                    <input
                        class="file-input"
                        id="new-photos-input"
                        type="file"
                        name="photos[]"
                        accept="image/*"
                        multiple
                    >
                    <small class="field-help">
                        追加分は既存写真の後ろに登録されます。最大40枚まで。
                    </small>

                    @error('photos')
                        <small class="field-error">{{ $message }}</small>
                    @enderror

                    @error('photos.*')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            </section>

            {{-- 03 旅の日記 --}}
            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>03</span>
                    <div>
                        <h2>旅の日記</h2>
                        <p>あとから思い出したことも書き足せます。</p>
                    </div>
                </div>

                <label class="field field-wide">
                    <span>日記</span>
                    <textarea name="diary" rows="8">{{ old('diary', $trip->diary) }}</textarea>

                    @error('diary')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            </section>

            {{-- 04 チケット・旅のかけら --}}
            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>04</span>
                    <div>
                        <h2>チケット・旅のかけら</h2>
                        <p>新しい画像を追加できます。</p>
                    </div>
                </div>

                {{-- 登録済みの旅のかけら --}}
                    @if ($trip->memorabilia->isNotEmpty())
                        <div class="edit-photo-list">
                            @foreach ($trip->memorabilia->sortBy('sort') as $item)
                                <article class="edit-photo-card">
                                    <img
                                        class="edit-photo-image"
                                        src="{{ asset('storage/' . $item->path) }}"
                                        alt="{{ $item->caption ?: '旅のかけら' }}"
                                    >

                                    <div class="edit-photo-fields">
                                        <label class="field">
                                            <span>表示順</span>
                                            <input
                                                type="number"
                                                name="memorabilia_updates[{{ $item->id }}][sort]"
                                                value="{{ old('memorabilia_updates.'.$item->id.'.sort', $item->sort) }}"
                                                min="0"
                                                required
                                            >
                                        </label>

                                        <label class="field">
                                            <span>キャプション</span>
                                            <input
                                                type="text"
                                                name="memorabilia_updates[{{ $item->id }}][caption]"
                                                value="{{ old('memorabilia_updates.'.$item->id.'.caption', $item->caption) }}"
                                                maxlength="255"
                                            >
                                        </label>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @else
                        <p class="edit-empty-note">まだ旅のかけらはありません。</p>
                    @endif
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

            {{-- 05 歩数 --}}
            <section class="form-section journal-form-card">
                <div class="form-section-heading">
                    <span>05</span>
                    <div>
                        <h2>歩いた歩数 🐾</h2>
                        <p>今回の旅行で歩いた歩数を記録します。</p>
                    </div>
                </div>

                <label class="field field-wide" for="steps">
                    <span>歩数</span>

                    <div class="steps-input-group">
                        <input
                            type="number"
                            id="steps"
                            name="steps"
                            min="0"
                            max="1000000"
                            value="{{ old('steps', $trip->steps ?? '') }}"
                            placeholder="例：12500"
                        >
                        <span>歩</span>
                    </div>

                    @error('steps')
                        <small class="field-error">{{ $message }}</small>
                    @enderror
                </label>
            </section>

            {{-- 保存ボタン --}}
            <div class="form-actions">
                <a
                    class="button button-light"
                    href="{{ route('trip.show', [
                        'prefecture' => $trip->prefecture->id,
                        'trip' => $trip->id,
                    ]) }}"
                >
                    キャンセル
                </a>

                <button class="button button-dark" type="submit">
                    変更を保存 <span>↗</span>
                </button>
            </div>

        </form>
    </main>
</body>
</html>
