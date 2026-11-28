/* Preview-only text examples. Fixed slots keep saved selections stable. */
(function(root){
    'use strict';
    const types=['h1','h2','h3','h4','h5','h6','body'],MAX=40;
    function nextOrder(project){return Math.max(Date.now(),...([...(project.design.textExamples||[]),...(project.design.canvas||[])].map(item=>(Number.isFinite(item.order)?item.order:0)+1)));}
    function add(project,type,slug=''){
        const items=project.design.textExamples||[];if(!types.includes(type)||items.length>=MAX)return {project,index:null};
        const used=new Set(items.map(x=>x.index));let index=44+types.indexOf(type)*MAX;while(used.has(index))index++;
        const selections={...project.design.textSelections};if(slug)selections[index]=slug;
        return {index,project:{...project,design:{...project.design,textExamples:[...items,{index,type,order:nextOrder(project)}],textSelections:selections}}};
    }
    function ensure(project,type,slug){const existing=(project.design.textExamples||[]).find(x=>x.type===type&&project.design.textSelections?.[x.index]===slug);return existing?{project,index:existing.index}:add(project,type,slug);}
    function remove(project,index){return {...project,design:{...project.design,textExamples:(project.design.textExamples||[]).filter(x=>x.index!==index),textSelections:Object.fromEntries(Object.entries(project.design.textSelections||{}).filter(([id])=>Number(id)!==index))}};}
    const api={types,MAX,nextOrder,add,ensure,remove};root.MTS_TextExamples=api;
    if(typeof module!=='undefined'&&module.exports)module.exports=api;
    if(typeof wp==='undefined')return;
    const el=wp.element.createElement;
    api.Menu=function({onAdd,disabled,position='bottom'}){
        const control=(type,title)=>({icon:root.MTS_Icons?el(root.MTS_Icons.Icon,{name:type}):undefined,title,onClick:()=>onAdd(type)});
        return el(wp.components.DropdownMenu,{icon:null,label:'Ajouter un texte à la grille en '+(position==='top'?'haut':'bas'),text:'+ Ajouter à la grille',toggleProps:{title:'Ajouter un texte à la planche'},className:'mts-add-menu',disabled,controls:[
            types.filter(type=>type!=='body').map(type=>control(type,'Titre '+type.toUpperCase())),
            Object.entries({body:'Paragraphe',list:'Liste',quote:'Citation',preformatted:'Code préformaté',caption:'Légende'}).map(([type,title])=>control(type,title))
        ]});
    };

}(typeof window==='undefined'?globalThis:window));
