import React from 'react';
import { createRoot } from 'react-dom/client';
import Prefecture from './prefecture';

const rootElement = document.getElementById('prefecture-map');

if (rootElement) {
    createRoot(rootElement).render(
        <React.StrictMode>
            <Prefecture />
        </React.StrictMode>
    );
}