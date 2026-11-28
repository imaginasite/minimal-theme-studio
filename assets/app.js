/* global wp, MTS_CONFIG, MTS_Rhythm, MTS_DesignUI */
(function () {
    'use strict';
    const { createElement: el, useState, useEffect, useRef, useReducer } = wp.element;
    const { Button, TextControl, SelectControl, Notice, Spinner, Modal, TextareaControl } = wp.components;
    const Panel = MTS_Panels.Panel;
    const config = MTS_CONFIG;
    const rhythm = MTS_Rhythm;
    const copy = (value) => JSON.parse(JSON.stringify(value));
    const labels = { body: 'Texte courant', h1: 'Titre principal', h2: 'Titre de section', h3: 'Sous-section', h4: 'Titre de niveau 4', h5: 'Titre de niveau 5', h6: 'Titre de niveau 6' };
    const scales = [
        { label: 'Seconde majeure · 1,125', value: '1.125' },
        { label: 'Tierce mineure · 1,2', value: '1.2' },
        { label: 'Tierce majeure · 1,25', value: '1.25' },
        { label: 'Quarte juste · 1,333…', value: '1.333333' },
        { label: 'Quinte juste · 1,5', value: '1.5' }
    ];
    const n = (value) => Math.round(Number(value) * 100) / 100;
    const fontOptions = (key) => [...Object.entries(config.fonts).map(([value, font]) => ({ value, label: font.label })), ...(!config.fonts[key] && key !== 'inherit' ? [{ value: key, label: 'Police WordPress indisponible' }] : [])];
    function valid(project) {
        return project.name.trim().length > 0 && new TextEncoder().encode(project.name).length <= 160 &&
            Number.isFinite(Number(project.grid.base)) && Number(project.grid.base) >= 4 && Number(project.grid.base) <= 32 &&
            Number(project.scale.base) >= 0.5 && Number(project.scale.base) <= 3 && Number(project.scale.ratio) >= 1.01 && Number(project.scale.ratio) <= 1.6 &&
            Object.values(project.headingGaps).every((gap) => ['before','after'].every((side) => gap[side] === null || (gap[side] !== '' && Number.isFinite(Number(gap[side])) && gap[side] >= 0 && gap[side] <= 32))) &&
            Object.values(project.relations).every((gap) => gap !== '' && Number.isFinite(Number(gap)) && gap >= 0 && gap <= 32) &&
            Object.values(project.spacing).every((s) => s.after !== '' && Number.isFinite(Number(s.after)) && s.after >= 0 && s.after <= 32) &&
            Object.values(project.typography).every((t) => t.size !== '' && t.lineHeight !== '' && Number.isFinite(Number(t.size)) && Number(t.size) >= 0.5 && Number(t.size) <= 12 &&
                Number.isFinite(Number(t.lineHeight)) && Number(t.lineHeight) >= 0.8 && Number(t.lineHeight) <= 3);
    }
    function Scrub({ label, value, suffix, min, max, step, onChange }) {
        const start = useRef(null);
        return el('button', {
            type: 'button', role: 'slider', className: 'mts-scrub', 'aria-label': label,
            'aria-valuemin': n(min), 'aria-valuemax': n(max), 'aria-valuenow': n(value), 'aria-valuetext': n(value) + ' ' + suffix,
            title: 'Glisser horizontalement ou utiliser les flèches gauche/droite',
            onPointerDown: (event) => {
                if (event.button !== 0) return;
                start.current = { x: event.clientX, value };
                event.currentTarget.setPointerCapture(event.pointerId);
            },
            onPointerMove: (event) => {
                if (!start.current) return;
                const delta = Math.round((event.clientX - start.current.x) / 5);
                onChange(rhythm.round(rhythm.clamp(start.current.value + delta * step, min, max)));
            },
            onPointerUp: () => { start.current = null; },
            onPointerCancel: () => { start.current = null; },
            onLostPointerCapture: () => { start.current = null; },
            onKeyDown: (event) => {
                if (!['ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown'].includes(event.key)) return;
                event.preventDefault();
                onChange(rhythm.round(rhythm.clamp(value + (['ArrowRight', 'ArrowUp'].includes(event.key) ? step : -step), min, max)));
            }
        }, el('span', { className: 'mts-scrub-label' }, label), el('span', { className: 'mts-scrub-value' }, n(value), el('small', null, suffix)), el('span', { className: 'mts-scrub-hint', 'aria-hidden': true }, '↔'));
    }
    function UnitInput({ value, onChange,compact=false }) {
        const [draft, setDraft] = useState(String(value));
        useEffect(() => setDraft(String(value)), [value]);
        const commit = () => {
            const number = Number(draft);
            if (draft !== '' && Number.isFinite(number) && number >= 4 && number <= 32) onChange(rhythm.round(number));
            else setDraft(String(value));
        };
        return el('label', { className: 'mts-unit'+(compact?' is-compact':'') }, !compact&&'Unité', el('input', {
            type: 'number', min: 4, max: 32, step: 2, value: draft, 'aria-label': 'Unité de grille en pixels de référence',
            onChange: (event) => setDraft(event.target.value), onBlur: commit,
            onKeyDown: (event) => { if (event.key === 'Enter') event.currentTarget.blur(); }
        }), el('span',null,'px'));
    }
    function ScaleNumber({ label, value, min, max, step, onChange }) {
        const [draft, setDraft] = useState(String(value));
        useEffect(() => setDraft(String(value)), [value]);
        const commit = () => {
            const numeric = Number(draft);
            if (draft !== '' && Number.isFinite(numeric) && numeric >= min && numeric <= max) onChange(rhythm.round(numeric));
            else setDraft(String(value));
        };
        return el('label', { className: 'mts-scale-number' }, label, el('input', {
            type: 'number', value: draft, min, max, step, 'aria-label': label,
            onChange: (event) => setDraft(event.target.value), onBlur: commit,
            onKeyDown: (event) => { if (event.key === 'Enter') event.currentTarget.blur(); }
        }));
    }
    function ThemeName({name,onChange,disabled,children}) {
        const [editing,setEditing]=useState(false),[draft,setDraft]=useState(name),[error,setError]=useState('');
        const input=useRef(null),edit=useRef(null);
        useEffect(()=>{if(editing){input.current?.focus();input.current?.select();}},[editing]);
        function close(){setEditing(false);setError('');setTimeout(()=>edit.current?.focus(),0);}
        function commit(){const value=draft.trim();if(!value||new TextEncoder().encode(value).length>160){setError('Indiquez un nom de 1 à 160 octets.');return;}onChange(value);close();}
        return el('div',{className:'mts-theme-name'},editing?el('div',null,
            el('div',{className:'mts-theme-name-row'},el('input',{ref:input,value:draft,maxLength:160,'aria-label':'Nom du thème','aria-invalid':!!error,'aria-describedby':error?'mts-theme-name-error':undefined,disabled,onChange:e=>{setDraft(e.target.value);setError('');},onKeyDown:e=>{if(e.key==='Enter'){e.preventDefault();commit();}if(e.key==='Escape'){e.preventDefault();close();}}}),
                el(Button,{variant:'secondary',disabled,onClick:commit},'Valider'),el(Button,{variant:'tertiary',disabled,onClick:close},'Annuler')),
            error&&el('p',{id:'mts-theme-name-error',role:'alert'},error)):
            el('div',{className:'mts-theme-name-row'},el('h1',null,name),el(Button,{ref:edit,variant:'tertiary',disabled,'aria-label':'Modifier le nom du thème',title:'Modifier le nom du thème',onClick:()=>{setDraft(name);setEditing(true);}},el('span',{className:'dashicons dashicons-edit','aria-hidden':true})),children));
    }
    const previewViews=[{value:'page',label:'Page d’exemple',icon:'view-page'},{value:'hierarchy',label:'Typographie',icon:'view-headings'},{value:'colors',label:'Couleurs',icon:'view-colors'},{value:'components',label:'Composants',icon:'view-components'}];
    function ViewButtons({value,onChange}){
        function keydown(event,index){if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'].includes(event.key))return;event.preventDefault();const next=event.key==='Home'?0:event.key==='End'?previewViews.length-1:(index+(['ArrowRight','ArrowDown'].includes(event.key)?1:-1)+previewViews.length)%previewViews.length;onChange(previewViews[next].value);event.currentTarget.parentElement.querySelectorAll('[role="radio"]')[next].focus();}
        return el('div',{className:'mts-view-switch',role:'radiogroup','aria-label':'Vue'},previewViews.map((item,index)=>el(Button,{key:item.value,role:'radio','aria-checked':item.value===value,tabIndex:item.value===value?0:-1,variant:'tertiary',className:'mts-view-button'+(item.value===value?' is-active':''),onClick:()=>onChange(item.value),onKeyDown:event=>keydown(event,index)},window.MTS_Icons&&el(MTS_Icons.Icon,{name:item.icon,size:18}),item.label)));
    }
    function App({record,onBack}) {
        const [history,dispatchHistory]=useReducer(MTS_History.reducer,null,()=>MTS_History.initial({project:{...copy(record.project),design:copy(record.project.design||MTS_DesignUI.defaults())},demoStyles:{}}));
        const {project,demoStyles}=history.present;
        const [aiPreview,setAiPreview]=useState(null);
        const aiPreviewActive=!!aiPreview&&aiPreview.base===JSON.stringify(project);
        const previewProject=aiPreviewActive?aiPreview.project:project;
        const groupCounter=useRef(0),batchGroup=useRef(null),inputGroup=useRef(null),pointerGroup=useRef(null),previewDragGroup=useRef(null),historyActions=useRef(null);
        function editGroup(){
            if(previewDragGroup.current||pointerGroup.current||inputGroup.current)return previewDragGroup.current||pointerGroup.current||inputGroup.current;
            if(!batchGroup.current){batchGroup.current='batch-'+(++groupCounter.current);queueMicrotask(()=>{batchGroup.current=null;});}
            return batchGroup.current;
        }
        function setProject(update){dispatchHistory({type:'edit',field:'project',group:editGroup(),update:previous=>{const next=typeof update==='function'?update(previous):update;return valid(next)?rhythm.syncRhythm(next):next;}});}
        function setDemoStyles(update){dispatchHistory({type:'edit',field:'demoStyles',update,group:editGroup()});}
        useEffect(()=>{
            const start=()=>{pointerGroup.current='pointer-'+(++groupCounter.current);},finish=()=>{pointerGroup.current=null;},focus=event=>{inputGroup.current=event.target.matches('textarea,input:not([type=number]):not([type=checkbox]):not([type=radio])')?'input-'+(++groupCounter.current):null;},blur=()=>{inputGroup.current=null;};
            document.addEventListener('focusin',focus,true);document.addEventListener('focusout',blur,true);document.addEventListener('pointerdown',start,true);window.addEventListener('pointerup',finish,true);window.addEventListener('pointercancel',finish,true);window.addEventListener('blur',finish);
            return()=>{document.removeEventListener('focusin',focus,true);document.removeEventListener('focusout',blur,true);document.removeEventListener('pointerdown',start,true);window.removeEventListener('pointerup',finish,true);window.removeEventListener('pointercancel',finish,true);window.removeEventListener('blur',finish);};
        },[]);
        const [computed,setComputed]=useState({values:{}});
        const [effective,setEffective]=useState(null);
        const [canvasBackground,setCanvasBackground]=useState('#ffffff');
        const [selected, setSelected] = useState('h1');
        const [settingsTab, setSettingsTab] = useState('general');
        const [designSelected, setDesignSelected] = useState(null);
        const [designState, setDesignState] = useState('normal');
        const [designPart, setDesignPart] = useState('label');
        const [designIndex, setDesignIndex] = useState(null);
        const [componentViews, setComponentViews] = useState({});
        const [layoutPreview, setLayoutPreview] = useState(false);
        const [previewMode,setPreviewMode]=useState('page'),[demoItems,setDemoItems]=useState([]),[textSourceIndex,setTextSourceIndex]=useState(null);
        const previewViews=useRef({}),gridViews=useRef({page:false,hierarchy:true,colors:false,components:false});
        const pendingViewScroll=useRef(null);
        function switchPreview(mode){if(mode===previewMode)return;if(mode==='colors'){setSettingsTab('general');MTS_Panels.reveal(['general-colors','general-color-assignments']);if(inspector.current)inspector.current.scrollTop=0;}previewViews.current[previewMode]={selected,activeIndex,designSelected,designState,designPart,designIndex,scroll:viewport.current?.scrollTop||0,textSourceIndex};const v=previewViews.current[mode]||{selected:'h1',activeIndex:null,designSelected:null,designState:'normal',designPart:'label',designIndex:null,textSourceIndex:null};setSelected(v.selected);setActiveIndex(v.activeIndex);setDesignSelected(v.designSelected);setDesignState(v.designState);setDesignPart(v.designPart);setDesignIndex(v.designIndex);setTextSourceIndex(v.textSourceIndex);pendingViewScroll.current=v.scroll||0;setPreviewMode(mode);}
        const [html, setHtml] = useState('');
        const [error, setError] = useState('');
        const [notice, setNotice] = useState('');
        const [previewBusy, setPreviewBusy] = useState(true);
        const [busy, setBusy] = useState(false);
        const [installing,setInstalling]=useState(false),[installPlan,setInstallPlan]=useState(null),[installedTheme,setInstalledTheme]=useState(null),[replaceConfirmed,setReplaceConfirmed]=useState(false);
        const revision=useRef(record.revision);
        const [leaving,setLeaving]=useState(false);
        const [saved, setSaved] = useState(JSON.stringify(record.project));
        const [width, setWidth] = useState('100%');
        const [fitPreview,setFitPreview]=useState(true),[available,setAvailable]=useState(900);
        const viewport=useRef(null);
        useEffect(()=>{if(!viewport.current)return;const observer=new ResizeObserver(entries=>setAvailable(Math.max(200,entries[0].contentRect.width)));observer.observe(viewport.current);return()=>observer.disconnect();},[]);
        const previewScale=fitPreview&&width!=='100%'?Math.min(1,available/parseInt(width,10)):1;
        const [showGrid, setShowGrid] = useState(false);
        const [showRhythm,setShowRhythm]=useState(true),[showStructure,setShowStructure]=useState(true);
        const [gridOffsets,setGridOffsets]=useState({});
        const [textSample,setTextSample]=useState('hierarchy');
        const gridKey=previewMode+':'+textSample;
        const [activeIndex, setActiveIndex] = useState(null);
        const [dragging, setDragging] = useState(false);
        const [frameHeight, setFrameHeight] = useState(850);
        const [customRatio, setCustomRatio] = useState(!scales.some((item) => Math.abs(Number(item.value) - record.project.scale.ratio) < 0.000001));
        const frame = useRef(null);
        const inspector = useRef(null);
        useEffect(()=>{if(inspector.current)inspector.current.scrollTop=0;},[settingsTab,designSelected,selected,designPart]);
        const aiPreviewRef=useRef(false);aiPreviewRef.current=aiPreviewActive;
        const channel = useRef('');
        const paletteIntent=useRef(0);
        const sequence = useRef(0);
        const focusGap = useRef(null);const focusTextExample=useRef(null);const focusDesignExample=useRef(null);const focusArticle=useRef(null),flowSelection=useRef(null);
        const dragActive = useRef(false);
        const view = useRef(null);
        view.current = { mode:previewMode, grid: showGrid, rhythm:showRhythm,structure:showStructure, gridKey, gridOffset:gridOffsets[gridKey]||0, columns:false, selected, activeIndex, designSelected, designState, designPart, designIndex, componentViews, layoutPreview:layoutPreview&&settingsTab==='general', textSample, demoStyles, sourceIndex:textSourceIndex, palette:previewProject.design.palette,readOnly:aiPreviewActive };
        const isValid = valid(project);
        const dirty = JSON.stringify(project) !== saved;
        useEffect(()=>{if(dirty&&notice==='Projet enregistré pour votre compte.')setNotice('');},[dirty,notice]);
        const designKey = JSON.stringify([previewProject,project.defaultFont, project.headingFont, project.editorOptions, project.siteBackground, project.motion, project.typography, project.grid, project.spacing, project.scale, project.relations, project.headingGaps, project.design, project.layout, project.adaptation, project.hierarchy, project.chart?.id]);
        const assetCache=useRef(MTS_PreviewAssets.create());
        const request = (path, data, signal, headers={}) => new TextEncoder().encode(JSON.stringify(data)).length>config.limits.projectBytes?Promise.reject(new Error('Projet trop volumineux : limite de 1 Mo.')):wp.apiFetch({ path: '/minimal-theme-studio/v1/' + path, method: 'POST', data, signal, headers: { 'X-WP-Nonce': config.restNonce,...headers } });
        function sendGridViewport(){
            if(!viewport.current||!frame.current||!channel.current)return;
            const area=viewport.current.getBoundingClientRect(),rect=frame.current.getBoundingClientRect();
            const top=Math.max(area.top,0),bottom=Math.min(area.bottom,window.innerHeight);
            frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'grid-viewport',top:Math.max(0,(top-rect.top)/previewScale),bottom:Math.max(0,(bottom-rect.top)/previewScale)},'*');
        }
        useEffect(()=>{let tick=0;const update=()=>{if(!tick)tick=requestAnimationFrame(()=>{tick=0;sendGridViewport();});};window.addEventListener('scroll',update,true);window.addEventListener('resize',update);update();return()=>{window.removeEventListener('scroll',update,true);window.removeEventListener('resize',update);cancelAnimationFrame(tick);};},[html,previewScale]);
        function sendView() {
            if (frame.current && channel.current) frame.current.contentWindow.postMessage({ source: 'mts-studio', channel: channel.current, type: 'view', view: view.current }, '*');
            sendGridViewport();
        }
        useEffect(() => {
            const receive = (event) => {
                const data = event.data;
                if (!frame.current || event.source !== frame.current.contentWindow || !data || data.source !== 'mts-preview' || data.channel !== channel.current) return;
                if(aiPreviewRef.current&&!['ready','height','effective-style','preview-background'].includes(data.type))return;
                if (data.type === 'ready') {
                    sendView();
                    if(focusArticle.current!==null)frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-article-block',id:focusArticle.current},'*');
                    if(focusDesignExample.current!==null)frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-design-example',id:focusDesignExample.current},'*');
                    if(focusTextExample.current!==null)frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-text-example',index:focusTextExample.current},'*');
                    if (focusGap.current !== null) {
                        frame.current.contentWindow.postMessage({ source: 'mts-studio', channel: channel.current, type: 'focus-gap', index: focusGap.current }, '*');
                        focusGap.current = null;
                    }
                }
                if(data.type==='scroll-example'&&Number.isFinite(data.top)&&Number.isFinite(data.height)&&viewport.current){const area=viewport.current.getBoundingClientRect(),rect=frame.current.getBoundingClientRect(),scale=rect.width/frame.current.offsetWidth;viewport.current.scrollTo({top:viewport.current.scrollTop+rect.top+data.top*scale-area.top-(area.height-Math.min(data.height*scale,area.height))/2,behavior:data.smooth?'smooth':'auto'});}
                if(data.type==='grid-offset'&&data.key===view.current.gridKey&&Number.isFinite(data.offset)&&Math.abs(data.offset)<=10000)setGridOffsets(old=>({...old,[data.key]:data.offset}));
                if (data.type === 'focus-gap' && Number.isInteger(data.index) && data.index >= 0 && data.index < config.textSamples.length) focusGap.current = data.index;
                if (data.type === 'component-view' && typeof data.id === 'string' && Number.isInteger(data.tab) && data.tab>=0 && data.tab<64 && Array.isArray(data.open) && data.open.every(i=>Number.isInteger(i)&&i>=0&&i<64)) {
                    setComponentViews(previous=>({...previous,[data.id]:{tab:data.tab,open:data.open}}));
                }
                if(data.type==='article-block-focused'&&data.id===focusArticle.current)focusArticle.current=null;
                if(data.type==='move-article-block'&&view.current.mode==='page'&&view.current.textSample!=='hierarchy'&&MTS_Flow.articleKeys.includes(data.id)&&[-1,1].includes(data.direction)){
                    focusArticle.current=data.id;setActiveIndex(null);
                    dispatchHistory({type:'edit',field:'project',group:'article-'+(++groupCounter.current),update:p=>MTS_Flow.move(p,data.id,data.direction)});
                }
                if(data.type==='design-example-focused'&&data.id===focusDesignExample.current)focusDesignExample.current=null;
                if(data.type==='text-example-focused'&&data.index===focusTextExample.current)focusTextExample.current=null;
                if(data.type==='remove-text-example'&&Number.isInteger(data.index)&&data.index>=44&&data.index<324){
                    setProject(p=>MTS_TextExamples.remove(p,data.index));setTextSourceIndex(null);setActiveIndex(null);setDesignSelected(null);
                }
                if(data.type==='remove-component-example'&&typeof data.id==='string'){
                    setProject(p=>p.design.canvas.some(item=>item.id===data.id)?{...p,design:{...p.design,canvas:p.design.canvas.filter(item=>item.id!==data.id)}}:p);
                    setDesignSelected(current=>current===data.id?null:current);
                    setComponentViews(previous=>{const next={...previous};delete next[data.id];return next;});
                }
                if(data.type==='palette-select'&&view.current.mode==='colors'&&typeof data.slug==='string'&&/^[a-z][a-z0-9-]{0,47}$/.test(data.slug)&&view.current.palette.some(color=>color.slug===data.slug)){
                    const intent=++paletteIntent.current;setSettingsTab('general');MTS_Panels.reveal(['general-colors','Couleurs du thème']);
                    setTimeout(()=>{if(intent!==paletteIntent.current||view.current.mode!=='colors')return;const button=inspector.current?.querySelector('[data-mts-palette="'+data.slug+'"]');if(button){button.scrollIntoView({block:'nearest'});button.focus({preventScroll:true});button.click();}},120);
                }
                if (data.type === 'design-select' && typeof data.id === 'string' && ['normal','hover','active','focus','disabled','readonly','invalid'].includes(data.state)) { ++paletteIntent.current;document.dispatchEvent(new Event('mts-preview-selection'));setDesignSelected(data.id); setDesignPart(['label','list','panel','panels','container','item','submit','figure','header','stripe','caption','labels','help','choice','group','error','signature','submenu','overlay','current'].includes(data.part)?data.part:'label'); setDesignIndex(Number.isInteger(data.index)&&data.index>=0&&data.index<64?data.index:null); setDesignState(data.state); setSettingsTab('element'); }
                if (data.type === 'select' && Object.hasOwn(labels, data.element) && Object.hasOwn(rhythm.relationLabels, data.rule) && (data.next === null || Object.hasOwn(labels, data.next)) && Number.isInteger(data.index) && data.index >= 0 && data.index < config.textSamples.length) { ++paletteIntent.current;document.dispatchEvent(new Event('mts-preview-selection'));setDesignSelected(null); setSettingsTab('element'); setSelected(data.element); setActiveIndex(data.index);setTextSourceIndex(Number.isInteger(data.sourceIndex)&&data.sourceIndex>=0&&data.sourceIndex<config.textSamples.length?data.sourceIndex:null); }
                if(data.type==='preview-background'&&typeof data.color==='string'&&/^(#[0-9a-f]{3,8}|rgba?\([0-9.,%\s]+\))$/i.test(data.color))setCanvasBackground(data.color);
                if(data.type==='effective-style'&&data.values&&Object.values(data.values).every(Number.isFinite)){setEffective(data.values);}
                if(data.type==='computed-style'&&data.values&&typeof data.values==='object'){flowSelection.current=data.values.flow||null;setComputed(previous=>JSON.stringify(previous)===JSON.stringify({values:data.values})?previous:{values:data.values});}
                if (data.type === 'height' && Number.isFinite(data.height)) setFrameHeight(rhythm.clamp(data.height, 600, 40000));
                if(data.type==='history'&&['undo','redo'].includes(data.direction))historyActions.current?.(data.direction);
                if (data.type === 'drag') { previewDragGroup.current=data.active===true?'preview-'+(++groupCounter.current):null;dragActive.current = data.active === true; setDragging(data.active === true); }
                if (data.type === 'toggle-grid') setShowGrid((previous) => !previous);
                if(data.type==='space'&&Object.hasOwn(labels,data.element)&&Number.isInteger(data.sourceIndex)&&config.textSamples[data.sourceIndex]===data.element&&(data.value===null||Number.isFinite(data.value)&&data.value>=0&&data.value<=256)){
                    const flow=flowSelection.current;
                    if(!flow||flow.sourceIndex!==data.sourceIndex||data.key!==flow.key||!flow.after)return;
                    setNotice('');setProject(p=>{const key=MTS_Flow.textKey(p,data.element,data.sourceIndex);if(key!==data.key)return p;const t=MTS_Flow.target(p,key,'normal',data.element,flow,'after');return MTS_Flow.change(p,t,data.value);});
                }
            };
            window.addEventListener('message', receive);
            return () => window.removeEventListener('message', receive);
        }, []);
        useEffect(sendView, [html, selected, showGrid, activeIndex, designSelected, designState, designPart, designIndex, componentViews, layoutPreview, settingsTab, textSample, demoStyles,textSourceIndex,gridOffsets,showRhythm,showStructure,aiPreviewActive]);
        useEffect(() => {
            const id = ++sequence.current;
            const controller = new AbortController();
            if (!isValid || dragging) { setPreviewBusy(false); return () => controller.abort(); }
            setPreviewBusy(true);
            const timer = setTimeout(() => {
                request('preview?mode='+previewMode, previewProject, controller.signal,{'X-MTS-Assets':assetCache.current.header()}).then((data) => {
                    if (id !== sequence.current || dragActive.current) return;
                    const hydrated=assetCache.current.hydrate(data);
                    channel.current = data.channel;
                    setDemoItems(data.demoItems||[]);setHtml(hydrated); setPreviewBusy(false); setError('');
                }).catch((err) => {
                    if (controller.signal.aborted || id !== sequence.current) return;
                    setError(err.message || 'Aperçu indisponible. Rechargez la page.'); setPreviewBusy(false);
                });
            }, 250);
            return () => { clearTimeout(timer); controller.abort(); };
        }, [designKey, isValid, dragging,previewMode]);
        useEffect(() => {
            const warn = (event) => { if (dirty) { event.preventDefault(); event.returnValue = ''; } };
            window.addEventListener('beforeunload', warn);
            return () => window.removeEventListener('beforeunload', warn);
        }, [dirty]);
        useEffect(() => {
            const keydown = (event) => {
                if (event.target.closest('input,select,textarea,[contenteditable="true"]')) return;
                if (event.key.toLowerCase() === 'g' && !event.ctrlKey && !event.metaKey && !event.altKey) { event.preventDefault(); setShowGrid((old) => !old); }
            };
            window.addEventListener('keydown', keydown);
            return () => { window.removeEventListener('keydown', keydown); };
        }, []);
        function travel(direction){
            if(busy||dragging||Array.from(document.querySelectorAll('.components-modal__frame,.media-modal')).some(node=>node.getClientRects().length&&getComputedStyle(node).visibility!=='hidden'))return;
            const snapshots=direction==='undo'?history.past:history.future;
            if(snapshots.length&&view.current.mode==='page'&&view.current.textSample!=='hierarchy'){
                const next=JSON.parse(snapshots[snapshots.length-1]).project;
                if(JSON.stringify(MTS_Flow.order(next))!==JSON.stringify(MTS_Flow.order(project))){focusArticle.current=flowSelection.current?.articleId||null;setActiveIndex(null);}
            }
            dispatchHistory({type:direction});setNotice('');setError('');setComputed({values:{}});
        }
        historyActions.current=travel;
        useEffect(()=>{
            const keydown=event=>{
                if(event.defaultPrevented||event.altKey||!(event.ctrlKey||event.metaKey)||event.target.closest('input,select,textarea,[contenteditable=true]'))return;
                const key=event.key.toLowerCase(),direction=key==='z'?(event.shiftKey?'redo':'undo'):key==='y'&&!event.shiftKey?'redo':null;
                if(direction){event.preventDefault();historyActions.current?.(direction);}
            };
            window.addEventListener('keydown',keydown);return()=>window.removeEventListener('keydown',keydown);
        },[]);
        useEffect(()=>{if(designSelected&&!designSelected.startsWith('demo-')&&!project.design.canvas.some(c=>c.id===designSelected)){setDesignSelected(null);setDesignIndex(null);}},[project.design.canvas,designSelected]);
        function changeScale(field, value) {
            setNotice('');
            setProject((previous) => rhythm.resolveScale({ ...previous, scale: { ...previous.scale, [field]: rhythm.round(value) } }));
        }
        function selectType(key) {
            setDesignSelected(null);
            setSettingsTab('element');
            setSelected(key); setActiveIndex(null);setTextSourceIndex(previewMode==='page'&&textSample!=='hierarchy'&&/^h[4-6]$/.test(key)?26+Number(key.slice(1)):null);
        }
        async function save() {
            setBusy(true); setError('');
            const snapshot = copy(project);
            try { const result=await request('project', {id:record.id,revision:revision.current,project:snapshot}); revision.current=result.revision; setSaved(JSON.stringify(snapshot)); setNotice('Projet enregistré pour votre compte.'); return true; }
            catch (err) { setError(err.message || 'Échec de l’enregistrement.'); return false; }
            finally { setBusy(false); }
        }
        async function installTheme(plan,snapshot,confirmed=false){
            setBusy(true);setInstalling(true);setError('');
            try{const result=await request('install',{operation:'install',project:snapshot,token:plan.token,confirmReplace:confirmed});setInstallPlan(null);setInstalledTheme(result);setNotice('Thème installé sur ce site. Les personnalisations Gutenberg sont conservées.'+(JSON.stringify(snapshot)!==saved?' Le projet reste à enregistrer.':''));}
            catch(err){setError(err.message||'Installation impossible.');}
            finally{setBusy(false);setInstalling(false);}
        }
        async function prepareInstall(){
            setBusy(true);setInstalling(true);setError('');setNotice('');setInstalledTheme(null);setReplaceConfirmed(false);
            const snapshot=copy(project);
            try{const plan=await request('install',{operation:'inspect',project:snapshot});if(plan.target.exists){setInstallPlan({...plan,snapshot});}else{await installTheme(plan,snapshot);}}
            catch(err){setError(err.message||'Installation impossible.');}
            finally{setBusy(false);setInstalling(false);}
        }
        async function activateInstalled(){
            setBusy(true);setInstalling(true);setError('');
            try{const result=await request('install',{operation:'activate',receipt:installedTheme.receipt});setInstalledTheme(result);setNotice('Thème activé sur ce site.');}
            catch(err){setError(err.message||'Activation impossible.');}
            finally{setBusy(false);setInstalling(false);}
        }
        const actionIcon=direction=>el('svg',{width:18,height:18,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:1.8,strokeLinecap:'round',strokeLinejoin:'round','aria-hidden':true,focusable:false},el('path',{d:direction==='down'?'M12 3v14m-5-5 5 5 5-5M5 21h14':'M6 18 18 6M6 6h12v12'}));
        async function download() {
            setBusy(true); setError(''); setNotice('');
            try {
                const body = new URLSearchParams({ action: 'mts_export', _wpnonce: config.exportNonce, project: JSON.stringify(project) });
                const response = await fetch(config.exportUrl, { method: 'POST', credentials: 'same-origin', body });
                if (!response.ok || !(response.headers.get('content-type') || '').includes('application/zip')) {
                    const text = await response.text();
                    const doc = new DOMParser().parseFromString(text, 'text/html');
                    throw new Error((doc.querySelector('.wp-die-message') || doc.body).textContent.trim().slice(0, 400) || 'Échec de l’export.');
                }
                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a'); link.href = url;
                link.download = (response.headers.get('content-disposition') || '').match(/filename="([^"]+)"/)?.[1] || 'minimal-theme.zip';
                document.body.appendChild(link); link.click(); link.remove();
                setTimeout(() => URL.revokeObjectURL(url), 10000);
                setNotice('Thème exporté avec son rythme.'+(dirty?' Le projet reste à enregistrer.':'')+' Les guides et poignées restent dans l’éditeur.');
            } catch (err) { setError(err.message || 'Échec de l’export.'); }
            finally { setBusy(false); }
        }
        const previewItems=demoItems.map(item=>{const style=Object.hasOwn(demoStyles,item.id)?demoStyles[item.id]:item.style;return {...item,style:style&&MTS_StylesUI.collection(project.design,item.type).some(s=>s.slug===style)?style:''};});
        const previewItem=previewItems.find(c=>c.id===designSelected);
        const inspectorProject=previewItem?{...project,design:{...project.design,canvas:[...project.design.canvas,previewItem]}}:project;
        function setInspectorProject(update){if(!previewItem){setDesignProject(update);return;}const next=typeof update==='function'?update(inspectorProject):update;const example=next.design.canvas.find(c=>c.id===previewItem.id),created=['button','list','ordered-list','separator','heading','body','tabs','accordion'].some(family=>MTS_StylesUI.collection(next.design,family).some(style=>!MTS_StylesUI.collection(project.design,family).some(old=>old.slug===style.slug)));if(example&&!created)setDemoStyles(previous=>({...previous,[previewItem.id]:example.style}));setDesignProject({...next,design:{...next.design,canvas:next.design.canvas.filter(c=>c.id!==previewItem.id)}});}
        const textIndex=Number.isInteger(textSourceIndex)&&config.textSamples[textSourceIndex]===selected?textSourceIndex:Number.isInteger(activeIndex)&&config.textSamples[activeIndex]===selected?activeIndex:previewMode==='page'&&textSample!=='hierarchy'&&/^h[4-6]$/.test(selected)?26+Number(selected.slice(1)):config.textSamples.indexOf(selected);
        const textStyle=project.design.textSelections?.[textIndex]||'';
        const textStyleKey=textStyle?(selected==='body'?'body':'heading')+'--'+textStyle:selected;
        const commandItem=designSelected?(previewItem||project.design.canvas.find(c=>c.id===designSelected)):null;
        const commandSelection=commandItem?{type:commandItem.type,style:commandItem.style||'',part:designPart,state:designState}:{type:selected,style:textStyle,part:'label',state:'normal'};
        const commandFlow=computed.values.flow;const scopedCommandSelection=commandFlow&&commandFlow.key===(commandItem?MTS_DesignUI.targetKey(commandItem,designPart):textStyleKey)?{...commandSelection,flow:commandFlow}:commandSelection;
        const quickControl=MTS_Commands.useCommands({project,selection:scopedCommandSelection,identity:JSON.stringify([previewMode,designSelected||selected,commandItem?.style||textStyle,designSelected?null:textIndex]),onApply:(next,focus)=>{
            setAiPreview(null);dispatchHistory({type:'edit',field:'project',group:'command-'+(++groupCounter.current),update:()=>rhythm.syncRhythm(next)});setComputed({values:{}});
            if(commandItem&&focus){setDesignPart(focus.part);setDesignState(focus.state);setDesignIndex(null);}
        }});
        const base = project.grid.base;
        const overrideCount = Object.values(project.typography).filter((item) => !item.scaleLinked).length;
        const preset = scales.find((item) => Math.abs(Number(item.value) - project.scale.ratio) < 0.000001);
        const scaleError = Object.entries(project.typography).find(([, item]) => Number(item.size) > 12 || Number(item.size) < 0.5);
        const rhythmChanged = project.suggestionBasis && project.suggestionBasis !== rhythm.suggestionBasis(project);
        function changeTextSample(value){pendingViewScroll.current=null;setTextSample(value);setDesignSelected(null);setActiveIndex(null);setTextSourceIndex(null);setLayoutPreview(false);if(viewport.current)viewport.current.scrollTop=0;}
        function showSource(section){const id=section==='typography'?'type-fonts':section==='rhythm'?'type-rhythm':'type-global';setSettingsTab('typography');MTS_Panels.reveal([id]);setTimeout(()=>{const node=inspector.current,button=node?.querySelector('.mts-panel-key-'+id+' .components-panel__body-toggle');if(node&&button){button.focus({preventScroll:true});node.scrollTop+=button.getBoundingClientRect().top-node.getBoundingClientRect().top-54;}},80);}
        function setDesignProject(update) {
            setNotice('');let next=typeof update==='function'?update(project):update;
            const families=['button','list','ordered-list','separator','heading','body','tabs','accordion'];let created=null;
            for(const family of families){const before=MTS_StylesUI.collection(project.design,family),after=MTS_StylesUI.collection(next.design,family);const style=after.find(s=>!before.some(old=>old.slug===s.slug));if(style){created={family,...style};break;}}
            if(created){
                if(['heading','body'].includes(created.family)){const type=created.family==='body'?'body':created.level||selected;const result=MTS_TextExamples.ensure(next,type,created.slug);next=result.project;if(result.index===null){setError('La grille contient déjà 40 exemples de texte.');return;}setProject(next);setSelected(type);changeView('hierarchy');selectTextExample(result.index);return;}
                if(next.design.canvas.length>=40){setError('La grille contient déjà 40 composants. Retirez un exemple avant de créer ce style.');return;}
                const id='item-'+Date.now().toString(36)+'-'+Math.random().toString(36).slice(2,6);
                next={...next,design:{...next.design,canvas:[...next.design.canvas.map(item=>{const old=project.design.canvas.find(x=>x.id===item.id);return old&&item.style===created.slug?{...item,style:old.style}:item;}),{id,type:created.family,style:created.slug,order:MTS_TextExamples.nextOrder(next)}]}};
                setProject(next);changeView(['list','ordered-list','quote','preformatted','caption'].includes(created.family)?'hierarchy':'components');focusDesignExample.current=id;setDesignSelected(id);setDesignPart('label');setDesignState('normal');setDesignIndex(null);setSettingsTab('element');return;
            }setProject(next);
        }
        function selectTextExample(index){if(previewMode!=='page'||textSample==='hierarchy')changeView('hierarchy');focusTextExample.current=index;setTimeout(()=>{if(frame.current&&focusTextExample.current===index)frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-text-example',index},'*');},150);setTextSourceIndex(index);setActiveIndex(null);setDesignSelected(null);setSettingsTab('element');}
        function focusAIExample(next,previewOnly=false){
            const text=next.design.textExamples.find(x=>!project.design.textExamples.some(old=>old.index===x.index));
            const component=next.design.canvas.find(x=>!project.design.canvas.some(old=>old.id===x.id));
            if(text){changeView('hierarchy');if(!previewOnly){setSelected(text.type);setTextSourceIndex(text.index);setActiveIndex(null);setDesignSelected(null);}focusTextExample.current=text.index;}
            else if(component){changeView(['list','ordered-list','quote','preformatted','caption'].includes(component.type)?'hierarchy':'components');if(!previewOnly){setDesignSelected(component.id);setDesignPart('label');setDesignState('normal');setDesignIndex(null);}focusDesignExample.current=component.id;}
        }
        function addTextExample(type){if(['list','ordered-list','quote','preformatted','caption'].includes(type)){addDesign(type);return;}const result=MTS_TextExamples.add(project,type);if(result.index===null)return;setProject(result.project);setSelected(type);selectTextExample(result.index);}
        function changeView(value){const previous=previewMode==='colors'?'colors':previewMode==='workshop'?'components':textSample==='hierarchy'?'page':'hierarchy';gridViews.current[previous]=showGrid;if(value==='colors')switchPreview('colors');else if(value==='components')switchPreview('workshop');else{switchPreview('page');changeTextSample(value==='page'?'hierarchy':'hierarchy-full');}setShowGrid(gridViews.current[value]??false);}
        function addControl(position){
            if(previewMode==='colors')return el(MTS_DesignUI.AddColor,{project,setProject:setDesignProject,position});
            if(previewMode==='workshop')return el(MTS_DesignUI.AddMenu,{position,onAdd:addDesign,capabilities:config.capabilities||{},disabled:project.design.canvas.length>=40});
            if(textSample!=='hierarchy')return el(MTS_TextExamples.Menu,{position,onAdd:addTextExample,disabled:(project.design.textExamples||[]).length>=40});
            return el(Button,{variant:'secondary',disabled:true,className:'mts-add-menu mts-add-disabled',title:'La page d’exemple conserve sa composition. Ajoutez des exemples dans les autres vues.'},'+ Ajouter à la grille');
        }
        function addDesign(type) {
            setNotice('');
            const id = 'item-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2,6);
            setProject(p => ({...p, design:{...p.design,canvas:[...p.design.canvas,{id,type,style:'',order:MTS_TextExamples.nextOrder(p)}]}}));
            focusDesignExample.current=id;
            setDesignSelected(id); setDesignPart('label'); setDesignIndex(null); setDesignState('normal'); setSettingsTab('element');
        }
        const toggle = (label, value, onClick, title) => el(Button, { variant: 'tertiary', className: 'mts-tool-toggle' + (value ? ' is-on' : ''), 'aria-pressed': value, onClick, title }, label);
        return el(MTS_DesignUI.PaletteScope,{value:{project,setProject:setDesignProject,manage:()=>{setSettingsTab('general');MTS_Panels.reveal(['general-colors','Couleurs du thème']);setTimeout(()=>inspector.current?.querySelector('.mts-panel-key-general-colors')?.scrollIntoView({block:'nearest'}),100);}}},el('div', { className: 'mts-app' },
            el('header', { className: 'mts-header' },
                el('div', null, el(ThemeName,{name:project.name,disabled:busy,onChange:name=>{setNotice('');setProject(p=>({...p,name}));}},el('div',{className:'mts-history-actions',role:'group','aria-label':'Historique des modifications'},
                        el(Button,{variant:'tertiary',disabled:busy||dragging||!history.past.length,onClick:()=>travel('undo'),'aria-label':'Annuler',title:'Annuler · Ctrl/Cmd+Z'},el('span',{className:'dashicons dashicons-undo','aria-hidden':true})),
                        el(Button,{variant:'tertiary',disabled:busy||dragging||!history.future.length,onClick:()=>travel('redo'),'aria-label':'Rétablir',title:'Rétablir · Ctrl/Cmd+Maj+Z ou Ctrl+Y'},el('span',{className:'dashicons dashicons-redo','aria-hidden':true})))), el('div',{className:'mts-project-status'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>dirty?setLeaving(true):onBack()},'← Mes projets'),el('span',{'aria-hidden':true},'·'),el('span',{'aria-live':'polite',title:dirty?'L’export et l’installation utilisent les réglages affichés, sans enregistrer le projet.':undefined},dirty?'Modifications non enregistrées':'Projet enregistré'))),
                el('div', { className: 'mts-actions' },
                    el(Button, { variant: 'secondary', disabled: busy || !isValid, onClick: save }, 'Enregistrer'),
                    el(Button,{variant:'primary',className:'mts-theme-action',disabled:busy||!isValid||!config.zipAvailable||!config.canInstall,onClick:prepareInstall,isBusy:installing,title:config.canInstall?'Installer les réglages affichés sur ce site':'Votre compte ne peut pas installer de thèmes sur ce site'},actionIcon('down'),'Installer le thème'),el(Button,{variant:'secondary',className:'mts-theme-action',disabled:busy||!isValid||!config.zipAvailable,onClick:download,isBusy:busy&&!installing,title:'Exporter les réglages affichés sans enregistrer le projet'},'Exporter .zip'))),
            installPlan&&el(Modal,{title:'Remplacer le thème existant ?',onRequestClose:()=>{if(!busy){setInstallPlan(null);setError('');}},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,'Le thème « '+installPlan.target.name+' » existe dans le dossier '+installPlan.target.slug+'.'),
                installPlan.target.inUse&&el(Notice,{status:'warning',isDismissible:false},'Ce thème est utilisé par le site. Le remplacement modifiera immédiatement son apparence.'),
                el('p',null,'Les fichiers de ce dossier seront remplacés. Les styles et modèles enregistrés dans Gutenberg sont conservés et peuvent rester prioritaires.'),
                el(wp.components.CheckboxControl,{label:'Je confirme le remplacement des fichiers de ce thème.',checked:replaceConfirmed,onChange:setReplaceConfirmed,disabled:busy,__nextHasNoMarginBottom:true}),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>{setInstallPlan(null);setError('');}},'Annuler'),el(Button,{variant:'primary',disabled:busy||!replaceConfirmed,isBusy:installing,onClick:()=>installTheme(installPlan,installPlan.snapshot,true)},'Remplacer le thème'))),
            installedTheme&&el(Modal,{title:installedTheme.active?'Thème actif':'Thème installé',onRequestClose:()=>{if(!busy)setInstalledTheme(null);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,'« '+installedTheme.name+' » est '+(installedTheme.active?'le thème actif.':'installé sans changer le thème actif.')),
                installedTheme.networkRestricted&&el('p',null,'Sur ce multisite, autorisez d’abord le thème dans l’administration réseau.'),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setInstalledTheme(null)},'Terminer'),
                    !installedTheme.active&&el(Button,{variant:'primary',disabled:busy||!installedTheme.canActivate,isBusy:installing,onClick:activateInstalled},'Activer le thème'),
                    installedTheme.editorUrl&&el(Button,{variant:'primary',href:installedTheme.editorUrl,disabled:busy},'Ouvrir l’éditeur'),
                    el(Button,{variant:'secondary',href:installedTheme.themesUrl,disabled:busy},'Voir les thèmes'))),
            leaving&&el(Modal,{title:'Modifications non enregistrées',onRequestClose:()=>{if(!busy)setLeaving(false);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,'Enregistrer ce projet avant de revenir à la liste ?'),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},
                    el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setLeaving(false)},'Annuler'),
                    el(Button,{variant:'secondary',disabled:busy,onClick:onBack},'Quitter sans enregistrer'),
                    el(Button,{variant:'primary',disabled:busy||!isValid,isBusy:busy,onClick:async()=>{if(await save())onBack();}},'Enregistrer et revenir'))),
            el('div',{className:'mts-feedback'},
            error && el(Notice, { status: 'error', onRemove: () => setError('') }, error),
            notice && el(Notice, { status: 'success', onRemove: () => setNotice('') }, notice),
            !config.zipAvailable && el(Notice, { status: 'warning', isDismissible: false }, 'Export indisponible : activez l’extension PHP ZipArchive.'),
            !isValid && el(Notice, { status: 'warning', isDismissible: false }, scaleError ? 'Taille hors limites pour ' + scaleError[0].toUpperCase() + ' (8 à 192 px). Réduisez la référence, le rapport ou le rang. L’aperçu conserve le dernier rendu valide.' : 'Vérifiez le nom, les tailles (0,5–12 rem), les interlignes (0,8–3) et les espaces (0–32 unités).')),
            el('div', { className: 'mts-workspace' },
                el('section', { className: 'mts-preview', 'aria-label': 'Prévisualisation',style:{'--mts-canvas-background':canvasBackground} },
                    el('div', { className: 'mts-preview-toolbar' },
                        el('div',{className:'mts-tools'},
                            toggle(el('span',{className:'mts-label-with-icon'},window.MTS_Icons&&el(MTS_Icons.Icon,{name:'grid',size:18}),'Grille'),showGrid,()=>setShowGrid(v=>!v),'Afficher ou masquer la grille · G'),
                            el(UnitInput,{compact:true,value:base,onChange:value=>setProject(p=>({...p,grid:{...p.grid,base:value}}))}),
                            el(wp.components.Dropdown,{popoverProps:{placement:'bottom-start'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'tertiary',onClick:onToggle,'aria-expanded':isOpen,'aria-label':'Options de la grille',className:'mts-grid-options-button'},window.MTS_Icons&&el(MTS_Icons.Icon,{name:'chevron-down',size:16})),renderContent:()=>el('div',{className:'mts-grid-options-popup'},el(wp.components.ToggleControl,{label:'Rythme',checked:showRhythm,onChange:setShowRhythm}),el(wp.components.ToggleControl,{label:'Structure',checked:showStructure,onChange:setShowStructure}),el(wp.components.ToggleControl,{label:'Aimantation',checked:project.grid.linked,onChange:linked=>setProject(p=>({...p,grid:{...p.grid,linked}})),help:'Caler les interlignes et les espaces sur la grille.'}))})),
                        el('div',{className:'mts-display-tools'},
                        el('span',{className:'mts-preview-label'},'Prévisualisation :'),el(SelectControl, { label: 'Prévisualisation', hideLabelFromVision: true, value: width, options: [{'label': 'Largeur disponible', 'value': '100%'}, {'label': 'Mobile · 375 px', 'value': '375px'}, {'label': 'Grand mobile · 430 px', 'value': '430px'}, {'label': 'Tablette · 768 px', 'value': '768px'}, {'label': 'Tablette paysage · 1 024 px', 'value': '1024px'}, {'label': 'Ordinateur portable · 1 366 px', 'value': '1366px'}, {'label': 'Grand ordinateur portable · 1 440 px', 'value': '1440px'}, {'label': 'Écran Full HD · 1 920 px', 'value': '1920px'}, {'label': 'Écran QHD · 2 560 px', 'value': '2560px'}], onChange: setWidth, __nextHasNoMarginBottom: true }),el(Button,{variant:'tertiary','aria-pressed':fitPreview,onClick:()=>setFitPreview(v=>!v),title:'Réduire le zoom pour faire tenir la largeur choisie dans la fenêtre. Désactiver pour afficher à 100 %. Le thème exporté reste inchangé.'},'Adapter'))),
                    el('div',{className:'mts-sample-tools'},
                        el('span',{className:'mts-view-label'},'Vue :'),el(ViewButtons,{value:previewMode==='colors'?'colors':previewMode==='workshop'?'components':textSample==='hierarchy'?'page':'hierarchy',onChange:changeView}),addControl('top')),

                    effective&&el('div',{className:'mts-effective-summary','aria-live':'polite'},'Aperçu '+n(effective.width)+' px · Texte '+n(effective.text)+' px · H1 '+n(effective.heading)+' px · Grille '+n(effective.grid)+' px'+(MTS_Adaptation.value(project).typography==='titles'&&MTS_Adaptation.value(project).spacing==='follow'?' · Repères locaux des titres '+n(effective.headingGrid)+' px':'')+(previewScale<1?' · Vue ajustée '+n(previewScale*100)+' %':'')),
                    aiPreviewActive&&el('div',{className:'mts-ai-preview-banner'},'Aperçu de la proposition IA · les réglages du projet restent inchangés.',el(Button,{variant:'tertiary',onClick:()=>setAiPreview(null)},'Fermer')),
                    el('div', {id:'mts-preview-stage','aria-label':'Aperçu de la vue sélectionnée',className: 'mts-preview-scroll',ref:viewport }, html ? el('div',{className:'mts-frame-stage',style:{width:width==='100%'?'100%':parseInt(width,10)*previewScale+'px',height:frameHeight*previewScale}},el('iframe', { ref: frame, title: 'Aperçu interactif du rythme typographique', sandbox: 'allow-scripts', srcDoc: html, style: { width, height: frameHeight,transform:previewScale<1?'scale('+previewScale+')':'none' }, className: 'mts-frame'+(aiPreviewActive?' is-ai-preview':''),tabIndex:aiPreviewActive?-1:0, onLoad:()=>{sendView();if(viewport.current&&pendingViewScroll.current!==null){viewport.current.scrollTop=pendingViewScroll.current;pendingViewScroll.current=null;}} })) : el('p', { className: 'mts-loading' }, 'Préparation de la planche typographique…'),
                        addControl('bottom')),
                    el('div', { className: 'mts-canvas-footer' }, el('span', { 'aria-live': 'polite' }, previewBusy ? el(Spinner) : el('span', { className: 'mts-dot' }), dragging ? 'Réglage direct…' : previewBusy ? 'Mise à jour…' : 'Aperçu à jour'), el('span', null, 'G : grille · Alt + glisser : libre'))),
                el('aside',{ref:inspector,className:'mts-settings','aria-label':'Inspecteur'},
                    el('div',{className:'mts-inspector-tabs',role:'tablist','aria-label':'Configuration du thème',onKeyDown:event=>{
                        if(!['ArrowLeft','ArrowRight','Home','End'].includes(event.key))return;event.preventDefault();const tabs=['general','typography','element','assistant'],i=tabs.indexOf(settingsTab),next=event.key==='Home'?tabs[0]:event.key==='End'?tabs[tabs.length-1]:tabs[(i+(event.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length];setSettingsTab(next);document.getElementById('mts-tab-'+next).focus();
                    }},[['general','Général'],['typography','Typographie'],['element','Élément'],['assistant','IA']].map(([key,label])=>el(Button,{key,id:'mts-tab-'+key,role:'tab',className:'mts-inspector-tab','aria-selected':settingsTab===key,'aria-controls':'mts-panel-'+key,tabIndex:settingsTab===key?0:-1,onClick:()=>setSettingsTab(key)},label))),
                    el('div',{id:'mts-panel-assistant',role:'tabpanel','aria-labelledby':'mts-tab-assistant',hidden:settingsTab!=='assistant',tabIndex:0},el(MTS_ChatUI.Chat,{project,selection:{element:designSelected?(MTS_DesignUI.targetKey(previewItem||project.design.canvas.find(x=>x.id===designSelected),designPart)||textStyleKey):textStyleKey,state:designSelected?designState:'normal'},isPreviewing:aiPreviewActive,onPreview:next=>{focusAIExample(next,true);setAiPreview({project:next,base:JSON.stringify(project)});},onClosePreview:()=>setAiPreview(null),onApply:next=>{focusAIExample(next);setAiPreview(null);setProject(next);setDemoStyles({});setComputed({values:{}});setNotice('Proposition appliquée. Enregistrez le projet pour la conserver.');}})),
                    el('div',{id:'mts-panel-general',role:'tabpanel','aria-labelledby':'mts-tab-general',hidden:settingsTab!=='general',tabIndex:0},
                        el(MTS_ChartsUI.Picker,{project,setProject,disabled:busy||!isValid,onApplied:()=>{setDemoStyles({});setDesignState('normal');setComponentViews({});setDesignPart('label');setDesignIndex(null);setComputed({values:{}});}}),
                        el(Panel,{id:'general-colors',title:'Couleurs et ombres',initialOpen:true},el(MTS_DesignUI.Palette,{project,setProject:setDesignProject,group:'unified'}),el(MTS_GlobalStyles.Panel,{project,setProject:setDesignProject,nested:true}),el(MTS_EffectsUI.GlobalShadows,{project,setProject:setDesignProject,nested:true})),el(MTS_BackgroundUI.Panel,{project,setProject:setDesignProject}),el(MTS_Adaptation.Panel,{project,setProject:setDesignProject,onToggle:setLayoutPreview}),
                        el(Panel,{title:'Grille et unité',id:'general-grid',initialOpen:false},el('div',{className:'mts-general-grid-controls'},el(UnitInput,{value:base,onChange:value=>setProject(p=>({...p,grid:{...p.grid,base:value}}))}),
                                el(wp.components.ToggleControl,{label:'Aimantation',checked:project.grid.linked,onChange:linked=>setProject(p=>({...p,grid:{...p.grid,linked}})),__nextHasNoMarginBottom:true})),
                            el('div',{className:'mts-grid-legend'},[[base/2,'Pas d’interligne'],[base,'Unité d’espacement'],[base*4,'Espacement large']].map(([value,label])=>el('div',{key:label},el('strong',null,n(value)+' px'),el('span',null,label))))),
                        el(Panel,{title:'Transitions et animations',id:'general-motion',initialOpen:false},[['smoothScroll','Défilement fluide','Adoucit les liens vers les ancres de la page et respecte la réduction des animations.'],['cssTransitions','Transitions CSS','Adoucit les changements de couleur, de bordure et d’ombre des liens, boutons et champs, ainsi que le survol des images.'],['jsAnimations','Animations JavaScript','Anime l’ouverture et la fermeture des accordéons et l’apparition des panneaux d’onglets. Script autonome chargé en fin de page.']].map(([key,label,help])=>el(wp.components.ToggleControl,{key,label,help,checked:project.motion?.[key]??(key==='smoothScroll'),onChange:value=>setProject(p=>({...p,motion:{...p.motion,[key]:value}})),__nextHasNoMarginBottom:true})),el('p',{className:'mts-help'},'L’aperçu et le thème exporté respectent la préférence de réduction des animations.')),el(Panel,{title:'Options WordPress à l’export',id:'general-export-options',initialOpen:false},
                            el('p',{className:'mts-help'},'Ces options règlent les choix disponibles dans Gutenberg. La palette du thème, les cinq tailles et les cinq espacements Studio restent exportés.'),
['Palettes WordPress','Outils de l’éditeur'].map(group=>el('section',{key:group,className:'mts-export-options-group'},el('h3',null,group),group==='Palettes WordPress'&&el('p',{className:'mts-help'},'Aucun dégradé ni duotone personnalisé n’est généré par le Studio. Désactiver ces palettes les masque dans Gutenberg ; WordPress conserve leurs variables CSS pour les contenus existants.'),Object.entries(config.editorOptions).filter(([,item])=>item.group===group).map(([key,item])=>el(wp.components.ToggleControl,{key,label:item.label,help:item.help,checked:project.editorOptions?.[key]??true,onChange:value=>{setNotice('');setProject(p=>({...p,editorOptions:{...p.editorOptions,[key]:value}}));},__nextHasNoMarginBottom:true})))))),
                    el('div',{id:'mts-panel-typography',role:'tabpanel','aria-labelledby':'mts-tab-typography',hidden:settingsTab!=='typography',tabIndex:0},el(Panel,{title:'Polices par défaut',id:'type-fonts',initialOpen:true},el('div',{className:'mts-default-font-label-row'},el('label',{htmlFor:'mts-default-font'},'Police par défaut du thème'),el('a',{href:config.fontsUrl,target:'_blank',rel:'noopener noreferrer'},'Gérer les polices ↗')),el(SelectControl, { id:'mts-default-font', value: project.defaultFont, options: fontOptions(project.defaultFont), onChange: (defaultFont) => { setNotice(''); setProject((p) => ({ ...p, defaultFont })); }, __nextHasNoMarginBottom: true }),!config.fonts[project.defaultFont]&&el(Notice,{status:'warning',isDismissible:false},'La police par défaut a été supprimée. Choisissez une autre famille ou réinstallez-la dans WordPress.'),el(SelectControl,{label:'Police par défaut des titres',value:project.headingFont||'inherit',options:[{value:'inherit',label:'Police du thème · '+(config.fonts[project.defaultFont]?.label||project.defaultFont)},...fontOptions(project.headingFont||'inherit')],onChange:headingFont=>{setNotice('');setProject(p=>({...p,headingFont}));},__nextHasNoMarginBottom:true})),
                    el(Panel,{title:'Échelle et hiérarchie',id:'type-global',initialOpen:true},
                    el(ScaleNumber, { label: 'Taille de référence (px)', value: rhythm.round(project.scale.base * 16), min: 8, max: 48, step: 1, onChange: (value) => changeScale('base', value / 16) }),
                        el(SelectControl,{label:'Hiérarchie des titres',value:rhythm.hierarchy(project),options:Object.entries(config.hierarchies).map(([value,item])=>({value,label:item.label+(value===rhythm.hierarchy(project)&&rhythm.hierarchyChanged(project)?' · personnalisée':'')})),onChange:id=>{setNotice('');setProject(p=>rhythm.applyHierarchy(p,id));},__nextHasNoMarginBottom:true}),
                            el('p',{className:'mts-help'},config.hierarchies[rhythm.hierarchy(project)].description),
                            el(Button,{variant:'secondary',className:'mts-restore-hierarchy mts-reset-summary',disabled:busy||!isValid||!rhythm.hierarchyChanged(project),onClick:()=>{setNotice('');setProject(p=>rhythm.applyHierarchy(p,rhythm.hierarchy(p)));}},'Rétablir la hiérarchie'),
                            el('div',{className:'mts-hierarchy-sizes'},['h1','h2','h3'].map(key=>el('span',{key},el('strong',null,key.toUpperCase()),' '+n(project.typography[key].size*16)+' px'))),
                            el(SelectControl, { label: 'Rapport de l’échelle', value: customRatio || !preset ? 'custom' : preset.value, options: [...scales, { label: 'Rapport personnalisé…', value: 'custom' }], onChange: (value) => { setCustomRatio(value === 'custom'); if (value !== 'custom') changeScale('ratio', Number(value)); }, __nextHasNoMarginBottom: true }),
                            el('div', { className: 'mts-scale-inputs' },
                                
                                customRatio && el(ScaleNumber, { label: 'Rapport personnalisé', value: project.scale.ratio, min: 1.01, max: 1.6, step: 0.001, onChange: (value) => changeScale('ratio', value) })),
                            el('p', { className: 'mts-scale-formula' }, n(project.scale.base * 16) + ' px × ' + project.scale.ratio + ' ^ rang'),
                            
                            overrideCount > 0 && el('p', { className: 'mts-help' }, overrideCount + ' taille(s) personnalisée(s) conservée(s). Seuls les niveaux liés suivent l’échelle.'),
                            overrideCount > 0 && el(Button, { variant: 'secondary', className: 'mts-link-all', onClick: () => { setNotice(''); setProject((p) => rhythm.resolveScale({ ...p, typography: Object.fromEntries(Object.entries(p.typography).map(([key, item]) => [key, { ...item, scaleLinked: true }])) })); } }, 'Lier toute la hiérarchie'),
                        el(Panel, { title: 'Tailles disponibles dans Gutenberg', id:'type-presets', className: 'mts-font-presets', nested:true, initialOpen:false },
                                el('table', { className: 'mts-rhythm-table', 'aria-label': 'Tailles de police exportées' },
                                    el('tbody', null, rhythm.presetSizes(project).map(([,name,size])=>[name,size*16]).map(([name, pixels]) => el('tr', { key:name }, el('th', { scope:'row' }, name), el('td', null, n(pixels) + ' px'))))),
                                el('p', { className:'mts-help' }, 'Petit : 87,5 % de la référence. Les grandes tailles suivent les rangs H3, H2 et H1 de la hiérarchie choisie. Les tailles personnalisées restent propres aux éléments.')),
                    ),
                    el(Panel, { title: 'Espacements entre les textes', id:'type-rhythm', className: 'mts-relations-section', initialOpen: false },
                            el('p', { className: 'mts-rhythm-mode' }, project.rhythmMode === 'recommended' ? 'Recommandé' : 'Personnalisé'),
                            el('p', { className: 'mts-help', 'aria-live': 'polite' }, project.rhythmMode === 'recommended' ? (project.chart?.id==='atelier'&&project.hierarchy==='airy'?'Rythme aéré : titres proches de leur texte, grandes respirations avant les groupes. Suit la grille et les interlignes.':'Suit automatiquement la grille et les interlignes. Chaque titre a ses propres espacements.') : rhythmChanged ? 'Typographie modifiée : vos espacements personnalisés sont conservés. Vous pouvez revenir au rythme recommandé.' : 'Vos espacements personnalisés sont conservés.'),
                            el('div', { className: 'mts-relation-controls' }, ['body_body','heading_heading'].map((rule) => el(Scrub, { key: rule, label: rhythm.relationLabels[rule], value: Number(project.relations[rule]) * base, suffix: 'px', min: 0, max: base * 32, step: project.grid.linked ? base / 2 : 1, onChange: (pixels) => { setNotice(''); setProject((p) => rhythm.changeRelation(p, rule, rhythm.snapSpace(pixels, p.grid.base, p.grid.linked, false))); } }))),
                            el(Panel, { title: 'Espaces actuels par niveau', className: 'mts-current-rhythm', nested: true },
                                el('table', { className: 'mts-rhythm-table', 'aria-label': 'Espacements actuels par titre' },
                                    el('thead', null, el('tr', null, el('th', { scope: 'col' }, 'Titre'), el('th', { scope: 'col' }, 'Avant'), el('th', { scope: 'col' }, 'Après'))),
                                    el('tbody', null, ['h1','h2','h3','h4','h5','h6'].map((tag) => el('tr', { key: tag }, el('th', { scope: 'row' }, el('button', { type: 'button', className: 'mts-level-link', onClick: () => selectType(tag), title: 'Modifier ' + tag.toUpperCase() }, tag.toUpperCase())), el('td', null, n(rhythm.gapUnits(project, 'body', tag) * base) + ' px'), el('td', null, n(rhythm.gapUnits(project, tag, 'body') * base) + ' px'))))),
                                el('p', { className: 'mts-help' }, 'Avant : après un paragraphe. Après : avant un paragraphe. Cliquez sur un niveau pour le modifier. Le premier H1 ne reçoit pas d’espace avant.')),
                            el(Button, { variant: 'secondary', className: 'mts-return-rhythm mts-reset-summary', disabled: busy || !isValid || !rhythm.suggestionsChanged(project), onClick: () => { setNotice('Rythme recommandé rétabli pour la typographie actuelle.'); setProject((p) => rhythm.applySuggestions(p)); } }, 'Revenir au rythme recommandé'))),
                    el('div',{id:'mts-panel-element',role:'tabpanel','aria-labelledby':'mts-tab-element',hidden:settingsTab!=='element',tabIndex:0},
                        designSelected&&el(MTS_DesignUI.Inspector, { key:[designSelected, (previewItem||project.design.canvas.find(c=>c.id===designSelected))?.style||'',designPart].join(':'), project:inspectorProject, setProject:setInspectorProject,quickControl,canRemove:!previewItem,onListType:type=>{const id='demo-type-'+type;changeView('hierarchy');setDesignSelected(id);setDesignPart('label');setDesignState('normal');setDesignIndex(null);setSettingsTab('element');focusDesignExample.current=id;setTimeout(()=>{frame.current?.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-design-example',id},'*');},150);}, id:designSelected, state:designState, setState:setDesignState, part:designPart,computed:computed.values,onSource:showSource, setPart:part=>{setDesignPart(part);setDesignIndex(null);setDesignState('normal');}, onRemove:()=>{setProject(p=>({...p,design:{...p.design,canvas:p.design.canvas.filter(c=>c.id!==designSelected)}}));setDesignSelected(null);} }),
                        !designSelected&&el('section',{className:'mts-settings-group mts-native-text-controls','aria-labelledby':'mts-element-title'},el(MTS_InspectorUI.Header,{icon:selected,title:labels[selected],titleId:'mts-element-title',titleControls:previewMode!=='colors'&&el('div', { className: 'mts-element-tabs', role: 'group', 'aria-label': 'Élément à modifier' }, Object.keys(labels).map((key) => el('button', { key, type: 'button','aria-label':key==='body'?'P':key.toUpperCase(), 'aria-pressed': key === selected, 'data-override': !project.typography[key].scaleLinked, onClick: () => selectType(key), title: labels[key] + (project.typography[key].scaleLinked ? ' · lié à l’échelle' : ' · taille personnalisée') }, window.MTS_Icons?el(MTS_Icons.Icon,{name:key}):key === 'body' ? 'P' : key.toUpperCase())))}),el(MTS_StylesUI.Native, { project, setProject:setDesignProject, selected, index:textIndex,onExampleSelected:selectTextExample }),quickControl,el(MTS_DesignUI.NativeTypography,{key:'typography-'+textStyleKey,project,setProject:setDesignProject,selected:textStyleKey,sourceSelected:selected,computed:computed.values,onSource:showSource}),el(MTS_DesignUI.NativeColors, { key:'colors-'+textStyleKey, project, setProject: setDesignProject, selected:textStyleKey,sourceSelected:selected,computed:computed.values }),el(MTS_EffectsUI.NativeEffects, { key:'effects-'+textStyleKey, project, setProject: setDesignProject, selected:textStyleKey,sourceSelected:selected,computed:computed.values }),!textStyle&&el(Button, { variant:'secondary',className:'mts-reset-summary',disabled:busy||!isValid||!MTS_InspectorUI.elementChanged(project,selected),onClick:()=>{setNotice('');setProject(p=>MTS_InspectorUI.resetElement(p,selected));} }, 'Réinitialiser cet élément')))))));
    }
    const root = document.getElementById('mts-root');
    if (wp.element.createRoot) wp.element.createRoot(root).render(el(MTS_ProjectsUI.Home,{Editor:App}));
    else wp.element.render(el(MTS_ProjectsUI.Home,{Editor:App}), root);
}());
