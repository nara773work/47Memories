console.log('visitedPlace.js loaded');
document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('municipality-section');

    if (!section) return;

    const searchUrl = section.dataset.searchUrl;
    const storeUrl = section.dataset.storeUrl;
    const csrfToken = section.dataset.csrfToken;

    const searchInput = document.getElementById('municipality-search');
    const searchButton = document.getElementById('municipality-search-button');
    const resultsArea = document.getElementById('municipality-search-results');
    const selectedArea = document.getElementById('selected-municipalities-list');
    const messageArea = document.getElementById('municipality-search-message');

    // 登録済みの市区町村ID
    const selectedPlaces = new Set(
        JSON.parse(section.dataset.selectedPlaceIds || '[]')
    );

    // 市区町村を検索
    async function searchMunicipalities() {
        const keyword = searchInput.value.trim();

        if (!keyword) {
            messageArea.textContent = '市区町村名を入力してください。';
            resultsArea.replaceChildren();
            return;
        }

        messageArea.textContent = '検索中...';
        resultsArea.replaceChildren();

        try {
            const response = await fetch(
                `${searchUrl}?keyword=${encodeURIComponent(keyword)}`,
                {
                    headers: {
                        'Accept': 'application/json',
                    },
                }
            );

            if (!response.ok) {
                throw new Error('検索に失敗しました。');
            }

            const places = await response.json();

            if (places.length === 0) {
                messageArea.textContent = '該当する市区町村がありません。';
                return;
            }

            messageArea.textContent = `${places.length}件見つかりました。`;

            places.forEach(place => {
                const item = document.createElement('div');
                item.className = 'municipality-result';

                const name = document.createElement('span');
                name.textContent = place.name;

                const button = document.createElement('button');
                button.type = 'button';

                if (selectedPlaces.has(place.id)) {
                    button.textContent = '登録済み';
                    button.disabled = true;
                } else {
                    button.textContent = '追加';

                    button.addEventListener('click', () => {
                        registerMunicipality(place, button);
                    });
                }

                item.append(name, button);
                resultsArea.appendChild(item);
            });

        } catch (error) {
            console.error(error);
            messageArea.textContent = '検索に失敗しました。';
        }
    }

    // 市区町村を旅行に登録
    async function registerMunicipality(place, button) {
        button.disabled = true;
        button.textContent = '登録中...';

        try {
            const response = await fetch(storeUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    visited_place_id: place.id,
                }),
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || '登録に失敗しました。');
            }

            selectedPlaces.add(place.id);

            button.textContent = '登録済み';

            // 空のメッセージを削除
            const emptyMessage = selectedArea.querySelector('p');

            if (emptyMessage) {
                emptyMessage.remove();
            }

            // 訪問先一覧に追加
            const tag = document.createElement('span');
            tag.className = 'municipality-tag';
            tag.textContent = place.name;

            selectedArea.appendChild(tag);

            messageArea.textContent = '訪問先を登録しました！';

        } catch (error) {
            console.error(error);

            button.disabled = false;
            button.textContent = '追加';

            messageArea.textContent = error.message;
        }
    }

    // 検索ボタン
    searchButton.addEventListener('click', searchMunicipalities);

    // Enterキー
    searchInput.addEventListener('keydown', event => {
        if (event.key === 'Enter') {
            searchMunicipalities();
        }
    });
});
