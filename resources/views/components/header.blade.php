@props([
    'active' => '',
    'prefecture' => null,
    'tripIndexUrl' => null,
    'tripCreateUrl' => null,
])

<header class="topbar">
    <nav class="nav" aria-label="メインナビゲーション">

        <a
            class="{{ $active === 'prefectures' ? 'active' : '' }}"
            href="{{ route('prefecture.index') }}"
        >
            << 都道府県一覧
        </a>

        @if ($prefecture)
            <a href="{{ route('trip.index', ['prefecture' => $prefecture->id]) }}">
                << {{ $prefecture->name }}の旅
            </a>

            <a
                class="{{ $active === 'wishlist' ? 'active' : '' }}"
                href="{{ route('prefecture.wish', ['prefecture' => $prefecture->id]) }}"
            >
                {{ $prefecture->name }}の行きたい場所リスト
            </a>

            <a
                class="{{ $active === 'trips' ? 'active' : '' }}"
                href="{{ $tripIndexUrl ?? route('trip.index', ['prefecture' => $prefecture->id]) }}"
            >
                旅の記録
            </a>
        @endif

    </nav>

    @if ($tripCreateUrl)
        <a class="back-link" href="{{ $tripCreateUrl }}">
            ＋ 新しい旅
        </a>
    @endif

            @if (session('error'))
    <p class="error-message">
        {{ session('error') }}
    </p>
@endif
</header>