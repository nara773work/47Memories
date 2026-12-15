import React from 'react';
import { createRoot } from 'react-dom/client';
import Prefecture from './prefecture';
import VisitedPlaceMap from './visitedPlace.jsx';

// 47都道府県の日本地図
const prefectureElement = document.getElementById('prefecture-map');

if (prefectureElement) {
    createRoot(prefectureElement).render(
        <React.StrictMode>
            <Prefecture />
        </React.StrictMode>
    );
}

// 旅行詳細画面の訪問先マップ
const visitedPlaceElement = document.getElementById('visited-place-map-root');

if (visitedPlaceElement) {
    createRoot(visitedPlaceElement).render(
        <React.StrictMode>
            <VisitedPlaceMap />
        </React.StrictMode>
    );
}
