/* global wp */
(function(){
    'use strict';
    const {createElement:el,createContext,useContext,useState,useEffect}=wp.element;
    const Scope=createContext('general'), openedPanels=new Map();
    function Panel({id,title,initialOpen=false,nested=false,onToggle,className='',headerActions,children,...props}){
        const scope=useContext(Scope),key=scope+':'+(id||title);
        const [open,setOpen]=useState(()=>openedPanels.has(key)?openedPanels.get(key):initialOpen);
        useEffect(()=>{if(onToggle)onToggle(open);},[open,onToggle]);
        useEffect(()=>{const reveal=e=>{if((e.detail||[]).includes(id||title)){openedPanels.set(key,true);setOpen(true);}};document.addEventListener('mts-reveal-panels',reveal);return()=>document.removeEventListener('mts-reveal-panels',reveal);},[id,title,key]);
        return el(wp.components.PanelBody,{
            ...props,title,opened:open,'data-mts-panel':id||title,
            className:'mts-panel mts-panel-key-'+String(id||title).toLowerCase().replace(/[^a-z0-9_-]+/g,'-')+(nested?' mts-panel-nested':'')+(className?' '+className:'')+(headerActions?' mts-panel-has-actions':''),
            onToggle:next=>{const value=typeof next==='boolean'?next:!open;openedPanels.set(key,value);setOpen(value);}
        },headerActions?({opened})=>el(wp.element.Fragment,null,el('div',{className:'mts-panel-header-actions'},headerActions),opened&&(typeof children==='function'?children({opened}):children)):children);
    }
    function Section({id,title,className='',children}){
        const uid=wp.element.useId(),heading=id||('mts-inline-'+uid);
        return el('section',{className:'mts-inline-section'+(className?' '+className:''),'aria-labelledby':heading},el('h3',{id:heading,className:'mts-inline-section-title'},title),children);
    }
    function PanelScope({name,children}){return el(Scope.Provider,{value:name},children);}
    window.MTS_Panels={Panel,Section,Scope:PanelScope,reveal(ids){ids.forEach(id=>openedPanels.set('general:'+id,true));document.dispatchEvent(new CustomEvent('mts-reveal-panels',{detail:ids}));}};
}());
