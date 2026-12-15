document.addEventListener('DOMContentLoaded', () => {

    /*
    ========================================
    1. 写真アルバム
    ========================================
    */

    const album = document.querySelector('[data-photo-album]');

    if (album) {
        const spread = album.querySelector('[data-album-spread]');
        const buttons = album.querySelectorAll('[data-album-category]');
        const emptyMessage = album.querySelector('[data-album-empty]');
        const controls = album.querySelector('[data-album-controls]');

        const prevButton = album.querySelector('[data-album-prev]');
        const nextButton = album.querySelector('[data-album-next]');

        const currentLabel = album.querySelector('[data-album-current]');
        const totalLabel = album.querySelector('[data-album-total]');

        const allPhotos = Array.from(
            spread.querySelectorAll('[data-album-photo]')
        );

        let filteredPhotos = [...allPhotos];
        let currentPage = 0;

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

        prevButton.addEventListener('click', () => {
            if (currentPage > 0) {
                currentPage--;
                renderAlbum();
            }
        });

        nextButton.addEventListener('click', () => {
            const totalPages = Math.ceil(filteredPhotos.length / 2);

            if (currentPage < totalPages - 1) {
                currentPage++;
                renderAlbum();
            }
        });

        renderAlbum();
    }


    /*
    ========================================
    2. 旅のかけら
    ========================================
    */

    const keepsake = document.querySelector('[data-keepsake-slideshow]');

    if (keepsake) {
        const slides = Array.from(
            keepsake.querySelectorAll('.slideshow-slide')
        );

        const prevButton = keepsake.querySelector('[data-keepsake-prev]');
        const nextButton = keepsake.querySelector('[data-keepsake-next]');

        const currentLabel = keepsake.querySelector('[data-keepsake-current]');
        const totalLabel = keepsake.querySelector('[data-keepsake-total]');

        let currentPage = 0;

        function renderKeepsake() {
            slides.forEach((slide, index) => {
                slide.classList.toggle('is-active', index === currentPage);
            });

            currentLabel.textContent = currentPage + 1;
            totalLabel.textContent = slides.length;

            prevButton.disabled = currentPage === 0;
            nextButton.disabled = currentPage >= slides.length - 1;
        }

        prevButton.addEventListener('click', () => {
            if (currentPage > 0) {
                currentPage--;
                renderKeepsake();
            }
        });

        nextButton.addEventListener('click', () => {
            if (currentPage < slides.length - 1) {
                currentPage++;
                renderKeepsake();
            }
        });

        renderKeepsake();
    }

});
