/* Visual enhancement only: native WordPress owns state, focus and keyboard behaviour. */
(function(){
    'use strict';
    if(window.MTS_THEME_MOTION)return;
    window.MTS_THEME_MOTION=true;
    const preference=window.matchMedia('(prefers-reduced-motion: reduce)'),records=new WeakMap(),active=new Set();
    const selector='.wp-block-accordion-panel,.wp-block-tab-panel';
    const duration=220,easing='cubic-bezier(.2,.7,.2,1)';
    function open(node){return !node.hasAttribute('hidden');}
    function clean(record){record.animation?.cancel();record.animation=null;record.ghost?.remove();record.ghost=null;active.delete(record);}
    function cache(node){if(!records.has(node))records.set(node,{open:open(node),animation:null,ghost:null});}
    function scan(root){if(root.nodeType!==1)return;if(root.closest('[data-mts-motion-ghost]'))return;if(root.matches(selector))cache(root);root.querySelectorAll(selector).forEach(node=>{if(!node.closest('[data-mts-motion-ghost]'))cache(node);});}
    function animate(node,record){
        const expanded=open(node);if(record.open===expanded)return;record.open=expanded;clean(record);
        if(preference.matches||!node.animate||!node.isConnected)return;
        const accordion=node.classList.contains('wp-block-accordion-panel');
        if(!expanded&&!accordion)return;
        let target=node,frames;
        if(expanded){
            const css=getComputedStyle(node),height=node.getBoundingClientRect().height;
            if(!height)return;
            frames=accordion?[
                {height:'0px',paddingTop:'0px',paddingBottom:'0px',marginTop:'0px',marginBottom:'0px',opacity:0,overflow:'hidden',boxSizing:'border-box'},
                {height:height+'px',paddingTop:css.paddingTop,paddingBottom:css.paddingBottom,marginTop:css.marginTop,marginBottom:css.marginBottom,opacity:1,overflow:'hidden',boxSizing:'border-box'}
            ]:[{opacity:0,transform:'translateY(4px)'},{opacity:1,transform:'translateY(0)'}];
        }else{
            // Keep the real closed panel hidden/inaccessible; animate an inert visual copy.
            const ghost=document.createElement('div'),copy=node.cloneNode(true);
            ghost.dataset.mtsMotionGhost='';ghost.setAttribute('aria-hidden','true');ghost.inert=true;ghost.style.cssText='overflow:hidden;pointer-events:none;';
            [copy,...copy.querySelectorAll('*')].forEach(el=>{for(const attr of [...el.attributes])if(attr.name==='id'||attr.name==='hidden'||attr.name==='autofocus'||attr.name.startsWith('data-wp-'))el.removeAttribute(attr.name);if(el.matches('input,select,textarea,button'))el.disabled=true;if(el.matches('audio,video')){el.removeAttribute('autoplay');el.muted=true;}});
            ghost.append(copy);node.after(ghost);record.ghost=ghost;target=ghost;
            const height=ghost.getBoundingClientRect().height;if(!height){clean(record);return;}
            frames=[{height:height+'px',opacity:1},{height:'0px',opacity:0}];
        }
        const animation=target.animate(frames,{duration,easing});record.animation=animation;active.add(record);
        const finish=()=>{if(record.animation===animation)clean(record);};animation.onfinish=finish;animation.oncancel=()=>{if(record.animation===animation){record.animation=null;record.ghost?.remove();record.ghost=null;active.delete(record);}};
    }
    function init(){
        scan(document.body);
        new MutationObserver(mutations=>{
            const changed=new Set();for(const m of mutations){if(m.type==='childList'){m.addedNodes.forEach(scan);continue;}const node=m.target;if(node.matches(selector)&&!node.closest('[data-mts-motion-ghost]')){cache(node);changed.add(node);}}
            changed.forEach(node=>animate(node,records.get(node)));
            for(const record of active)if(record.ghost&&!record.ghost.isConnected)clean(record);
        }).observe(document.body,{subtree:true,childList:true,attributes:true,attributeFilter:['hidden']});
        preference.addEventListener?.('change',()=>{if(preference.matches)for(const record of [...active])clean(record);});
    }
    if(document.readyState==='loading')document.addEventListener('DOMContentLoaded',init,{once:true});else init();
}());
