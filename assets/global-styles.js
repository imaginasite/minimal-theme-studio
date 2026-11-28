/* Shared colour defaults. Empty local fields leave the parent cascade intact. */
(function(root){
'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
const defaults={text:'palette:contrast',heading:null,link:'palette:accent',linkHover:'palette:accent',buttonText:'palette:base',buttonBackground:'palette:accent',surface:'palette:accent-2',fieldBackground:'palette:base',border:'palette:accent-3',focus:'palette:accent',success:'palette:accent-7',error:'palette:accent-8',warning:'palette:accent-9'};
function role(key,state,prop,value){
 const button=key.startsWith('button')||key==='pagination-current',outline=key==='button--outline';
 if(prop==='outlineColor'&&value==='palette:accent')return 'focus';if(prop==='indicatorColor'&&value==='palette:accent')return 'buttonBackground';
 if(prop==='text'){
  if(value==='palette:contrast')return key==='link'&&state==='hover'?'linkHover':'@parent';if(value==='palette:base'&&button&&!outline)return 'buttonText';
  if(value==='palette:accent'){if(button)return 'buttonBackground';if(key==='link')return state==='hover'?'linkHover':'link';if(key.startsWith('navigation')||key.startsWith('pagination'))return 'link';if(['tabs','accordion','form-choice'].includes(key))return 'buttonBackground';}
  if(value==='palette:accent-8')return 'error';if(value==='palette:accent-7')return 'success';if(value==='palette:accent-9')return 'warning';
 }
 if(prop==='background'){if(value==='palette:accent')return 'buttonBackground';if(value==='palette:accent-2')return 'surface';if(value==='palette:base')return 'fieldBackground';}
 if(prop==='borderColor'){if(value==='palette:accent-3')return 'border';if(button&&value==='palette:accent')return 'buttonBackground';}return null;
}
function effective(props,project,key,state='normal'){
 props={...props};const own=project.design.styles[key]?.[state]||{},g={...defaults,...project.globalStyles},reference={...(state==='normal'?root.MTS_DesignUI?.normalDefaults?.(key):{}),...(key==='button--outline'?{text:'palette:accent',background:'transparent',borderColor:'palette:accent'}:{}),...root.MTS_CONFIG?.charts?.[project.chart?.id]?.reference?.styles?.[key]?.[state]};
 if(!key.includes('--')||(key==='button--outline'&&state!=='focus'))for(const prop of ['text','background','borderColor','outlineColor','indicatorColor']){
  if(Object.hasOwn(own,prop)&&own[prop]!==null&&own[prop]!=='')continue;if(Object.hasOwn(own,prop))delete props[prop];if(props[prop]===undefined&&reference[prop]!==undefined&&role(key,state,prop,reference[prop])!==null)props[prop]=reference[prop];const r=state==='focus'&&prop==='outlineColor'?'focus':key==='form-error'&&prop==='text'?'error':role(key,state,prop,props[prop]);if(r!==null){if(r==='@parent'||g[r]===null||g[r]==='')delete props[prop];else props[prop]=g[r];}
 }
 for(const [k,v]of Object.entries(props))if(v===null||v==='')delete props[k];return props;
}
function paletteRole(project,slug){const labels={text:__( 'Text', 'minimal-theme-studio' ),heading:__( 'Headings', 'minimal-theme-studio' ),link:__( 'Links', 'minimal-theme-studio' ),linkHover:__( 'Link hover', 'minimal-theme-studio' ),buttonText:__( 'Button text', 'minimal-theme-studio' ),buttonBackground:__( 'Buttons', 'minimal-theme-studio' ),surface:__( 'Surface', 'minimal-theme-studio' ),fieldBackground:__( 'Fields and panels', 'minimal-theme-studio' ),border:__( 'Border', 'minimal-theme-studio' ),focus:__( 'Focus', 'minimal-theme-studio' ),success:__( 'Success', 'minimal-theme-studio' ),error:__( 'Error', 'minimal-theme-studio' ),warning:__( 'Warning', 'minimal-theme-studio' )},roles=Object.entries({...defaults,...project.globalStyles}).filter(([,value])=>value==='palette:'+slug).map(([key])=>labels[key]);if((project.siteBackground?.color===undefined?'palette:base':project.siteBackground.color)==='palette:'+slug)roles.push(__( 'Background', 'minimal-theme-studio' ));return roles.join(', ')||__( 'Free to use', 'minimal-theme-studio' );}
const api={defaults,role,effective,paletteRole};root.MTS_GlobalStyles=api;if(typeof module!=='undefined')module.exports=api;
if(typeof wp==='undefined')return;const el=wp.element.createElement;
function ColorSelect({label,value,options,palette,onChange}){
 const trigger=wp.element.useRef(null),id=wp.element.useId(),selected=options.find(o=>o.value===(value??''))||options[0];
 const dot=o=>{const color=o.value.startsWith('palette:')?palette.find(c=>'palette:'+c.slug===o.value)?.color:o.value;return o.value?el('span',{className:'mts-select-dot'+(color==='transparent'?' is-transparent':''),style:{backgroundColor:color==='transparent'?undefined:color},'aria-hidden':true}):null;};
 function Choices({onClose}){const list=wp.element.useRef(null);wp.element.useEffect(()=>{list.current?.querySelector('[aria-selected="true"]')?.focus();},[]);return el('div',{ref:list,id,role:'listbox','aria-label':label,className:'mts-color-select-options',onKeyDown:e=>{const nodes=[...list.current.querySelectorAll('[role="option"]')],i=nodes.indexOf(document.activeElement);let next;if(e.key==='ArrowDown')next=(i+1)%nodes.length;if(e.key==='ArrowUp')next=(i-1+nodes.length)%nodes.length;if(e.key==='Home')next=0;if(e.key==='End')next=nodes.length-1;if(next!==undefined){e.preventDefault();nodes[next].focus();}if(e.key==='Escape'){e.preventDefault();e.stopPropagation();onClose();trigger.current?.focus();}}},options.map(o=>el('button',{key:o.value,type:'button',role:'option','data-color-value':o.value,'aria-selected':o.value===(value??''),'aria-label':o.label||__( 'No color', 'minimal-theme-studio' ),className:'mts-color-select-option',onClick:()=>{onChange(o.value);onClose();trigger.current?.focus();}},dot(o),el('span',null,o.label||' '))));}
 return el(wp.components.Dropdown,{className:'mts-color-select-control',popoverProps:{placement:'bottom-end'},renderToggle:({isOpen,onToggle})=>el(wp.components.Button,{ref:trigger,role:'combobox','data-color-value':value??'','aria-label':label,'aria-haspopup':'listbox','aria-controls':isOpen?id:undefined,'aria-expanded':isOpen,className:'mts-color-select',onClick:onToggle,onKeyDown:e=>{if(['ArrowDown','ArrowUp'].includes(e.key)&&!isOpen){e.preventDefault();onToggle();}}},dot(selected),el('span',{className:'mts-color-select-value'},selected.label||' '),el('span',{'aria-hidden':true,className:'mts-color-select-arrow'},'⌄')),renderContent:({onClose})=>el(Choices,{onClose})});
}
api.ColorSelect=ColorSelect;
api.Panel=function({project,setProject,nested=false}){
 const values={...defaults,...project.globalStyles},update=(key,value)=>setProject(p=>({...p,globalStyles:{...defaults,...p.globalStyles,[key]:value}}));
 const labels={text:__( 'Text', 'minimal-theme-studio' ),heading:__( 'Headings', 'minimal-theme-studio' ),link:__( 'Links', 'minimal-theme-studio' ),linkHover:__( 'Link hover', 'minimal-theme-studio' ),buttonText:__( 'Button text', 'minimal-theme-studio' ),buttonBackground:__( 'Button background', 'minimal-theme-studio' ),surface:__( 'Secondary surfaces', 'minimal-theme-studio' ),fieldBackground:__( 'Fields and panels', 'minimal-theme-studio' ),border:__( 'Borders', 'minimal-theme-studio' ),focus:__( 'Keyboard focus', 'minimal-theme-studio' ),success:__( 'Success', 'minimal-theme-studio' ),error:__( 'Error', 'minimal-theme-studio' ),warning:__( 'Warning', 'minimal-theme-studio' )};
 function options(value,background){const out=[{value:'',label:''},...project.design.palette.map(c=>({value:'palette:'+c.slug,label:c.name}))];if(background)out.push({value:'transparent',label:__( 'Transparent', 'minimal-theme-studio' )});if(value&&!out.some(o=>o.value===value))out.push({value,label:value});return out;}
 const field=(key,label,value,onChange,background=false)=>el('div',{key,className:'mts-color-assignment-row'},el('span',{'aria-hidden':true},label),el(ColorSelect,{label,value,options:options(value,background),palette:project.design.palette,onChange:value=>onChange(value||null)}));
 return el(MTS_Panels.Panel,{title:__( 'Color assignments', 'minimal-theme-studio' ),id:'general-color-assignments',nested,initialOpen:false},el('div',{className:'mts-color-assignments'},
 Object.entries(labels).map(([key,label])=>field(key,label,values[key],value=>update(key,value),['buttonBackground','surface','fieldBackground'].includes(key)))));
};
}(typeof window==='undefined'?globalThis:window));
