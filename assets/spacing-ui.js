/* One spacing entry point for defaults, variants and component parts. */
(function(){
    'use strict';
    const {createElement:el,useContext}=wp.element,{TextControl}=wp.components;
    function Fields(){
        const ctx=useContext(MTS_InspectorUI.Context);if(!ctx)return null;
        const {project,key,state='normal',sourceSelected='body',computed={},setProject}=ctx,flow=computed.flow?.key===key?computed.flow:null;
        const raw=project.design.styles[key]?.[state]||{},unit=raw.marginUnit||'grid',suffix={grid:'× unité',px:'px',rem:'rem',em:'em','%':'%'}[unit]||unit;
        const targets=['before','after'].map(side=>MTS_Flow.target(project,key,state,sourceSelected,flow,side));
        const description=t=>t.blocked?'L’espace avant du bloc suivant est prioritaire.':t.kind==='shared'?MTS_Flow.label(t.previous)+' → '+MTS_Flow.label(t.next)+' · rythme partagé':flow?.internal?'Partie du composant':t.side==='before'&&!flow?.before&&flow&&!flow.isolated?'Début du contenant':t.side==='after'&&!flow?.after&&flow&&!flow.isolated?'Fin du contenant':key.includes('--')?'Ce style':'Cet élément';
        return el('div',{className:'mts-flow-spacing'},el('div',{className:'mts-field-pair'},targets.map(t=>{
            const shared=t.kind==='shared',value=shared?MTS_Rhythm.gapUnits(project,t.previous,t.next):MTS_Flow.sideValue(project,key,state,t.side);
            return el('div',{key:t.side},el(value==='auto'?TextControl:MTS_InspectorUI.NumberInput,{nullable:true,min:shared?0:-256,max:shared?32:256,step:.125,label:(t.side==='before'?'Avant':'Après')+' ('+(shared?'× unité':suffix)+')','aria-label':t.side==='before'?'Espacement avant':'Espacement après',type:'text',inputMode:'decimal',value:value??'',placeholder:!shared&&flow?.gaps?.[t.side]!==undefined?String(Math.round(flow.gaps[t.side]/MTS_Flow.factor(project,unit,flow.metrics)*100)/100):'',onChange:v=>{
                const trimmed=v.trim(),n=trimmed===''?null:trimmed==='auto'&&!shared?'auto':Number(trimmed.replace(',','.'));
                if(n!=='auto'&&n!==null&&(!Number.isFinite(n)||n<(shared?0:-256)||n>(shared?32:256)))return;
                setProject(p=>MTS_Flow.change(p,t,n));
            },__nextHasNoMarginBottom:true}),el('small',{className:'mts-flow-context'},description(t)));
        })),state==='normal'&&MTS_Flow.native(key)&&project.spacing[key]?.override&&el(wp.components.Button,{variant:'tertiary',onClick:()=>setProject(p=>({...p,spacing:{...p.spacing,[key]:{...p.spacing[key],override:false}}}))},'Utiliser les relations entre blocs'));
    }
    function Reference({properties,label}){
        const ctx=useContext(MTS_InspectorUI.Context);if(!ctx)return null;
        const {project,key,state='normal',sourceSelected='body',computed={},setProject}=ctx;
        const shared=['before','after'].map(side=>MTS_Flow.target(project,key,state,sourceSelected,computed.flow,side)).filter(t=>t.kind==='shared');
        const changed=shared.some(t=>MTS_Rhythm.gapUnits(project,t.previous,t.next)!==MTS_Rhythm.recommendedGap(project,t.previous,t.next));
        return el(MTS_InspectorUI.ResetButton,{label,disabled:!changed&&!MTS_InspectorUI.canReset(ctx,properties),onClick:()=>setProject(p=>{
            let next=MTS_InspectorUI.chartReset(p,key,state,properties,sourceSelected);
            for(const t of shared)next=MTS_Flow.change(next,t,null);return next;
        })});
    }
    window.MTS_SpacingUI={Fields,Reference};
}());
