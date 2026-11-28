/* Presentation helpers only: resolving an inherited value never writes project data. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const{createElement:el,createContext,useContext,useState,useEffect,useRef}=wp.element,{Button,TextControl,SelectControl}=wp.components;
    const Context=createContext(null);
    const own=(o,k)=>Object.prototype.hasOwnProperty.call(o||{},k)&&o[k]!==null&&o[k]!==undefined;
    function reset(project,key,state,properties){
        const design=project.design,states={...design.styles[key]},props={...states[state]};
        for(const prop of properties)delete props[prop];
        if(Object.keys(props).length)states[state]=props;else delete states[state];
        const styles={...design.styles};if(Object.keys(states).length)styles[key]=states;else delete styles[key];
        return {...project,design:{...design,styles}};
    }
    function chartReset(project,key,state,properties,sourceSelected='body'){
        const ref=window.MTS_CONFIG?.charts?.[project.chart?.id]?.reference;
        if(!ref)return reset(project,key,state,properties);
        const base=key.split('--')[0],source=base==='heading'?sourceSelected:base;
        const baseline={...(ref.styles[key]?.[state]||ref.styles[source]?.[state]||{})};
        if(state==='normal'&&/^(heading|body)--/.test(key)){
            const type=project.typography[sourceSelected]||project.typography.body;
            const rank=sourceSelected==='body'?0:MTS_Rhythm.hierarchyRanks(project)[sourceSelected];
            baseline.font=baseline.font||(sourceSelected==='body'?ref.defaultFont:ref.headingFont);
            baseline.sizeRank=rank;baseline.size=Math.min(6,MTS_Rhythm.scaleSize(project.scale,rank));
            const t={...type,size:baseline.size,lineHeight:sourceSelected==='body'?ref.bodyLine:ref.headingLine};
            baseline.line=MTS_Rhythm.linePixels({...project,typography:{...project.typography,[sourceSelected]:t}},sourceSelected)/(baseline.size*16);
        }
        if(state==='normal'&&ref.alignBodyLeading?.includes(source)&&properties.includes('line'))baseline.line=MTS_Rhythm.linePixels(project,'body')/(project.typography.body.size*16);
        const current={...project.design.styles[key]?.[state]};
        for(const prop of properties){
            if(!Object.hasOwn(baseline,prop)){delete current[prop];continue;}
            let value=JSON.parse(JSON.stringify(baseline[prop]));
            if(window.MTS_GlobalStyles&&MTS_GlobalStyles.role(key,state,prop,value)!==null){delete current[prop];continue;}
            if(typeof value==='string'&&value.startsWith('palette:')&&!project.design.palette.some(c=>c.slug===value.slice(8)))value=window.MTS_CONFIG.charts[project.chart.id].palette.find(c=>c.slug===value.slice(8))?.color||null;
            current[prop]=value;
        }
        return {...project,design:{...project.design,styles:{...project.design.styles,[key]:{...project.design.styles[key],[state]:current}}}};
    }
    function sameValue(a,b){
        if(a===null||a===undefined)return b===null||b===undefined;
        if(typeof a==='number'&&typeof b==='number')return Math.abs(a-b)<=.000001;
        if(a&&b&&typeof a==='object'&&typeof b==='object')return [...new Set([...Object.keys(a),...Object.keys(b)])].every(k=>sameValue(a[k],b[k]));
        return a===b;
    }
    function canReset(ctx,properties){
        const {project,key,state='normal',sourceSelected}=ctx;
        const current=project.design.styles[key]?.[state]||{};
        const reference=chartReset(project,key,state,properties,sourceSelected).design.styles[key]?.[state]||{};
        return properties.some(prop=>prop==='size'&&current.sizeRank!==null&&current.sizeRank!==undefined&&current.sizeRank===reference.sizeRank?false:!sameValue(current[prop],reference[prop]));
    }
    function resetElement(project,key){
        const defaults=window.MTS_CONFIG?.defaults?.typography?.[key];
        if(!defaults)return project;
        const rhythm=window.MTS_Rhythm,ref=window.MTS_CONFIG?.charts?.[project.chart?.id]?.reference;
        const rank=rhythm.hierarchyRanks(project)[key];
        let next=rhythm.resolveScale({...project,typography:{...project.typography,[key]:{...defaults,rank,scaleLinked:true,...(ref?{font:'inherit',lineHeight:key==='body'?ref.bodyLine:ref.headingLine}:{})}}});
        const current=project.design.styles[key]||{},baseline=ref?.styles[key]||{};
        for(const state of new Set([...Object.keys(current),...Object.keys(baseline)])){
            const properties=[...new Set([...Object.keys(current[state]||{}),...Object.keys(baseline[state]||{})])];
            next=chartReset(next,key,state,properties,key);
        }
        // Keep an unspecified style unspecified rather than creating empty overrides.
        const states=Object.fromEntries(Object.entries(next.design.styles[key]||{}).filter(([,props])=>Object.keys(props).length));
        const styles={...next.design.styles};if(Object.keys(states).length)styles[key]=states;else delete styles[key];
        const recommended=rhythm.applySuggestions(next);
        return {...next,design:{...next.design,styles},spacing:{...next.spacing,[key]:recommended.spacing[key]},headingGaps:key==='body'?next.headingGaps:{...next.headingGaps,[key]:recommended.headingGaps[key]}};
    }
    function elementChanged(project,key){
        const next=resetElement(project,key);
        return !sameValue(project.typography[key],next.typography[key])||!sameValue(project.design.styles[key],next.design.styles[key])||!sameValue(project.spacing[key],next.spacing[key])||(key!=='body'&&!sameValue(project.headingGaps[key],next.headingGaps[key]));
    }
    function ResetIcon(){return el('svg',{width:16,height:16,viewBox:'0 0 24 24',fill:'none',stroke:'none','aria-hidden':true,focusable:false},el('path',{d:'M4 10L3.29289 10.7071L2.58579 10L3.29289 9.29289L4 10ZM21 18C21 18.5523 20.5523 19 20 19C19.4477 19 19 18.5523 19 18L21 18ZM8.29289 15.7071L3.29289 10.7071L4.70711 9.29289L9.70711 14.2929L8.29289 15.7071ZM3.29289 9.29289L8.29289 4.29289L9.70711 5.70711L4.70711 10.7071L3.29289 9.29289ZM4 9L14 9L14 11L4 11L4 9ZM21 16L21 18L19 18L19 16L21 16ZM14 9C17.866 9 21 12.134 21 16L19 16C19 13.2386 16.7614 11 14 11L14 9Z',fill:'currentColor',stroke:'none'}));}
    function ResetButton({label,onClick,disabled=false}){
        return el(Button,{variant:'tertiary',className:'mts-inherit-action mts-reset-icon','aria-label':__( 'Reset ', 'minimal-theme-studio' )+label,title:__( 'Reset ', 'minimal-theme-studio' )+label,onClick,disabled},el(ResetIcon));
    }
    function rgb(value){
        if(!value||value==='transparent')return 'transparent';
        const m=value.match(/^rgba?\((\d+)[, ]+(\d+)[, ]+(\d+)(?:[, /]+([\d.]+))?\)$/);if(!m)return value;
        if(m[4]!==undefined&&Number(m[4])===0)return 'transparent';
        return '#'+m.slice(1,4).map(x=>Number(x).toString(16).padStart(2,'0')).join('')+(m[4]!==undefined&&Number(m[4])<1?Math.round(Number(m[4])*255).toString(16).padStart(2,'0'):'');
    }
    function resolve(ctx,prop){
        const{project,key,state='normal',computed={},sourceSelected='body'}=ctx;
        const current=window.MTS_DesignUI.effective(project,key,state),normal=state==='normal'?{}:window.MTS_DesignUI.effective(project,key,'normal');
        if(current[prop]!==undefined&&current[prop]!==null)return current[prop];
        if(normal[prop]!==undefined&&normal[prop]!==null)return normal[prop];
        const type=project.typography[sourceSelected]||project.typography.body;
        const nativeVariant=/^(heading|body)--/.test(key);
        if(nativeVariant){
            const base=project.design.styles[sourceSelected]?.normal||{};
            if(prop==='font')return base.font||(type.font!=='inherit'?type.font:sourceSelected!=='body'&&project.headingFont&&project.headingFont!=='inherit'?project.headingFont:project.defaultFont);
            if(prop==='size')return base.size??type.size;
            if(prop==='line'){
                const pixels=base.line!==undefined?base.line*(base.size??type.size)*16:(window.MTS_Rhythm?MTS_Rhythm.linePixels(project,sourceSelected):type.size*16*type.lineHeight);
                return pixels/((current.size??base.size??type.size)*16);
            }
        }
        if(prop==='font')return project.defaultFont;
        if(prop==='size')return computed.size||type.size;
        if(prop==='line')return computed.line||type.lineHeight;
        if(prop==='weight')return String(computed.weight||(/^h[1-6]$/.test(sourceSelected)?700:400));
        if(prop==='letterSpacing')return computed.letterSpacing||0;
        if(prop==='fontStyle')return computed.fontStyle||'normal';
        if(prop==='textTransform')return computed.textTransform||'none';
        if(prop==='decoration')return computed.decoration||'none';
        if(prop==='text')return computed.text?rgb(computed.text):'palette:contrast';
        if(prop==='indicatorColor')return computed.text?rgb(computed.text):'palette:contrast';
        if(prop==='background')return computed.background?rgb(computed.background):'transparent';
        return undefined;
    }
    function source(ctx,prop){
        const raw=ctx.project.design.styles[ctx.key]?.[ctx.state||'normal'];
        if(own(raw,prop))return __( 'Custom', 'minimal-theme-studio' );
        if(ctx.state&&ctx.state!=='normal')return __( 'Normal state / style reference', 'minimal-theme-studio' );
        if(ctx.key.includes('--'))return __( 'Style reference', 'minimal-theme-studio' );
        if(prop==='font')return window.MTS_DesignUI.effective(ctx.project,ctx.key,ctx.state||'normal').font?__( 'Element reference', 'minimal-theme-studio' ):__( 'Default theme font', 'minimal-theme-studio' );
        return __( 'Theme reference', 'minimal-theme-studio' );
    }
    function Provider({value,children}){return el(Context.Provider,{value},children);}
    function Origin({local,source:from}){return el('span',{className:'mts-value-origin'+(local?' is-local':''),title:(local?__( 'Local', 'minimal-theme-studio' ):__( 'Inherited', 'minimal-theme-studio' ))+(from?' · '+from:''),'aria-label':local?__( 'Custom value', 'minimal-theme-studio' ):__( 'Inherited value', 'minimal-theme-studio' )},local?__( 'Local', 'minimal-theme-studio' ):__( 'Inherited', 'minimal-theme-studio' ));}
    function Field({label,value,local,onCustomize,onReset,resetDisabled=false,source:from,children,help}){
        return el('div',{className:'mts-inherit-field','data-field':label,'data-origin':local?'local':'inherited'},
            el('div',{className:'mts-inherit-heading'},el('span',null,label),el('span',{className:'mts-field-actions'},el(ResetButton,{label,onClick:onReset,disabled:resetDisabled}))),
            el('div',{className:'mts-inherit-control'},children),help);
    }
    const formatNumber=value=>value===null||value===undefined||value===''?'':String(Math.round(Number(value)*100)/100);
    function NumberInput({value,onChange,min,max,nullable=false,...props}){
        const[draft,setDraft]=useState(formatNumber(value)),editing=useRef(false),initial=useRef(''),cancel=useRef(false);
        useEffect(()=>{if(!editing.current)setDraft(formatNumber(value));},[value]);
        function commit(){
            editing.current=false;
            if(cancel.current){cancel.current=false;setDraft(formatNumber(value));return;}
            if(draft===initial.current){setDraft(formatNumber(value));return;}
            const n=Number(draft);
            if(draft===''&&nullable){onChange('');setDraft('');}
            else if(draft!==''&&Number.isFinite(n)&&(min===undefined||n>=min)&&(max===undefined||n<=max)){onChange(String(n));setDraft(formatNumber(n));}
            else setDraft(formatNumber(value));
        }
        return el(TextControl,{...props,type:'number',value:draft,min,max,onFocus:()=>{editing.current=true;initial.current=draft;},onChange:setDraft,onBlur:commit,onKeyDown:e=>{if(e.key==='Enter'){e.preventDefault();e.currentTarget.blur();}if(e.key==='Escape'){cancel.current=true;e.currentTarget.blur();}},__nextHasNoMarginBottom:true});
    }
    function SizePreview({computed={}}){
        const pixels=computed.sizePixels;
        return el('p',{className:'mts-help mts-size-preview'},Number.isFinite(pixels)?__( 'Preview: ', 'minimal-theme-studio' )+new Intl.NumberFormat(document.documentElement.lang || undefined,{maximumFractionDigits:2}).format(pixels)+' px':' ');
    }
    function Property({prop,label,type='number',min,max,step=1,options,suffix,transform,reverse}){
        const ctx=useContext(Context);if(!ctx)return null;
        const local=own(ctx.project.design.styles[ctx.key]?.[ctx.state||'normal'],prop),effective=resolve(ctx,prop);
        const v=local?(transform?transform(effective):effective):'';
        const change=x=>{if(x===''){ctx.update(prop,null);return;}if(type==='number'){const n=Number(x);if(!Number.isFinite(n)||(min!==undefined&&n<min)||(max!==undefined&&n>max))return;ctx.update(prop,reverse?reverse(n):n);}else ctx.update(prop,x);};
        const labelWithUnit=label+(suffix?' ('+suffix+')':'');
        const props={label:labelWithUnit,hideLabelFromVision:true,value:v??'',placeholder:type==='number'&&!local&&Number.isFinite(effective)?formatNumber(transform?transform(effective):effective):undefined,onChange:change,__nextHasNoMarginBottom:true};
        const help=prop==='size'?el(SizePreview,{computed:ctx.computed}):prop==='line'&&Number.isFinite(effective)&&el('p',{className:'mts-help mts-line-result'},__( 'Reference: ', 'minimal-theme-studio' )+formatNumber(effective*(resolve(ctx,'size')||1)*16)+' px'+(Number.isFinite(ctx.computed?.linePixels)?__( ' · Preview: ', 'minimal-theme-studio' )+formatNumber(ctx.computed.linePixels)+' px':''));
        return el(Field,{label:labelWithUnit,help,local,resetDisabled:!canReset(ctx,prop==='size'?['size','sizeRank']:[prop]),source:source(ctx,prop),onCustomize:()=>ctx.update(prop,type==='number'&&Number.isFinite(effective)?Math.max(min??-Infinity,Math.min(max??Infinity,effective)):effective),onReset:()=>ctx.setProject(p=>chartReset(p,ctx.key,ctx.state||'normal',prop==='size'?['size','sizeRank']:[prop],ctx.sourceSelected))},
            options?el(SelectControl,{...props,options:[{value:'',label:__( 'Default', 'minimal-theme-studio' )},...options.filter(o=>o.value!=='')]}):el(NumberInput,{...props,min,max,step,nullable:true}));
    }
    function Color({prop,label,value,onChange,children}){
        const ctx=useContext(Context);if(!ctx)return children;
        const local=own(ctx.project.design.styles[ctx.key]?.[ctx.state||'normal'],prop);
        return el('div',{className:'mts-inherit-color','data-field':label,'data-origin':local?'local':'inherited'},
            el('div',{className:'mts-inherit-heading'},el('span',null,label),el('span',{className:'mts-field-actions'},el(ResetButton,{label,disabled:!canReset(ctx,[prop]),onClick:()=>ctx.setProject(p=>chartReset(p,ctx.key,ctx.state||'normal',[prop],ctx.sourceSelected))}))),children);
    }
    function GroupReference({properties,label}){
        const ctx=useContext(Context);if(!ctx)return null;
        return el(ResetButton,{label,disabled:!canReset(ctx,properties),onClick:()=>ctx.setProject(p=>chartReset(p,ctx.key,ctx.state||'normal',properties,ctx.sourceSelected))});
    }
    function Header({title,titleId,actions,children,icon,titleControls}){
        const heading=el('h2',{id:titleId,className:'mts-inspector-title'},icon&&window.MTS_Icons&&el(MTS_Icons.Icon,{name:icon,size:22}),title);
        return el('section',{className:'mts-target-header'},
            el('div',{className:'mts-target-title-row'},titleControls?el('div',{className:'mts-target-title-with-controls'},heading,titleControls):heading,actions),
            children);
    }
    window.MTS_InspectorUI={Context,Provider,Field,Origin,Property,NumberInput,SizePreview,resetElement,elementChanged,formatNumber,chartReset,ResetIcon,ResetButton,canReset,sameValue,Color,Header,GroupReference,resolve,source,reset,own};
}());
