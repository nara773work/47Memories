@props([
    'active' => '',
    'prefecture' => null,
    'tripIndexUrl' => null,
    'tripCreateUrl' => null,
])

<header class="topbar">
    <a class="brand" href="{{ url('/') }}" aria-label="47Memories トップ">
        <span class="brand-mark">47</span>
        <span>47Memories</span>
    </a>

    <nav class="nav" aria-label="メインナビゲーション">
        <a
            class="{{ $active === 'prefectures' ? 'active' : '' }}"
            href="{{ route('prefecture.index') }}"
        >
            都道府県一覧
        </a>

        <a
            class="{{ $active === 'wishlist' ? 'active' : '' }}"
            href="{{ route('prefecture.wish') }}"
        >
            {{$prefecture->name}}の行きたい場所リスト
        </a>

        @if ($prefecture)
            <a
                class="{{ $active === 'trips' ? 'active' : '' }}"
                href="{{ $tripIndexUrl ?? route('trip.index', ['prefecture' => $prefecture->id]) }}"
            >
                旅の記録
            </a>
        @endif
    </nav>

    @if ($tripCreateUrl)
        <a class="back-link" href="{{ $tripCreateUrl }}">＋ 新しい旅</a>
    @endif
</header>