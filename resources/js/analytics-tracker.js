const config = window.DIMARI_ANALYTICS_CONFIG;

if (config?.enabled) {
    const headers = {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': config.csrfToken,
        'X-Requested-With': 'XMLHttpRequest',
    };

    const post = (url, data = {}) => fetch(url, {
        method: 'POST',
        headers,
        credentials: 'same-origin',
        keepalive: true,
        body: JSON.stringify(data),
    });

    post(config.pageUrl).catch(() => {});

    let lastTick = Date.now();
    window.setInterval(() => {
        const now = Date.now();
        if (document.hidden) {
            lastTick = now;
            return;
        }

        const seconds = Math.min(60, Math.floor((now - lastTick) / 1000));
        lastTick = now;

        if (seconds > 0) {
            post(config.learningTimeUrl, { seconds }).catch(() => {});
        }
    }, 15000);

    document.addEventListener('visibilitychange', () => {
        lastTick = Date.now();
    });
}
