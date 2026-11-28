/* global wp */
(function(){
    'use strict';
    const {createElement:el,useState,useEffect}=wp.element;
    const {TextControl,TextareaControl,SelectControl,CheckboxControl,Button,Dropdown}=wp.components;
    const PanelBody=MTS_Panels.Panel;
    const sides=['top','right','bottom','left'],labels=['Top','Right','Bottom','Left'];
    const shadowDefaults=()=>[
        {slug:'natural',name:'Naturelle',x:6,y:6,blur:9,spread:0,color:'#000000',opacity:20},
        {slug:'deep',name:'Profonde',x:12,y:12,blur:50,spread:0,color:'#000000',opacity:40},
        {slug:'sharp',name:'Nette',x:6,y:6,blur:0,spread:0,color:'#000000',opacity:20},
        {slug:'outlined',name:'Contour',x:6,y:6,blur:0,spread:-3,color:'#ffffff',opacity:100,layers:[{x:6,y:6,blur:0,spread:0,color:'#000000',opacity:100}]},
        {slug:'crisp',name:'Franche',x:6,y:6,blur:0,spread:0,color:'#000000',opacity:100}
    ];
    function values(props,group){
        const legacy=group==='padding'
            ?[props.paddingV??props.padding,props.paddingH??props.padding,props.paddingV??props.padding,props.paddingH??props.padding]
            :group==='border'?Array(4).fill(props.borderWidth):[props.before,undefined,props.after,undefined];
        return Object.fromEntries(sides.map((s,i)=>[s,props[group+'Sides']&&Object.hasOwn(props[group+'Sides'],s)?props[group+'Sides'][s]:legacy[i]??null]));
    }
    function Sides({group,label,props,update,base,hideLegend=false}){
        const corners=group==='radius',keys=corners?['topLeft','topRight','bottomRight','bottomLeft']:sides,names=corners?['Top left','Top right','Bottom right','Bottom left']:labels;
        const v=corners?Object.fromEntries(keys.map(k=>[k,props.radiusCorners?.[k]??props.radius??null])):values(props,group),unit=props[group+'Unit']||(['border','radius'].includes(group)?'px':'grid');
        const linked=props[group+'Linked']??keys.every(s=>v[s]===v[keys[0]]);
        const property=corners?'radiusCorners':group+'Sides';
        function setSide(side,value){const num=value===''?null:group==='margin'&&String(value).trim()==='auto'?'auto':Number(value);if(num!==null&&num!=='auto'&&(!Number.isFinite(num)||num<(group==='margin'?-256:0)||num>(corners?64:256)))return;update(property,linked?Object.fromEntries(keys.map(s=>[s,num])):{...v,[side]:num});}
        function setUnit(next){const factor=u=>u==='grid'?base:u==='rem'?16:1;update(group+'Sides',Object.fromEntries(sides.map(s=>[s,v[s]===null||v[s]==='auto'?v[s]:Math.round(v[s]*factor(unit)/factor(next)*1e6)/1e6])));update(group+'Unit',next);}
        function toggleLinked(){const checked=!linked;update(group+'Linked',checked);if(checked){const first=keys.map(s=>v[s]).find(x=>x!==null)??null;update(property,Object.fromEntries(keys.map(s=>[s,first])));}}
        return el('fieldset',{className:'mts-sides'},el('legend',{className:hideLegend?'screen-reader-text':undefined},label),
            el('div',{className:'mts-sides-line'+(corners?' mts-radius-line':'')},
                keys.map((side,i)=>el(group==='margin'?TextControl:MTS_InspectorUI.NumberInput,{key:side,label:names[i],...(group==='margin'?{}:{nullable:true}),type:group==='margin'?'text':'number',value:v[side]??'',min:group==='margin'?-256:0,max:corners?64:256,step:unit==='grid'?.5:unit==='rem'?.0625:1,'aria-label':group+' · '+names[i],onChange:value=>setSide(side,value),__nextHasNoMarginBottom:true})),
                !corners&&el(SelectControl,{label:'Unit',hideLabelFromVision:true,'aria-label':'Unit '+group,value:unit,options:[...(group!=='border'?[{value:'grid',label:'×'+base}]:[]),{value:'px',label:'px'},{value:'rem',label:'rem'}],onChange:setUnit,__nextHasNoMarginBottom:true}),
                el(Button,{variant:'tertiary',className:'mts-link-sides','aria-label':(linked?'Unlink ':'Link ')+group,'aria-pressed':linked,title:linked?'Unlink sides':'Link sides',onClick:toggleLinked},linked?el('span',{className:'dashicons dashicons-admin-links','aria-hidden':true}):el('svg',{viewBox:'0 0 512 512',width:18,height:18,fill:'currentColor','aria-hidden':true,focusable:false,className:'mts-unlink-icon'},
                    el('path',{d:'M246 128l39-39a96 96 0 0 1 136 136l-36 42-32-31 36-39a51 51 0 0 0-72-72l-39 34z'}),
                    el('path',{d:'M128 246l-39 39a96 96 0 0 0 136 136l43-36-32-32-39 36a51 51 0 0 1-72-72l34-39z'}),
                    el('path',{d:'M180 146l186 186-32 33-184-188z'})))));
    }
    function ShadowValues({value,onChange,drop=false}){
        const fields=[['x','Horizontal',-128,128],['y','Vertical',-128,128],['blur','Flou',0,192],...(!drop?[['spread','Étendue',-64,128]]:[]),['opacity','Opacité',0,100]];
        return el('div',null,el('div',{className:'mts-field-pair'},fields.map(([key,label,min,max])=>el(MTS_InspectorUI.NumberInput,{key,label:label+(key==='opacity'?' (%)':' (px)'),type:'number',min,max,step:1,value:value[key],onChange:v=>{if(v!==''&&Number.isFinite(Number(v))&&Number(v)>=min&&Number(v)<=max)onChange({...value,[key]:Number(v)});},__nextHasNoMarginBottom:true}))),
            el(TextControl,{label:'Couleur de l’ombre',type:'color',value:value.color,onChange:color=>onChange({...value,color}),__nextHasNoMarginBottom:true}));
    }
    function shadowString(s){return [s,...(s.layers||[])].map(v=>v.x+'px '+v.y+'px '+v.blur+'px '+v.spread+'px '+v.color+Math.round(v.opacity/100*255).toString(16).padStart(2,'0')).join(', ');}
    function ShadowTile({shadow,selected,onClick,expanded,edit=false}){
        return el(Button,{className:'mts-shadow-swatch',onClick,'aria-label':(edit?'Modifier l’ombre ':'Choisir l’ombre ')+shadow.name,'aria-pressed':selected,'aria-expanded':expanded,title:shadow.name},
            el('span',{className:'mts-shadow-window','aria-hidden':true},el('span',{className:'mts-shadow-object',style:{boxShadow:shadowString(shadow)}})),
            el('span',{className:'mts-shadow-name'},shadow.name));
    }
    function GlobalShadows({project,setProject,nested=false}){
        const shadows=project.design.shadows||shadowDefaults();
        function update(slug,patch){setProject(p=>({...p,design:{...p.design,shadows:(p.design.shadows||shadowDefaults()).map(s=>s.slug===slug?{...s,...patch}:s)}}));}
        return el(PanelBody,{title:'Ombres du thème',nested,initialOpen:false},
            el('div',{className:'mts-shadow-grid','aria-label':'Ombres du thème'},shadows.map(s=>el(Dropdown,{key:s.slug,className:'mts-shadow-cell',popoverProps:{placement:'left-start'},
                renderToggle:({isOpen,onToggle})=>el(ShadowTile,{shadow:s,edit:true,onClick:onToggle,expanded:isOpen}),
                renderContent:({onClose})=>el('div',{className:'mts-shadow-editor'},
                    el(ShadowName,{name:s.name,onChange:name=>update(s.slug,{name})}),
                    s.layers?.length>0&&el('p',{className:'mts-help'},'Couche 1'),
                    el(ShadowValues,{value:s,onChange:patch=>update(s.slug,patch)}),
                    (s.layers||[]).map((layer,index)=>el(PanelBody,{key:index,id:'preset-'+s.slug+'-layer-'+index,title:'Couche '+(index+2),nested:true},el(ShadowValues,{value:layer,onChange:patch=>update(s.slug,{layers:s.layers.map((v,i)=>i===index?patch:v)})}))),
                    el(Button,{variant:'tertiary',onClick:onClose},'Fermer'))}))),
            el(Button,{variant:'secondary',className:'mts-preset-add',disabled:shadows.length>=12,onClick:()=>setProject(p=>{
                const current=p.design.shadows||shadowDefaults();let index=1;while(current.some(s=>s.slug==='mts-shadow-'+index))index++;
                return {...p,design:{...p.design,shadows:[...current,{...shadowDefaults()[0],slug:'mts-shadow-'+index,name:'Ombre '+index}]}};
            })},'+ Ajouter une ombre'));
    }
    function ShadowName({name,onChange}){const[draft,setDraft]=useState(name);useEffect(()=>setDraft(name),[name]);return el(TextControl,{label:'Nom de l’ombre',value:draft,maxLength:60,onChange:setDraft,onBlur:()=>{if(draft.trim())onChange(draft.trim());else setDraft(name);},__nextHasNoMarginBottom:true});}
    function Shadow({project,props,update}){
        const presets=project.design.shadows||shadowDefaults(),value=props.shadow||'',type=props.shadowType||'box';
        return el(PanelBody,{title:'Ombre portée',initialOpen:false},
            el('div',{className:'mts-shadow-modes',role:'group','aria-label':'Mode d’ombre'},[['','Défaut'],['none','Aucune'],['custom','Personnalisée']].map(([v,name])=>el(Button,{key:v,variant:'tertiary','aria-pressed':value===v,onClick:()=>{update('shadow',v);if(v==='custom'&&!props.shadowCustom)update('shadowCustom',{...shadowDefaults()[0]});}},name))),
            el('div',{className:'mts-shadow-grid','aria-label':'Choisir une ombre'},presets.map(s=>el(ShadowTile,{key:s.slug,shadow:s,selected:value==='shadow:'+s.slug,onClick:()=>update('shadow','shadow:'+s.slug)}))),
            value&&value!=='none'&&el(SelectControl,{label:'Type d’ombre',value:type,options:[{value:'box',label:'Boîte · box-shadow'},{value:'drop',label:'Silhouette · drop-shadow'}],onChange:v=>update('shadowType',v),__nextHasNoMarginBottom:true}),
            value==='custom'&&el(ShadowValues,{drop:type==='drop',value:props.shadowCustom||shadowDefaults()[0],onChange:v=>update('shadowCustom',v)}),
            type==='drop'&&value&&value!=='none'&&el('p',{className:'mts-help'},'Suit la silhouette ; sans étendue.'));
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
        return el(PanelBody,{title:'CSS avancé',initialOpen:false},el(TextareaControl,{label:'Déclarations CSS de cet élément',className:'mts-css-input',value:draft,rows:6,maxLength:10000,placeholder:'text-wrap: balance;\ntransition: background-color .2s ease;',onChange:v=>{setDraft(v);if(valid(v))update('customCss',v);},help:'Sans sélecteur ni accolades. Peut remplacer les réglages visuels.',__nextHasNoMarginBottom:true}),
            error&&el('p',{role:'alert',className:'mts-css-error'},'CSS non appliqué : terminer les déclarations. Sélecteurs, règles @, URL et fonctions de chargement non acceptés.'));
    }
    function Boxes({project,props,update,margin=true,spacingChildren}){
        const ColorField=window.MTS_DesignUI.ColorField;
        return el('div',{className:'mts-boxes'},
            el(PanelBody,{title:'Espacements',initialOpen:false,headerActions:el(MTS_SpacingUI.Reference,{label:'les espacements',properties:['padding','paddingH','paddingV','paddingSides','paddingUnit','paddingLinked','marginSides','marginUnit','marginLinked','before','after']})},
                el(MTS_SpacingUI.Fields),spacingChildren,
                el(PanelBody,{title:'Padding · marges internes',nested:true,initialOpen:false,className:'mts-property-section'},el(Sides,{group:'padding',label:'Marge interne · padding',props,update,base:project.grid.base,hideLegend:true})),
                margin&&el(PanelBody,{title:'Marges détaillées',className:'mts-property-section',nested:true},el(Sides,{group:'margin',label:'Marge externe · margin',props,update,base:project.grid.base,hideLegend:true}))),
                el(PanelBody,{title:'Bordures',initialOpen:false,headerActions:el(MTS_InspectorUI.GroupReference,{label:'les bordures',properties:['borderWidth','borderSides','borderUnit','borderLinked','borderStyle','borderColor','radius','radiusCorners','radiusLinked']})},el(Sides,{group:'border',label:'Bordure · épaisseur',props,update,base:project.grid.base,hideLegend:true}),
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
