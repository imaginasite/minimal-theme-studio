/* global wp */
(function(){
    'use strict';
    const{createElement:el,useState,useEffect}=wp.element;
    const{Button,SelectControl,TextControl}=wp.components;
    const Panel=MTS_Panels.Panel,cache={};
    function ImageField({label,id,onChange,previewOnly=false}){
        const[,refresh]=useState(0),[error,setError]=useState('');
        const media=cache[id]||window.MTS_CONFIG?.images?.[id];
        useEffect(()=>{setError('');if(id&&!media&&wp.media){const item=wp.media.attachment(id);item.fetch().then(()=>{cache[id]=item.toJSON();refresh(n=>n+1);}).catch(()=>{});}},[id]);
        function choose(){
            const frame=wp.media({title:label,button:{text:'Utiliser cette image'},library:{type:'image'},multiple:false});
            frame.once('close',()=>setTimeout(()=>frame.remove(),0));
            frame.on('open',()=>{if(id)frame.state().get('selection').add(wp.media.attachment(id));});
            frame.on('select',()=>{
                const selected=frame.state()?.get('selection')?.first();if(!selected)return;
                const a=selected.toJSON();if(!a.id)return;
                const limit=a.mime==='image/svg+xml'||/\.svg$/i.test(a.filename||'')?MTS_CONFIG.limits.svgBytes:MTS_CONFIG.limits.imageBytes;if(a.filesizeInBytes>limit){setError('Image trop lourde : 8 Mo maximum, ou 1 Mo pour un SVG.');return;}setError('');cache[a.id]=a;onChange(a.id);
            });frame.open();
        }
        return el('div',{className:'mts-image-field'},el('p',{className:'mts-image-label'},label),
            error&&el('p',{className:'mts-error',role:'alert'},error),media?.url&&el('img',{src:media.sizes?.thumbnail?.url||media.sizes?.medium?.url||media.url,alt:'',className:'mts-image-thumb'}),
            id>0&&el('span',{className:'mts-help'},media?.filename||media?.name||'Image #'+id),
            el('div',{className:'mts-image-actions'},el(Button,{variant:'secondary',onClick:choose},id?'Remplacer l’image':'Choisir une image'),
                id>0&&el(Button,{variant:'tertiary',isDestructive:true,onClick:()=>onChange(0)},'Retirer l’image')),
            el('p',{className:'mts-help'},previewOnly?'Aperçu uniquement. Cette image n’est pas incluse dans le thème exporté.':'Image de la médiathèque WordPress · incluse dans le thème exporté.'));
    }
    function ImageNumber({label,value,min=0,max=256,step=1,onChange}){return el(MTS_InspectorUI.NumberInput,{label,type:'number',value,min,max,step,onChange:v=>{if(v!==''&&Number.isFinite(+v)&&+v>=min&&+v<=max)onChange(+v);},__nextHasNoMarginBottom:true});}
    function Decoration({type,props,update,base}){
        return el(Panel,{title:'Icône et image',initialOpen:false},
            el(ImageField,{label:type==='list'?'Puce personnalisée':'Image décorative',id:props.imageId||0,onChange:v=>update('imageId',v)}),
            props.imageId>0&&el('div',null,
                type!=='list'&&el(SelectControl,{label:'Position de l’icône',value:props.imagePosition||'before',options:[{value:'before',label:'Avant le texte'},{value:'after',label:'Après le texte'}],onChange:v=>update('imagePosition',v),__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-field-pair'},
                    el(ImageNumber,{label:'Taille de l’image (px)',value:props.imageSize??16,min:4,onChange:v=>update('imageSize',v)}),
                    el(ImageNumber,{label:'Distance au texte (× unité)',value:props.imageGap??1,max:8,step:.5,onChange:v=>update('imageGap',v)})),
                el(ImageNumber,{label:'Décalage vertical (px)',value:props.imageOffset??(type==='list'?2:0),min:-128,max:128,onChange:v=>update('imageOffset',v)}),
                el('p',{className:'mts-help'},'Distance liée à la grille · '+base+' px.')));
    }
    function Separator({props,update,base}){
        const mode=props.separatorMode||'line';
        return el(Panel,{title:'Apparence du séparateur',initialOpen:true},
            el(SelectControl,{label:'Type de séparateur',value:mode,options:[{value:'line',label:'Ligne'},{value:'dots',label:'Pointillés'},{value:'image',label:'Image'}],onChange:v=>update('separatorMode',v),__nextHasNoMarginBottom:true}),
            el(ImageNumber,{label:'Largeur (%)',value:props.separatorWidth??25,min:1,max:100,onChange:v=>update('separatorWidth',v)}),
            mode==='line'&&el(ImageNumber,{label:'Épaisseur (px)',value:props.borderWidth??1,max:12,onChange:v=>update('borderWidth',v)}),
            mode==='image'&&el('div',null,
                el(ImageField,{label:'Image du séparateur',id:props.imageId||0,onChange:v=>update('imageId',v)}),
                el(ImageNumber,{label:'Hauteur (× unité)',value:props.separatorHeight??4,min:.5,max:32,step:.5,onChange:v=>update('separatorHeight',v)}),
                el(SelectControl,{label:'Affichage de l’image',value:props.imageFit||'stretch',options:[{value:'contain',label:'Contenir · centrée'},{value:'repeat',label:'Répéter horizontalement'},{value:'stretch',label:'Étirer sur toute la largeur'}],onChange:v=>update('imageFit',v),__nextHasNoMarginBottom:true})),
            el(MTS_Panels.Section,{title:'Espaces autour',nested:true},el('div',{className:'mts-field-pair'},['before','after'].map(key=>el(ImageNumber,{key,label:(key==='before'?'Avant':'Après')+' (× unité)',value:props[key]??2,max:16,step:.5,onChange:v=>update(key,v)})))),
            el('p',{className:'mts-help'},'Une unité = '+base+' px.'));
    }
    window.MTS_ImageUI={Decoration,Separator,ImageField};
}());
