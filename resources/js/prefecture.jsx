import JapanMap from 'react-svgmap-japan';
import { useState, useEffect } from 'react';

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

export default function Prefecture() {
    const prefectures = window.prefectureData ?? [];
    const testPrefectures = prefectures.map((prefecture) => ({
        ...prefecture,
        representative_photos:
            prefecture.name === '愛知県'
                ? [
                    'https://images.unsplash.com/photo-1519501025264-65ba15a82390?w=400',
                    'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e?w=400',
                ]
                : [],
    }));
    const [hoveredPrefecture, setHoveredPrefecture] = useState(null);
useEffect(() => {
    const paths = document.querySelectorAll(
        '.prefecture-map-container svg path'
    );

    const handleMouseEnter = (event) => {
        const code = event.currentTarget.id;
        const name = prefectureCodes[code];

        const prefecture = testPrefectures.find(
            (item) => item.name === name
        );

        console.log('ホバーした都道府県:', prefecture);

        setHoveredPrefecture(prefecture ?? null);
    };

    const handleMouseLeave = () => {
        setHoveredPrefecture(null);
    };

    paths.forEach((path) => {
        path.addEventListener('mouseenter', handleMouseEnter);
        path.addEventListener('mouseleave', handleMouseLeave);
    });

    return () => {
        paths.forEach((path) => {
            path.removeEventListener('mouseenter', handleMouseEnter);
            path.removeEventListener('mouseleave', handleMouseLeave);
        });
    };
}, [prefectures]);

    prefectures.forEach((prefecture) => {
        console.log(
            prefecture.name,
            prefecture.trip_count
        );
    });

    return (
    <div className="prefecture-map-container">

        {/* 左側の写真 */}
        <div className="prefecture-photo-left">
            {hoveredPrefecture?.representative_photos?.[0] && (
                <img
                    src={hoveredPrefecture.representative_photos[0]}
                    alt={`${hoveredPrefecture.name}の旅行写真1`}
                />
            )}
        </div>

        {/* 中央の日本地図 */}
        <div className="prefecture-map">
            <JapanMap
                onClick={(code) => {
                    const name = prefectureCodes[code];

                    const prefecture = prefectures.find(
                        (item) => item.name === name
                    );

                    if (prefecture) {
                        window.location.href = `/trips/${prefecture.id}`;
                    }
                }}
                size="1000px"
                mapColor="#fffaf1"
                strokeColor="#d3d1cc"
                strokeWidth="1"
                hoverColor="#f2e4b5"
            />
        </div>

        {/* 右側の写真 */}
        <div className="prefecture-photo-right">
            {hoveredPrefecture?.representative_photos?.[1] && (
                <img
                    src={hoveredPrefecture.representative_photos[1]}
                    alt={`${hoveredPrefecture.name}の旅行写真2`}
                />
            )}
        </div>

    </div>
);
}
