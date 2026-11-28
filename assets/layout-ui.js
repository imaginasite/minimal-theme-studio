/* global wp */
(function(){
    'use strict';
    const{createElement:el,useState,useEffect}=wp.element;
    const{SelectControl}=wp.components;
    function WidthField({label,units,base,onChange,minUnits=16,icon,displayLabel}){
        const[draft,setDraft]=useState(String(units*base/16));
        useEffect(()=>setDraft(String(units*base/16)),[units,base]);
        const commit=()=>{const value=Number(draft);const next=Math.max(minUnits,Math.round(value*16/base));if(draft!==''&&Number.isFinite(value)&&next>=16&&next<=1024){setDraft(String(next*base/16));onChange(next);}else setDraft(String(units*base/16));};
        return el('label',{className:'mts-layout-width'},el('span',{className:'mts-layout-width-label'},el('span',{className:'mts-label-with-icon'},icon&&window.MTS_Icons&&el(MTS_Icons.Icon,{name:icon,size:18}),displayLabel||label),el('small',{className:'mts-layout-width-pixels',title:'Équivalent de référence : 1 rem = 16 px.'},'≈ '+new Intl.NumberFormat('fr-FR',{maximumFractionDigits:2}).format(units*base)+' px')),el('input',{type:'number',value:draft,step:base/16,min:minUnits*base/16,max:1024*base/16,'aria-label':label,title:'Largeur maximale, limitée par l’espace disponible et les bords du site.',onChange:e=>setDraft(e.target.value),onBlur:commit,onKeyDown:e=>{if(e.key==='Enter')e.currentTarget.blur();}}));
    }
    function LayoutPanel({project,setProject,part='widths'}){
        const l=project.layout,b=project.grid.base,a=MTS_Adaptation.value(project),on=l.fluid||a.content==='follow';
        const fmt=v=>new Intl.NumberFormat('fr-FR',{maximumFractionDigits:2}).format(v);
        const options=[['Très petit',1],['Petit',2],['Moyen',3],['Grand',4],['Très grand',8]].map(([name,value])=>({label:name+' · '+value*b+' px',value:String(value)}));
        function update(key,value){setProject(p=>{const next={...p.layout,[key]:value};if(key==='content'){next.wideMin=Math.max(next.wideMin,value);next.wideMax=Math.max(next.wideMax,next.wideMin);}if(key==='wideMin'){next.wideMin=Math.max(next.content,value);next.wideMax=Math.max(next.wideMax,next.wideMin);}if(key==='wideMax'){next.wideMax=Math.max(value,next.fluid?next.wideMin:next.content);if(!next.fluid)next.wideMin=Math.min(next.wideMin,next.wideMax);}return{...p,layout:next};});}
        function setWidths(mode){setProject(p=>{
            const next=MTS_Adaptation.setOption(p,'content',mode==='both'||mode==='content'?'follow':'stable');
            return {...next,layout:{...p.layout,fluid:mode==='both'||mode==='wide'}};
        });}
        if(part==='spacing')return el(MTS_Panels.Section,{title:'Espacements',className:'mts-layout-spacing'},
            el(SelectControl,{label:'Intervalle général entre blocs',value:String(l.gutter),options,onChange:v=>update('gutter',Number(v)),__nextHasNoMarginBottom:true}),
            el(MTS_Panels.Section,{title:'Marges intérieures du site',className:'mts-site-padding'},el(MTS_EffectsUI.Sides,{group:'padding',label:'Marges intérieures du site · padding',props:{paddingSides:{top:0,right:l.padding,bottom:0,left:l.padding},...l},update,base:b,hideLegend:true})));
        return el('div',{className:'mts-layout-widths'},
            el(WidthField,{icon:'content',label:'Largeur du contenu (rem)',units:l.content,base:b,onChange:v=>update('content',v)}),
            el(WidthField,{icon:'wide',label:'Grande largeur (rem)',units:l.fluid?l.wideMin:l.wideMax,base:b,minUnits:l.content,onChange:v=>update(l.fluid?'wideMin':'wideMax',v)}),
            el('div',{className:'mts-fluid-width-options'},
                el(SelectControl,{label:'Largeurs fluides',value:a.content==='follow'?(l.fluid?'both':'content'):(l.fluid?'wide':'off'),options:[{value:'off',label:'Désactivées'},{value:'both',label:'Contenu et grande largeur'},{value:'content',label:'Contenu uniquement'},{value:'wide',label:'Grande largeur uniquement'}],onChange:setWidths,__nextHasNoMarginBottom:true}),
                on&&a.content==='follow'&&el('p',{className:'mts-help mts-content-width-result'},'Contenu : '+fmt(l.content*b*a.contentMinScale)+' → '+fmt(l.content*b*a.contentMaxScale)+' px'),
                on&&l.fluid&&el(WidthField,{label:'Grande largeur jusqu’à (rem)',displayLabel:'Grande largeur max. (rem)',units:l.wideMax,base:b,minUnits:l.wideMin,onChange:v=>update('wideMax',v)})));
    }
    window.MTS_LayoutUI={LayoutPanel};
}());
