import { useEffect, useRef } from 'react';
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

const prefectureCenters = {
    '北海道': [43.5, 142.5],
    '青森県': [40.7, 140.7],
    '岩手県': [39.6, 141.3],
    '宮城県': [38.4, 140.9],
    '秋田県': [39.7, 140.4],
    '山形県': [38.4, 140.1],
    '福島県': [37.4, 140.2],
    '茨城県': [36.3, 140.3],
    '栃木県': [36.6, 139.9],
    '群馬県': [36.5, 139.0],
    '埼玉県': [36.0, 139.3],
    '千葉県': [35.5, 140.2],
    '東京都': [35.7, 139.7],
    '神奈川県': [35.4, 139.3],
    '新潟県': [37.5, 138.9],
    '富山県': [36.6, 137.2],
    '石川県': [36.8, 136.8],
    '福井県': [35.9, 136.2],
    '山梨県': [35.7, 138.6],
    '長野県': [36.2, 138.0],
    '岐阜県': [35.8, 137.0],
    '静岡県': [35.0, 138.4],
    '愛知県': [35.0, 137.2],
    '三重県': [34.5, 136.5],
    '滋賀県': [35.2, 136.1],
    '京都府': [35.2, 135.5],
    '大阪府': [34.7, 135.5],
    '兵庫県': [35.0, 134.8],
    '奈良県': [34.3, 135.9],
    '和歌山県': [33.9, 135.5],
    '鳥取県': [35.4, 133.8],
    '島根県': [35.0, 132.6],
    '岡山県': [34.9, 133.9],
    '広島県': [34.6, 132.8],
    '山口県': [34.2, 131.5],
    '徳島県': [33.9, 134.2],
    '香川県': [34.3, 133.9],
    '愛媛県': [33.7, 132.8],
    '高知県': [33.5, 133.5],
    '福岡県': [33.6, 130.7],
    '佐賀県': [33.3, 130.1],
    '長崎県': [33.0, 129.9],
    '熊本県': [32.6, 130.7],
    '大分県': [33.2, 131.4],
    '宮崎県': [32.0, 131.3],
    '鹿児島県': [31.5, 130.5],
    '沖縄県': [26.2, 127.8],
};

export default function VisitedPlaceMap() {
    const mapRef = useRef(null);

    useEffect(() => {
        const root = document.getElementById('visited-place-map-root');

        if (!root || !mapRef.current) return;

        const prefecture = root.dataset.prefecture;

        const places = JSON.parse(
            root.dataset.visitedPlaces || '[]'
        );

        const center = prefectureCenters[prefecture] || [36.5, 138.0];

        const map = L.map(mapRef.current);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors',
        }).addTo(map);

        map.setView(center, 8);

        const pinIcon = L.divIcon({
            html: '<span style="font-size: 28px;">📍</span>',
            className: '',
            iconSize: [30, 30],
            iconAnchor: [15, 30],
        });

        places.forEach(place => {
            const latitude = Number(place.latitude);
            const longitude = Number(place.longitude);

            if (
                !Number.isFinite(latitude) ||
                !Number.isFinite(longitude)
            ) {
                return;
            }

            L.marker([latitude, longitude], {
                icon: pinIcon,
            })
                .addTo(map)
                .bindPopup(place.name);
        });

        return () => {
            map.remove();
        };
    }, []);

    return (
        <div
            ref={mapRef}
            style={{
                width: '100%',
                height: '400px',
                borderRadius: '12px',
            }}
        />
    );
}
