/* global wp */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const{createElement:el,useState}=wp.element;
    const{Button,SelectControl,TextControl,Modal}=wp.components;
    const groupFamilies=['section','card'];
    const compositeFamilies=['tabs','accordion',...groupFamilies];
    const families=['heading','body',...compositeFamilies];
    const defaults=()=>Object.fromEntries(families.map(key=>[key,[]]));
    function baseKeys(family){
        if(groupFamilies.includes(family))return [family,...['headings','text','links','buttons'].map(part=>family+'-'+part)];
        return family==='tabs'?['tabs','tabs-container','tabs-list','tabs-panels','tabs-panel']:family==='accordion'?['accordion','accordion-container','accordion-item','accordion-panel']:[family];
    }
    function collection(d,family,level){if(['list','ordered-list'].includes(family))return(d.listStyles||[]).filter(s=>!!s.ordered===(family==='ordered-list')); if(family==='heading'&&level)return(d.extraStyles?.heading||[]).filter(s=>s.level===level);return ['button','list','separator'].includes(family)?d[family+__( 'Styles', 'minimal-theme-studio' )]||[]:d.extraStyles?.[family]||[];}
    function protectedStyle(family,slug){return family==='button'&&slug==='outline'||family==='separator'&&['wide','dots'].includes(slug);}
    function resolve(project,key,state){
        if(!key.includes('--'))return null;
        for(const family of families)for(const s of collection(project.design,family))for(const base of baseKeys(family)){
            if(key===base+'--'+s.slug){const props={...window.MTS_DesignUI.effective(project,family==='heading'?(s.level||base):base,state),...project.design.styles[key]?.[state]};if(props.sizeRank!==undefined&&props.sizeRank!==null)props.size=Math.min(6,MTS_Rhythm.scaleSize(project.scale,props.sizeRank));return props;}
        }
        return null;
    }
    function remove(project,family,slug){
        if(!slug||protectedStyle(family,slug))return project;
        const d=project.design,keys=baseKeys(family).map(base=>base+'--'+slug);
        const styles=Object.fromEntries(Object.entries(d.styles).filter(([key])=>!keys.includes(key)));
        const canvas=d.canvas.map(c=>c.type===family&&c.style===slug?{...c,style:''}:c);
        const textSelections=Object.fromEntries(Object.entries(d.textSelections||{}).filter(([index,value])=>value!==slug||((window.MTS_CONFIG.textSamples[index]==='body'?'body':'heading')!==family)));
        const next={...d,styles,canvas,textSelections};
        if(['list','ordered-list'].includes(family))next.listStyles=(d.listStyles||[]).filter(s=>s.slug!==slug||!!s.ordered!==(family==='ordered-list'));
        else if(['button','separator'].includes(family))next[family+__( 'Styles', 'minimal-theme-studio' )]=collection(d,family).filter(s=>s.slug!==slug);
        else next.extraStyles={...defaults(),...d.extraStyles,[family]:collection(d,family).filter(s=>s.slug!==slug)};
        return {...project,design:next};
    }
    function Delete({project,setProject,family,slug,onDeleted}){
        if(!slug||protectedStyle(family,slug))return null;
        return el('div',{className:'mts-style-delete'},el(Button,{variant:'tertiary',isDestructive:true,onClick:()=>{setProject(p=>remove(p,family,slug));onDeleted?.();}},__( 'Delete this style', 'minimal-theme-studio' )));
    }
    function Choice({project,setProject,family,value,options,onChange,onAdd,disabled=false,onDeleted,children}){
        return el('section',{className:'mts-style-choice','aria-label':compositeFamilies.includes(family)?__( 'Whole component style', 'minimal-theme-studio' ):__( 'Element style', 'minimal-theme-studio' )},
            el('div',{className:'mts-style-select-row'},el('span',{'aria-hidden':true,title:compositeFamilies.includes(family)?__( 'The style includes all parts of the component.', 'minimal-theme-studio' ):undefined},__( 'Style:', 'minimal-theme-studio' )),el(SelectControl,{label:__( 'Style', 'minimal-theme-studio' ),hideLabelFromVision:true,value:value||'',options,onChange,__nextHasNoMarginBottom:true})),
            el('div',{className:'mts-style-actions'},el(Button,{variant:'tertiary',disabled,onClick:onAdd},__( '+ Add a style', 'minimal-theme-studio' )),el(Delete,{project,setProject,family,slug:value,onDeleted})),children);
    }
    function Manager({project,setProject,family,value,onSelect,sourceKey,onSelected}){
        const[creating,setCreating]=useState(false),[name,setName]=useState(__( 'New style', 'minimal-theme-studio' ));const styles=collection(project.design,family,family==='heading'?sourceKey:null);
        return el(Choice,{project,setProject,family,value,options:[{value:'',label:__( 'Default', 'minimal-theme-studio' )},...styles.map(s=>({value:s.slug,label:s.name}))],onChange:slug=>{const next=onSelect(project,slug);setProject(next);onSelected?.(next,slug);},disabled:styles.length>=16,onAdd:()=>{setName(__( 'New style', 'minimal-theme-studio' ));setCreating(true);}},
            creating&&el(Modal,{title:__( 'Add a style', 'minimal-theme-studio' ),onRequestClose:()=>setCreating(false)},
                el(TextControl,{label:__( 'Style name', 'minimal-theme-studio' ),value:name,onChange:setName,maxLength:60}),
                el(Button,{variant:'primary',disabled:!name.trim(),onClick:()=>{
                    const build=p=>{
                        const group=groupFamilies.includes(family),prefix=group?'style-':'mts-'+family+'-';
                        let i=1;while(collection(p.design,family).some(s=>s.slug===prefix+i))i++;
                        const slug=prefix+i,nextStyles={...p.design.styles};
                        for(const base of group?[]:baseKeys(family)){
                            const current=value?base+'--'+value:base;
                            const states=base===family&&['tabs','accordion'].includes(family)?['normal','hover','active']:['normal'];
                            nextStyles[base+'--'+slug]=Object.fromEntries(states.map(state=>{
                                const type=!value&&['heading','body'].includes(family)?p.typography[sourceKey]:null;
                                const typography=type?{size:type.size,sizeRank:type.scaleLinked?type.rank:null,line:MTS_Rhythm.linePixels(p,sourceKey)/(type.size*16),font:type.font==='inherit'?(family==='heading'&&p.headingFont&&p.headingFont!=='inherit'?p.headingFont:p.defaultFont):type.font}:{};
                                return [state,{...typography,...window.MTS_DesignUI.effective(p,!value&&family==='heading'?sourceKey:current,state)}];
                            }));
                        }
                        const next={...p,design:{...p.design,styles:nextStyles,extraStyles:{...defaults(),...p.design.extraStyles,[family]:[...collection(p.design,family),{slug,name:name.trim(),...(family==='heading'?{level:sourceKey}:{})}]}}};
                        let result=onSelect(next,slug,true);if(['heading','body'].includes(family)&&window.MTS_TextExamples)result=MTS_TextExamples.ensure(result,sourceKey,slug).project;return {project:result,slug};
                    };const result=build(project);setProject(result.project);onSelected?.(result.project,result.slug,true);setCreating(false);
                }},__( 'Create style', 'minimal-theme-studio' ))));
    }
    function Native({project,setProject,selected,index,onExampleSelected}){
        const family=selected==='body'?'body':'heading',value=project.design.textSelections?.[index]||'';
        function select(p,slug,creating=false){if(creating&&slug&&window.MTS_TextExamples)return MTS_TextExamples.ensure(p,selected,slug).project;if(index>=27&&index<=33&&slug&&window.MTS_TextExamples)return MTS_TextExamples.ensure(p,selected,slug).project;const next={...p.design.textSelections};if(slug)next[index]=slug;else delete next[index];return {...p,design:{...p.design,textSelections:next}};}
        return el(Manager,{key:family+'-'+selected,project,setProject,family,value,onSelect:select,sourceKey:selected,onSelected:(p,slug,created)=>{if(((index>=27&&index<=33)||created)&&slug){const item=(p.design.textExamples||[]).find(x=>x.type===selected&&p.design.textSelections?.[x.index]===slug);if(item)onExampleSelected?.(item.index);}}});
    }
    window.MTS_StylesUI={defaults,groupFamilies,compositeFamilies,baseKeys,collection,resolve,remove,Delete,Choice,Manager,Native};
}());
