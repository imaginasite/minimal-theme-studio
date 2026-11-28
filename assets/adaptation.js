/* Reference values stay immutable; CSS and the preview use the same bounded scale. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => globalThis.MTS_PREVIEW?.translations?.[message]?.[0] ?? message);
    const defaults=()=>({profile:'composition',typography:'stable',spacing:'stable',content:'stable',minViewport:400,maxViewport:2000,minScale:1,maxScale:1.125,contentMinScale:1,contentMaxScale:1.125,linkContentTypography:false,forceWordPressTypography:true});
    const profiles={composition:{label:__( 'Composition', 'minimal-theme-studio' ),typography:'stable',spacing:'stable',content:'stable',description:__( 'Wide width accommodates columns and media. Text, line heights, grid, and spacing stay fixed in rem. Arrange columns in Gutenberg.', 'minimal-theme-studio' )},lecture:{label:__( 'Fluid reading', 'minimal-theme-studio' ),typography:'all',spacing:'follow',content:'follow',description:__( 'Reading width, text, line heights, grid, and spacing scale together. The five Gutenberg spacing presets also follow the curve. Sizes stay within their bounds.', 'minimal-theme-studio' )},mixte:{label:__( 'Mixed', 'minimal-theme-studio' ),typography:'titles',spacing:'follow',content:'stable',description:__( 'Headings scale with their line height and surrounding spacing. Paragraphs, components, the main grid, and the five Gutenberg spacing presets remain fixed. Headings have local guides.', 'minimal-theme-studio' )}};
    function value(p){const input=p.adaptation||{},a={...defaults(),contentMinScale:input.minScale??1,contentMaxScale:input.maxScale??1.125,...input};if(!Object.hasOwn(input,'linkContentTypography'))a.linkContentTypography=a.profile==='lecture'&&a.typography==='all'&&a.content==='follow'&&a.minScale===a.contentMinScale&&a.maxScale===a.contentMaxScale;return a;}
    function fluid(p,role){const a=value(p);if(role==='reading')return a.content==='follow';return ['space','heading-space'].includes(role)?a.spacing==='follow'&&(a.typography==='all'||role==='heading-space'&&a.typography==='titles'):a.typography==='all'||role==='heading'&&a.typography==='titles';}
    function factor(p,width,role,root=16){if(!fluid(p,role))return 1;const a=value(p);if(role==='reading'){a.minScale=a.contentMinScale;a.maxScale=a.contentMaxScale;}const s=(a.maxScale-a.minScale)/(a.maxViewport-a.minViewport);return Math.max(a.minScale,Math.min(a.maxScale,a.minScale-s*a.minViewport+s*width*16/root));}
    function role(key){return /^(h[1-6]|heading)(--|$)/.test(key)?'heading':'text';}
    function length(rem,p,kind){return !fluid(p,kind)||rem===0?rem+'rem':'calc('+rem+' * var(--wp--custom--adaptation--'+kind+'-unit))';}
    function apply(p,name){return {...p,adaptation:{...defaults(),forceWordPressTypography:value(p).forceWordPressTypography,profile:name,typography:profiles[name].typography,spacing:profiles[name].spacing,content:profiles[name].content,linkContentTypography:name==='lecture'},layout:{...p.layout,fluid:true}};}
    function customized(p){
        const a=value(p),d={...defaults(),profile:a.profile,typography:profiles[a.profile].typography,spacing:profiles[a.profile].spacing,content:profiles[a.profile].content,linkContentTypography:a.profile==='lecture'};
        // Linked reading remains the same behaviour even when its bounded scale is adjusted.
        const keys=a.profile==='lecture'&&a.linkContentTypography?['profile','typography','spacing','content','linkContentTypography']:Object.keys(d).filter(k=>k!=='forceWordPressTypography');
        return keys.some(k=>a[k]!==d[k])||p.layout?.fluid===false;
    }
    function setOption(p,key,v){
        const a={...value(p),[key]:v};
        if(key==='typography')a.spacing=v==='stable'?'stable':'follow';
        if(key==='typography'&&v==='stable'||key==='content'&&v==='stable')a.linkContentTypography=false;
        if(a.linkContentTypography){const paired={minScale:'contentMinScale',maxScale:'contentMaxScale',contentMinScale:'minScale',contentMaxScale:'maxScale'};if(paired[key])a[paired[key]]=v;}
        return {...p,adaptation:a};
    }
    function setLinked(p,linked){
        const a={...value(p),linkContentTypography:linked};
        if(linked){a.contentMinScale=a.minScale;a.contentMaxScale=a.maxScale;a.content='follow';if(a.typography==='stable'){a.typography='all';a.spacing='follow';}}
        return {...p,adaptation:a};
    }
    const api={defaults,profiles,value,fluid,factor,role,length,apply,customized,setOption,setLinked};window.MTS_Adaptation=api;
    if(typeof wp==='undefined'||!wp.components)return;
    const{createElement:el,useState,useEffect}=wp.element,{SelectControl,TextControl,Button}=wp.components;
    function Field({label,value,min,max,step=1,onCommit,hideLabelFromVision=false}){const[draft,set]=useState(String(value));useEffect(()=>set(String(value)),[value]);function commit(){const n=Number(draft);if(draft!==''&&Number.isFinite(n)&&n>=min&&n<=max)onCommit(n);else set(String(value));}return el(TextControl,{label,hideLabelFromVision,type:'number',value:draft,min,max,step,onChange:set,onBlur:commit,onKeyDown:e=>{if(e.key==='Enter')e.currentTarget.blur();},__nextHasNoMarginBottom:true});}
    api.Field=Field;
    function ScaleLink({project,setProject}){
        const a=value(project);if(a.typography==='stable'||a.content!=='follow')return null;
        return el(wp.components.ToggleControl,{label:__( 'Link content and typography scaling', 'minimal-theme-studio' ),checked:a.linkContentTypography,onChange:linked=>setProject(p=>setLinked(p,linked)),__nextHasNoMarginBottom:true});
    }
    api.ScaleLink=ScaleLink;
    function Responsive({project,setProject}){
        const a=value(project),update=(k,v)=>setProject(p=>setOption(p,k,v));
        return el(MTS_Panels.Section,{title:__( 'Responsive scaling', 'minimal-theme-studio' ),className:'mts-responsive-controls'},
            el(SelectControl,{label:__( 'Typography', 'minimal-theme-studio' ),value:a.typography,options:[{value:'stable',label:__( 'Fixed sizes in rem', 'minimal-theme-studio' )},{value:'titles',label:__( 'Fluid headings', 'minimal-theme-studio' )},{value:'all',label:__( 'All text fluid', 'minimal-theme-studio' )}],onChange:v=>update('typography',v),__nextHasNoMarginBottom:true}),
            el(SelectControl,{label:__( 'Spacing and rhythm', 'minimal-theme-studio' ),value:a.spacing,disabled:a.typography==='stable',options:[{value:'stable',label:__( 'Fixed to the grid', 'minimal-theme-studio' )},{value:'follow',label:__( 'Follow typography', 'minimal-theme-studio' )}],onChange:v=>update('spacing',v),__nextHasNoMarginBottom:true}),
            el(ScaleLink,{project,setProject}),
            el(MTS_Panels.Panel,{id:'layout-responsive-advanced',title:__( 'Advanced settings', 'minimal-theme-studio' ),nested:true,initialOpen:false},
                el('div',{className:'mts-geometry-pair'},el(Field,{label:__( 'Starting viewport (px)', 'minimal-theme-studio' ),value:a.minViewport,min:240,max:Math.min(2400,a.maxViewport-160),step:40,onCommit:v=>update('minViewport',v)}),el(Field,{label:__( 'Ending viewport (px)', 'minimal-theme-studio' ),value:a.maxViewport,min:Math.max(400,a.minViewport+160),max:4000,step:40,onCommit:v=>update('maxViewport',v)})),
                el('p',{className:'mts-help'},__( 'Fluid text and widths share these limits. Values stay at their bounds beyond them.', 'minimal-theme-studio' )),
                el('div',{className:'mts-geometry-pair'},
                    el(Field,{label:a.linkContentTypography?__( 'Starting text and content scale (%)', 'minimal-theme-studio' ):__( 'Starting text scale (%)', 'minimal-theme-studio' ),value:a.minScale*100,min:75,max:100,step:.5,onCommit:v=>update('minScale',v/100)}),
                    el(Field,{label:a.linkContentTypography?__( 'Ending text and content scale (%)', 'minimal-theme-studio' ):__( 'Ending text scale (%)', 'minimal-theme-studio' ),value:a.maxScale*100,min:100,max:150,step:.5,onCommit:v=>update('maxScale',v/100)})),
                !a.linkContentTypography&&a.content==='follow'&&el('div',{className:'mts-geometry-pair'},
                    el(Field,{label:__( 'Starting content scale (%)', 'minimal-theme-studio' ),value:a.contentMinScale*100,min:75,max:100,step:.5,onCommit:v=>update('contentMinScale',v/100)}),
                    el(Field,{label:__( 'Ending content scale (%)', 'minimal-theme-studio' ),value:a.contentMaxScale*100,min:100,max:150,step:.5,onCommit:v=>update('contentMaxScale',v/100)})),
                el('p',{className:'mts-help'},__( '100% represents the reference sizes. Fluid text, including custom sizes, follows this curve.', 'minimal-theme-studio' )),
                el(wp.components.ToggleControl,{label:__( 'Force fluid typography in WordPress', 'minimal-theme-studio' ),help:__( 'Sizes entered in px or rem in Gutenberg follow this curve. Fixed sizes are unaffected.', 'minimal-theme-studio' ),checked:a.forceWordPressTypography,onChange:v=>update('forceWordPressTypography',v),__nextHasNoMarginBottom:true})));
    }
    function Panel({project,setProject,onToggle}){
        const a=value(project),custom=customized(project),profile=profiles[a.profile];
        const labels={composition:__( 'Composition · fixed sizes', 'minimal-theme-studio' ),lecture:__( 'Fluid reading · all text', 'minimal-theme-studio' ),mixte:__( 'Mixed · fluid headings', 'minimal-theme-studio' )};
        return el(MTS_Panels.Panel,{title:__( 'Layout', 'minimal-theme-studio' ),id:'general-layout',className:'mts-adaptation-panel',onToggle},
            el(SelectControl,{label:__( 'Theme responsive profile', 'minimal-theme-studio' ),help:__( 'Controls widths, fluid text, and spacing together.', 'minimal-theme-studio' ),value:custom?'custom':a.profile,options:[...(custom?[{value:'custom',label:__( 'Custom · base ', 'minimal-theme-studio' )+profile.label,disabled:true}]:[]),...Object.keys(profiles).map(value=>({value,label:labels[value]}))],onChange:name=>{if(profiles[name])setProject(p=>apply(p,name));},__nextHasNoMarginBottom:true}),
            custom&&el(Button,{variant:'secondary',onClick:()=>setProject(p=>apply(p,a.profile))},__( 'Restore profile ', 'minimal-theme-studio' )+profile.label),
            el(MTS_LayoutUI.LayoutPanel,{project,setProject}),
            el(Responsive,{project,setProject}),
            el(MTS_LayoutUI.LayoutPanel,{project,setProject,part:'spacing'}));
    }
    function Info({project,element='body'}){const a=value(project),kind=role(element),on=fluid(project,kind);return el('p',{className:'mts-help mts-adaptation-info'},__( 'General responsiveness: ', 'minimal-theme-studio' )+(customized(project)?__( 'Custom', 'minimal-theme-studio' ):profiles[a.profile].label)+' · '+(on?__( 'fluid size and line height', 'minimal-theme-studio' ):__( 'fixed size in rem', 'minimal-theme-studio' ))+__( '. The edited values are the reference values (100%).', 'minimal-theme-studio' ));}
    function WidthInput({value,onChange}){const[draft,set]=useState(value==='100%'?'':String(parseInt(value,10)));useEffect(()=>set(value==='100%'?'':String(parseInt(value,10))),[value]);function commit(){if(draft===''){onChange('100%');return;}const v=Number(draft);if(Number.isFinite(v)&&v>=240&&v<=4000)onChange(Math.round(v)+'px');else set(value==='100%'?'':String(parseInt(value,10)));}return el(TextControl,{label:__( 'Custom width (px)', 'minimal-theme-studio' ),hideLabelFromVision:true,type:'number',placeholder:__( 'Auto', 'minimal-theme-studio' ),min:240,max:4000,value:draft,onChange:set,onBlur:commit,onKeyDown:e=>{if(e.key==='Enter')e.currentTarget.blur();},__nextHasNoMarginBottom:true});}
    api.Panel=Panel;api.Info=Info;api.WidthInput=WidthInput;
}());
