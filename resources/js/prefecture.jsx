import JapanMap from 'react-svgmap-japan';
import { useState, useEffect, useMemo } from 'react';

const prefectureCodes = {
    HOK: '北海道',
    AOM: '青森県',
    IWT: '岩手県',
    MGI: '宮城県',
    AKI: '秋田県',
    YGT: '山形県',
    FSH: '福島県',
    IBR: '茨城県',
    TCG: '栃木県',
    GNM: '群馬県',
    STM: '埼玉県',
    CHB: '千葉県',
    TKY: '東京都',
    KNG: '神奈川県',
    NGT: '新潟県',
    TYM: '富山県',
    ISH: '石川県',
    FKU: '福井県',
    YMN: '山梨県',
    NGN: '長野県',
    GIF: '岐阜県',
    SZK: '静岡県',
    AIC: '愛知県',
    MIE: '三重県',
    SHG: '滋賀県',
    KYO: '京都府',
    OSK: '大阪府',
    HYG: '兵庫県',
    NRA: '奈良県',
    WKM: '和歌山県',
    TTR: '鳥取県',
    SHM: '島根県',
    OKY: '岡山県',
    HRS: '広島県',
    YMG: '山口県',
    TSJ: '徳島県',
    KGG: '香川県',
    EHM: '愛媛県',
    KCH: '高知県',
    FKO: '福岡県',
    SGA: '佐賀県',
    NGS: '長崎県',
    KMT: '熊本県',
    OIT: '大分県',
    MYZ: '宮崎県',
    KGS: '鹿児島県',
    OKN: '沖縄県',
};

const getPrefectureColor = (count) => {
    if (count === 0) return '#fffaf1';
    if (count <= 2) return '#b1e6ab';
    if (count <= 5) return '#51ca65';
    if (count <= 10) return '#1f8f2b';
    return '#1d7014';
};

export default function Prefecture() {
    // 配列参照を安定化
    const prefectures = useMemo(() => window.prefectureData ?? [], []);

    const [hoveredPrefecture, setHoveredPrefecture] = useState(null);

    // 都道府県名からデータを素早く引けるMapを作成
    const prefectureByName = useMemo(() => {
        const map = new Map();
        prefectures.forEach((item) => {
            map.set(item.name, item);
        });
        return map;
    }, [prefectures]);

    // 代表画像を事前読み込みしてホバー時の表示遅延・ちらつきを軽減
    useEffect(() => {
        const preloadedImages = [];

        prefectures.forEach((pref) => {
            const urls = pref?.index ?? [];
            urls.slice(0, 2).forEach((src) => {
                if (!src) return;
                const img = new Image();
                img.decoding = 'async';
                img.src = src;
                preloadedImages.push(img);
            });
        });

        return () => {
            preloadedImages.length = 0;
        };
    }, [prefectures]);

    useEffect(() => {
        const paths = document.querySelectorAll(
            '.prefecture-map-container svg path'
        );

        const getPrefecture = (path) => {
            const name = prefectureCodes[path.id];
            return name ? prefectureByName.get(name) : undefined;
        };

        const applyColor = (path, isHovered = false) => {
            const prefecture = getPrefecture(path);
            const count = prefecture?.trip_count ?? 0;

            const normalColor = getPrefectureColor(count);
            const hoverColor = '#ffc859';

            path.style.setProperty(
                'fill',
                isHovered ? hoverColor : normalColor,
                'important'
            );
        };

        const handleMouseEnter = (event) => {
            const path = event.currentTarget;
            const prefecture = getPrefecture(path) ?? null;

            setHoveredPrefecture((prev) =>
                prev?.name === prefecture?.name ? prev : prefecture
            );
            applyColor(path, true);
        };

        const handleMouseLeave = (event) => {
            const path = event.currentTarget;

            setHoveredPrefecture(null);
            applyColor(path, false);
        };

        paths.forEach((path) => {
            applyColor(path, false);
            path.addEventListener('mouseenter', handleMouseEnter);
            path.addEventListener('mouseleave', handleMouseLeave);
        });

        return () => {
            paths.forEach((path) => {
                path.removeEventListener('mouseenter', handleMouseEnter);
                path.removeEventListener('mouseleave', handleMouseLeave);
            });
        };
    }, [prefectureByName]);

    const leftPhotoSrc = hoveredPrefecture?.index?.[0] ?? '';
    const rightPhotoSrc = hoveredPrefecture?.index?.[1] ?? '';

    return (
        <div className="prefecture-map-container">
            {/* 左側の代表写真 */}
            <div className="prefecture-photo-left">
                {leftPhotoSrc && (
                    <img
                        key={leftPhotoSrc}
                        src={leftPhotoSrc}
                        alt={`${hoveredPrefecture.name}の旅行写真1`}
                        decoding="async"
                    />
                )}
            </div>

            {/* 中央の日本地図 */}
            <div className="prefecture-map">
                <JapanMap
                    onClick={(code) => {
                        const name = prefectureCodes[code];
                        const prefecture = name
                            ? prefectureByName.get(name)
                            : undefined;

                        if (prefecture) {
                            window.location.href = `/trips/${prefecture.id}`;
                        }
                    }}
                    size="1000px"
                    mapColor="#fffaf1"
                    strokeColor="#d3d1cc"
                    strokeWidth="1"
                />
            </div>

            {/* 右側の代表写真 */}
            <div className="prefecture-photo-right">
                {rightPhotoSrc && (
                    <img
                        key={rightPhotoSrc}
                        src={rightPhotoSrc}
                        alt={`${hoveredPrefecture.name}の旅行写真2`}
                        decoding="async"
                    />
                )}
            </div>
        </div>
    );
}