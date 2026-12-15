document.addEventListener('DOMContentLoaded', () => {
    const album = document.querySelector('[data-photo-album]');

    if (!album) return;

    const spread = album.querySelector('[data-album-spread]');
    const buttons = album.querySelectorAll('[data-album-category]');
    const emptyMessage = album.querySelector('[data-album-empty]');
    const controls = album.querySelector('[data-album-controls]');

    const prevButton = album.querySelector('[data-album-prev]');
    const nextButton = album.querySelector('[data-album-next]');

    const currentLabel = album.querySelector('[data-album-current]');
    const totalLabel = album.querySelector('[data-album-total]');

    // 最初に表示されている写真をすべて取得
    const allPhotos = Array.from(
        spread.querySelectorAll('[data-album-photo]')
    );

    let filteredPhotos = [...allPhotos];
    let currentPage = 0;

    // 写真を2枚ずつページに分けて表示
    function renderAlbum() {
        spread.replaceChildren();

        const totalPages = Math.ceil(filteredPhotos.length / 2);

        for (let i = 0; i < totalPages; i++) {
            const page = document.createElement('div');

            page.className = 'album-spread-page';

            if (i === currentPage) {
                page.classList.add('is-active');
            }

            const pagePhotos = filteredPhotos.slice(i * 2, i * 2 + 2);

            pagePhotos.forEach(photo => {
                page.appendChild(photo);
            });

            spread.appendChild(page);
        }

        const hasPhotos = filteredPhotos.length > 0;

        emptyMessage.hidden = hasPhotos;
        controls.hidden = !hasPhotos;

        if (!hasPhotos) {
            emptyMessage.textContent = allPhotos.length > 0
                ? 'このカテゴリーの写真はありません。'
                : '写真を添えると、旅のページができあがります。';
        }

        currentLabel.textContent = hasPhotos ? currentPage + 1 : 0;
        totalLabel.textContent = totalPages;

        prevButton.disabled = currentPage === 0;
        nextButton.disabled = currentPage >= totalPages - 1;
    }

    // カテゴリーで写真を絞り込む
    function filterPhotos(categoryId) {
        if (categoryId === '') {
            filteredPhotos = [...allPhotos];
        } else {
            filteredPhotos = allPhotos.filter(photo => {
                return photo.dataset.photoCategoryId === categoryId;
            });
        }

        currentPage = 0;
        renderAlbum();
    }

    // カテゴリー切り替え
    buttons.forEach(button => {
        button.addEventListener('click', () => {
            const categoryId = button.dataset.albumCategory;

            buttons.forEach(item => {
                const isActive = item === button;

                item.classList.toggle('is-active', isActive);
                item.setAttribute('aria-pressed', String(isActive));
            });

            filterPhotos(categoryId);
        });
    });

    // 前のページ
    prevButton.addEventListener('click', () => {
        if (currentPage > 0) {
            currentPage--;
            renderAlbum();
        }
    });

    // 次のページ
    nextButton.addEventListener('click', () => {
        const totalPages = Math.ceil(filteredPhotos.length / 2);

        if (currentPage < totalPages - 1) {
            currentPage++;
            renderAlbum();
        }
    });

    // 初期表示
    renderAlbum();
});
