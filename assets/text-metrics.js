/* Local font measurements. Shared by the studio and the exported public theme. */
(function () {
    'use strict';
    const canvas = document.createElement('canvas');
    const context = canvas.getContext('2d');
    const signatures = new WeakMap();
    let pending = false;
    function textLines(element) {
        const walker = document.createTreeWalker(element, NodeFilter.SHOW_TEXT);
        const range = document.createRange();
        const lines = [];
        const tolerance = Math.max(2, parseFloat(getComputedStyle(element).lineHeight) * 0.4);
        let node; let count = 0;
        while ((node = walker.nextNode()) && count < 4096) {
            let offset = 0;
            for (const character of node.data) {
                range.setStart(node, offset); offset += character.length; range.setEnd(node, offset);
                const rect = range.getBoundingClientRect();
                if (rect.height > 0 && rect.width > 0) {
                    const last = lines[lines.length - 1];
                    if (!last || Math.abs(last.y - rect.top) > tolerance) lines.push({ y: rect.top, text: character });
                    else last.text += character;
                }
                if (++count >= 4096) break;
            }
        }
        return lines;
    }
    function inspect(element) {
        if (!context || !element) return null;
        const style = getComputedStyle(element);
        const host = element.querySelector(':scope > .mts-optical-ink') || element;
        const marker = document.createElement('span');
        marker.setAttribute('aria-hidden', 'true');
        marker.style.cssText = 'display:inline-block!important;width:0!important;height:0!important;padding:0!important;margin:0!important;border:0!important;line-height:0!important;vertical-align:baseline!important;position:static!important;';
        host.prepend(marker);
        const baseline = marker.getBoundingClientRect().top;
        const rect = element.getBoundingClientRect();
        const texts = textLines(host);
        marker.remove();
        context.font = style.font || [style.fontStyle, style.fontWeight, style.fontSize, style.fontFamily].join(' ');
        context.textBaseline = 'alphabetic';
        if ('letterSpacing' in context) context.letterSpacing = style.letterSpacing;
        const lineHeight = parseFloat(style.lineHeight);
        if (!Number.isFinite(lineHeight)) return null;
        return {
            top: rect.top,
            lineHeight,
            lines: texts.map((line, index) => {
                const metrics = context.measureText(line.text);
                const y = baseline + index * lineHeight;
                return { baseline: y, inkTop: y - metrics.actualBoundingBoxAscent, inkBottom: y + metrics.actualBoundingBoxDescent };
            })
        };
    }
    function headings() {
        return Array.from(document.querySelectorAll('.wp-site-blocks main')).map((main) => Array.from(main.querySelectorAll('h1.wp-block-heading,h1.wp-block-post-title')).find(n=>n.offsetParent)).filter(Boolean);
    }
    function align() {
        pending = false;
        let changed = false;
        headings().forEach((heading) => {
            if (heading.closest('[contenteditable="true"],.editor-styles-wrapper')) return;
            const style = getComputedStyle(heading);
            const signature = [style.font, style.lineHeight, style.letterSpacing, heading.clientWidth, heading.textContent].join('|');
            if (signatures.get(heading) === signature) return;
            let ink = heading.querySelector(':scope > .mts-optical-ink');
            if (!ink) {
                ink = document.createElement('span'); ink.className = 'mts-optical-ink';
                while (heading.firstChild) ink.appendChild(heading.firstChild);
                heading.appendChild(ink);
            }
            // Relative positioning changes only the ink position, not the block's rhythm.
            ink.style.position = 'relative'; ink.style.top = '0px';
            const metrics = inspect(heading);
            if (metrics && metrics.lines.length && Number.isFinite(metrics.lines[0].inkTop)) {
                const root = parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
                const shift = metrics.lines[0].inkTop - metrics.top;
                ink.style.top = (-shift / root) + 'rem';
                heading.dataset.mtsInkAligned = 'true';
                changed = true;
            }
            signatures.set(heading, signature);
        });
        if (changed) window.dispatchEvent(new Event('mts:metrics-ready'));
    }
    function refresh() { if (!pending) { pending = true; requestAnimationFrame(align); } }
    function init() {
        const observer = new ResizeObserver(refresh);
        headings().forEach((heading) => observer.observe(heading));
        window.addEventListener('resize', refresh);
        document.fonts.ready.then(() => { headings().forEach((heading) => signatures.delete(heading)); refresh(); });
        document.fonts.addEventListener('loadingdone', () => { headings().forEach((heading) => signatures.delete(heading)); refresh(); });
        refresh();
    }
    window.MTS_TextMetrics = { inspect, refresh };
    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init, { once: true });
    else init();
}());
