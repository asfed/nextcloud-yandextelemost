document.addEventListener('DOMContentLoaded', function () {
    const observer = new MutationObserver(function () {
        const locationInput = document.querySelector('input[name="location"]');
        if (!locationInput || document.getElementById('yandex-telemost-btn')) return;

        const btn = document.createElement('button');
        btn.id = 'yandex-telemost-btn';
        btn.type = 'button';
        btn.className = 'button primary';
        btn.textContent = 'Яндекс Телемост';
        btn.style.marginLeft = '8px';

        btn.onclick = async function () {
            btn.disabled = true;
            btn.textContent = 'Создаём…';

            const title = document.querySelector('input[name="title"]')?.value || 'Встреча';

            try {
                const resp = await fetch(OCA.YandexTelemost.createUrl, {
                    method: 'POST',
                    headers: { 'requesttoken': oc_requesttoken, 'Content-Type': 'application/json' },
                    body: JSON.stringify({ title })
                });

                const data = await resp.json();
                if (data.link) {
                    const location = document.querySelector('input[name="location"]');
                    if (location && !location.value) {
                        location.value = data.link;
                    }

                    const description = document.querySelector('textarea[name="description"]');
                    if (description) {
                        description.value += (description.value ? '\n\n' : '') + 'Видеовстреча Яндекс Телемост:\n' + data.link;
                    }
                } else {
                    alert('Ошибка создания встречи: ' + (data.error || 'неизвестно'));
                }
            } catch (e) {
                console.error(e);
                alert('Не удалось создать встречу в Яндекс Телемост');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Яндекс Телемост';
            }
        };

        const locationWrapper = locationInput.closest('.form-group') || locationInput.parentNode;
        locationWrapper.appendChild(btn);
    });

    observer.observe(document.body, { childList: true, subtree: true });
});

OCA.YandexTelemost = OCA.YandexTelemost || {};
OCA.YandexTelemost.createUrl = OC.generateUrl('/apps/yandextelemost/api/create');