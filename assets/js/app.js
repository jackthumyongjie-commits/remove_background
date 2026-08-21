/**
 * ClearCut — Main application logic
 */

(function () {
    'use strict';

    const MAX_BYTES = 8 * 1024 * 1024;
    const ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    const ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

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
        uploadSection: document.getElementById('upload-section'),
        previewSection: document.getElementById('preview-section'),
        processingSection: document.getElementById('processing-section'),
        resultSection: document.getElementById('result-section'),
        dropZone: document.getElementById('drop-zone'),
        fileInput: document.getElementById('file-input'),
        chooseBtn: document.getElementById('choose-btn'),
        errorBox: document.getElementById('error-box'),
        previewImage: document.getElementById('preview-image'),
        previewName: document.getElementById('preview-name'),
        previewSize: document.getElementById('preview-size'),
        clearBtn: document.getElementById('clear-btn'),
        processBtn: document.getElementById('process-btn'),
        statusMessage: document.getElementById('status-message'),
        statusSteps: document.querySelectorAll('.status-steps li'),
        originalImage: document.getElementById('original-image'),
        resultImage: document.getElementById('result-image'),
        anotherBtn: document.getElementById('another-btn'),
        downloadBtn: document.getElementById('download-btn'),
    };

    let selectedFile = null;
    let previewObjectUrl = null;
    let isProcessing = false;
    let statusTimer = null;
    let lastStatusKey = 'upload';

    function showError(message) {
        els.errorBox.hidden = false;
        els.errorBox.textContent = message;
    }

    function clearError() {
        els.errorBox.hidden = true;
        els.errorBox.textContent = '';
    }

    function formatBytes(bytes) {
        if (bytes < 1024) {
            return bytes + ' B';
        }
        if (bytes < 1024 * 1024) {
            return (bytes / 1024).toFixed(1) + ' KB';
        }
        return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
    }

    function extensionOf(name) {
        const parts = name.toLowerCase().split('.');
        return parts.length > 1 ? parts.pop() : '';
    }

    function revokePreviewUrl() {
        if (previewObjectUrl) {
            URL.revokeObjectURL(previewObjectUrl);
            previewObjectUrl = null;
        }
    }

    function validateFile(file) {
        if (!file) {
            return tr('err_no_file');
        }

        const ext = extensionOf(file.name);
        const typeOk = file.type === '' || ALLOWED_TYPES.includes(file.type);
        const extOk = ALLOWED_EXT.includes(ext);

        if (!typeOk && !extOk) {
            return tr('err_invalid_format');
        }

        if (ext && !extOk) {
            return tr('err_invalid_format');
        }

        if (file.size > MAX_BYTES) {
            return tr('err_too_large');
        }

        if (file.size <= 0) {
            return tr('err_unreadable');
        }

        return null;
    }

    function setSelectedFile(file) {
        const error = validateFile(file);
        if (error) {
            showError(error);
            resetSelection(false);
            return;
        }

        revokePreviewUrl();
        previewObjectUrl = URL.createObjectURL(file);

        const probe = new Image();
        probe.onload = function () {
            selectedFile = file;
            clearError();
            els.previewImage.src = previewObjectUrl;
            els.previewImage.alt = tr('preview_of', { name: file.name });
            els.previewName.textContent = file.name;
            els.previewSize.textContent = formatBytes(file.size);
            els.processBtn.disabled = false;
            els.previewSection.hidden = false;
            els.resultSection.hidden = true;
            els.processingSection.hidden = true;
        };
        probe.onerror = function () {
            revokePreviewUrl();
            showError(tr('err_unreadable'));
            resetSelection(false);
        };
        probe.src = previewObjectUrl;
    }

    function resetSelection(clearErrorBox) {
        selectedFile = null;
        revokePreviewUrl();
        els.fileInput.value = '';
        els.previewImage.removeAttribute('src');
        els.previewName.textContent = '—';
        els.previewSize.textContent = '—';
        els.processBtn.disabled = true;
        els.previewSection.hidden = true;
        if (clearErrorBox !== false) {
            clearError();
        }
    }

    function resetAll() {
        if (isProcessing) {
            return;
        }
        resetSelection(true);
        els.processingSection.hidden = true;
        els.resultSection.hidden = true;
        els.originalImage.removeAttribute('src');
        els.resultImage.removeAttribute('src');
        els.downloadBtn.removeAttribute('href');
        els.uploadSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    function statusMessageFor(stepKey) {
        const map = {
            upload: 'status_upload',
            send: 'status_send',
            remove: 'status_remove',
            prepare: 'status_prepare',
            done: 'status_done'
        };
        return tr(map[stepKey] || 'status_upload');
    }

    function setStatus(stepKey) {
        lastStatusKey = stepKey;
        els.statusMessage.textContent = statusMessageFor(stepKey);
        els.statusSteps.forEach(function (li) {
            const key = li.getAttribute('data-step');
            li.classList.remove('is-active', 'is-done');
            if (key === stepKey) {
                li.classList.add('is-active');
            } else {
                const order = ['upload', 'send', 'remove', 'prepare', 'done'];
                if (order.indexOf(key) < order.indexOf(stepKey)) {
                    li.classList.add('is-done');
                }
            }
        });
    }

    function startStatusSequence() {
        const stages = [
            { key: 'upload', delay: 0 },
            { key: 'send', delay: 900 },
            { key: 'remove', delay: 2200 },
            { key: 'prepare', delay: 4500 },
        ];

        stages.forEach(function (stage) {
            const timer = window.setTimeout(function () {
                if (isProcessing) {
                    setStatus(stage.key);
                }
            }, stage.delay);
            if (!statusTimer) {
                statusTimer = [];
            }
            statusTimer.push(timer);
        });
    }

    function clearStatusTimers() {
        if (Array.isArray(statusTimer)) {
            statusTimer.forEach(function (id) {
                window.clearTimeout(id);
            });
        }
        statusTimer = null;
    }

    async function processImage() {
        if (!selectedFile || isProcessing) {
            return;
        }

        isProcessing = true;
        els.processBtn.disabled = true;
        clearError();
        els.resultSection.hidden = true;
        els.processingSection.hidden = false;
        els.processingSection.setAttribute('aria-busy', 'true');
        setStatus('upload');
        startStatusSequence();

        const formData = new FormData();
        formData.append('image', selectedFile);
        formData.append('lang', currentLang());

        try {
            const response = await fetch('api/process.php', {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
            });

            let data = null;
            try {
                data = await response.json();
            } catch (parseError) {
                throw new Error(tr('err_bg_failed'));
            }

            if (!data || data.success !== true || !data.result) {
                const message = (data && data.message) ? data.message : tr('err_bg_failed');
                throw new Error(message);
            }

            clearStatusTimers();
            setStatus('done');

            const resultId = encodeURIComponent(data.result);
            const resultUrl = 'api/download.php?id=' + resultId + '&inline=1';
            const downloadUrl = 'api/download.php?id=' + resultId + '&lang=' + encodeURIComponent(currentLang());

            els.originalImage.src = previewObjectUrl;
            els.originalImage.alt = tr('original_alt', { name: selectedFile.name });
            els.resultImage.src = resultUrl;
            els.resultImage.alt = tr('result_alt');
            els.downloadBtn.href = downloadUrl;
            els.downloadBtn.setAttribute('download', 'no-bg.png');

            await new Promise(function (resolve) {
                window.setTimeout(resolve, 400);
            });

            els.processingSection.hidden = true;
            els.processingSection.setAttribute('aria-busy', 'false');
            els.resultSection.hidden = false;
            els.resultSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } catch (error) {
            clearStatusTimers();
            els.processingSection.hidden = true;
            els.processingSection.setAttribute('aria-busy', 'false');
            showError(error.message || tr('err_bg_failed'));
            els.previewSection.hidden = false;
            els.processBtn.disabled = !selectedFile;
        } finally {
            isProcessing = false;
            if (selectedFile && els.resultSection.hidden) {
                els.processBtn.disabled = false;
            }
        }
    }

    els.dropZone.addEventListener('click', function (event) {
        if (event.target === els.chooseBtn || els.chooseBtn.contains(event.target)) {
            return;
        }
        els.fileInput.click();
    });

    els.dropZone.addEventListener('keydown', function (event) {
        if (event.key === 'Enter' || event.key === ' ') {
            event.preventDefault();
            els.fileInput.click();
        }
    });

    els.chooseBtn.addEventListener('click', function (event) {
        event.stopPropagation();
        els.fileInput.click();
    });

    els.fileInput.addEventListener('change', function () {
        const file = els.fileInput.files && els.fileInput.files[0];
        if (file) {
            setSelectedFile(file);
        }
    });

    ['dragenter', 'dragover'].forEach(function (type) {
        els.dropZone.addEventListener(type, function (event) {
            event.preventDefault();
            event.stopPropagation();
            els.dropZone.classList.add('is-dragover');
        });
    });

    ['dragleave', 'drop'].forEach(function (type) {
        els.dropZone.addEventListener(type, function (event) {
            event.preventDefault();
            event.stopPropagation();
            els.dropZone.classList.remove('is-dragover');
        });
    });

    els.dropZone.addEventListener('drop', function (event) {
        const files = event.dataTransfer && event.dataTransfer.files;
        if (files && files[0]) {
            setSelectedFile(files[0]);
        }
    });

    els.clearBtn.addEventListener('click', function () {
        resetSelection(true);
    });

    els.processBtn.addEventListener('click', function () {
        processImage();
    });

    els.anotherBtn.addEventListener('click', function () {
        resetAll();
    });

    // Keep processing status text in sync when language changes mid-process
    document.addEventListener('clearcut:langchange', function () {
        if (isProcessing) {
            setStatus(lastStatusKey);
        }
        if (selectedFile && els.previewImage.getAttribute('src')) {
            els.previewImage.alt = tr('preview_of', { name: selectedFile.name });
        }
        if (selectedFile && els.originalImage.getAttribute('src')) {
            els.originalImage.alt = tr('original_alt', { name: selectedFile.name });
        }
        if (els.resultImage.getAttribute('src')) {
            els.resultImage.alt = tr('result_alt');
        }
    });
})();
