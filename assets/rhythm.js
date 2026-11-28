/* Pure rhythm calculations. Values in reference px (16px root); exports use rem. */
(function (root) {
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => globalThis.MTS_PREVIEW?.translations?.[message]?.[0] ?? message);
    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const round = (value) => Math.round(value * 1e6) / 1e6;
    function scaleSize(scale, rank) { return round(Number(scale.base) * Math.pow(Number(scale.ratio), Number(rank))); }
    function resolveScale(project) {
        if (!project.scale) return project;
        const typography = {};
        for (const [key, type] of Object.entries(project.typography)) {
            typography[key] = type.scaleLinked ? { ...type, size: scaleSize(project.scale, type.rank) } : { ...type };
        }
        return { ...project, typography };
    }
    function hierarchy(project) { return project.hierarchy || 'regular'; }
    function hierarchyRanks(project) { return ({regular:{body:0,h1:5,h2:4,h3:3,h4:2,h5:1,h6:0},editorial:{body:0,h1:5,h2:2,h3:1,h4:0,h5:0,h6:0},airy:{body:0,h1:5,h2:4,h3:2,h4:1,h5:0,h6:0},compact:{body:0,h1:3,h2:2,h3:1,h4:0,h5:0,h6:0}})[hierarchy(project)] || {body:0,h1:5,h2:4,h3:3,h4:2,h5:1,h6:0}; }
    function applyHierarchy(project,id) {
        const known=['regular','editorial','compact','airy'];if(!known.includes(id))return project;
        const next={...project,hierarchy:id},ranks=hierarchyRanks(next);
        next.typography=Object.fromEntries(Object.entries(project.typography).map(([key,type])=>[key,key==='body'?{...type}:{...type,rank:ranks[key],scaleLinked:true,size:scaleSize(project.scale,ranks[key])}]));
        return syncRhythm(next);
    }
    function hierarchyChanged(project) { const ranks=hierarchyRanks(project);return Object.entries(project.typography).some(([key,type])=>key!=='body'&&(!type.scaleLinked||type.rank!==ranks[key])); }
    function presetSizes(project) {const ranks=hierarchyRanks(project);return [['small',__( 'Small', 'minimal-theme-studio' ),project.scale.base*.875],['medium',__( 'Normal', 'minimal-theme-studio' ),project.scale.base],['large',__( 'Large', 'minimal-theme-studio' ),scaleSize(project.scale,ranks.h3)],['x-large',__( 'Extra large', 'minimal-theme-studio' ),scaleSize(project.scale,ranks.h2)],['xx-large',__( 'Huge', 'minimal-theme-studio' ),scaleSize(project.scale,ranks.h1)]];}
    function linePixels(project, key) {
        const type = project.typography[key];
        const raw = Number(type.size) * 16 * Number(type.lineHeight);
        if (!project.grid.linked) return raw;
        const step = project.grid.base / 2;
        return Math.max(step, Math.floor(raw / step + 0.5) * step, Math.ceil(Number(type.size) * 16 * 0.8 / step) * step);
    }
    function snapSpace(pixels, base, linked, bypass) {
        const step = linked && !bypass ? base / 2 : 1;
        return round(clamp(Math.floor(pixels / step + 0.5) * step / base, 0, 32));
    }
    const relationLabels = { heading_body: __( 'Heading → paragraph', 'minimal-theme-studio' ), body_body: __( 'Paragraph → paragraph', 'minimal-theme-studio' ), body_heading: __( 'Paragraph → heading', 'minimal-theme-studio' ), heading_heading: __( 'Heading → heading', 'minimal-theme-studio' ), tail: __( 'Content end', 'minimal-theme-studio' ) };
    function relationFor(previous, next) {
        if (!next) return 'tail';
        return (previous === 'body' ? 'body' : 'heading') + '_' + (next === 'body' ? 'body' : 'heading');
    }
    function gapUnits(project, previous, next) {
        const rule = relationFor(previous, next);
        if (project.spacing[previous].override || rule === 'tail') return Number(project.spacing[previous].after);
        if (rule === 'heading_body' && project.headingGaps?.[previous]?.after != null) return Number(project.headingGaps[previous].after);
        if (rule === 'body_heading' && project.headingGaps?.[next]?.before != null) return Number(project.headingGaps[next].before);
        return Number(project.relations[rule]);
    }
    function changeGap(project, previous, next, units) {
        if (Number(gapUnits(project, previous, next)) === Number(units)) return project;
        project = { ...project, rhythmMode: 'custom' };
        const rule = relationFor(previous, next);
        if (project.spacing[previous].override || rule === 'tail') return { ...project, spacing: { ...project.spacing, [previous]: { ...project.spacing[previous], after: units } } };
        if (rule === 'heading_body' || rule === 'body_heading') {
            const key = rule === 'heading_body' ? previous : next;
            const side = rule === 'heading_body' ? 'after' : 'before';
            return { ...project, headingGaps: { ...project.headingGaps, [key]: { ...project.headingGaps[key], [side]: units } } };
        }
        return { ...project, relations: { ...project.relations, [rule]: units } };
    }
    function changeRelation(project, rule, units) {
        if (['body_body','heading_heading'].includes(rule) && Number(project.relations[rule]) === Number(units)) return project;
        project = { ...project, rhythmMode: 'custom' };
        const headingGaps = {};
        for (const [key, gap] of Object.entries(project.headingGaps)) {
            headingGaps[key] = { ...gap, ...(rule === 'heading_body' ? { after: null } : rule === 'body_heading' ? { before: null } : {}) };
        }
        return { ...project, relations: { ...project.relations, [rule]: units }, headingGaps };
    }
    function suggestionBasis(project) {
        return JSON.stringify([1, project.scale.base, project.scale.ratio, project.grid.base, project.grid.linked,
            ...['body','h1','h2','h3','h4','h5','h6'].flatMap((key) => {
                const type = project.typography[key];
                return [Number(type.size), Number(type.lineHeight), type.rank];
            })]);
    }
    function suggestSpacing(project) {
        const base = Number(project.grid.base);
        const snapUp = (pixels) => round(clamp(Math.ceil(pixels / (base / 2) - 1e-8) / 2, 0, 32));
        const airy = project.chart?.id === 'atelier' && project.hierarchy === 'airy';
        const bodyLine = linePixels(project, 'body');
        const headingGaps = {};
        for (const key of ['h1','h2','h3','h4','h5','h6']) {
            const line = linePixels(project, key);
            headingGaps[key] = { before: snapUp(Math.max(bodyLine * (airy?1.75:1), line * (airy?1.1:0.75))), after: snapUp(clamp(line * (airy?0.3:0.25), airy?12:8, 24)) };
        }
        return { headingGaps, paragraph: snapUp(bodyLine * (airy?0.75:2/3)), headings: snapUp(bodyLine * (airy?0.75:2/3)) };
    }
    function applySuggestions(project) {
        const suggested = suggestSpacing(project);
        return { ...project, rhythmMode: 'recommended', headingGaps: suggested.headingGaps,
            relations: { heading_body: suggested.headingGaps.h3.after, body_heading: suggested.headingGaps.h3.before, body_body: suggested.paragraph, heading_heading: suggested.headings },
            spacing: Object.fromEntries(Object.entries(project.spacing).map(([key, value]) => [key, { ...value, after: suggested.paragraph, override: false }])),
            suggestionBasis: suggestionBasis(project) };
    }
    function suggestionsChanged(project){
        const next=applySuggestions(project),same=(a,b)=>Math.abs(Number(a)-Number(b))<=.000001;
        return Object.keys(next.relations).some(k=>!same(project.relations[k],next.relations[k]))||
            Object.keys(next.headingGaps).some(k=>['before','after'].some(side=>!same(project.headingGaps[k]?.[side],next.headingGaps[k][side])))||
            Object.keys(next.spacing).some(k=>!!project.spacing[k].override||!same(project.spacing[k].after,next.spacing[k].after));
    }
    function recommendedGap(project, previous, next) { return gapUnits(applySuggestions(project), previous, next); }
    function syncRhythm(project) { return project.rhythmMode === 'recommended' ? applySuggestions(project) : project; }
    const api = { hierarchy, hierarchyRanks, applyHierarchy, hierarchyChanged, presetSizes, clamp, round, linePixels, snapSpace, scaleSize, resolveScale, relationLabels, relationFor, gapUnits, changeGap, changeRelation, suggestionBasis, suggestSpacing, applySuggestions, recommendedGap, syncRhythm, suggestionsChanged };
    root.MTS_Rhythm = api;
    if (typeof module !== 'undefined' && module.exports) module.exports = api;
}(typeof window === 'undefined' ? globalThis : window));
