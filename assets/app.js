/* global wp, MTS_CONFIG, MTS_Rhythm, MTS_DesignUI */
(function () {
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const { createElement: el, useState, useEffect, useRef, useReducer } = wp.element;
    const { Button, TextControl, SelectControl, Notice, Spinner, Modal, TextareaControl } = wp.components;
    const Panel = MTS_Panels.Panel;
    const config = MTS_CONFIG;
    const rhythm = MTS_Rhythm;
    const copy = (value) => JSON.parse(JSON.stringify(value));
    const labels = { body: __( 'Body text', 'minimal-theme-studio' ), h1: __( 'Main heading', 'minimal-theme-studio' ), h2: __( 'Section heading', 'minimal-theme-studio' ), h3: __( 'Subsection', 'minimal-theme-studio' ), h4: __( 'Level 4 heading', 'minimal-theme-studio' ), h5: __( 'Level 5 heading', 'minimal-theme-studio' ), h6: __( 'Level 6 heading', 'minimal-theme-studio' ) };
    const scales = [
        { label: __( 'Major second · 1.125', 'minimal-theme-studio' ), value: '1.125' },
        { label: __( 'Minor third · 1.2', 'minimal-theme-studio' ), value: '1.2' },
        { label: __( 'Major third · 1.25', 'minimal-theme-studio' ), value: '1.25' },
        { label: __( 'Perfect fourth · 1.333…', 'minimal-theme-studio' ), value: '1.333333' },
        { label: __( 'Perfect fifth · 1.5', 'minimal-theme-studio' ), value: '1.5' }
    ];
    const n = (value) => Math.round(Number(value) * 100) / 100;
    const fontOptions = (key) => [...Object.entries(config.fonts).map(([value, font]) => ({ value, label: font.label })), ...(!config.fonts[key] && key !== 'inherit' ? [{ value: key, label: __( 'WordPress font unavailable', 'minimal-theme-studio' ) }] : [])];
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
            title: __( 'Drag horizontally or use the Left and Right arrows', 'minimal-theme-studio' ),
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
        return el('label', { className: 'mts-unit'+(compact?' is-compact':'') }, !compact&&__( 'Unit', 'minimal-theme-studio' ), el('input', {
            type: 'number', min: 4, max: 32, step: 2, value: draft, 'aria-label': __( 'Grid unit in reference pixels', 'minimal-theme-studio' ),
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
        function commit(){const value=draft.trim();if(!value||new TextEncoder().encode(value).length>160){setError(__( 'Enter a name between 1 and 160 bytes.', 'minimal-theme-studio' ));return;}onChange(value);close();}
        return el('div',{className:'mts-theme-name'},editing?el('div',null,
            el('div',{className:'mts-theme-name-row'},el('input',{ref:input,value:draft,maxLength:160,'aria-label':__( 'Theme name', 'minimal-theme-studio' ),'aria-invalid':!!error,'aria-describedby':error?'mts-theme-name-error':undefined,disabled,onChange:e=>{setDraft(e.target.value);setError('');},onKeyDown:e=>{if(e.key==='Enter'){e.preventDefault();commit();}if(e.key==='Escape'){e.preventDefault();close();}}}),
                el(Button,{variant:'secondary',disabled,onClick:commit},__( 'Confirm', 'minimal-theme-studio' )),el(Button,{variant:'tertiary',disabled,onClick:close},__( 'Cancel', 'minimal-theme-studio' ))),
            error&&el('p',{id:'mts-theme-name-error',role:'alert'},error)):
            el('div',{className:'mts-theme-name-row'},el('h1',null,name),el(Button,{ref:edit,variant:'tertiary',disabled,'aria-label':__( 'Edit theme name', 'minimal-theme-studio' ),title:__( 'Edit theme name', 'minimal-theme-studio' ),onClick:()=>{setDraft(name);setEditing(true);}},el('span',{className:'dashicons dashicons-edit','aria-hidden':true})),children));
    }
    const previewViews=[{value:'page',label:__( 'Sample page', 'minimal-theme-studio' ),icon:'view-page'},{value:'hierarchy',label:__( 'Typography', 'minimal-theme-studio' ),icon:'view-headings'},{value:'colors',label:__( 'Colors', 'minimal-theme-studio' ),icon:'view-colors'},{value:'components',label:__( 'Components', 'minimal-theme-studio' ),icon:'view-components'}];
    function ViewButtons({value,onChange}){
        function keydown(event,index){if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Home','End'].includes(event.key))return;event.preventDefault();const next=event.key==='Home'?0:event.key==='End'?previewViews.length-1:(index+(['ArrowRight','ArrowDown'].includes(event.key)?1:-1)+previewViews.length)%previewViews.length;onChange(previewViews[next].value);event.currentTarget.parentElement.querySelectorAll('[role="radio"]')[next].focus();}
        return el('div',{className:'mts-view-switch',role:'radiogroup','aria-label':__( 'View', 'minimal-theme-studio' )},previewViews.map((item,index)=>el(Button,{key:item.value,role:'radio','aria-checked':item.value===value,tabIndex:item.value===value?0:-1,variant:'tertiary',className:'mts-view-button'+(item.value===value?' is-active':''),onClick:()=>onChange(item.value),onKeyDown:event=>keydown(event,index)},window.MTS_Icons&&el(MTS_Icons.Icon,{name:item.icon,size:18}),item.label)));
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
        useEffect(()=>{if(dirty&&notice===__( 'Project saved to your account.', 'minimal-theme-studio' ))setNotice('');},[dirty,notice]);
        const designKey = JSON.stringify([previewProject,project.defaultFont, project.headingFont, project.editorOptions, project.siteBackground, project.motion, project.typography, project.grid, project.spacing, project.scale, project.relations, project.headingGaps, project.design, project.layout, project.adaptation, project.hierarchy, project.chart?.id]);
        const assetCache=useRef(MTS_PreviewAssets.create());
        const request = (path, data, signal, headers={}) => new TextEncoder().encode(JSON.stringify(data)).length>config.limits.projectBytes?Promise.reject(new Error(__( 'Project too large. The limit is 1 MB.', 'minimal-theme-studio' ))):wp.apiFetch({ path: '/minimal-theme-studio/v1/' + path, method: 'POST', data, signal, headers: { 'X-WP-Nonce': config.restNonce,...headers } });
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
                    const intent=++paletteIntent.current;setSettingsTab('general');MTS_Panels.reveal(['general-colors',__( 'Theme colors', 'minimal-theme-studio' )]);
                    setTimeout(()=>{if(intent!==paletteIntent.current||view.current.mode!=='colors')return;const button=inspector.current?.querySelector('[data-mts-palette="'+data.slug+'"]');if(button){button.scrollIntoView({block:'nearest'});button.focus({preventScroll:true});button.click();}},120);
                }
                if (data.type === 'design-select' && typeof data.id === 'string' && ['normal','hover','active','focus','disabled','readonly','invalid'].includes(data.state)) { ++paletteIntent.current;document.dispatchEvent(new Event('mts-preview-selection'));setDesignSelected(data.id); setDesignPart(['label','list','panel','panels','container','item','submit','figure','header','stripe','caption','labels','help','choice','group','error','signature','submenu','overlay','current','headings','text','links','buttons'].includes(data.part)?data.part:'label'); setDesignIndex(Number.isInteger(data.index)&&data.index>=0&&data.index<64?data.index:null); setDesignState(data.state); setSettingsTab('element'); }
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
                    setError(err.message || __( 'Preview unavailable. Reload the page.', 'minimal-theme-studio' )); setPreviewBusy(false);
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
            try { const result=await request('project', {id:record.id,revision:revision.current,project:snapshot}); revision.current=result.revision; setSaved(JSON.stringify(snapshot)); setNotice(__( 'Project saved to your account.', 'minimal-theme-studio' )); return true; }
            catch (err) { setError(err.message || __( 'Save failed.', 'minimal-theme-studio' )); return false; }
            finally { setBusy(false); }
        }
        async function installTheme(plan,snapshot,confirmed=false){
            setBusy(true);setInstalling(true);setError('');
            try{const result=await request('install',{operation:'install',project:snapshot,token:plan.token,confirmReplace:confirmed});setInstallPlan(null);setInstalledTheme(result);setNotice(__( 'Theme installed on this site. Gutenberg customizations are preserved.', 'minimal-theme-studio' )+(JSON.stringify(snapshot)!==saved?__( ' The project still needs to be saved.', 'minimal-theme-studio' ):''));}
            catch(err){setError(err.message||__( 'Installation unavailable.', 'minimal-theme-studio' ));}
            finally{setBusy(false);setInstalling(false);}
        }
        async function prepareInstall(){
            setBusy(true);setInstalling(true);setError('');setNotice('');setInstalledTheme(null);setReplaceConfirmed(false);
            const snapshot=copy(project);
            try{const plan=await request('install',{operation:'inspect',project:snapshot});if(plan.target.exists){setInstallPlan({...plan,snapshot});}else{await installTheme(plan,snapshot);}}
            catch(err){setError(err.message||__( 'Installation unavailable.', 'minimal-theme-studio' ));}
            finally{setBusy(false);setInstalling(false);}
        }
        async function activateInstalled(){
            setBusy(true);setInstalling(true);setError('');
            try{const result=await request('install',{operation:'activate',receipt:installedTheme.receipt});setInstalledTheme(result);setNotice(__( 'Theme activated on this site.', 'minimal-theme-studio' ));}
            catch(err){setError(err.message||__( 'Unable to activate.', 'minimal-theme-studio' ));}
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
                    throw new Error((doc.querySelector('.wp-die-message') || doc.body).textContent.trim().slice(0, 400) || __( 'Export failed.', 'minimal-theme-studio' ));
                }
                const blob = await response.blob();
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a'); link.href = url;
                link.download = (response.headers.get('content-disposition') || '').match(/filename="([^"]+)"/)?.[1] || 'minimal-theme.zip';
                document.body.appendChild(link); link.click(); link.remove();
                setTimeout(() => URL.revokeObjectURL(url), 10000);
                setNotice(__( 'Theme exported with its spacing rhythm.', 'minimal-theme-studio' )+(dirty?__( ' The project still needs to be saved.', 'minimal-theme-studio' ):'')+__( ' Guides and handles are only shown in the editor.', 'minimal-theme-studio' ));
            } catch (err) { setError(err.message || __( 'Export failed.', 'minimal-theme-studio' )); }
            finally { setBusy(false); }
        }
        const previewItems=demoItems.map(item=>{const style=Object.hasOwn(demoStyles,item.id)?demoStyles[item.id]:item.style;return {...item,style:style&&MTS_StylesUI.collection(project.design,item.type).some(s=>s.slug===style)?style:''};});
        const previewItem=previewItems.find(c=>c.id===designSelected);
        const inspectorProject=previewItem?{...project,design:{...project.design,canvas:[...project.design.canvas,previewItem]}}:project;
        function setInspectorProject(update){if(!previewItem){setDesignProject(update);return;}const next=typeof update==='function'?update(inspectorProject):update;const example=next.design.canvas.find(c=>c.id===previewItem.id),created=['button','list','ordered-list','separator','heading','body',...MTS_StylesUI.compositeFamilies].some(family=>MTS_StylesUI.collection(next.design,family).some(style=>!MTS_StylesUI.collection(project.design,family).some(old=>old.slug===style.slug)));if(example&&!created)setDemoStyles(previous=>({...previous,[previewItem.id]:example.style}));setDesignProject({...next,design:{...next.design,canvas:next.design.canvas.filter(c=>c.id!==previewItem.id)}});}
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
            const families=['button','list','ordered-list','separator','heading','body',...MTS_StylesUI.compositeFamilies];let created=null;
            for(const family of families){const before=MTS_StylesUI.collection(project.design,family),after=MTS_StylesUI.collection(next.design,family);const style=after.find(s=>!before.some(old=>old.slug===s.slug));if(style){created={family,...style};break;}}
            if(created){
                if(['heading','body'].includes(created.family)){const type=created.family==='body'?'body':created.level||selected;const result=MTS_TextExamples.ensure(next,type,created.slug);next=result.project;if(result.index===null){setError(__( 'The grid already has 40 text examples.', 'minimal-theme-studio' ));return;}setProject(next);setSelected(type);changeView('hierarchy');selectTextExample(result.index);return;}
                if(next.design.canvas.length>=40){setError(__( 'The grid already has 40 components. Remove an example before creating this style.', 'minimal-theme-studio' ));return;}
                const id='item-'+Date.now().toString(36)+'-'+Math.random().toString(36).slice(2,6);
                next={...next,design:{...next.design,canvas:[...next.design.canvas.map(item=>{const old=project.design.canvas.find(x=>x.id===item.id);return old&&item.type===created.family&&item.style===created.slug?{...item,style:old.style}:item;}),{id,type:created.family,style:created.slug,order:MTS_TextExamples.nextOrder(next)}]}};
                setProject(next);changeView(['list','ordered-list','quote','preformatted','caption'].includes(created.family)?'hierarchy':'components');focusDesignExample.current=id;setDesignSelected(id);setDesignPart(MTS_DesignUI.defaultPart(created.family));setDesignState('normal');setDesignIndex(null);setSettingsTab('element');return;
            }setProject(next);
        }
        function selectTextExample(index){if(previewMode!=='page'||textSample==='hierarchy')changeView('hierarchy');focusTextExample.current=index;setTimeout(()=>{if(frame.current&&focusTextExample.current===index)frame.current.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-text-example',index},'*');},150);setTextSourceIndex(index);setActiveIndex(null);setDesignSelected(null);setSettingsTab('element');}
        function focusAIExample(next,previewOnly=false){
            const text=next.design.textExamples.find(x=>!project.design.textExamples.some(old=>old.index===x.index));
            const component=next.design.canvas.find(x=>!project.design.canvas.some(old=>old.id===x.id));
            if(text){changeView('hierarchy');if(!previewOnly){setSelected(text.type);setTextSourceIndex(text.index);setActiveIndex(null);setDesignSelected(null);}focusTextExample.current=text.index;}
            else if(component){changeView(['list','ordered-list','quote','preformatted','caption'].includes(component.type)?'hierarchy':'components');if(!previewOnly){setDesignSelected(component.id);setDesignPart(MTS_DesignUI.defaultPart(component.type));setDesignState('normal');setDesignIndex(null);}focusDesignExample.current=component.id;}
        }
        function addTextExample(type){if(['list','ordered-list','quote','preformatted','caption'].includes(type)){addDesign(type);return;}const result=MTS_TextExamples.add(project,type);if(result.index===null)return;setProject(result.project);setSelected(type);selectTextExample(result.index);}
        function changeView(value){const previous=previewMode==='colors'?'colors':previewMode==='workshop'?'components':textSample==='hierarchy'?'page':'hierarchy';gridViews.current[previous]=showGrid;if(value==='colors')switchPreview('colors');else if(value==='components')switchPreview('workshop');else{switchPreview('page');changeTextSample(value==='page'?'hierarchy':'hierarchy-full');}setShowGrid(gridViews.current[value]??false);}
        function addControl(position){
            if(previewMode==='colors')return el(MTS_DesignUI.AddColor,{project,setProject:setDesignProject,position});
            if(previewMode==='workshop')return el(MTS_DesignUI.AddMenu,{position,onAdd:addDesign,capabilities:config.capabilities||{},disabled:project.design.canvas.length>=40});
            if(textSample!=='hierarchy')return el(MTS_TextExamples.Menu,{position,onAdd:addTextExample,disabled:(project.design.textExamples||[]).length>=40});
            return el(Button,{variant:'secondary',disabled:true,className:'mts-add-menu mts-add-disabled',title:__( 'The sample page keeps its layout. Add examples in the other views.', 'minimal-theme-studio' )},__( '+ Add to grid', 'minimal-theme-studio' ));
        }
        function addDesign(type) {
            setNotice('');
            const id = 'item-' + Date.now().toString(36) + '-' + Math.random().toString(36).slice(2,6);
            setProject(p => ({...p, design:{...p.design,canvas:[...p.design.canvas,{id,type,style:'',order:MTS_TextExamples.nextOrder(p)}]}}));
            focusDesignExample.current=id;
            setDesignSelected(id); setDesignPart(MTS_DesignUI.defaultPart(type)); setDesignIndex(null); setDesignState('normal'); setSettingsTab('element');
        }
        const toggle = (label, value, onClick, title) => el(Button, { variant: 'tertiary', className: 'mts-tool-toggle' + (value ? ' is-on' : ''), 'aria-pressed': value, onClick, title }, label);
        return el(MTS_DesignUI.PaletteScope,{value:{project,setProject:setDesignProject,manage:()=>{setSettingsTab('general');MTS_Panels.reveal(['general-colors',__( 'Theme colors', 'minimal-theme-studio' )]);setTimeout(()=>inspector.current?.querySelector('.mts-panel-key-general-colors')?.scrollIntoView({block:'nearest'}),100);}}},el('div', { className: 'mts-app' },
            el('header', { className: 'mts-header' },
                el('div', null, el(ThemeName,{name:project.name,disabled:busy,onChange:name=>{setNotice('');setProject(p=>({...p,name}));}},el('div',{className:'mts-history-actions',role:'group','aria-label':__( 'Change history', 'minimal-theme-studio' )},
                        el(Button,{variant:'tertiary',disabled:busy||dragging||!history.past.length,onClick:()=>travel('undo'),'aria-label':__( 'Undo', 'minimal-theme-studio' ),title:__( 'Undo · Ctrl/Cmd+Z', 'minimal-theme-studio' )},el('span',{className:'dashicons dashicons-undo','aria-hidden':true})),
                        el(Button,{variant:'tertiary',disabled:busy||dragging||!history.future.length,onClick:()=>travel('redo'),'aria-label':__( 'Redo', 'minimal-theme-studio' ),title:__( 'Redo · Ctrl/Cmd+Shift+Z or Ctrl+Y', 'minimal-theme-studio' )},el('span',{className:'dashicons dashicons-redo','aria-hidden':true})))), el('div',{className:'mts-project-status'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>dirty?setLeaving(true):onBack()},__( '← My projects', 'minimal-theme-studio' )),el('span',{'aria-hidden':true},'·'),el('span',{'aria-live':'polite',title:dirty?__( 'Export and installation use the current settings without saving the project.', 'minimal-theme-studio' ):undefined},dirty?__( 'Unsaved changes', 'minimal-theme-studio' ):__( 'Saved project', 'minimal-theme-studio' )))),
                el('div', { className: 'mts-actions' },
                    el(Button, { variant: 'secondary', disabled: busy || !isValid, onClick: save }, __( 'Save', 'minimal-theme-studio' )),
                    el(Button,{variant:'primary',className:'mts-theme-action',disabled:busy||!isValid||!config.zipAvailable||!config.canInstall,onClick:prepareInstall,isBusy:installing,title:config.canInstall?__( 'Install the current settings on this site', 'minimal-theme-studio' ):__( 'Your account cannot install themes on this site', 'minimal-theme-studio' )},actionIcon('down'),__( 'Install theme', 'minimal-theme-studio' )),el(Button,{variant:'secondary',className:'mts-theme-action',disabled:busy||!isValid||!config.zipAvailable,onClick:download,isBusy:busy&&!installing,title:__( 'Export the current settings without saving the project', 'minimal-theme-studio' )},__( 'Export .zip', 'minimal-theme-studio' )))),
            installPlan&&el(Modal,{title:__( 'Replace the existing theme?', 'minimal-theme-studio' ),onRequestClose:()=>{if(!busy){setInstallPlan(null);setError('');}},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,__( 'The theme “', 'minimal-theme-studio' )+installPlan.target.name+__( '” already exists in the directory ', 'minimal-theme-studio' )+installPlan.target.slug+'.'),
                installPlan.target.inUse&&el(Notice,{status:'warning',isDismissible:false},__( 'The site uses this theme. Replacing it will change the site\'s appearance immediately.', 'minimal-theme-studio' )),
                el('p',null,__( 'Files in this directory will be replaced. Gutenberg keeps saved styles and templates, which may still take precedence.', 'minimal-theme-studio' )),
                el(wp.components.CheckboxControl,{label:__( 'I confirm that I want to replace this theme\'s files.', 'minimal-theme-studio' ),checked:replaceConfirmed,onChange:setReplaceConfirmed,disabled:busy,__nextHasNoMarginBottom:true}),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>{setInstallPlan(null);setError('');}},__( 'Cancel', 'minimal-theme-studio' )),el(Button,{variant:'primary',disabled:busy||!replaceConfirmed,isBusy:installing,onClick:()=>installTheme(installPlan,installPlan.snapshot,true)},__( 'Replace theme', 'minimal-theme-studio' )))),
            installedTheme&&el(Modal,{title:installedTheme.active?__( 'Active theme', 'minimal-theme-studio' ):__( 'Theme installed', 'minimal-theme-studio' ),onRequestClose:()=>{if(!busy)setInstalledTheme(null);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,__( '“', 'minimal-theme-studio' )+installedTheme.name+__( '” is ', 'minimal-theme-studio' )+(installedTheme.active?__( 'the active theme.', 'minimal-theme-studio' ):__( 'installed while keeping the current theme active.', 'minimal-theme-studio' ))),
                installedTheme.networkRestricted&&el('p',null,__( 'On this multisite, first allow the theme in Network Admin.', 'minimal-theme-studio' )),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setInstalledTheme(null)},__( 'Done', 'minimal-theme-studio' )),
                    !installedTheme.active&&el(Button,{variant:'primary',disabled:busy||!installedTheme.canActivate,isBusy:installing,onClick:activateInstalled},__( 'Activate theme', 'minimal-theme-studio' )),
                    installedTheme.editorUrl&&el(Button,{variant:'primary',href:installedTheme.editorUrl,disabled:busy},__( 'Open the editor', 'minimal-theme-studio' )),
                    el(Button,{variant:'secondary',href:installedTheme.themesUrl,disabled:busy},__( 'View themes', 'minimal-theme-studio' )))),
            leaving&&el(Modal,{title:__( 'Unsaved changes', 'minimal-theme-studio' ),onRequestClose:()=>{if(!busy)setLeaving(false);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,__( 'Save this project before returning to the list?', 'minimal-theme-studio' )),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},
                    el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setLeaving(false)},__( 'Cancel', 'minimal-theme-studio' )),
                    el(Button,{variant:'secondary',disabled:busy,onClick:onBack},__( 'Leave without saving', 'minimal-theme-studio' )),
                    el(Button,{variant:'primary',disabled:busy||!isValid,isBusy:busy,onClick:async()=>{if(await save())onBack();}},__( 'Save and go back', 'minimal-theme-studio' )))),
            el('div',{className:'mts-feedback'},
            error && el(Notice, { status: 'error', onRemove: () => setError('') }, error),
            notice && el(Notice, { status: 'success', onRemove: () => setNotice('') }, notice),
            !config.zipAvailable && el(Notice, { status: 'warning', isDismissible: false }, __( 'Export unavailable. Enable the PHP zip extension.', 'minimal-theme-studio' )),
            !isValid && el(Notice, { status: 'warning', isDismissible: false }, scaleError ? __( 'Size out of range for ', 'minimal-theme-studio' ) + scaleError[0].toUpperCase() + __( ' (8 to 192 px). Reduce the base size, ratio, or rank. The preview keeps the last valid rendering.', 'minimal-theme-studio' ) : __( 'Check the name, sizes (0.5–12 rem), line heights (0.8–3), and spacing (0–32 units).', 'minimal-theme-studio' ))),
            el('div', { className: 'mts-workspace' },
                el('section', { className: 'mts-preview', 'aria-label': __( 'Preview', 'minimal-theme-studio' ),style:{'--mts-canvas-background':canvasBackground} },
                    el('div', { className: 'mts-preview-toolbar' },
                        el('div',{className:'mts-tools'},
                            toggle(el('span',{className:'mts-label-with-icon'},window.MTS_Icons&&el(MTS_Icons.Icon,{name:'grid',size:18}),__( 'Grid', 'minimal-theme-studio' )),showGrid,()=>setShowGrid(v=>!v),__( 'Show or hide the grid · G', 'minimal-theme-studio' )),
                            el(UnitInput,{compact:true,value:base,onChange:value=>setProject(p=>({...p,grid:{...p.grid,base:value}}))}),
                            el(wp.components.Dropdown,{popoverProps:{placement:'bottom-start'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'tertiary',onClick:onToggle,'aria-expanded':isOpen,'aria-label':__( 'Grid options', 'minimal-theme-studio' ),className:'mts-grid-options-button'},window.MTS_Icons&&el(MTS_Icons.Icon,{name:'chevron-down',size:16})),renderContent:()=>el('div',{className:'mts-grid-options-popup'},el(wp.components.ToggleControl,{label:__( 'Rhythm', 'minimal-theme-studio' ),checked:showRhythm,onChange:setShowRhythm}),el(wp.components.ToggleControl,{label:__( 'Structure', 'minimal-theme-studio' ),checked:showStructure,onChange:setShowStructure}),el(wp.components.ToggleControl,{label:__( 'Snapping', 'minimal-theme-studio' ),checked:project.grid.linked,onChange:linked=>setProject(p=>({...p,grid:{...p.grid,linked}})),help:__( 'Snap line heights and spacing to the grid.', 'minimal-theme-studio' )}))})),
                        el('div',{className:'mts-display-tools'},
                        el('span',{className:'mts-preview-label'},__( 'Preview:', 'minimal-theme-studio' )),el(SelectControl, { label: __( 'Preview', 'minimal-theme-studio' ), hideLabelFromVision: true, value: width, options: [{'label': __( 'Available width', 'minimal-theme-studio' ), 'value': '100%'}, {'label': __( 'Phone · 375 px', 'minimal-theme-studio' ), 'value': '375px'}, {'label': __( 'Large phone · 430 px', 'minimal-theme-studio' ), 'value': '430px'}, {'label': __( 'Tablet · 768 px', 'minimal-theme-studio' ), 'value': '768px'}, {'label': __( 'Landscape tablet · 1,024 px', 'minimal-theme-studio' ), 'value': '1024px'}, {'label': __( 'Laptop · 1,366 px', 'minimal-theme-studio' ), 'value': '1366px'}, {'label': __( 'Large laptop · 1,440 px', 'minimal-theme-studio' ), 'value': '1440px'}, {'label': __( 'Full HD display · 1,920 px', 'minimal-theme-studio' ), 'value': '1920px'}, {'label': __( 'QHD display · 2,560 px', 'minimal-theme-studio' ), 'value': '2560px'}], onChange: setWidth, __nextHasNoMarginBottom: true }),el(Button,{variant:'tertiary','aria-pressed':fitPreview,onClick:()=>setFitPreview(v=>!v),title:__( 'Zoom out to fit the selected width in the window. Disable to show at 100%. This setting only affects the preview.', 'minimal-theme-studio' )},__( 'Adapt', 'minimal-theme-studio' )))),
                    el('div',{className:'mts-sample-tools'},
                        el('span',{className:'mts-view-label'},__( 'View:', 'minimal-theme-studio' )),el(ViewButtons,{value:previewMode==='colors'?'colors':previewMode==='workshop'?'components':textSample==='hierarchy'?'page':'hierarchy',onChange:changeView}),addControl('top')),

                    effective&&el('div',{className:'mts-effective-summary','aria-live':'polite'},__( 'Preview ', 'minimal-theme-studio' )+n(effective.width)+__( ' px · Text ', 'minimal-theme-studio' )+n(effective.text)+' px · H1 '+n(effective.heading)+__( ' px · Grid ', 'minimal-theme-studio' )+n(effective.grid)+' px'+(MTS_Adaptation.value(project).typography==='titles'&&MTS_Adaptation.value(project).spacing==='follow'?__( ' · Local heading guides ', 'minimal-theme-studio' )+n(effective.headingGrid)+' px':'')+(previewScale<1?__( ' · Scaled view ', 'minimal-theme-studio' )+n(previewScale*100)+' %':'')),
                    aiPreviewActive&&el('div',{className:'mts-ai-preview-banner'},__( 'AI proposal preview · project settings are unchanged.', 'minimal-theme-studio' ),el(Button,{variant:'tertiary',onClick:()=>setAiPreview(null)},__( 'Close', 'minimal-theme-studio' ))),
                    el('div', {id:'mts-preview-stage','aria-label':__( 'Preview of the selected view', 'minimal-theme-studio' ),className: 'mts-preview-scroll',ref:viewport }, html ? el('div',{className:'mts-frame-stage',style:{width:width==='100%'?'100%':parseInt(width,10)*previewScale+'px',height:frameHeight*previewScale}},el('iframe', { ref: frame, title: __( 'Interactive typographic rhythm preview', 'minimal-theme-studio' ), sandbox: 'allow-scripts', srcDoc: html, style: { width, height: frameHeight,transform:previewScale<1?'scale('+previewScale+')':'none' }, className: 'mts-frame'+(aiPreviewActive?' is-ai-preview':''),tabIndex:aiPreviewActive?-1:0, onLoad:()=>{sendView();if(viewport.current&&pendingViewScroll.current!==null){viewport.current.scrollTop=pendingViewScroll.current;pendingViewScroll.current=null;}} })) : el('p', { className: 'mts-loading' }, __( 'Preparing the typography board…', 'minimal-theme-studio' )),
                        addControl('bottom')),
                    el('div', { className: 'mts-canvas-footer' }, el('span', { 'aria-live': 'polite' }, previewBusy ? el(Spinner) : el('span', { className: 'mts-dot' }), dragging ? __( 'Direct setting…', 'minimal-theme-studio' ) : previewBusy ? __( 'Updating…', 'minimal-theme-studio' ) : __( 'Preview up to date', 'minimal-theme-studio' )), el('span', null, __( 'G: grid · Alt + drag: free movement', 'minimal-theme-studio' )))),
                el('aside',{ref:inspector,className:'mts-settings','aria-label':__( 'Inspector', 'minimal-theme-studio' )},
                    el('div',{className:'mts-inspector-tabs',role:'tablist','aria-label':__( 'Theme settings', 'minimal-theme-studio' ),onKeyDown:event=>{
                        if(!['ArrowLeft','ArrowRight','Home','End'].includes(event.key))return;event.preventDefault();const tabs=['general','typography','element','assistant'],i=tabs.indexOf(settingsTab),next=event.key==='Home'?tabs[0]:event.key==='End'?tabs[tabs.length-1]:tabs[(i+(event.key==='ArrowRight'?1:-1)+tabs.length)%tabs.length];setSettingsTab(next);document.getElementById('mts-tab-'+next).focus();
                    }},[['general',__( 'General', 'minimal-theme-studio' )],['typography',__( 'Typography', 'minimal-theme-studio' )],['element',__( 'Element', 'minimal-theme-studio' )],['assistant',__( 'AI', 'minimal-theme-studio' )]].map(([key,label])=>el(Button,{key,id:'mts-tab-'+key,role:'tab',className:'mts-inspector-tab','aria-selected':settingsTab===key,'aria-controls':'mts-panel-'+key,tabIndex:settingsTab===key?0:-1,onClick:()=>setSettingsTab(key)},label))),
                    el('div',{id:'mts-panel-assistant',role:'tabpanel','aria-labelledby':'mts-tab-assistant',hidden:settingsTab!=='assistant',tabIndex:0},el(MTS_ChatUI.Chat,{project,selection:{element:designSelected?(MTS_DesignUI.targetKey(previewItem||project.design.canvas.find(x=>x.id===designSelected),designPart)||textStyleKey):textStyleKey,state:designSelected?designState:'normal'},isPreviewing:aiPreviewActive,onPreview:next=>{focusAIExample(next,true);setAiPreview({project:next,base:JSON.stringify(project)});},onClosePreview:()=>setAiPreview(null),onApply:next=>{focusAIExample(next);setAiPreview(null);setProject(next);setDemoStyles({});setComputed({values:{}});setNotice(__( 'Proposal applied. Save the project to keep the changes.', 'minimal-theme-studio' ));}})),
                    el('div',{id:'mts-panel-general',role:'tabpanel','aria-labelledby':'mts-tab-general',hidden:settingsTab!=='general',tabIndex:0},
                        el(MTS_ChartsUI.Picker,{project,setProject,disabled:busy||!isValid,onApplied:()=>{setDemoStyles({});setDesignState('normal');setComponentViews({});setDesignPart('label');setDesignIndex(null);setComputed({values:{}});}}),
                        el(Panel,{id:'general-colors',title:__( 'Colors and shadows', 'minimal-theme-studio' ),initialOpen:true},el(MTS_DesignUI.Palette,{project,setProject:setDesignProject,group:'unified'}),el(MTS_GlobalStyles.Panel,{project,setProject:setDesignProject,nested:true}),el(MTS_EffectsUI.GlobalShadows,{project,setProject:setDesignProject,nested:true})),el(MTS_BackgroundUI.Panel,{project,setProject:setDesignProject}),el(MTS_Adaptation.Panel,{project,setProject:setDesignProject,onToggle:setLayoutPreview}),
                        el(Panel,{title:__( 'Grid and unit', 'minimal-theme-studio' ),id:'general-grid',initialOpen:false},el('div',{className:'mts-general-grid-controls'},el(UnitInput,{value:base,onChange:value=>setProject(p=>({...p,grid:{...p.grid,base:value}}))}),
                                el(wp.components.ToggleControl,{label:__( 'Snapping', 'minimal-theme-studio' ),checked:project.grid.linked,onChange:linked=>setProject(p=>({...p,grid:{...p.grid,linked}})),__nextHasNoMarginBottom:true})),
                            el('div',{className:'mts-grid-legend'},[[base/2,__( 'Line height step', 'minimal-theme-studio' )],[base,__( 'Spacing unit', 'minimal-theme-studio' )],[base*4,__( 'Wide spacing', 'minimal-theme-studio' )]].map(([value,label])=>el('div',{key:label},el('strong',null,n(value)+' px'),el('span',null,label))))),
                        el(Panel,{title:__( 'Transitions and animation', 'minimal-theme-studio' ),id:'general-motion',initialOpen:false},[['smoothScroll',__( 'Smooth scrolling', 'minimal-theme-studio' ),__( 'Smooths scrolling to page anchors and respects reduced motion preferences.', 'minimal-theme-studio' )],['cssTransitions',__( 'CSS transitions', 'minimal-theme-studio' ),__( 'Smooths color, border, and shadow changes on links, buttons, and fields, and image hover effects.', 'minimal-theme-studio' )],['jsAnimations',__( 'JavaScript animations', 'minimal-theme-studio' ),__( 'Animates accordion opening and closing and tab panel entry. The standalone script loads at the end of the page.', 'minimal-theme-studio' )]].map(([key,label,help])=>el(wp.components.ToggleControl,{key,label,help,checked:project.motion?.[key]??(key==='smoothScroll'),onChange:value=>setProject(p=>({...p,motion:{...p.motion,[key]:value}})),__nextHasNoMarginBottom:true})),el('p',{className:'mts-help'},__( 'The preview and exported theme respect reduced motion preferences.', 'minimal-theme-studio' ))),el(Panel,{title:__( 'WordPress export options', 'minimal-theme-studio' ),id:'general-export-options',initialOpen:false},
                            el('p',{className:'mts-help'},__( 'These options control the choices available in Gutenberg. The theme palette and the five Studio size and spacing presets are still exported.', 'minimal-theme-studio' )),
[__( 'WordPress palettes', 'minimal-theme-studio' ),__( 'Editor tools', 'minimal-theme-studio' )].map(group=>el('section',{key:group,className:'mts-export-options-group'},el('h3',null,group),group===__( 'WordPress palettes', 'minimal-theme-studio' )&&el('p',{className:'mts-help'},__( 'Studio generates no custom gradients or duotones. Disabling these palettes hides them in Gutenberg. WordPress keeps their CSS variables for existing content.', 'minimal-theme-studio' )),Object.entries(config.editorOptions).filter(([,item])=>item.group===group).map(([key,item])=>el(wp.components.ToggleControl,{key,label:item.label,help:item.help,checked:project.editorOptions?.[key]??true,onChange:value=>{setNotice('');setProject(p=>({...p,editorOptions:{...p.editorOptions,[key]:value}}));},__nextHasNoMarginBottom:true})))))),
                    el('div',{id:'mts-panel-typography',role:'tabpanel','aria-labelledby':'mts-tab-typography',hidden:settingsTab!=='typography',tabIndex:0},el(Panel,{title:__( 'Default fonts', 'minimal-theme-studio' ),id:'type-fonts',initialOpen:true},el('div',{className:'mts-default-font-label-row'},el('label',{htmlFor:'mts-default-font'},__( 'Default theme font', 'minimal-theme-studio' )),el('a',{href:config.fontsUrl,target:'_blank',rel:'noopener noreferrer'},__( 'Manage fonts ↗', 'minimal-theme-studio' ))),el(SelectControl, { id:'mts-default-font', value: project.defaultFont, options: fontOptions(project.defaultFont), onChange: (defaultFont) => { setNotice(''); setProject((p) => ({ ...p, defaultFont })); }, __nextHasNoMarginBottom: true }),!config.fonts[project.defaultFont]&&el(Notice,{status:'warning',isDismissible:false},__( 'The default font was deleted. Choose another family or reinstall it in WordPress.', 'minimal-theme-studio' )),el(SelectControl,{label:__( 'Default heading font', 'minimal-theme-studio' ),value:project.headingFont||'inherit',options:[{value:'inherit',label:__( 'Theme font · ', 'minimal-theme-studio' )+(config.fonts[project.defaultFont]?.label||project.defaultFont)},...fontOptions(project.headingFont||'inherit')],onChange:headingFont=>{setNotice('');setProject(p=>({...p,headingFont}));},__nextHasNoMarginBottom:true})),
                    el(Panel,{title:__( 'Scale and hierarchy', 'minimal-theme-studio' ),id:'type-global',initialOpen:true},
                    el(ScaleNumber, { label: __( 'Reference size (px)', 'minimal-theme-studio' ), value: rhythm.round(project.scale.base * 16), min: 8, max: 48, step: 1, onChange: (value) => changeScale('base', value / 16) }),
                        el(SelectControl,{label:__( 'Heading hierarchy', 'minimal-theme-studio' ),value:rhythm.hierarchy(project),options:Object.entries(config.hierarchies).map(([value,item])=>({value,label:item.label+(value===rhythm.hierarchy(project)&&rhythm.hierarchyChanged(project)?__( ' · custom', 'minimal-theme-studio' ):'')})),onChange:id=>{setNotice('');setProject(p=>rhythm.applyHierarchy(p,id));},__nextHasNoMarginBottom:true}),
                            el('p',{className:'mts-help'},config.hierarchies[rhythm.hierarchy(project)].description),
                            el(Button,{variant:'secondary',className:'mts-restore-hierarchy mts-reset-summary',disabled:busy||!isValid||!rhythm.hierarchyChanged(project),onClick:()=>{setNotice('');setProject(p=>rhythm.applyHierarchy(p,rhythm.hierarchy(p)));}},__( 'Restore hierarchy', 'minimal-theme-studio' )),
                            el('div',{className:'mts-hierarchy-sizes'},['h1','h2','h3'].map(key=>el('span',{key},el('strong',null,key.toUpperCase()),' '+n(project.typography[key].size*16)+' px'))),
                            el(SelectControl, { label: __( 'Scale ratio', 'minimal-theme-studio' ), value: customRatio || !preset ? 'custom' : preset.value, options: [...scales, { label: __( 'Custom ratio…', 'minimal-theme-studio' ), value: 'custom' }], onChange: (value) => { setCustomRatio(value === 'custom'); if (value !== 'custom') changeScale('ratio', Number(value)); }, __nextHasNoMarginBottom: true }),
                            el('div', { className: 'mts-scale-inputs' },
                                
                                customRatio && el(ScaleNumber, { label: __( 'Custom ratio', 'minimal-theme-studio' ), value: project.scale.ratio, min: 1.01, max: 1.6, step: 0.001, onChange: (value) => changeScale('ratio', value) })),
                            el('p', { className: 'mts-scale-formula' }, n(project.scale.base * 16) + ' px × ' + project.scale.ratio + ' ^ rang'),
                            
                            overrideCount > 0 && el('p', { className: 'mts-help' }, overrideCount + __( ' custom sizes retained. Only linked levels follow the scale.', 'minimal-theme-studio' )),
                            overrideCount > 0 && el(Button, { variant: 'secondary', className: 'mts-link-all', onClick: () => { setNotice(''); setProject((p) => rhythm.resolveScale({ ...p, typography: Object.fromEntries(Object.entries(p.typography).map(([key, item]) => [key, { ...item, scaleLinked: true }])) })); } }, __( 'Link the whole hierarchy', 'minimal-theme-studio' )),
                        el(Panel, { title: __( 'Sizes available in Gutenberg', 'minimal-theme-studio' ), id:'type-presets', className: 'mts-font-presets', nested:true, initialOpen:false },
                                el('table', { className: 'mts-rhythm-table', 'aria-label': __( 'Exported font sizes', 'minimal-theme-studio' ) },
                                    el('tbody', null, rhythm.presetSizes(project).map(([,name,size])=>[name,size*16]).map(([name, pixels]) => el('tr', { key:name }, el('th', { scope:'row' }, name), el('td', null, n(pixels) + ' px'))))),
                                el('p', { className:'mts-help' }, __( 'Small is 87.5% of the base size. Larger sizes follow the H3, H2, and H1 ranks in the selected hierarchy. Custom sizes remain specific to each element.', 'minimal-theme-studio' ))),
                    ),
                    el(Panel, { title: __( 'Spacing between text elements', 'minimal-theme-studio' ), id:'type-rhythm', className: 'mts-relations-section', initialOpen: false },
                            el('p', { className: 'mts-rhythm-mode' }, project.rhythmMode === 'recommended' ? __( 'Recommended', 'minimal-theme-studio' ) : __( 'Custom', 'minimal-theme-studio' )),
                            el('p', { className: 'mts-help', 'aria-live': 'polite' }, project.rhythmMode === 'recommended' ? (project.chart?.id==='atelier'&&project.hierarchy==='airy'?__( 'Airy rhythm: headings sit close to their text, with more space before groups. Follows the grid and line heights.', 'minimal-theme-studio' ):__( 'Follows the grid and line heights automatically. Each heading has its own spacing.', 'minimal-theme-studio' )) : rhythmChanged ? __( 'Typography changed. Your custom spacing is preserved. You can restore the recommended rhythm.', 'minimal-theme-studio' ) : __( 'Your custom spacing is preserved.', 'minimal-theme-studio' )),
                            el('div', { className: 'mts-relation-controls' }, ['body_body','heading_heading'].map((rule) => el(Scrub, { key: rule, label: rhythm.relationLabels[rule], value: Number(project.relations[rule]) * base, suffix: 'px', min: 0, max: base * 32, step: project.grid.linked ? base / 2 : 1, onChange: (pixels) => { setNotice(''); setProject((p) => rhythm.changeRelation(p, rule, rhythm.snapSpace(pixels, p.grid.base, p.grid.linked, false))); } }))),
                            el(Panel, { title: __( 'Current spacing by level', 'minimal-theme-studio' ), className: 'mts-current-rhythm', nested: true },
                                el('table', { className: 'mts-rhythm-table', 'aria-label': __( 'Current spacing by heading', 'minimal-theme-studio' ) },
                                    el('thead', null, el('tr', null, el('th', { scope: 'col' }, __( 'Heading', 'minimal-theme-studio' )), el('th', { scope: 'col' }, __( 'Before', 'minimal-theme-studio' )), el('th', { scope: 'col' }, __( 'After', 'minimal-theme-studio' )))),
                                    el('tbody', null, ['h1','h2','h3','h4','h5','h6'].map((tag) => el('tr', { key: tag }, el('th', { scope: 'row' }, el('button', { type: 'button', className: 'mts-level-link', onClick: () => selectType(tag), title: __( 'Edit ', 'minimal-theme-studio' ) + tag.toUpperCase() }, tag.toUpperCase())), el('td', null, n(rhythm.gapUnits(project, 'body', tag) * base) + ' px'), el('td', null, n(rhythm.gapUnits(project, tag, 'body') * base) + ' px'))))),
                                el('p', { className: 'mts-help' }, __( 'Before follows a paragraph. After precedes a paragraph. Click a level to edit it. The first H1 has no preceding space.', 'minimal-theme-studio' ))),
                            el(Button, { variant: 'secondary', className: 'mts-return-rhythm mts-reset-summary', disabled: busy || !isValid || !rhythm.suggestionsChanged(project), onClick: () => { setNotice(__( 'Recommended rhythm restored for the current typography.', 'minimal-theme-studio' )); setProject((p) => rhythm.applySuggestions(p)); } }, __( 'Restore the recommended rhythm', 'minimal-theme-studio' )))),
                    el('div',{id:'mts-panel-element',role:'tabpanel','aria-labelledby':'mts-tab-element',hidden:settingsTab!=='element',tabIndex:0},
                        designSelected&&el(MTS_DesignUI.Inspector, { key:[designSelected, (previewItem||project.design.canvas.find(c=>c.id===designSelected))?.style||'',designPart].join(':'), project:inspectorProject, setProject:setInspectorProject,quickControl,canRemove:!previewItem,onListType:type=>{const id='demo-type-'+type;changeView('hierarchy');setDesignSelected(id);setDesignPart('label');setDesignState('normal');setDesignIndex(null);setSettingsTab('element');focusDesignExample.current=id;setTimeout(()=>{frame.current?.contentWindow.postMessage({source:'mts-studio',channel:channel.current,type:'focus-design-example',id},'*');},150);}, id:designSelected, state:designState, setState:setDesignState, part:designPart,computed:computed.values,onSource:showSource, setPart:part=>{setDesignPart(part);setDesignIndex(null);setDesignState('normal');}, onRemove:()=>{setProject(p=>({...p,design:{...p.design,canvas:p.design.canvas.filter(c=>c.id!==designSelected)}}));setDesignSelected(null);} }),
                        !designSelected&&el('section',{className:'mts-settings-group mts-native-text-controls','aria-labelledby':'mts-element-title'},el(MTS_InspectorUI.Header,{icon:selected,title:labels[selected],titleId:'mts-element-title',titleControls:previewMode!=='colors'&&el('div', { className: 'mts-element-tabs', role: 'group', 'aria-label': __( 'Element to edit', 'minimal-theme-studio' ) }, Object.keys(labels).map((key) => el('button', { key, type: 'button','aria-label':key==='body'?'P':key.toUpperCase(), 'aria-pressed': key === selected, 'data-override': !project.typography[key].scaleLinked, onClick: () => selectType(key), title: labels[key] + (project.typography[key].scaleLinked ? __( ' · linked to the scale', 'minimal-theme-studio' ) : __( ' · custom size', 'minimal-theme-studio' )) }, window.MTS_Icons?el(MTS_Icons.Icon,{name:key}):key === 'body' ? 'P' : key.toUpperCase())))}),el(MTS_StylesUI.Native, { project, setProject:setDesignProject, selected, index:textIndex,onExampleSelected:selectTextExample }),quickControl,el(MTS_DesignUI.NativeTypography,{key:'typography-'+textStyleKey,project,setProject:setDesignProject,selected:textStyleKey,sourceSelected:selected,computed:computed.values,onSource:showSource}),el(MTS_DesignUI.NativeColors, { key:'colors-'+textStyleKey, project, setProject: setDesignProject, selected:textStyleKey,sourceSelected:selected,computed:computed.values }),el(MTS_EffectsUI.NativeEffects, { key:'effects-'+textStyleKey, project, setProject: setDesignProject, selected:textStyleKey,sourceSelected:selected,computed:computed.values }),!textStyle&&el(Button, { variant:'secondary',className:'mts-reset-summary',disabled:busy||!isValid||!MTS_InspectorUI.elementChanged(project,selected),onClick:()=>{setNotice('');setProject(p=>MTS_InspectorUI.resetElement(p,selected));} }, __( 'Reset this element', 'minimal-theme-studio' ))))))));
    }
    const root = document.getElementById('mts-root');
    if (wp.element.createRoot) wp.element.createRoot(root).render(el(MTS_ProjectsUI.Home,{Editor:App}));
    else wp.element.render(el(MTS_ProjectsUI.Home,{Editor:App}), root);
}());
