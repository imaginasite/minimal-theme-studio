/* global wp */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const{createElement:el,useState,useEffect}=wp.element;
    const{Button,SelectControl,TextControl}=wp.components;
    const Panel=MTS_Panels.Panel,cache={};
    function ImageField({label,id,onChange,previewOnly=false}){
        const[,refresh]=useState(0),[error,setError]=useState('');
        const media=cache[id]||window.MTS_CONFIG?.images?.[id];
        useEffect(()=>{setError('');if(id&&!media&&wp.media){const item=wp.media.attachment(id);item.fetch().then(()=>{cache[id]=item.toJSON();refresh(n=>n+1);}).catch(()=>{});}},[id]);
        function choose(){
            const frame=wp.media({title:label,button:{text:__( 'Use this image', 'minimal-theme-studio' )},library:{type:'image'},multiple:false});
            frame.once('close',()=>setTimeout(()=>frame.remove(),0));
            frame.on('open',()=>{if(id)frame.state().get('selection').add(wp.media.attachment(id));});
            frame.on('select',()=>{
                const selected=frame.state()?.get('selection')?.first();if(!selected)return;
                const a=selected.toJSON();if(!a.id)return;
                const limit=a.mime==='image/svg+xml'||/\.svg$/i.test(a.filename||'')?MTS_CONFIG.limits.svgBytes:MTS_CONFIG.limits.imageBytes;if(a.filesizeInBytes>limit){setError(__( 'Image too large. The limit is 8 MB, or 1 MB for SVG.', 'minimal-theme-studio' ));return;}setError('');cache[a.id]=a;onChange(a.id);
            });frame.open();
        }
        return el('div',{className:'mts-image-field'},el('p',{className:'mts-image-label'},label),
            error&&el('p',{className:'mts-error',role:'alert'},error),media?.url&&el('img',{src:media.sizes?.thumbnail?.url||media.sizes?.medium?.url||media.url,alt:'',className:'mts-image-thumb'}),
            id>0&&el('span',{className:'mts-help'},media?.filename||media?.name||__( 'Image #', 'minimal-theme-studio' )+id),
            el('div',{className:'mts-image-actions'},el(Button,{variant:'secondary',onClick:choose},id?__( 'Replace image', 'minimal-theme-studio' ):__( 'Choose an image', 'minimal-theme-studio' )),
                id>0&&el(Button,{variant:'tertiary',isDestructive:true,onClick:()=>onChange(0)},__( 'Remove image', 'minimal-theme-studio' ))),
            el('p',{className:'mts-help'},previewOnly?__( 'Preview only. This image is excluded from the exported theme.', 'minimal-theme-studio' ):__( 'WordPress Media Library image · included in the exported theme.', 'minimal-theme-studio' )));
    }
    function ImageNumber({label,value,min=0,max=256,step=1,onChange}){return el(MTS_InspectorUI.NumberInput,{label,type:'number',value,min,max,step,onChange:v=>{if(v!==''&&Number.isFinite(+v)&&+v>=min&&+v<=max)onChange(+v);},__nextHasNoMarginBottom:true});}
    function Decoration({type,props,update,base}){
        return el(Panel,{title:__( 'Icon and image', 'minimal-theme-studio' ),initialOpen:false},
            el(ImageField,{label:type==='list'?__( 'Custom bullet', 'minimal-theme-studio' ):__( 'Decorative image', 'minimal-theme-studio' ),id:props.imageId||0,onChange:v=>update('imageId',v)}),
            props.imageId>0&&el('div',null,
                type!=='list'&&el(SelectControl,{label:__( 'Icon position', 'minimal-theme-studio' ),value:props.imagePosition||'before',options:[{value:'before',label:__( 'Before text', 'minimal-theme-studio' )},{value:'after',label:__( 'After text', 'minimal-theme-studio' )}],onChange:v=>update('imagePosition',v),__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-field-pair'},
                    el(ImageNumber,{label:__( 'Image size (px)', 'minimal-theme-studio' ),value:props.imageSize??16,min:4,onChange:v=>update('imageSize',v)}),
                    el(ImageNumber,{label:__( 'Distance from text (× unit)', 'minimal-theme-studio' ),value:props.imageGap??1,max:8,step:.5,onChange:v=>update('imageGap',v)})),
                el(ImageNumber,{label:__( 'Vertical offset (px)', 'minimal-theme-studio' ),value:props.imageOffset??(type==='list'?2:0),min:-128,max:128,onChange:v=>update('imageOffset',v)}),
                el('p',{className:'mts-help'},__( 'Grid-linked distance · ', 'minimal-theme-studio' )+base+' px.')));
    }
    function Separator({props,update,base}){
        const mode=props.separatorMode||'line';
        return el(Panel,{title:__( 'Separator appearance', 'minimal-theme-studio' ),initialOpen:true},
            el(SelectControl,{label:__( 'Separator type', 'minimal-theme-studio' ),value:mode,options:[{value:'line',label:__( 'Line', 'minimal-theme-studio' )},{value:'dots',label:__( 'Dotted', 'minimal-theme-studio' )},{value:'image',label:__( 'Image', 'minimal-theme-studio' )}],onChange:v=>update('separatorMode',v),__nextHasNoMarginBottom:true}),
            el(ImageNumber,{label:__( 'Width (%)', 'minimal-theme-studio' ),value:props.separatorWidth??25,min:1,max:100,onChange:v=>update('separatorWidth',v)}),
            mode==='line'&&el(ImageNumber,{label:__( 'Thickness (px)', 'minimal-theme-studio' ),value:props.borderWidth??1,max:12,onChange:v=>update('borderWidth',v)}),
            mode==='image'&&el('div',null,
                el(ImageField,{label:__( 'Separator image', 'minimal-theme-studio' ),id:props.imageId||0,onChange:v=>update('imageId',v)}),
                el(ImageNumber,{label:__( 'Height (× unit)', 'minimal-theme-studio' ),value:props.separatorHeight??4,min:.5,max:32,step:.5,onChange:v=>update('separatorHeight',v)}),
                el(SelectControl,{label:__( 'Image display', 'minimal-theme-studio' ),value:props.imageFit||'stretch',options:[{value:'contain',label:__( 'Contain · centered', 'minimal-theme-studio' )},{value:'repeat',label:__( 'Repeat horizontally', 'minimal-theme-studio' )},{value:'stretch',label:__( 'Stretch to full width', 'minimal-theme-studio' )}],onChange:v=>update('imageFit',v),__nextHasNoMarginBottom:true})),
            el(MTS_Panels.Section,{title:__( 'Surrounding spacing', 'minimal-theme-studio' ),nested:true},el('div',{className:'mts-field-pair'},['before','after'].map(key=>el(ImageNumber,{key,label:(key==='before'?__( 'Before', 'minimal-theme-studio' ):__( 'After', 'minimal-theme-studio' ))+__( ' (× unit)', 'minimal-theme-studio' ),value:props[key]??2,max:16,step:.5,onChange:v=>update(key,v)})))),
            el('p',{className:'mts-help'},__( 'One unit = ', 'minimal-theme-studio' )+base+' px.'));
    }
    window.MTS_ImageUI={Decoration,Separator,ImageField};
}());
