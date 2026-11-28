/* A chart changes the visual foundations, independently of layout and adaptation. */
(function(){
    'use strict';
    const fields=['hierarchy','defaultFont','headingFont','globalStyles','scale','typography','grid','rhythmMode','relations','headingGaps','spacing'];
    const designFields=['palette','styles','buttonStyles','listStyles','separatorStyles','extraStyles','shadows','textSelections'];
    const clone=v=>v===undefined?undefined:JSON.parse(JSON.stringify(v));
    function scope(p){const out={...Object.fromEntries(fields.map(k=>[k,p[k]])),design:Object.fromEntries(designFields.map(k=>[k,p.design[k]]))};if(!out.design.shadows||JSON.stringify(canonical(out.design.shadows))===JSON.stringify(canonical(window.MTS_EffectsUI?.shadowDefaults?.()||[])))delete out.design.shadows;if(!Object.keys(out.design.textSelections||{}).length)delete out.design.textSelections;if(!out.hierarchy||out.hierarchy==='regular')delete out.hierarchy;if(!out.headingFont||out.headingFont==='inherit')delete out.headingFont;return out;}
    function canonical(v){if(v===null||typeof v!=='object')return v;const keys=Object.keys(v);if(!keys.length)return null;if(Array.isArray(v))return v.map(canonical);return Object.fromEntries(keys.sort().map(k=>[k,canonical(v[k]) ]));}
    function signature(p){const text=JSON.stringify(canonical(scope(p))).replace(/\u2028/g,'\\u2028').replace(/\u2029/g,'\\u2029');let h=0x811c9dc5;for(const b of new TextEncoder().encode(text)){h=Math.imul(h^b,0x01000193)>>>0;}return h.toString(16).padStart(8,'0');}
    function changed(p){return !!p.chart?.id&&p.chart.signature!==signature(p);}
    function restore(current,before){return {...current,...Object.fromEntries([...fields,'chart','suggestionBasis'].map(k=>[k,k==='hierarchy'?(before[k]||'regular'):k==='headingFont'?(before[k]||'inherit'):clone(before[k])])),design:{...current.design,...Object.fromEntries(designFields.map(k=>[k,clone(before.design[k])]))}};}
    window.MTS_ChartsUI={signature,changed,scope,restore};
    if(typeof wp==='undefined'||!wp.components)return;
    const{createElement:el,useState,useEffect}=wp.element,{Button,Modal,Notice}=wp.components;
    function Sample({chart}){const v=chart.preview,c=Object.fromEntries(chart.palette.map(p=>[p.slug,p.color]));return el('span',{className:'mts-chart-sample',style:{fontFamily:v.bodyFont,'--mts-chart-bg':c.base,'--mts-chart-ink':c.contrast,'--mts-chart-accent':c.accent,'--mts-chart-soft':c['accent-2'],'--mts-chart-muted':c['accent-3'],'--mts-chart-border':c['accent-4'],'--mts-chart-button':v.buttonBackground,'--mts-chart-button-ink':v.buttonText,'--mts-chart-outline':v.outlineText,'--mts-chart-radius':v.buttonRadius+'px','--mts-chart-heading-font':v.headingFont,'--mts-chart-heading-weight':v.headingWeight}},
        el('span',{className:'mts-chart-sample-title'},chart.name==='Standard'?'Des repères simples':chart.name==='Interface'?'Des idées en mouvement':chart.name==='Éditorial contemporain'?'Les mots prennent forme':'Un style intemporel'),
        el('span',{className:'mts-chart-sample-copy'},chart.name==='Standard'?'Une typographie lisible et des composants familiers.':chart.name==='Interface'?'Une ligne claire, des formes douces, un regard contemporain.':chart.name==='Éditorial contemporain'?'Des titres expressifs, une lecture calme, une nouvelle perspective.':'L’élégance des lettres, la justesse des détails.'),
        el('span',{className:'mts-chart-sample-actions'},el('span',{className:'mts-chart-sample-button'},'Bouton'),el('span',{className:'mts-chart-sample-outline'},'Contour'),el('span',{className:'mts-chart-sample-link'},'Lien')),
        el('span',{className:'mts-chart-sample-tabs'},el('span',{className:'is-current'},'Onglet actif'),el('span',null,'Autre onglet')),
        el('span',{className:'mts-chart-sample-accordion'},'Un accordéon',el('span',{'aria-hidden':true},'+')),
        el('span',{className:'mts-chart-sample-colors'},chart.palette.map(c=>el('span',{key:c.slug,style:{background:c.color},title:c.name+' · '+c.color}))),
        el('span',{className:'mts-chart-sample-caption'},chart.preview.fontLabel+' · '+chart.preview.reference+' px · échelle '+String(chart.preview.ratio).replace('.',',')));
    }
    function Picker({project,setProject,disabled=false,onApplied}){
        const[selected,setSelected]=useState(project.chart?.id||'standard');
        const[open,setOpen]=useState(false),[pending,setPending]=useState(false),[error,setError]=useState(''),[undo,setUndo]=useState(null);
        const catalogue=MTS_CONFIG.charts,chart=catalogue[selected]||catalogue.standard,current=project.chart?.id;
        const sig=signature(project),label=current?(catalogue[current]?.name||current)+(changed(project)?' · personnalisée':''):'Choisir une charte';
        useEffect(()=>{if(undo&&undo.after!==sig)setUndo(null);},[sig]);
        async function apply(){setPending(true);setError('');const before=clone(project);try{const r=await wp.apiFetch({path:'/minimal-theme-studio/v1/chart',method:'POST',data:{chart:selected,project},headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}});setUndo({before,after:signature(r.project)});setProject(r.project);onApplied?.();setOpen(false);}catch(e){setError(e.message||'Application impossible.');}finally{setPending(false);}}
        return el('section',{className:'mts-section mts-chart-section'},el('h3',null,'Charte visuelle'),
            el(Button,{variant:'secondary',className:'mts-chart-trigger',onClick:()=>{setError('');setSelected(catalogue[current]?current:'standard');setOpen(true);},disabled,'aria-label':'Sélectionner une charte visuelle'},el('span',{className:'mts-chart-aa','aria-hidden':true,style:{fontFamily:catalogue[current]?.preview.headingFont||'Arial, Helvetica, sans-serif'}},'Aa'),el('span',null,label),el('span',{'aria-hidden':true},'▾')),
            undo&&el(Button,{variant:'tertiary',disabled,onClick:()=>{setProject(p=>restore(p,undo.before));onApplied?.();setUndo(null);}},'Annuler l’application'),
            open&&el(Modal,{title:'Choisir une charte visuelle',className:'mts-chart-modal',onRequestClose:()=>{if(!pending)setOpen(false);},shouldCloseOnClickOutside:!pending},
                el('div',{className:'mts-chart-options','aria-label':'Chartes disponibles'},Object.entries(catalogue).map(([id,item])=>el(Button,{key:id,className:'mts-chart-option','aria-pressed':selected===id,'aria-label':'Charte '+item.name,disabled:pending,onClick:()=>setSelected(id)},el('span',{className:'mts-chart-option-name'},item.name),el(Sample,{chart:item})))),
                el('p',null,chart.description),
                el('p',{className:'mts-help'},'S’applique aux titres, paragraphes, liens, boutons plein/outline, listes, citations, code, légendes, formulaires, séparateurs, images, tableaux, onglets et accordéons — panneaux et états compris.'),
                el('details',{className:'mts-chart-impact'},el('summary',null,'Ce qui sera modifié'),
                    el('p',null,'Tous les styles des éléments et variantes sont remis aux valeurs de la charte : polices, couleurs, espacements, bordures, ombres, états et CSS personnalisé. Les puces reviennent au modèle par défaut ; les images et icônes choisies sont retirées des styles. Les médias restent dans la bibliothèque.'),
                    el('p',null,'Le nom du projet, les exemples et noms de variantes, les dimensions du site, l’unité/aimantation de grille et le profil d’adaptation sont conservés. Vous pouvez annuler juste après l’application, avant de modifier les styles.')),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-chart-modal-actions'},el(Button,{variant:'tertiary',disabled:pending,onClick:()=>setOpen(false)},'Annuler'),el(Button,{variant:'primary',isBusy:pending,disabled:pending,onClick:apply},'Appliquer la charte '+chart.name))));
    }
    window.MTS_ChartsUI.Picker=Picker;
}());
