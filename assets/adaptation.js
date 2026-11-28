/* Reference values stay immutable; CSS and the preview use the same bounded scale. */
(function(){
    'use strict';
    const defaults=()=>({profile:'composition',typography:'stable',spacing:'stable',content:'stable',minViewport:400,maxViewport:2000,minScale:1,maxScale:1.125,contentMinScale:1,contentMaxScale:1.125,linkContentTypography:false,forceWordPressTypography:true});
    const profiles={composition:{label:'Composition',typography:'stable',spacing:'stable',content:'stable',description:'La grande largeur peut accueillir des colonnes et des médias. Textes, interlignes, grille et espacements restent stables en rem. La composition des colonnes se fait ensuite dans Gutenberg.'},lecture:{label:'Lecture fluide',typography:'all',spacing:'follow',content:'follow',description:'La largeur de lecture et les textes grandissent progressivement, avec leurs interlignes, la grille et les espacements. Les cinq espacements Gutenberg suivent aussi cette variation. Les tailles et limites restent bornées.'},mixte:{label:'Mixte',typography:'titles',spacing:'follow',content:'stable',description:'Les titres grandissent avec leurs interlignes et les espaces qui les entourent. Paragraphes, composants, grille principale et cinq espacements Gutenberg restent stables. Des repères locaux accompagnent les titres.'}};
    function value(p){const input=p.adaptation||{},a={...defaults(),contentMinScale:input.minScale??1,contentMaxScale:input.maxScale??1.125,...input};if(!Object.hasOwn(input,'linkContentTypography'))a.linkContentTypography=a.profile==='lecture'&&a.typography==='all'&&a.content==='follow'&&a.minScale===a.contentMinScale&&a.maxScale===a.contentMaxScale;return a;}
    function fluid(p,role){const a=value(p);if(role==='reading')return a.content==='follow';return ['space','heading-space'].includes(role)?a.spacing==='follow'&&(a.typography==='all'||role==='heading-space'&&a.typography==='titles'):a.typography==='all'||role==='heading'&&a.typography==='titles';}
    function factor(p,width,role,root=16){if(!fluid(p,role))return 1;const a=value(p);if(role==='reading'){a.minScale=a.contentMinScale;a.maxScale=a.contentMaxScale;}const s=(a.maxScale-a.minScale)/(a.maxViewport-a.minViewport);return Math.max(a.minScale,Math.min(a.maxScale,a.minScale-s*a.minViewport+s*width*16/root));}
    function role(key){return /^(h[1-6]|heading)(--|$)/.test(key)?'heading':'text';}
    function length(rem,p,kind){return !fluid(p,kind)||rem===0?rem+'rem':'calc('+rem+' * var(--wp--custom--adaptation--'+kind+'-unit))';}
    function apply(p,name){return {...p,adaptation:{...defaults(),forceWordPressTypography:value(p).forceWordPressTypography,profile:name,typography:profiles[name].typography,spacing:profiles[name].spacing,content:profiles[name].content,linkContentTypography:name==='lecture'},layout:{...p.layout,fluid:true}};}
    function customized(p){
        const a=value(p),d={...defaults(),profile:a.profile,typography:profiles[a.profile].typography,spacing:profiles[a.profile].spacing,content:profiles[a.profile].content,linkContentTypography:a.profile==='lecture'};
        // Linked reading remains the same behaviour even when its bounded scale is adjusted.
        const keys=a.profile==='lecture'&&a.linkContentTypography?['profile','typography','spacing','content','linkContentTypography']:Object.keys(d).filter(k=>k!=='forceWordPressTypography');
        return keys.some(k=>a[k]!==d[k])||p.layout?.fluid===false;
    }
    function setOption(p,key,v){
        const a={...value(p),[key]:v};
        if(key==='typography')a.spacing=v==='stable'?'stable':'follow';
        if(key==='typography'&&v==='stable'||key==='content'&&v==='stable')a.linkContentTypography=false;
        if(a.linkContentTypography){const paired={minScale:'contentMinScale',maxScale:'contentMaxScale',contentMinScale:'minScale',contentMaxScale:'maxScale'};if(paired[key])a[paired[key]]=v;}
        return {...p,adaptation:a};
    }
    function setLinked(p,linked){
        const a={...value(p),linkContentTypography:linked};
        if(linked){a.contentMinScale=a.minScale;a.contentMaxScale=a.maxScale;a.content='follow';if(a.typography==='stable'){a.typography='all';a.spacing='follow';}}
        return {...p,adaptation:a};
    }
    const api={defaults,profiles,value,fluid,factor,role,length,apply,customized,setOption,setLinked};window.MTS_Adaptation=api;
    if(typeof wp==='undefined'||!wp.components)return;
    const{createElement:el,useState,useEffect}=wp.element,{SelectControl,TextControl,Button}=wp.components;
    function Field({label,value,min,max,step=1,onCommit,hideLabelFromVision=false}){const[draft,set]=useState(String(value));useEffect(()=>set(String(value)),[value]);function commit(){const n=Number(draft);if(draft!==''&&Number.isFinite(n)&&n>=min&&n<=max)onCommit(n);else set(String(value));}return el(TextControl,{label,hideLabelFromVision,type:'number',value:draft,min,max,step,onChange:set,onBlur:commit,onKeyDown:e=>{if(e.key==='Enter')e.currentTarget.blur();},__nextHasNoMarginBottom:true});}
    api.Field=Field;
    function ScaleLink({project,setProject}){
        const a=value(project);if(a.typography==='stable'||a.content!=='follow')return null;
        return el(wp.components.ToggleControl,{label:'Lier les tailles du contenu et de la typographie',checked:a.linkContentTypography,onChange:linked=>setProject(p=>setLinked(p,linked)),__nextHasNoMarginBottom:true});
    }
    api.ScaleLink=ScaleLink;
    function Responsive({project,setProject}){
        const a=value(project),update=(k,v)=>setProject(p=>setOption(p,k,v));
        return el(MTS_Panels.Section,{title:'Adaptation responsive',className:'mts-responsive-controls'},
            el(SelectControl,{label:'Typographie',value:a.typography,options:[{value:'stable',label:'Tailles constantes en rem'},{value:'titles',label:'Titres fluides'},{value:'all',label:'Tous les textes fluides'}],onChange:v=>update('typography',v),__nextHasNoMarginBottom:true}),
            el(SelectControl,{label:'Espacements et rythme',value:a.spacing,disabled:a.typography==='stable',options:[{value:'stable',label:'Stables selon la grille'},{value:'follow',label:'Suivent la typographie'}],onChange:v=>update('spacing',v),__nextHasNoMarginBottom:true}),
            el(ScaleLink,{project,setProject}),
            el(MTS_Panels.Panel,{id:'layout-responsive-advanced',title:'Réglages avancés',nested:true,initialOpen:false},
                el('div',{className:'mts-geometry-pair'},el(Field,{label:'Écran de départ (px)',value:a.minViewport,min:240,max:Math.min(2400,a.maxViewport-160),step:40,onCommit:v=>update('minViewport',v)}),el(Field,{label:'Écran d’arrivée (px)',value:a.maxViewport,min:Math.max(400,a.minViewport+160),max:4000,step:40,onCommit:v=>update('maxViewport',v)})),
                el('p',{className:'mts-help'},'Ces bornes sont communes aux textes et aux largeurs fluides. Au-delà, les valeurs restent à leurs limites.'),
                el('div',{className:'mts-geometry-pair'},
                    el(Field,{label:a.linkContentTypography?'Textes et contenu au départ (%)':'Textes au départ (%)',value:a.minScale*100,min:75,max:100,step:.5,onCommit:v=>update('minScale',v/100)}),
                    el(Field,{label:a.linkContentTypography?'Textes et contenu à l’arrivée (%)':'Textes à l’arrivée (%)',value:a.maxScale*100,min:100,max:150,step:.5,onCommit:v=>update('maxScale',v/100)})),
                !a.linkContentTypography&&a.content==='follow'&&el('div',{className:'mts-geometry-pair'},
                    el(Field,{label:'Contenu au départ (%)',value:a.contentMinScale*100,min:75,max:100,step:.5,onCommit:v=>update('contentMinScale',v/100)}),
                    el(Field,{label:'Contenu à l’arrivée (%)',value:a.contentMaxScale*100,min:100,max:150,step:.5,onCommit:v=>update('contentMaxScale',v/100)})),
                el('p',{className:'mts-help'},'100 % correspond aux tailles de référence. Les textes fluides, y compris les tailles personnalisées, suivent cette progression.'),
                el(wp.components.ToggleControl,{label:'Forcer les typos fluides dans WordPress',help:'Les tailles en px/rem saisies dans Gutenberg suivent cette progression. Sans effet lorsque les tailles sont constantes.',checked:a.forceWordPressTypography,onChange:v=>update('forceWordPressTypography',v),__nextHasNoMarginBottom:true})));
    }
    function Panel({project,setProject,onToggle}){
        const a=value(project),custom=customized(project),profile=profiles[a.profile];
        const labels={composition:'Composition · tailles constantes',lecture:'Lecture fluide · tous les textes',mixte:'Mixte · titres fluides'};
        return el(MTS_Panels.Panel,{title:'Mise en page',id:'general-layout',className:'mts-adaptation-panel',onToggle},
            el(SelectControl,{label:'Profil responsive du thème',help:'Règle ensemble les largeurs, la fluidité des textes et les espacements.',value:custom?'custom':a.profile,options:[...(custom?[{value:'custom',label:'Personnalisé · base '+profile.label,disabled:true}]:[]),...Object.keys(profiles).map(value=>({value,label:labels[value]}))],onChange:name=>{if(profiles[name])setProject(p=>apply(p,name));},__nextHasNoMarginBottom:true}),
            custom&&el(Button,{variant:'secondary',onClick:()=>setProject(p=>apply(p,a.profile))},'Rétablir le profil '+profile.label),
            el(MTS_LayoutUI.LayoutPanel,{project,setProject}),
            el(Responsive,{project,setProject}),
            el(MTS_LayoutUI.LayoutPanel,{project,setProject,part:'spacing'}));
    }
    function Info({project,element='body'}){const a=value(project),kind=role(element),on=fluid(project,kind);return el('p',{className:'mts-help mts-adaptation-info'},'Adaptation générale : '+(customized(project)?'Personnalisée':profiles[a.profile].label)+' · '+(on?'taille et interligne fluides':'taille stable en rem')+'. Les valeurs éditées sont celles de référence (100 %).');}
    function WidthInput({value,onChange}){const[draft,set]=useState(value==='100%'?'':String(parseInt(value,10)));useEffect(()=>set(value==='100%'?'':String(parseInt(value,10))),[value]);function commit(){if(draft===''){onChange('100%');return;}const v=Number(draft);if(Number.isFinite(v)&&v>=240&&v<=4000)onChange(Math.round(v)+'px');else set(value==='100%'?'':String(parseInt(value,10)));}return el(TextControl,{label:'Largeur personnalisée (px)',hideLabelFromVision:true,type:'number',placeholder:'Auto',min:240,max:4000,value:draft,onChange:set,onBlur:commit,onKeyDown:e=>{if(e.key==='Enter')e.currentTarget.blur();},__nextHasNoMarginBottom:true});}
    api.Panel=Panel;api.Info=Info;api.WidthInput=WidthInput;
}());
