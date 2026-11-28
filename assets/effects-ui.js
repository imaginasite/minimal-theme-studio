/* global wp */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const {createElement:el,useState,useEffect}=wp.element;
    const {TextControl,TextareaControl,SelectControl,CheckboxControl,Button,Dropdown}=wp.components;
    const PanelBody=MTS_Panels.Panel;
    const sides=['top','right','bottom','left'],labels=[__( 'Top', 'minimal-theme-studio' ),__( 'Right', 'minimal-theme-studio' ),__( 'Bottom', 'minimal-theme-studio' ),__( 'Left', 'minimal-theme-studio' )];
    const shadowDefaults=()=>[
        {slug:'natural',name:__( 'Natural', 'minimal-theme-studio' ),x:6,y:6,blur:9,spread:0,color:'#000000',opacity:20},
        {slug:'deep',name:__( 'Deep', 'minimal-theme-studio' ),x:12,y:12,blur:50,spread:0,color:'#000000',opacity:40},
        {slug:'sharp',name:__( 'Crisp', 'minimal-theme-studio' ),x:6,y:6,blur:0,spread:0,color:'#000000',opacity:20},
        {slug:'outlined',name:__( 'Outline', 'minimal-theme-studio' ),x:6,y:6,blur:0,spread:-3,color:'#ffffff',opacity:100,layers:[{x:6,y:6,blur:0,spread:0,color:'#000000',opacity:100}]},
        {slug:'crisp',name:__( 'Bold contrast', 'minimal-theme-studio' ),x:6,y:6,blur:0,spread:0,color:'#000000',opacity:100}
    ];
    function values(props,group){
        const legacy=group==='padding'
            ?[props.paddingV??props.padding,props.paddingH??props.padding,props.paddingV??props.padding,props.paddingH??props.padding]
            :group==='border'?Array(4).fill(props.borderWidth):[props.before,undefined,props.after,undefined];
        return Object.fromEntries(sides.map((s,i)=>[s,props[group+__( 'Sides', 'minimal-theme-studio' )]&&Object.hasOwn(props[group+__( 'Sides', 'minimal-theme-studio' )],s)?props[group+__( 'Sides', 'minimal-theme-studio' )][s]:legacy[i]??null]));
    }
    function Sides({group,label,props,update,base,hideLegend=false}){
        const corners=group==='radius',keys=corners?['topLeft','topRight','bottomRight','bottomLeft']:sides,names=corners?[__( 'Top left', 'minimal-theme-studio' ),__( 'Top right', 'minimal-theme-studio' ),__( 'Bottom right', 'minimal-theme-studio' ),__( 'Bottom left', 'minimal-theme-studio' )]:labels;
        const v=corners?Object.fromEntries(keys.map(k=>[k,props.radiusCorners?.[k]??props.radius??null])):values(props,group),unit=props[group+__( 'Unit', 'minimal-theme-studio' )]||(['border','radius'].includes(group)?'px':'grid');
        const linked=props[group+'Linked']??keys.every(s=>v[s]===v[keys[0]]);
        const property=corners?'radiusCorners':group+__( 'Sides', 'minimal-theme-studio' );
        function setSide(side,value){const num=value===''?null:group==='margin'&&String(value).trim()==='auto'?'auto':Number(value);if(num!==null&&num!=='auto'&&(!Number.isFinite(num)||num<(group==='margin'?-256:0)||num>(corners?64:256)))return;update(property,linked?Object.fromEntries(keys.map(s=>[s,num])):{...v,[side]:num});}
        function setUnit(next){const factor=u=>u==='grid'?base:u==='rem'?16:1;update(group+__( 'Sides', 'minimal-theme-studio' ),Object.fromEntries(sides.map(s=>[s,v[s]===null||v[s]==='auto'?v[s]:Math.round(v[s]*factor(unit)/factor(next)*1e6)/1e6])));update(group+__( 'Unit', 'minimal-theme-studio' ),next);}
        function toggleLinked(){const checked=!linked;update(group+'Linked',checked);if(checked){const first=keys.map(s=>v[s]).find(x=>x!==null)??null;update(property,Object.fromEntries(keys.map(s=>[s,first])));}}
        return el('fieldset',{className:'mts-sides'},el('legend',{className:hideLegend?'screen-reader-text':undefined},label),
            el('div',{className:'mts-sides-line'+(corners?' mts-radius-line':'')},
                keys.map((side,i)=>el(group==='margin'?TextControl:MTS_InspectorUI.NumberInput,{key:side,label:names[i],...(group==='margin'?{}:{nullable:true}),type:group==='margin'?'text':'number',value:v[side]??'',min:group==='margin'?-256:0,max:corners?64:256,step:unit==='grid'?.5:unit==='rem'?.0625:1,'aria-label':group+' · '+names[i],onChange:value=>setSide(side,value),__nextHasNoMarginBottom:true})),
                !corners&&el(SelectControl,{label:__( 'Unit', 'minimal-theme-studio' ),hideLabelFromVision:true,'aria-label':__( 'Unit ', 'minimal-theme-studio' )+group,value:unit,options:[...(group!=='border'?[{value:'grid',label:'×'+base}]:[]),{value:'px',label:'px'},{value:'rem',label:'rem'}],onChange:setUnit,__nextHasNoMarginBottom:true}),
                el(Button,{variant:'tertiary',className:'mts-link-sides','aria-label':(linked?__( 'Unlink ', 'minimal-theme-studio' ):__( 'Link ', 'minimal-theme-studio' ))+group,'aria-pressed':linked,title:linked?__( 'Unlink sides', 'minimal-theme-studio' ):__( 'Link sides', 'minimal-theme-studio' ),onClick:toggleLinked},linked?el('span',{className:'dashicons dashicons-admin-links','aria-hidden':true}):el('svg',{viewBox:'0 0 512 512',width:18,height:18,fill:'currentColor','aria-hidden':true,focusable:false,className:'mts-unlink-icon'},
                    el('path',{d:'M246 128l39-39a96 96 0 0 1 136 136l-36 42-32-31 36-39a51 51 0 0 0-72-72l-39 34z'}),
                    el('path',{d:'M128 246l-39 39a96 96 0 0 0 136 136l43-36-32-32-39 36a51 51 0 0 1-72-72l34-39z'}),
                    el('path',{d:'M180 146l186 186-32 33-184-188z'})))));
    }
    function ShadowValues({value,onChange,drop=false}){
        const fields=[['x',__( 'Horizontal', 'minimal-theme-studio' ),-128,128],['y',__( 'Vertical', 'minimal-theme-studio' ),-128,128],['blur',__( 'Blur', 'minimal-theme-studio' ),0,192],...(!drop?[['spread',__( 'Spread', 'minimal-theme-studio' ),-64,128]]:[]),['opacity',__( 'Opacity', 'minimal-theme-studio' ),0,100]];
        return el('div',null,el('div',{className:'mts-field-pair'},fields.map(([key,label,min,max])=>el(MTS_InspectorUI.NumberInput,{key,label:label+(key==='opacity'?' (%)':' (px)'),type:'number',min,max,step:1,value:value[key],onChange:v=>{if(v!==''&&Number.isFinite(Number(v))&&Number(v)>=min&&Number(v)<=max)onChange({...value,[key]:Number(v)});},__nextHasNoMarginBottom:true}))),
            el(TextControl,{label:__( 'Shadow color', 'minimal-theme-studio' ),type:'color',value:value.color,onChange:color=>onChange({...value,color}),__nextHasNoMarginBottom:true}));
    }
    function shadowString(s){return [s,...(s.layers||[])].map(v=>v.x+'px '+v.y+'px '+v.blur+'px '+v.spread+'px '+v.color+Math.round(v.opacity/100*255).toString(16).padStart(2,'0')).join(', ');}
    function ShadowTile({shadow,selected,onClick,expanded,edit=false}){
        return el(Button,{className:'mts-shadow-swatch',onClick,'aria-label':(edit?__( 'Edit shadow ', 'minimal-theme-studio' ):__( 'Select shadow ', 'minimal-theme-studio' ))+shadow.name,'aria-pressed':selected,'aria-expanded':expanded,title:shadow.name},
            el('span',{className:'mts-shadow-window','aria-hidden':true},el('span',{className:'mts-shadow-object',style:{boxShadow:shadowString(shadow)}})),
            el('span',{className:'mts-shadow-name'},shadow.name));
    }
    function GlobalShadows({project,setProject,nested=false}){
        const shadows=project.design.shadows||shadowDefaults();
        function update(slug,patch){setProject(p=>({...p,design:{...p.design,shadows:(p.design.shadows||shadowDefaults()).map(s=>s.slug===slug?{...s,...patch}:s)}}));}
        return el(PanelBody,{title:__( 'Theme shadows', 'minimal-theme-studio' ),nested,initialOpen:false},
            el('div',{className:'mts-shadow-grid','aria-label':__( 'Theme shadows', 'minimal-theme-studio' )},shadows.map(s=>el(Dropdown,{key:s.slug,className:'mts-shadow-cell',popoverProps:{placement:'left-start'},
                renderToggle:({isOpen,onToggle})=>el(ShadowTile,{shadow:s,edit:true,onClick:onToggle,expanded:isOpen}),
                renderContent:({onClose})=>el('div',{className:'mts-shadow-editor'},
                    el(ShadowName,{name:s.name,onChange:name=>update(s.slug,{name})}),
                    s.layers?.length>0&&el('p',{className:'mts-help'},__( 'Layer 1', 'minimal-theme-studio' )),
                    el(ShadowValues,{value:s,onChange:patch=>update(s.slug,patch)}),
                    (s.layers||[]).map((layer,index)=>el(PanelBody,{key:index,id:'preset-'+s.slug+'-layer-'+index,title:__( 'Layer ', 'minimal-theme-studio' )+(index+2),nested:true},el(ShadowValues,{value:layer,onChange:patch=>update(s.slug,{layers:s.layers.map((v,i)=>i===index?patch:v)})}))),
                    el(Button,{variant:'tertiary',onClick:onClose},__( 'Close', 'minimal-theme-studio' )))}))),
            el(Button,{variant:'secondary',className:'mts-preset-add',disabled:shadows.length>=12,onClick:()=>setProject(p=>{
                const current=p.design.shadows||shadowDefaults();let index=1;while(current.some(s=>s.slug==='mts-shadow-'+index))index++;
                return {...p,design:{...p.design,shadows:[...current,{...shadowDefaults()[0],slug:'mts-shadow-'+index,name:__( 'Shadow ', 'minimal-theme-studio' )+index}]}};
            })},__( '+ Add a shadow', 'minimal-theme-studio' )));
    }
    function ShadowName({name,onChange}){const[draft,setDraft]=useState(name);useEffect(()=>setDraft(name),[name]);return el(TextControl,{label:__( 'Shadow name', 'minimal-theme-studio' ),value:draft,maxLength:60,onChange:setDraft,onBlur:()=>{if(draft.trim())onChange(draft.trim());else setDraft(name);},__nextHasNoMarginBottom:true});}
    function Shadow({project,props,update}){
        const presets=project.design.shadows||shadowDefaults(),value=props.shadow||'',type=props.shadowType||'box';
        return el(PanelBody,{title:__( 'Drop shadow', 'minimal-theme-studio' ),initialOpen:false},
            el('div',{className:'mts-shadow-modes',role:'group','aria-label':__( 'Shadow mode', 'minimal-theme-studio' )},[['',__( 'Default', 'minimal-theme-studio' )],['none',__( 'None', 'minimal-theme-studio' )],['custom',__( 'Custom', 'minimal-theme-studio' )]].map(([v,name])=>el(Button,{key:v,variant:'tertiary','aria-pressed':value===v,onClick:()=>{update('shadow',v);if(v==='custom'&&!props.shadowCustom)update('shadowCustom',{...shadowDefaults()[0]});}},name))),
            el('div',{className:'mts-shadow-grid','aria-label':__( 'Choose a shadow', 'minimal-theme-studio' )},presets.map(s=>el(ShadowTile,{key:s.slug,shadow:s,selected:value==='shadow:'+s.slug,onClick:()=>update('shadow','shadow:'+s.slug)}))),
            value&&value!=='none'&&el(SelectControl,{label:__( 'Shadow type', 'minimal-theme-studio' ),value:type,options:[{value:'box',label:__( 'Box · box-shadow', 'minimal-theme-studio' )},{value:'drop',label:__( 'Silhouette · drop-shadow', 'minimal-theme-studio' )}],onChange:v=>update('shadowType',v),__nextHasNoMarginBottom:true}),
            value==='custom'&&el(ShadowValues,{drop:type==='drop',value:props.shadowCustom||shadowDefaults()[0],onChange:v=>update('shadowCustom',v)}),
            type==='drop'&&value&&value!=='none'&&el('p',{className:'mts-help'},__( 'Follows the silhouette without spread.', 'minimal-theme-studio' )));
    }
    function AdvancedCSS({props,update}){
        const [draft,setDraft]=useState(props.customCss||'');
        useEffect(()=>setDraft(props.customCss||''),[props.customCss]);
        function valid(css){
            if(css.length>10000||/[<>{}@\\]|url\s*\(|expression\s*\(|javascript\s*:|behavior\s*:|-moz-binding/i.test(css))return false;
            const text=css.replace(/\/\*[\s\S]*?\*\//g,'');
            if(text.includes('/*')||text.includes('*/'))return false;
            const functions=text.replace(/(["']).*?\1/gs,'""').matchAll(/\b([a-z_-][a-z0-9_-]*)\s*\(/gi);
            if([...functions].some(m=>!MTS_CONFIG.cssFunctions.includes(m[1].toLowerCase())))return false;
            return text.split(';').every(s=>{if(!s.trim())return true;const m=s.match(/^\s*(--[a-z0-9_-]+|[a-z-]+)\s*:\s*(.+)\s*$/is);if(!m)return false;let depth=0,quote='';for(const c of m[2]){if(quote){if(c===quote)quote='';continue;}if(c==='"'||c==="'")quote=c;else if(c==='(')depth++;else if(c===')'&&--depth<0)return false;}return depth===0&&!quote;});
        }
        const error=!valid(draft);
        return el(PanelBody,{title:__( 'Advanced CSS', 'minimal-theme-studio' ),initialOpen:false},el(TextareaControl,{label:__( 'CSS declarations for this element', 'minimal-theme-studio' ),className:'mts-css-input',value:draft,rows:6,maxLength:10000,placeholder:'text-wrap: balance;\ntransition: background-color .2s ease;',onChange:v=>{setDraft(v);if(valid(v))update('customCss',v);},help:__( 'Declarations only, without selectors or braces. Can override visual settings.', 'minimal-theme-studio' ),__nextHasNoMarginBottom:true}),
            error&&el('p',{role:'alert',className:'mts-css-error'},__( 'CSS not applied. Complete the declarations. Selectors, at-rules, URLs, and loading functions are unsupported.', 'minimal-theme-studio' )));
    }
    function Boxes({project,props,update,margin=true,spacingChildren}){
        const ColorField=window.MTS_DesignUI.ColorField;
        return el('div',{className:'mts-boxes'},
            el(PanelBody,{title:__( 'Spacing', 'minimal-theme-studio' ),initialOpen:false,headerActions:el(MTS_SpacingUI.Reference,{label:__( 'spacing', 'minimal-theme-studio' ),properties:['padding','paddingH','paddingV','paddingSides','paddingUnit','paddingLinked','marginSides','marginUnit','marginLinked','before','after']})},
                el(MTS_SpacingUI.Fields),spacingChildren,
                el(PanelBody,{title:__( 'Padding · inner spacing', 'minimal-theme-studio' ),nested:true,initialOpen:false,className:'mts-property-section'},el(Sides,{group:'padding',label:__( 'Inner spacing · padding', 'minimal-theme-studio' ),props,update,base:project.grid.base,hideLegend:true})),
                margin&&el(PanelBody,{title:__( 'Detailed margins', 'minimal-theme-studio' ),className:'mts-property-section',nested:true},el(Sides,{group:'margin',label:__( 'Outer spacing · margin', 'minimal-theme-studio' ),props,update,base:project.grid.base,hideLegend:true}))),
                el(PanelBody,{title:__( 'Borders', 'minimal-theme-studio' ),initialOpen:false,headerActions:el(MTS_InspectorUI.GroupReference,{label:__( 'borders', 'minimal-theme-studio' ),properties:['borderWidth','borderSides','borderUnit','borderLinked','borderStyle','borderColor','radius','radiusCorners','radiusLinked']})},el(Sides,{group:'border',label:__( 'Border · width', 'minimal-theme-studio' ),props,update,base:project.grid.base,hideLegend:true}),
                el('div',{className:'mts-geometry-pair'},
                    el(SelectControl,{label:'border-style',value:props.borderStyle||'solid',options:[['solid','solid'],['dashed','dashed'],['dotted','dotted'],['double','double'],['none','none']].map(([value,label])=>({value,label})),onChange:v=>update('borderStyle',v),__nextHasNoMarginBottom:true}),
                    el(ColorField,{label:'border-color',value:props.borderColor,palette:project.design.palette,onChange:v=>update('borderColor',v)})),
                el(Sides,{group:'radius',label:'border-radius (px)',props,update,base:project.grid.base})),
            el(Shadow,{project,props,update}),el(AdvancedCSS,{props,update}));
    }
    function NativeEffects({project,setProject,selected,sourceSelected,computed={}}){
        const props=project.design.styles[selected]?.normal||{};
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[selected]:{...p.design.styles[selected],normal:{...p.design.styles[selected]?.normal,[prop]:value}}}}}));}
        // Explicit CSS margins may override the contextual rhythm.
        return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed}},el(wp.element.Fragment,null,el(MTS_ImageUI.Decoration,{type:'text',props,update,base:project.grid.base}),el(Boxes,{key:selected,project,props,update,margin:true})));
    }
    window.MTS_EffectsUI={shadowDefaults,GlobalShadows,Boxes,NativeEffects,Sides,Shadow,AdvancedCSS};
}());
