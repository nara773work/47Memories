
<!doctype html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $prefecture->name }}のWishリスト | 47Memories</title>

    <link rel="stylesheet" href="{{ asset('css/common.css') }}">
    <link rel="stylesheet" href="{{ asset('css/wish.css') }}">
</head>
<body>

    <x-header :prefecture="$prefecture" active="wishlist" />

    <main class="wish-main">

        <section class="wish-hero">
            <p class="memory-kicker">MY TRAVEL WISHLIST</p>

            <h1>{{ $prefecture->name }}</h1>

            <p>
                いつか訪れたい場所、体験したいこと。
                未来の旅をここに綴ろう。
            </p>
        </section>

        {{-- Wish ToDo --}}
        <section class="memory-card memory-todo">

            <div class="wish-heading">
                <div>
                    <p class="memory-kicker">01 / TO DO</p>
                    <h2>行きたい・やりたいこと</h2>
                </div>

                <span>
                    {{ $wishes->where('isdone', false)->count() }} ITEMS
                </span>
            </div>

            {{-- 追加フォーム --}}
            <form
                action="{{ route('prefecture.wishstore', ['prefecture' => $prefecture->id]) }}"
                method="POST"
                class="todo-form"
            >
                @csrf

                <input
                    type="text"
                    name="body"
                    placeholder="行きたい場所・やりたいこと..."
                    value="{{ old('body') }}"
                    maxlength="255"
                    required
                >

                <button type="submit">＋ 追加</button>
            </form>

            @error('body')
                <p class="error-message">{{ $message }}</p>
            @enderror

            {{-- 未完了リスト --}}
            <ul class="memory-checklist">

                @forelse ($wishes->where('isdone', false) as $wish)

                    <li>
                        {{-- 完了切り替え --}}
                        <form
                            action="{{ route('prefecture.wishdone', [
                                'prefecture' => $prefecture->id,
                                'wish' => $wish->id
                            ]) }}"
                            method="POST"
                        >
                            @csrf
                            @method('PATCH')

                            <button type="submit" class="todo-check">
                                □
                            </button>
                        </form>

                        <span>{{ $wish->body }}</span>

                        <div class="todo-actions">

                            {{-- 編集 --}}
                            <details class="todo-edit">
                                <summary>編集</summary>

                                <form
                                    action="{{ route('prefecture.wishupdate', [
                                        'prefecture' => $prefecture->id,
                                        'wish' => $wish->id
                                    ]) }}"
                                    method="POST"
                                    class="todo-edit-form"
                                >
                                    @csrf
                                    @method('PUT')

                                    <input
                                        type="text"
                                        name="body"
                                        value="{{ $wish->body }}"
                                        maxlength="255"
                                        required
                                    >

                                    <button type="submit">保存</button>
                                </form>
                            </details>

                            {{-- 削除 --}}
                            <form
                                action="{{ route('prefecture.wishdelete', [
                                    'prefecture' => $prefecture->id,
                                    'wish' => $wish->id
                                ]) }}"
                                method="POST"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="todo-delete"
                                    onclick="return confirm('この項目を削除しますか？')"
                                >
                                    ×
                                </button>
                            </form>

                        </div>
                    </li>

                @empty

                    <li>
                        <span>まだ項目がありません。新しい予定を追加しましょう ✈</span>
                    </li>

                @endforelse

            </ul>

            {{-- 完了済みリスト --}}
            <div class="todo-completed">

                <p class="memory-kicker">
                    COMPLETED
                    <span>{{ $wishes->where('isdone', true)->count() }} ITEMS</span>
                </p>

                <ul class="memory-checklist">

                    @forelse ($wishes->where('isdone', true) as $wish)

                        <li class="is-done">

                            {{-- 未完了に戻す --}}
                            <form
                                action="{{ route('prefecture.wishdone', [
                                    'prefecture' => $prefecture->id,
                                    'wish' => $wish->id
                                ]) }}"
                                method="POST"
                            >
                                @csrf

                                <button type="submit" class="todo-check">
                                    ✓
                                </button>
                            </form>

                            <span>{{ $wish->body }}</span>

                            <div class="todo-actions">

                                {{-- 編集 --}}
                                <details class="todo-edit">
                                    <summary>編集</summary>

                                    <form
                                        action="{{ route('prefecture.wishupdate', [
                                            'prefecture' => $prefecture->id,
                                            'wish' => $wish->id
                                        ]) }}"
                                        method="POST"
                                        class="todo-edit-form"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <input
                                            type="text"
                                            name="body"
                                            value="{{ $wish->body }}"
                                            maxlength="255"
                                            required
                                        >

                                        <button type="submit">保存</button>
                                    </form>
                                </details>

                                {{-- 削除 --}}
                                <form
                                    action="{{ route('prefecture.wishdelete', [
                                        'prefecture' => $prefecture->id,
                                        'wish' => $wish->id
                                    ]) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="todo-delete"
                                        onclick="return confirm('この項目を削除しますか？')"
                                    >
                                        ×
                                    </button>
                                </form>

                            </div>
                        </li>

                    @empty

                        <li>
                            <span>これからたくさんの思い出を作ろう。</span>
                        </li>

                    @endforelse

                </ul>

            </div>

        </section>


    </main>

</body>
</html>
