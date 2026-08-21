/**
 * ClearCut — History page logic
 */

(function () {
    'use strict';

    function tr(key, vars) {
        if (window.ClearCutI18n && typeof window.ClearCutI18n.t === 'function') {
            return window.ClearCutI18n.t(key, vars);
        }
        return key;
    }

    function currentLang() {
        if (window.ClearCutI18n && typeof window.ClearCutI18n.getLang === 'function') {
            return window.ClearCutI18n.getLang();
        }
        return 'en';
    }

    const els = {
        count: document.getElementById('history-count'),
        grid: document.getElementById('history-grid'),
        empty: document.getElementById('history-empty'),
        error: document.getElementById('history-error'),
        refreshBtn: document.getElementById('refresh-history-btn'),
        clearBtn: document.getElementById('clear-history-btn'),
    };

    let items = [];

    function showError(message) {
        els.error.hidden = false;
        els.error.textContent = message;
    }

    function clearError() {
        els.error.hidden = true;
        els.error.textContent = '';
    }

    function formatDate(ts) {
        const date = new Date(ts * 1000);
        if (Number.isNaN(date.getTime())) {
            return '—';
        }
        const lang = currentLang() === 'zh' ? 'zh-CN' : 'en-US';
        return date.toLocaleString(lang, {
            year: 'numeric',
            month: 'short',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    function render() {
        clearError();
        els.grid.innerHTML = '';

        if (!items.length) {
            els.empty.hidden = false;
            els.clearBtn.disabled = true;
            els.count.textContent = tr('history_count', { count: 0 });
            return;
        }

        els.empty.hidden = true;
        els.clearBtn.disabled = false;
        els.count.textContent = tr('history_count', { count: items.length });

        items.forEach(function (item) {
            const card = document.createElement('article');
            card.className = 'history-card';
            card.setAttribute('data-id', item.id);

            const media = document.createElement('div');
            media.className = 'history-card-media checkerboard';

            const img = document.createElement('img');
            img.src = item.preview;
            img.alt = tr('history_result_alt', { name: item.original_name || 'image' });
            img.loading = 'lazy';
            media.appendChild(img);

            const body = document.createElement('div');
            body.className = 'history-card-body';

            const name = document.createElement('h2');
            name.className = 'history-card-title';
            name.textContent = item.original_name || 'image';

            const meta = document.createElement('p');
            meta.className = 'history-card-meta';
            meta.textContent = formatDate(item.created_at);

            const actions = document.createElement('div');
            actions.className = 'history-card-actions';

            const download = document.createElement('a');
            download.className = 'btn btn-primary';
            download.href = item.download + '&lang=' + encodeURIComponent(currentLang());
            download.setAttribute('download', 'no-bg.png');
            download.textContent = tr('download_png');

            const del = document.createElement('button');
            del.type = 'button';
            del.className = 'btn btn-ghost';
            del.textContent = tr('history_delete');
            del.addEventListener('click', function () {
                deleteItem(item.id);
            });

            actions.appendChild(download);
            actions.appendChild(del);
            body.appendChild(name);
            body.appendChild(meta);
            body.appendChild(actions);
            card.appendChild(media);
            card.appendChild(body);
            els.grid.appendChild(card);
        });
    }

    async function loadHistory() {
        els.count.textContent = tr('history_loading');
        els.clearBtn.disabled = true;

        try {
            const response = await fetch('api/history.php?lang=' + encodeURIComponent(currentLang()), {
                method: 'GET',
                credentials: 'same-origin',
            });
            const data = await response.json();
            if (!data || data.success !== true) {
                throw new Error((data && data.message) || tr('history_load_failed'));
            }
            items = Array.isArray(data.items) ? data.items : [];
            render();
        } catch (error) {
            items = [];
            els.empty.hidden = true;
            els.grid.innerHTML = '';
            els.count.textContent = tr('history_count', { count: 0 });
            showError(error.message || tr('history_load_failed'));
        }
    }

    async function deleteItem(id) {
        if (!window.confirm(tr('history_delete_confirm'))) {
            return;
        }

        try {
            const response = await fetch(
                'api/history.php?id=' + encodeURIComponent(id) + '&lang=' + encodeURIComponent(currentLang()),
                {
                    method: 'DELETE',
                    credentials: 'same-origin',
                }
            );
            const data = await response.json();
            if (!data || data.success !== true) {
                throw new Error((data && data.message) || tr('history_delete_failed'));
            }
            items = items.filter(function (item) {
                return item.id !== id;
            });
            render();
        } catch (error) {
            showError(error.message || tr('history_delete_failed'));
        }
    }

    async function clearAll() {
        if (!items.length) {
            return;
        }
        if (!window.confirm(tr('history_clear_confirm'))) {
            return;
        }

        try {
            const response = await fetch(
                'api/history.php?clear=1&lang=' + encodeURIComponent(currentLang()),
                {
                    method: 'DELETE',
                    credentials: 'same-origin',
                }
            );
            const data = await response.json();
            if (!data || data.success !== true) {
                throw new Error((data && data.message) || tr('history_clear_failed'));
            }
            items = [];
            render();
        } catch (error) {
            showError(error.message || tr('history_clear_failed'));
        }
    }

    els.refreshBtn.addEventListener('click', loadHistory);
    els.clearBtn.addEventListener('click', clearAll);

    document.addEventListener('clearcut:langchange', function () {
        render();
    });

    loadHistory();
})();
