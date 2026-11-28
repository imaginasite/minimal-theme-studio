/* Editor preview only: saved block attributes and font-size fields remain reference values. */
(function(root){
'use strict';
const heading=name=>['core/heading','core/post-title','core/site-title','heading','h1','h2','h3','h4','h5','h6'].includes(name);
function value(size,name,c){
 if(!c?.forceWordPressTypography||!(c.typography==='all'||c.typography==='titles'&&heading(name)))return size;
 const m=typeof size==='string'&&size.trim().match(/^(\d+(?:\.\d*)?|\.\d+)(px|rem)$/i);if(!m)return size;
 const reference=Number(m[1])/(m[2].toLowerCase()==='px'?16:1),min=Number(c.minScale??1),max=Number(c.maxScale??1.125),start=Number(c.minViewport??400),end=Number(c.maxViewport??2000);
 if(![reference,min,max,start,end].every(Number.isFinite)||!(reference>0&&min>0&&max>=min&&end>start))return size;
 const slope=(max-min)/(end-start),n=v=>Number(v.toFixed(8));
 return `clamp(${n(reference*min)}rem, calc(${n(reference*(min-slope*start))}rem + ${n(reference*slope*1600)}vw), ${n(reference*max)}rem)`;
}
function size(attrs,presets){if(attrs.fitText)return null;if(attrs.fontSize){const items=Array.isArray(presets)?presets:Object.values(presets||{}).flat();return items.slice().reverse().find(p=>p.slug===attrs.fontSize)?.size??null;}return attrs.style?.typography?.fontSize??null;}
const api={value,size,heading};if(typeof module!=='undefined')module.exports=api;
if(!root.wp?.blockEditor?.useStyleOverride)return;
const {wp}=root,el=wp.element.createElement;
wp.hooks.addFilter('editor.BlockListBlock','mts/fluid-typography',wp.compose.createHigherOrderComponent(Block=>function FluidTypography(props){
 const [setting,presets]=wp.blockEditor.useSettings('custom.studioFluidTypography','typography.fontSizes'),c=setting||root.MTS_THEME_FLUID_TYPOGRAPHY,raw=size(props.attributes||{},presets),fluid=value(raw,props.name,c),supported=wp.blocks.hasBlockSupport(props.name,'typography.fontSize',false);
 let css='';if(supported&&fluid!==raw&&/^[a-zA-Z0-9-]+$/.test(props.clientId)){
  const selector='#block-'+props.clientId,target=props.name==='core/button'?selector+' .wp-block-button__link':selector;
  css=target+'{font-size:'+fluid+' !important;}';
 }
 wp.blockEditor.useStyleOverride({id:'mts-fluid-'+props.clientId,css});
 return el(Block,props);
},'MTSFluidTypography'));
}(typeof window==='undefined'?globalThis:window));
