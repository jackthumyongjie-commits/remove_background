/**
 * ClearCut — EN / ZH internationalization
 */

(function (global) {
    'use strict';

    var STORAGE_KEY = 'clearcut_lang';

    var STRINGS = {
        en: {
            skip_link: 'Skip to content',
            brand_home_aria: 'ClearCut home',
            nav_primary: 'Primary',
            nav_home: 'Home',
            nav_history: 'History',
            nav_manual: 'User Manual',
            lang_switch_aria: 'Language',
            page_title_home: 'ClearCut — AI Background Remover',
            page_title_manual: 'User Manual — ClearCut',
            page_title_history: 'History — ClearCut',
            meta_home: 'ClearCut — AI-powered image background removal using Pixelcut.',
            meta_manual: 'ClearCut user manual — how to remove image backgrounds with Pixelcut AI.',
            meta_history: 'ClearCut history — browse your previously removed background images.',
            hero_eyebrow: 'AI Background Removal',
            hero_lead: 'Upload an image, remove the background with Pixelcut AI, and download a transparent PNG.',
            upload_heading: 'Upload Image',
            upload_subtitle: 'JPG, JPEG, PNG, WEBP, or GIF — up to 8 MB',
            drop_title: 'Drag & drop an image here',
            drop_hint: 'or click to browse your files',
            choose_image: 'Choose Image',
            preview_heading: 'Image Preview',
            file_name: 'File name',
            file_size: 'File size',
            clear: 'Clear',
            remove_bg: 'Remove Background',
            processing_heading: 'Processing',
            status_upload: 'Uploading image...',
            status_send: 'Sending image to Pixelcut...',
            status_remove: 'Removing background...',
            status_prepare: 'Preparing result...',
            status_done: 'Complete',
            result_heading: 'Result',
            result_subtitle: 'Compare the original with the transparent PNG',
            original_image: 'Original Image',
            bg_removed: 'Background Removed',
            upload_another: 'Upload Another',
            download_png: 'Download PNG',
            footer: '© {year} ClearCut. Student project powered by the Pixelcut API.',
            preview_alt: 'Selected image preview',
            preview_of: 'Preview of {name}',
            original_alt: 'Original image: {name}',
            result_alt: 'Image with background removed',
            err_no_file: 'No file is selected.',
            err_invalid_format: 'Invalid image format.',
            err_too_large: 'File exceeds the 8 MB limit.',
            err_unreadable: 'The image could not be read.',
            err_bg_failed: 'Background removal failed. Please try again.',

            // Manual
            manual_toc_label: 'On this page',
            toc_overview: 'Overview',
            toc_howto: 'How to Use',
            toc_interface: 'Interface Explanation',
            toc_formats: 'Supported Formats',
            toc_tips: 'Tips',
            toc_faq: 'FAQ',
            manual_eyebrow: 'Documentation',
            manual_title: 'User Manual',
            manual_lead: 'Learn how to use ClearCut to remove image backgrounds with Pixelcut AI.',
            overview_title: 'Overview',
            overview_p1: 'ClearCut is an AI-powered image background removal web application. You upload an image, the PHP backend securely sends it to the Pixelcut Background Removal API, and you receive a transparent PNG that you can preview and download.',
            overview_p2: 'Your Pixelcut API key stays on the server. It is never exposed in HTML, CSS, or JavaScript.',
            howto_title: 'How to Use',
            howto_1: 'Open ClearCut in your browser.',
            howto_2: 'Select an image by dragging it into the upload area, clicking the area, or using Choose Image.',
            howto_3: 'Preview the selected image, including file name and size.',
            howto_4: 'Click Remove Background.',
            howto_5: 'Wait while the image is uploaded and sent to Pixelcut.',
            howto_6: 'Wait for AI background removal to finish.',
            howto_7: 'Preview the original image next to the transparent result.',
            howto_8: 'Download the transparent PNG as no-bg.png.',
            interface_title: 'Interface Explanation',
            if_upload_dt: 'Upload area',
            if_upload_dd: 'Large drop zone for selecting an image by drag-and-drop or click.',
            if_preview_dt: 'Image preview',
            if_preview_dd: 'Shows the selected image, file name, and file size before processing.',
            if_remove_dt: 'Remove Background button',
            if_remove_dd: 'Starts processing. Enabled only when a valid image is selected.',
            if_status_dt: 'Processing status',
            if_status_dd: 'Shows honest status stages such as uploading, sending to Pixelcut, and preparing the result.',
            if_original_dt: 'Original image',
            if_original_dd: 'Displays the image you uploaded for comparison.',
            if_result_dt: 'Result image',
            if_result_dd: 'Shows the background-removed PNG on a checkerboard so transparency is visible.',
            if_download_dt: 'Download button',
            if_download_dd: 'Downloads the result as no-bg.png.',
            if_another_dt: 'Upload Another button',
            if_another_dd: 'Resets the page so you can process a new image.',
            formats_title: 'Supported Formats',
            formats_max: 'Maximum file size: 8 MB.',
            tips_title: 'Tips',
            tip_1: 'Use a clear, well-lit image.',
            tip_2: 'Keep the main subject visible and reasonably centered.',
            tip_3: 'Avoid extremely blurry images.',
            tip_4: 'Images with clear subject/background separation generally produce better results.',
            faq_title: 'FAQ',
            faq_q1: 'Which image formats are supported?',
            faq_a1: 'JPG, JPEG, PNG, WEBP, and GIF.',
            faq_q2: 'What is the maximum file size?',
            faq_a2: '8 MB per image.',
            faq_q3: 'Why does processing take time?',
            faq_a3: 'The image is uploaded to your server and then processed by the remote Pixelcut API. Network speed and API load affect duration.',
            faq_q4: 'Why does the first request take longer?',
            faq_a4: 'The first request may include connection setup and cold-start latency on the API side.',
            faq_q5: 'What happens if Pixelcut API fails?',
            faq_a5: 'ClearCut shows a friendly error message. Temporary files are cleaned up. You can try again with the same or another image.',
            faq_q6: 'Why is the result transparent?',
            faq_a6: 'Pixelcut returns a PNG with an alpha channel so the background is removed and the subject keeps clean edges.',
            faq_q7: 'How do I download the result?',
            faq_a7: 'Click Download PNG. The file is saved as no-bg.png.',
            faq_q8: 'Is my Pixelcut API key visible to users?',
            faq_a8: 'No. The API key is stored only on the server in config.php or an environment variable. It is never sent to the browser.',
            back_to_app: 'Back to ClearCut',
            pixelcut_link_label: 'Pixelcut Background Removal API',

            history_eyebrow: 'Your library',
            history_title: 'History',
            history_lead: 'Browse background-removed images from this browser. Items are kept for 7 days.',
            history_loading: 'Loading history...',
            history_refresh: 'Refresh',
            history_clear_all: 'Clear All',
            history_empty_title: 'No history yet',
            history_empty_text: 'Remove a background on the home page, and it will appear here.',
            history_go_home: 'Go to Home',
            history_count: '{count} item(s)',
            history_delete: 'Delete',
            history_result_alt: 'Result for {name}',
            history_load_failed: 'Unable to load history.',
            history_delete_failed: 'Unable to delete this item.',
            history_clear_failed: 'Unable to clear history.',
            history_delete_confirm: 'Delete this item from history?',
            history_clear_confirm: 'Clear all history items from this browser?'
        },
        zh: {
            skip_link: '跳到主要内容',
            brand_home_aria: 'ClearCut 首页',
            nav_primary: '主导航',
            nav_home: '首页',
            nav_history: '历史记录',
            nav_manual: '使用手册',
            lang_switch_aria: '语言',
            page_title_home: 'ClearCut — AI 智能抠图',
            page_title_manual: '使用手册 — ClearCut',
            page_title_history: '历史记录 — ClearCut',
            meta_home: 'ClearCut — 基于 Pixelcut 的 AI 图片背景移除应用。',
            meta_manual: 'ClearCut 使用手册 — 如何使用 Pixelcut AI 移除图片背景。',
            meta_history: 'ClearCut 历史记录 — 查看你之前移除背景的图片。',
            hero_eyebrow: 'AI 智能去背景',
            hero_lead: '上传图片，使用 Pixelcut AI 移除背景，并下载透明 PNG。',
            upload_heading: '上传图片',
            upload_subtitle: '支持 JPG、JPEG、PNG、WEBP、GIF — 最大 8 MB',
            drop_title: '拖放图片到此处',
            drop_hint: '或点击选择本地文件',
            choose_image: '选择图片',
            preview_heading: '图片预览',
            file_name: '文件名',
            file_size: '文件大小',
            clear: '清除',
            remove_bg: '移除背景',
            processing_heading: '处理中',
            status_upload: '正在上传图片...',
            status_send: '正在发送到 Pixelcut...',
            status_remove: '正在移除背景...',
            status_prepare: '正在准备结果...',
            status_done: '完成',
            result_heading: '处理结果',
            result_subtitle: '对比原图与透明 PNG 结果',
            original_image: '原图',
            bg_removed: '已移除背景',
            upload_another: '上传另一张',
            download_png: '下载 PNG',
            footer: '© {year} ClearCut。基于 Pixelcut API 的学生项目。',
            preview_alt: '已选图片预览',
            preview_of: '{name} 的预览',
            original_alt: '原图：{name}',
            result_alt: '已移除背景的图片',
            err_no_file: '未选择文件。',
            err_invalid_format: '无效的图片格式。',
            err_too_large: '文件超过 8 MB 限制。',
            err_unreadable: '无法读取该图片。',
            err_bg_failed: '背景移除失败，请重试。',

            manual_toc_label: '本页目录',
            toc_overview: '概述',
            toc_howto: '使用方法',
            toc_interface: '界面说明',
            toc_formats: '支持格式',
            toc_tips: '使用建议',
            toc_faq: '常见问题',
            manual_eyebrow: '文档',
            manual_title: '使用手册',
            manual_lead: '学习如何使用 ClearCut，通过 Pixelcut AI 移除图片背景。',
            overview_title: '概述',
            overview_p1: 'ClearCut 是一款 AI 图片背景移除网页应用。你上传图片后，PHP 后端会安全地将其发送到 Pixelcut 背景移除 API，然后返回可预览和下载的透明 PNG。',
            overview_p2: '你的 Pixelcut API 密钥只保存在服务器端，绝不会出现在 HTML、CSS 或 JavaScript 中。',
            howto_title: '使用方法',
            howto_1: '在浏览器中打开 ClearCut。',
            howto_2: '通过拖放、点击上传区或“选择图片”来选择图片。',
            howto_3: '预览所选图片，查看文件名与大小。',
            howto_4: '点击“移除背景”。',
            howto_5: '等待图片上传并发送到 Pixelcut。',
            howto_6: '等待 AI 完成背景移除。',
            howto_7: '对比查看原图与透明结果。',
            howto_8: '下载透明 PNG，文件名为 no-bg.png。',
            interface_title: '界面说明',
            if_upload_dt: '上传区域',
            if_upload_dd: '支持拖放或点击选择图片的大尺寸上传区。',
            if_preview_dt: '图片预览',
            if_preview_dd: '处理前显示所选图片、文件名与文件大小。',
            if_remove_dt: '移除背景按钮',
            if_remove_dd: '开始处理。仅在已选择有效图片时可用。',
            if_status_dt: '处理状态',
            if_status_dd: '显示真实处理阶段，例如上传、发送到 Pixelcut、准备结果。',
            if_original_dt: '原图',
            if_original_dd: '显示你上传的图片以便对比。',
            if_result_dt: '结果图',
            if_result_dd: '在棋盘格背景上显示已去背景的 PNG，便于查看透明效果。',
            if_download_dt: '下载按钮',
            if_download_dd: '将结果下载为 no-bg.png。',
            if_another_dt: '上传另一张按钮',
            if_another_dd: '重置页面，以便处理新的图片。',
            formats_title: '支持格式',
            formats_max: '最大文件大小：8 MB。',
            tips_title: '使用建议',
            tip_1: '使用清晰、光线充足的图片。',
            tip_2: '保持主体清晰可见，并尽量居中。',
            tip_3: '避免过于模糊的图片。',
            tip_4: '主体与背景区分明显的图片，通常效果更好。',
            faq_title: '常见问题',
            faq_q1: '支持哪些图片格式？',
            faq_a1: 'JPG、JPEG、PNG、WEBP 和 GIF。',
            faq_q2: '最大文件大小是多少？',
            faq_a2: '每张图片最大 8 MB。',
            faq_q3: '为什么处理需要时间？',
            faq_a3: '图片会先上传到服务器，再由远程 Pixelcut API 处理。网络速度与 API 负载会影响耗时。',
            faq_q4: '为什么第一次请求更慢？',
            faq_a4: '首次请求可能包含连接建立与 API 冷启动延迟。',
            faq_q5: '如果 Pixelcut API 失败会怎样？',
            faq_a5: 'ClearCut 会显示友好的错误提示，并清理临时文件。你可以用同一张或其他图片重试。',
            faq_q6: '为什么结果是透明的？',
            faq_a6: 'Pixelcut 返回带透明通道的 PNG，背景被移除，主体边缘保持清晰。',
            faq_q7: '如何下载结果？',
            faq_a7: '点击“下载 PNG”。文件将保存为 no-bg.png。',
            faq_q8: '用户能看到我的 Pixelcut API 密钥吗？',
            faq_a8: '不能。密钥只保存在服务器的 config.php 或环境变量中，不会发送到浏览器。',
            back_to_app: '返回 ClearCut',
            pixelcut_link_label: 'Pixelcut 背景移除 API',

            history_eyebrow: '我的图库',
            history_title: '历史记录',
            history_lead: '查看本浏览器中已移除背景的图片。记录保留 7 天。',
            history_loading: '正在加载历史记录...',
            history_refresh: '刷新',
            history_clear_all: '全部清空',
            history_empty_title: '暂无历史记录',
            history_empty_text: '在首页完成一次背景移除后，结果会出现在这里。',
            history_go_home: '前往首页',
            history_count: '共 {count} 条',
            history_delete: '删除',
            history_result_alt: '{name} 的处理结果',
            history_load_failed: '无法加载历史记录。',
            history_delete_failed: '无法删除该记录。',
            history_clear_failed: '无法清空历史记录。',
            history_delete_confirm: '确定从历史记录中删除此项？',
            history_clear_confirm: '确定清空本浏览器的全部历史记录？'
        }
    };

    function detectLang() {
        try {
            var saved = localStorage.getItem(STORAGE_KEY);
            if (saved === 'en' || saved === 'zh') {
                return saved;
            }
        } catch (e) { /* ignore */ }

        var nav = (navigator.language || navigator.userLanguage || 'en').toLowerCase();
        return nav.indexOf('zh') === 0 ? 'zh' : 'en';
    }

    var current = detectLang();

    function t(key, vars) {
        var table = STRINGS[current] || STRINGS.en;
        var text = table[key] || STRINGS.en[key] || key;
        if (vars && typeof vars === 'object') {
            Object.keys(vars).forEach(function (k) {
                text = text.replace(new RegExp('\\{' + k + '\\}', 'g'), String(vars[k]));
            });
        }
        return text;
    }

    function applyAttr(el, attrName, key) {
        if (!key) {
            return;
        }
        el.setAttribute(attrName, t(key));
    }

    function apply() {
        document.documentElement.lang = current === 'zh' ? 'zh-CN' : 'en';

        document.querySelectorAll('[data-i18n]').forEach(function (el) {
            var key = el.getAttribute('data-i18n');
            if (!key) {
                return;
            }
            if (key === 'footer') {
                el.textContent = t(key, { year: new Date().getFullYear() });
            } else {
                el.textContent = t(key);
            }
        });

        document.querySelectorAll('[data-i18n-html]').forEach(function (el) {
            var key = el.getAttribute('data-i18n-html');
            if (key) {
                el.innerHTML = t(key);
            }
        });

        document.querySelectorAll('[data-i18n-aria-label]').forEach(function (el) {
            applyAttr(el, 'aria-label', el.getAttribute('data-i18n-aria-label'));
        });

        document.querySelectorAll('[data-i18n-alt]').forEach(function (el) {
            applyAttr(el, 'alt', el.getAttribute('data-i18n-alt'));
        });

        document.querySelectorAll('[data-i18n-title]').forEach(function (el) {
            applyAttr(el, 'title', el.getAttribute('data-i18n-title'));
        });

        // Page title / meta
        var page = document.body.getAttribute('data-page') || 'home';
        if (page === 'manual') {
            document.title = t('page_title_manual');
            var metaM = document.querySelector('meta[name="description"]');
            if (metaM) {
                metaM.setAttribute('content', t('meta_manual'));
            }
        } else if (page === 'history') {
            document.title = t('page_title_history');
            var metaH = document.querySelector('meta[name="description"]');
            if (metaH) {
                metaH.setAttribute('content', t('meta_history'));
            }
        } else {
            document.title = t('page_title_home');
            var metaHome = document.querySelector('meta[name="description"]');
            if (metaHome) {
                metaHome.setAttribute('content', t('meta_home'));
            }
        }

        // Status step labels
        document.querySelectorAll('.status-steps li[data-step]').forEach(function (li) {
            var step = li.getAttribute('data-step');
            var map = {
                upload: 'status_upload',
                send: 'status_send',
                remove: 'status_remove',
                prepare: 'status_prepare',
                done: 'status_done'
            };
            if (map[step]) {
                li.textContent = t(map[step]);
            }
        });

        // Language buttons
        document.querySelectorAll('.lang-btn').forEach(function (btn) {
            var lang = btn.getAttribute('data-lang');
            var active = lang === current;
            btn.classList.toggle('is-active', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
        });

        document.dispatchEvent(new CustomEvent('clearcut:langchange', { detail: { lang: current } }));
    }

    function setLang(lang) {
        if (lang !== 'en' && lang !== 'zh') {
            return;
        }
        current = lang;
        try {
            localStorage.setItem(STORAGE_KEY, lang);
        } catch (e) { /* ignore */ }
        apply();
    }

    function getLang() {
        return current;
    }

    function bindSwitcher() {
        document.querySelectorAll('.lang-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                setLang(btn.getAttribute('data-lang'));
            });
        });
    }

    global.ClearCutI18n = {
        t: t,
        apply: apply,
        setLang: setLang,
        getLang: getLang,
        bindSwitcher: bindSwitcher
    };

    document.addEventListener('DOMContentLoaded', function () {
        bindSwitcher();
        apply();
    });
})(window);
