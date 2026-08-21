/**
 * ClearCut — Manual page enhancements
 */

(function () {
    'use strict';

    const links = document.querySelectorAll('.manual-toc a');
    if (!links.length) {
        return;
    }

    const sections = Array.prototype.map.call(links, function (link) {
        const id = link.getAttribute('href').slice(1);
        return document.getElementById(id);
    }).filter(Boolean);

    function setActive() {
        let current = sections[0];
        const offset = 120;

        sections.forEach(function (section) {
            const top = section.getBoundingClientRect().top;
            if (top - offset <= 0) {
                current = section;
            }
        });

        links.forEach(function (link) {
            const match = current && link.getAttribute('href') === '#' + current.id;
            link.classList.toggle('is-active', Boolean(match));
        });
    }

    window.addEventListener('scroll', setActive, { passive: true });
    setActive();
})();
