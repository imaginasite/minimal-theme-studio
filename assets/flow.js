/* Shared preview order and spacing ownership. No DOM or persistence side effects. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => globalThis.MTS_PREVIEW?.translations?.[message]?.[0] ?? message);
    const articleKeys=['text-0','text-1','text-2','text-3','text-4','component-list','text-9','text-5','text-10','component-ordered-list','text-11','component-quote','component-preformatted','component-caption'];
    const native=tag=>/^(body|h[1-6])$/.test(tag||'');
    const label=tag=>({body:__( 'paragraph', 'minimal-theme-studio' ),list:__( 'bulleted list', 'minimal-theme-studio' ),'ordered-list':__( 'numbered list', 'minimal-theme-studio' ),quote:__( 'quote', 'minimal-theme-studio' ),preformatted:'code',caption:__( 'caption', 'minimal-theme-studio' )}[tag]||(/^h[1-6]$/.test(tag||'')?tag.toUpperCase():__( 'component', 'minimal-theme-studio' )));
    const order=project=>{const a=project.design.articleOrder;return Array.isArray(a)&&a.length===articleKeys.length&&new Set(a).size===a.length&&a.every(k=>articleKeys.includes(k))?[...a]:[...articleKeys];};
    function move(project,id,direction){
        if(![-1,1].includes(direction))return project;
        const a=order(project),i=a.indexOf(id),j=i+direction;if(i<0||j<0||j>=a.length)return project;
        [a[i],a[j]]=[a[j],a[i]];return {...project,design:{...project.design,articleOrder:a}};
    }
    function textKey(project,tag,index){const slug=project.design.textSelections?.[index];return slug?(tag==='body'?'body':'heading')+'--'+slug:tag;}
    function sideValue(project,key,state,side){
        const p=project.design.styles[key]?.[state]||{},physical=side==='before'?'top':'bottom';
        if(p.marginSides?.[physical]!==null&&p.marginSides?.[physical]!==undefined)return p.marginSides[physical];
        if(p[side]!==null&&p[side]!==undefined)return p[side]*project.grid.base/factor(project,p.marginUnit||'grid');
        return null;
    }
    function effectiveSide(project,key,state,side,source){
        const own=sideValue(project,key,state,side);if(own!==null||!key.includes('--'))return own;
        const family=key.split('--')[0],base=family==='heading'?source:family;
        return base?sideValue(project,base,state,side):null;
    }
    function factor(project,unit,metrics={}){return unit==='grid'?project.grid.base:unit==='rem'?16:unit==='em'?(metrics.font||16):unit==='%'?(metrics.width||100)/100:1;}
    function target(project,key,state,source,flow,side){
        const current={key,tag:source},context=flow?.key===key&&!flow.internal&&!flow.isolated?flow:null;
        const neighbor=context?context[side]:{key:'body',tag:'body'};
        const local=sideValue(project,key,state,side)!==null;
        const neighborSide=side==='after'?'before':'after',neighborLocal=neighbor&&effectiveSide(project,neighbor.key,'normal',neighborSide,neighbor.tag)!==null;
        const shared=state==='normal'&&native(key)&&!local&&!neighborLocal&&native(neighbor?.tag)&&neighbor.key===neighbor.tag;
        return shared?{kind:'shared',previous:side==='before'?neighbor.tag:current.tag,next:side==='before'?current.tag:neighbor.tag,side,key,state}:{kind:'local',key,state,side,blocked:!!context&&side==='after'&&!!neighborLocal};
    }
    function change(project,t,value){
        if(t.kind==='shared'){
            const r=typeof MTS_Rhythm!=='undefined'?MTS_Rhythm:require('./rhythm.js');
            const units=value===null?r.recommendedGap(project,t.previous,t.next):value;
            return r.changeGap(project,t.previous,t.next,units);
        }
        const p=project.design.styles[t.key]?.[t.state]||{},physical=t.side==='before'?'top':'bottom';
        const sides={...(p.marginSides||{})};sides[physical]=value;
        // An empty edge clears its legacy override as well. Other sides/units stay intact.
        const props={...p,marginSides:sides,marginLinked:false,[t.side]:null};
        return {...project,design:{...project.design,styles:{...project.design.styles,[t.key]:{...project.design.styles[t.key],[t.state]:props}}}};
    }
    const api={articleKeys,native,label,order,move,textKey,sideValue,effectiveSide,factor,target,change};
    if(typeof window!=='undefined')window.MTS_Flow=api;
    if(typeof module!=='undefined'&&module.exports)module.exports=api;
}());
