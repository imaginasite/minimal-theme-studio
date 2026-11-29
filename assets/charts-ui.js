/* A chart changes the visual foundations, independently of layout and adaptation. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const fields=['hierarchy','defaultFont','headingFont','globalStyles','scale','typography','grid','rhythmMode','relations','headingGaps','spacing'];
    const designFields=['palette','styles','buttonStyles','listStyles','separatorStyles','extraStyles','shadows','textSelections'];
    const clone=v=>v===undefined?undefined:JSON.parse(JSON.stringify(v));
    function defaultShadows(shadows){
        const defaults=window.MTS_EffectsUI?.shadowDefaults?.()||[];
        const names=window.MTS_CONFIG?.defaultShadowNames||{};
        const normalized=shadows.map((shadow,index)=>defaults[index]&&names[shadow.slug]?.includes(shadow.name)
            ? {...shadow,name:defaults[index].name} : shadow);
        return JSON.stringify(canonical(normalized))===JSON.stringify(canonical(defaults));
    }
    function scope(p){const out={...Object.fromEntries(fields.map(k=>[k,p[k]])),design:Object.fromEntries(designFields.map(k=>[k,p.design[k]]))};if(out.design.extraStyles){out.design.extraStyles={...out.design.extraStyles};for(const family of ['section','card'])if(!out.design.extraStyles[family]?.length)delete out.design.extraStyles[family];}if(!out.design.shadows||defaultShadows(out.design.shadows))delete out.design.shadows;if(!Object.keys(out.design.textSelections||{}).length)delete out.design.textSelections;if(!out.hierarchy||out.hierarchy==='regular')delete out.hierarchy;if(!out.headingFont||out.headingFont==='inherit')delete out.headingFont;return out;}
    function canonical(v){if(v===null||typeof v!=='object')return v;const keys=Object.keys(v);if(!keys.length)return null;if(Array.isArray(v))return v.map(canonical);return Object.fromEntries(keys.sort().map(k=>[k,canonical(v[k]) ]));}
    function signature(p){const text=JSON.stringify(canonical(scope(p))).replace(/\u2028/g,'\\u2028').replace(/\u2029/g,'\\u2029');let h=0x811c9dc5;for(const b of new TextEncoder().encode(text)){h=Math.imul(h^b,0x01000193)>>>0;}return h.toString(16).padStart(8,'0');}
    function changed(p){return !!p.chart?.id&&p.chart.signature!==signature(p);}
    function restore(current,before){return {...current,...Object.fromEntries([...fields,'chart','suggestionBasis'].map(k=>[k,k==='hierarchy'?(before[k]||'regular'):k==='headingFont'?(before[k]||'inherit'):clone(before[k])])),design:{...current.design,...Object.fromEntries(designFields.map(k=>[k,clone(before.design[k])]))}};}
    window.MTS_ChartsUI={signature,changed,scope,restore};
    if(typeof wp==='undefined'||!wp.components)return;
    const{createElement:el,useState,useEffect}=wp.element,{Button,Modal,Notice}=wp.components;
    function Sample({chart,id}){const v=chart.preview,c=Object.fromEntries(chart.palette.map(p=>[p.slug,p.color]));return el('span',{className:'mts-chart-sample',style:{fontFamily:v.bodyFont,'--mts-chart-bg':c.base,'--mts-chart-ink':c.contrast,'--mts-chart-accent':c.accent,'--mts-chart-soft':c['accent-2'],'--mts-chart-muted':c['accent-3'],'--mts-chart-border':c['accent-4'],'--mts-chart-button':v.buttonBackground,'--mts-chart-button-ink':v.buttonText,'--mts-chart-outline':v.outlineText,'--mts-chart-radius':v.buttonRadius+'px','--mts-chart-heading-font':v.headingFont,'--mts-chart-heading-weight':v.headingWeight}},
        el('span',{className:'mts-chart-sample-title'},id==='standard'?__( 'Simple reference points', 'minimal-theme-studio' ):id==='atelier'?__( 'Ideas in motion', 'minimal-theme-studio' ):id==='editorial'?__( 'Words take shape', 'minimal-theme-studio' ):__( 'A timeless style', 'minimal-theme-studio' )),
        el('span',{className:'mts-chart-sample-copy'},id==='standard'?__( 'Readable typography and familiar components.', 'minimal-theme-studio' ):id==='atelier'?__( 'Clean lines, soft shapes, and a contemporary perspective.', 'minimal-theme-studio' ):id==='editorial'?__( 'Expressive headings, quiet reading, and a fresh perspective.', 'minimal-theme-studio' ):__( 'Elegant letters and considered details.', 'minimal-theme-studio' )),
        el('span',{className:'mts-chart-sample-actions'},el('span',{className:'mts-chart-sample-button'},__( 'Button', 'minimal-theme-studio' )),el('span',{className:'mts-chart-sample-outline'},__( 'Outline', 'minimal-theme-studio' )),el('span',{className:'mts-chart-sample-link'},__( 'Link', 'minimal-theme-studio' ))),
        el('span',{className:'mts-chart-sample-tabs'},el('span',{className:'is-current'},__( 'Active tab', 'minimal-theme-studio' )),el('span',null,__( 'Other tab', 'minimal-theme-studio' ))),
        el('span',{className:'mts-chart-sample-accordion'},__( 'An accordion', 'minimal-theme-studio' ),el('span',{'aria-hidden':true},'+')),
        el('span',{className:'mts-chart-sample-colors'},chart.palette.map(c=>el('span',{key:c.slug,style:{background:c.color},title:c.name+' · '+c.color}))),
        el('span',{className:'mts-chart-sample-caption'},chart.preview.fontLabel+' · '+chart.preview.reference+__( ' px · scale ', 'minimal-theme-studio' )+new Intl.NumberFormat(document.documentElement.lang || undefined, {maximumFractionDigits:3}).format(chart.preview.ratio)));
    }
    function Picker({project,setProject,disabled=false,onApplied}){
        const[selected,setSelected]=useState(project.chart?.id||'standard');
        const[open,setOpen]=useState(false),[pending,setPending]=useState(false),[error,setError]=useState(''),[undo,setUndo]=useState(null);
        const catalogue=MTS_CONFIG.charts,chart=catalogue[selected]||catalogue.standard,current=project.chart?.id;
        const sig=signature(project),label=current?(catalogue[current]?.name||current)+(changed(project)?__( ' · custom', 'minimal-theme-studio' ):''):__( 'Choose a design preset', 'minimal-theme-studio' );
        useEffect(()=>{if(undo&&undo.after!==sig)setUndo(null);},[sig]);
        async function apply(){setPending(true);setError('');const before=clone(project);try{const r=await wp.apiFetch({path:'/minimal-theme-studio/v1/chart',method:'POST',data:{chart:selected,project},headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}});setUndo({before,after:signature(r.project)});setProject(r.project);onApplied?.();setOpen(false);}catch(e){setError(e.message||__( 'Unable to apply changes.', 'minimal-theme-studio' ));}finally{setPending(false);}}
        return el('section',{className:'mts-section mts-chart-section'},el('h3',null,__( 'Design preset', 'minimal-theme-studio' )),
            el(Button,{variant:'secondary',className:'mts-chart-trigger',onClick:()=>{setError('');setSelected(catalogue[current]?current:'standard');setOpen(true);},disabled,'aria-label':__( 'Select a design preset', 'minimal-theme-studio' )},el('span',{className:'mts-chart-aa','aria-hidden':true,style:{fontFamily:catalogue[current]?.preview.headingFont||'Arial, Helvetica, sans-serif'}},'Aa'),el('span',null,label),el('span',{'aria-hidden':true},'▾')),
            undo&&el(Button,{variant:'tertiary',disabled,onClick:()=>{setProject(p=>restore(p,undo.before));onApplied?.();setUndo(null);}},__( 'Undo application', 'minimal-theme-studio' )),
            open&&el(Modal,{title:__( 'Choose a design preset', 'minimal-theme-studio' ),className:'mts-chart-modal',onRequestClose:()=>{if(!pending)setOpen(false);},shouldCloseOnClickOutside:!pending},
                el('div',{className:'mts-chart-options','aria-label':__( 'Available design presets', 'minimal-theme-studio' )},Object.entries(catalogue).map(([id,item])=>el(Button,{key:id,className:'mts-chart-option','aria-pressed':selected===id,'aria-label':__( 'Design preset ', 'minimal-theme-studio' )+item.name,disabled:pending,onClick:()=>setSelected(id)},el('span',{className:'mts-chart-option-name'},item.name),el(Sample,{chart:item,id})))),
                el('p',null,chart.description),
                el('p',{className:'mts-help'},__( 'Applies to headings, paragraphs, links, solid and outline buttons, lists, quotes, code, captions, forms, separators, images, tables, tabs, and accordions, including panels and states.', 'minimal-theme-studio' )),
                el('details',{className:'mts-chart-impact'},el('summary',null,__( 'What will change', 'minimal-theme-studio' )),
                    el('p',null,__( 'All element and variant styles are reset to the preset, including fonts, colors, spacing, borders, shadows, states, and custom CSS. Bullets return to the default and selected images and icons are removed from styles. Media files remain in WordPress.', 'minimal-theme-studio' )),
                    el('p',null,__( 'The project name, examples, variant names, site dimensions, grid unit and snapping, and responsive profile are preserved. You can undo the preset immediately after applying it.', 'minimal-theme-studio' ))),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-chart-modal-actions'},el(Button,{variant:'tertiary',disabled:pending,onClick:()=>setOpen(false)},__( 'Cancel', 'minimal-theme-studio' )),el(Button,{variant:'primary',isBusy:pending,disabled:pending,onClick:apply},__( 'Apply the design preset ', 'minimal-theme-studio' )+chart.name))));
    }
    window.MTS_ChartsUI.Picker=Picker;
}());
