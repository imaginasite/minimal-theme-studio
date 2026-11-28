/* global wp */
(function () {
    'use strict';
    const { createElement: el, useState, useContext, useEffect, useRef } = wp.element;
    const { Button, TextControl, SelectControl, Dropdown, DropdownMenu, ColorPicker, Modal, ToggleControl } = wp.components;
    const PanelBody=MTS_Panels.Panel,PaletteContext=wp.element.createContext(null);
    function PreviewDismiss({onClose,children}){
        const close=useRef(onClose);close.current=onClose;
        useEffect(()=>{const dismiss=()=>close.current();document.addEventListener('mts-preview-selection',dismiss);return()=>document.removeEventListener('mts-preview-selection',dismiss);},[]);
        return children;
    }
    const names = { link:'Lien', button:'Bouton', tabs:'Onglets', accordion:'Accordéon', list:'Liste', 'ordered-list':'Liste',separator:'Séparateur',quote:'Citation',preformatted:'Code préformaté',caption:'Légende',form:'Formulaire',image:'Image et figure',table:'Tableau',navigation:'Navigation',pagination:'Pagination' };
    const markers = [{value:'disc',label:'Puces rondes'},{value:'circle',label:'Cercles'},{value:'square',label:'Carrés'},{value:'decimal',label:'Numéros'},{value:'arrow',label:'Flèches →'},{value:'check',label:'Checklist ✓'},{value:'dash',label:'Tirets'},{value:'none',label:'Sans puces'},{value:'image',label:'Image personnalisée'}];
    const defaults = () => ({palette:[{slug:'base',name:'Base',color:'#ffffff'},{slug:'contrast',name:'Contrast',color:'#1d2327'},{slug:'accent',name:'Accent 1',color:'#2271b1'},{slug:'accent-2',name:'Accent 2',color:'#f0f0f1'},{slug:'accent-3',name:'Accent 3',color:'#d5d9de'},{slug:'accent-7',name:'Accent 7',color:'#26714b'},{slug:'accent-8',name:'Accent 8',color:'#b43843'},{slug:'accent-9',name:'Accent 9',color:'#986400'}],shadows:MTS_EffectsUI.shadowDefaults(),styles:{},extraStyles:MTS_StylesUI.defaults(),textSelections:{},articleOrder:[],separatorStyles:[{slug:'wide',name:'Large'},{slug:'dots',name:'Pointillés'}],buttonStyles:[{slug:'outline',name:'Contour'}],listStyles:[],canvas:[]});
    const parts = {
        navigation:[['label','Liens du menu'],['submenu','Sous-menu'],['overlay','Menu mobile'],['container','Conteneur']],
        pagination:[['label','Liens et numéros'],['current','Page courante'],['container','Conteneur']],
        quote:[['label','Texte'],['signature','Signature']],
        image:[['label','Image'],['figure','Figure'],['caption','Légende']],
        table:[['label','Cellules'],['header','En-tête'],['stripe','Lignes alternées'],['container','Conteneur'],['caption','Légende']],
        form:[['label','Champs'],['labels','Labels'],['help','Aides'],['placeholder','Placeholder'],['choice','Cases et radios'],['group','Groupes'],['error','Messages d’erreur'],['submit','Bouton d’envoi']],
        tabs:[['label','Onglet'],['list','Barre des onglets'],['panel','Panneau de contenu'],['panels','Zone des panneaux'],['container','Conteneur général']],
        accordion:[['label','Titre'],['panel','Panneau de contenu'],['item','Élément : titre + panneau'],['container','Conteneur général']]
    };
    const formDefaults=(key,state='normal')=>state==='invalid'&&key==='form'?{borderColor:'#b32d2e'}:['disabled','readonly'].includes(state)&&key==='form'?{background:'palette:accent-2'}:state!=='normal'?{}:({'form-label':{weight:'500',line:1.5,after:.5},'form-help':{size:.875,line:1.5,text:'palette:contrast',before:.5},'form-choice':{text:'palette:accent',size:1.125},'form-group':{gap:2,borderWidth:0,padding:0,before:0,after:2},'form-error':{size:.875,line:1.5,text:'#b32d2e',before:.5}}[key]||{});
    const normalDefaults = key => key==='ordered-list'?{indent:3,gap:1,marker:'decimal'}: ['navigation-container','pagination-container'].includes(key)?{gap:key==='navigation-container'?2:1,before:2,after:2}:key==='navigation-submenu'?{background:'palette:base',text:'palette:contrast',padding:1,borderWidth:1,borderColor:'palette:accent-3'}:key==='navigation-overlay'?{background:'palette:base',text:'palette:contrast',padding:4}:key==='pagination-current'?{background:'palette:accent',text:'palette:base',weight:'600'}:['navigation','pagination'].includes(key)?{decoration:'none'}:key==='quote-cite'?{size:.875,line:1.5,weight:'400',before:1,after:0}:key.startsWith('form-')?formDefaults(key):key==='image'?{radius:0,aspectRatio:'auto',objectFit:'cover'}:key==='table'?{borderWidth:1,borderColor:'palette:accent-3',paddingH:1.5,paddingV:1}:key==='table-header'?{weight:'600',background:'palette:accent-2'}:key==='table-stripe'?{background:'palette:accent-2'}: key==='quote'?{paddingH:2,before:2,after:2,borderColor:'palette:accent',borderSides:{top:0,right:0,bottom:0,left:3},borderUnit:'px',borderStyle:'solid'}:key==='preformatted'?{font:'mono',background:'palette:accent-2',padding:2,before:2,after:2,line:1.5}:key==='caption'?{line:1.5}:key==='form'?{background:'palette:base',text:'palette:contrast',borderColor:'palette:accent-3',borderWidth:1,radius:4,paddingH:1.5,paddingV:1,line:1.5}:key==='separator'?{text:'palette:contrast',borderWidth:1,separatorMode:'line',separatorWidth:25,separatorHeight:4,before:2,after:2}:['tabs-panel','accordion-panel'].includes(key)?{background:'palette:base',text:'palette:contrast'}:key==='tabs-list'?{gap:0,justify:'flex-start',wrap:'wrap'}:key==='tabs-container'?{gap:2}:['accordion-container','accordion-item'].includes(key)?{gap:0}: key==='link'?{text:'palette:accent',decoration:'underline'}:key==='button'?{text:'palette:base',background:'palette:accent',paddingH:3,paddingV:1.5,radius:4,weight:'600',decoration:'none'}:key==='tabs'?{text:'palette:contrast',background:'palette:accent-2',padding:1.5,radius:0}:key==='accordion'?{text:'palette:contrast',background:'palette:accent-2',padding:2,radius:0,borderWidth:1,borderColor:'palette:accent-3'}:key.startsWith('list')?{indent:3,gap:1,marker:'disc'}:{};
    function effective(project,key,state='normal'){return MTS_GlobalStyles.effective(baseEffective(project,key,state),project,key,state);}
    function baseEffective(project,key,state='normal') {
        const d=project.design;
        if(state==='focus'){const base=key.includes('--')?effective(project,key.split('--')[0],'focus'):{outlineWidth:2,outlineOffset:3,outlineStyle:'solid',outlineColor:d.palette.some(p=>p.slug==='accent')?'palette:accent':'#2271b1'};return {...base,...Object.fromEntries(Object.entries(d.styles[key]?.focus||{}).filter(([k,v])=>v!==null||!k.startsWith('outline')))};}
        const extra=MTS_StylesUI.resolve(project,key,state);if(extra!==null)return extra;
        if(key.startsWith('separator--'))return {...(state==='normal'?{...normalDefaults('separator'),separatorWidth:100,...(key==='separator--dots'?{separatorMode:'dots'}:{})}:{}),...d.styles[key]?.[state]};
        if(key.startsWith('button--')){
            let base={...effective(project,'button',state),borderWidth:0,borderColor:'palette:accent',shadow:'none'};
            if(key==='button--outline')base={...base,text:'palette:accent',background:'transparent',borderWidth:1};
            if(state==='hover'&&key==='button--outline')base={text:'palette:accent',background:'transparent',borderColor:'palette:accent'};
            else if(state!=='normal'&&state!=='hover')base={};
            for(const[prop,v]of Object.entries(base))if(typeof v==='string'&&v.startsWith('palette:')&&!d.palette.some(p=>p.slug===v.slice(8)))delete base[prop];
            const props={...base,...d.styles[key]?.[state]};
        if(state==='normal'){const family=key.split('--')[0],defaults=family==='quote'?{before:4,after:4}:['list','ordered-list'].includes(family)?{before:1,after:2}:['image-figure','table-container','preformatted','separator','tabs-container','accordion-container'].includes(family)?{before:2,after:2}:{};for(const [side,v]of Object.entries(defaults)){if(props[side]===undefined||props[side]===null||family==='quote'&&[2,3].includes(props[side]))props[side]=v;}}
        return props;
        }
        let base=normalDefaults(key.startsWith('list--')?'list':key.startsWith('ordered-list--')?'ordered-list':key);
        if(key==='accordion'&&state==='normal'&&window.MTS_Adaptation?.value(project).typography==='titles'){const h=project.typography.h3,ref=d.styles.h3?.normal||{};base.size=ref.size??h.size;base.line=ref.line??MTS_Rhythm.linePixels(project,'h3')/(base.size*16);}
        if(key.startsWith('list--')||key.startsWith('ordered-list--'))base.marker=d.listStyles.find(s=>(s.ordered?'ordered-list':'list')+'--'+s.slug===key)?.marker||(key.startsWith('ordered-list')?'decimal':'disc');
        if(state==='hover')base=key==='link'?{text:'palette:contrast'}:key==='button'?{background:'palette:accent'}:{};
        if(['disabled','readonly','invalid'].includes(state))base=formDefaults(key,state);
        if(key==='form-error'&&state==='normal'&&d.palette.some(c=>c.slug==='accent-8'))base.text='palette:accent-8';
        if(key==='form'&&state==='invalid')base.borderColor=effective(project,'form-error').text||'#b32d2e';
        if(state==='active')base=['tabs','accordion'].includes(key)?{text:'palette:contrast',background:'palette:accent-2',...(key==='tabs'?{indicatorColor:'palette:accent'}:{})}:{};
        for(const [prop,v]of Object.entries(base))if(typeof v==='string'&&v.startsWith('palette:')&&!d.palette.some(p=>p.slug===v.slice(8)))delete base[prop];
        const props={...base,...d.styles[key]?.[state]};
        if(state==='normal'){const family=key.split('--')[0],defaults=family==='quote'?{before:4,after:4}:['list','ordered-list'].includes(family)?{before:1,after:2}:['image-figure','table-container','preformatted','separator','tabs-container','accordion-container'].includes(family)?{before:2,after:2}:{};for(const [side,v]of Object.entries(defaults)){if(props[side]===undefined||props[side]===null||family==='quote'&&[2,3].includes(props[side]))props[side]=v;}}
        return props;
    }
    const resolve=(value,palette)=>value?.startsWith('palette:')?palette.find(p=>p.slug===value.slice(8))?.color:value;
    // Resolve the visible dot without materializing a local override.
    function colorDisplay(value,effectiveValue,palette){
        const local=value!==null&&value!==undefined&&value!=='';
        const shown=local?value:effectiveValue;
        const current=palette.find(p=>'palette:'+p.slug===shown)||palette.find(p=>p.color?.toLowerCase()===shown?.toLowerCase());
        const name=current?.name||(shown==='transparent'?'Transparent':shown||'');
        return {local,color:resolve(shown,palette),name:local?name:'',effectiveName:name,current};
    }
    function ColorField({label,value,palette,onChange,allowTransparent=false,fallbackValue,setColorInProject}) {
        const ctx=useContext(MTS_InspectorUI.Context),scope=useContext(PaletteContext),[adding,setAdding]=useState(false);
        const prop=({'outline-color':'outlineColor','color':'text','background':'background','border-color':'borderColor','Texte':'text','Arrière-plan':'background','Couleur':'text','Couleur de bordure':'borderColor','Couleur de l’indicateur':'indicatorColor'})[label];
        if(ctx&&prop)value=ctx.project.design.styles[ctx.key]?.[ctx.state||'normal']?.[prop];
        const display=colorDisplay(value,ctx&&prop?MTS_InspectorUI.resolve(ctx,prop):fallbackValue,palette);
        const hasValue=display.local,{color,name,current}=display;
        function create(name,color){
            const project=ctx?.project||scope?.project,setProject=ctx?.setProject||scope?.setProject;if(!project||!setProject)return;
            let i=1;while(project.design.palette.some(c=>c.slug==='accent-'+i))i++;const slug='accent-'+i;
            setProject(p=>{if(p.design.palette.length>=24||p.design.palette.some(c=>c.slug===slug))return p;
                const design={...p.design,palette:[...p.design.palette,{slug,name,color}]};
                if(ctx&&prop)design.styles={...p.design.styles,[ctx.key]:{...p.design.styles[ctx.key],[ctx.state||'normal']:{...p.design.styles[ctx.key]?.[ctx.state||'normal'],[prop]:'palette:'+slug}}};
                return setColorInProject?setColorInProject({...p,design},'palette:'+slug):{...p,design};});
            if((!ctx||!prop)&&!setColorInProject)onChange('palette:'+slug);
        }
        const picker=el('div',{className:'mts-color-control-row'},el(Dropdown,{className:'mts-color-field',popoverProps:{placement:'bottom-end'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'tertiary',onClick:()=>{setAdding(false);onToggle();},'aria-expanded':isOpen,'aria-label':label+(display.effectiveName?': '+display.effectiveName:''),title:(hasValue?'':'Couleur utilisée : ')+display.effectiveName+(current?' · '+current.color:''),className:'mts-color-toggle'},el('span',{className:'mts-color-chip'+(!color?' is-empty':''),style:{background:color||undefined},'aria-hidden':true}),el('span',null,name)),renderContent:({onClose})=>el(PreviewDismiss,{onClose},adding?el(ColorCreation,{project:ctx?.project||scope.project,onClose:()=>setAdding(false),onCreate:(name,color)=>{create(name,color);setAdding(false);}}):el('div',{className:'mts-color-popover'},
            el('strong',null,'Thème'),el('div',{className:'mts-color-choices'},palette.map(p=>el(Button,{key:p.slug,onClick:()=>onChange('palette:'+p.slug),'aria-label':p.name,title:p.name+' · '+p.color,className:'mts-color-choice','aria-pressed':value==='palette:'+p.slug},el('span',{className:'mts-color-chip',style:{background:p.color}}))),allowTransparent&&el(Button,{onClick:()=>onChange('transparent'),className:'mts-color-choice mts-color-transparent','aria-label':'Fond transparent',title:'Fond transparent','aria-pressed':value==='transparent'},el('span',{className:'mts-color-chip mts-transparent-chip','aria-hidden':true}))),
            el('div',{className:'mts-color-popup-actions'},(ctx?.setProject||scope?.setProject)&&el(Button,{variant:'tertiary',disabled:palette.length>=24,onClick:()=>setAdding(true)},'+ Ajouter'),hasValue&&el(Button,{variant:'tertiary',title:'Retirer l’application de la couleur à cet élément',onClick:()=>onChange(null)},el(MTS_InspectorUI.ResetIcon),'Effacer')),
            scope&&el(Button,{variant:'link',className:'mts-manage-palette',onClick:()=>{onClose();scope.manage();}},'Gérer la palette',el('svg',{width:12,height:12,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:1.8,strokeLinecap:'round',strokeLinejoin:'round','aria-hidden':true},el('path',{d:'M6 18 18 6M6 6h12v12'})))))}));
        return ctx&&prop?el(MTS_InspectorUI.Color,{prop,label,value,onChange},picker):picker;
    }
    function PaletteName({name,onChange}) {
        const [draft,setDraft]=useState(name);
        return el(TextControl,{label:'Nom de la couleur',value:draft,maxLength:60,onChange:setDraft,onBlur:()=>{if(draft.trim())onChange(draft.trim());else setDraft(name);},__nextHasNoMarginBottom:true});
    }
    // Removing an accent preserves the rendered appearance of every current reference.
    function removePaletteColor(project,slug) {
        const color=project.design.palette.find(p=>p.slug===slug);
        if(!color||['base','contrast'].includes(slug)||project.design.palette.length<2)return project;
        const replace=value=>{
            if(typeof value==='string')return (value==='palette:'+slug||value==='var:preset|color|'+slug)?color.color:value.split('var(--wp--preset--color--'+slug+')').join(color.color);
            if(Array.isArray(value))return value.map(replace);
            if(value&&typeof value==='object')return Object.fromEntries(Object.entries(value).map(([key,v])=>[key,replace(v)]));
            return value;
        };
        return {...project,...(project.globalStyles?{globalStyles:replace(project.globalStyles)}:{}),...(project.siteBackground?{siteBackground:replace(project.siteBackground)}:{}),design:{...project.design,palette:project.design.palette.filter(p=>p.slug!==slug),styles:replace(project.design.styles)}};
    }
    function ColorCreation({project,onCreate,onClose}) {
        let index=1;while(project.design.palette.some(c=>c.slug==='accent-'+index))index++;
        const[name,setName]=useState('Accent '+index),[color,setColor]=useState('#808080');
        return el('div',{className:'mts-color-popover mts-new-color-popover'},el('strong',null,'Nouvelle couleur'),
            el(TextControl,{label:'Nom de la couleur',value:name,maxLength:60,onChange:setName,__nextHasNoMarginBottom:true}),
            el(ColorPicker,{color,enableAlpha:true,onChange:value=>{if(/^#[\da-f]{6}(?:[\da-f]{2})?$/i.test(value))setColor(value.toLowerCase());}}),
            el('div',{className:'mts-new-color-actions'},el(Button,{variant:'tertiary',onClick:onClose},'Annuler'),el(Button,{variant:'primary',disabled:!name.trim(),onClick:()=>{onCreate(name.trim(),color);onClose();}},'Valider')));
    }
    function AddColor({project,setProject,position='bottom',label='+ Ajouter à la grille',className='mts-add-menu'}){
        return el(Dropdown,{className,popoverProps:{placement:position==='top'?'bottom-end':'top-end'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'secondary',disabled:project.design.palette.length>=24,onClick:onToggle,'aria-expanded':isOpen,'aria-label':position==='top'?'Ajouter une couleur à la grille en haut':'Ajouter une couleur à la grille en bas',title:'Ajouter une couleur à la palette du thème'},label),renderContent:({onClose})=>el(ColorCreation,{project,onClose,onCreate:(name,color)=>setProject(p=>{if(p.design.palette.length>=24)return p;let index=1;while(p.design.palette.some(c=>c.slug==='accent-'+index))index++;return {...p,design:{...p.design,palette:[...p.design.palette,{slug:'accent-'+index,name,color}]}};})})});
    }
    function Palette({project,setProject,nested=false,group='all'}) {
        const primary=['base','contrast','accent','accent-2','accent-3'];
        const palette=project.design.palette.filter(c=>['all','unified'].includes(group)||(group==='primary'?primary.includes(c.slug):!primary.includes(c.slug)));
        const Wrapper=group==='unified'?wp.element.Fragment:group==='all'?PanelBody:MTS_Panels.Section;
        function update(slug,patch){setProject(p=>({...p,design:{...p.design,palette:p.design.palette.map(c=>c.slug===slug?{...c,...patch}:c)}}));}
        return el(Wrapper,group==='unified'?null:{title:group==='primary'?'Palette principale':group==='extra'?'Couleurs supplémentaires':'Couleurs du thème',nested,className:'mts-palette-section'+(group==='all'?'':' mts-grouped-palette'),initialOpen:true},
            el('div',{className:'mts-palette-grid'+(group==='all'?'':' mts-color-palette-list')},palette.map(p=>el('div',{className:'mts-palette-card',key:p.slug},
                el(Dropdown,{popoverProps:{placement:'top-end'},
                    renderToggle:({isOpen,onToggle})=>el(Button,{
                        className:'mts-palette-swatch',onClick:onToggle,'aria-expanded':isOpen,
                        'data-mts-palette':p.slug,'aria-label':'Modifier '+p.name,title:p.name+' · '+(MTS_GlobalStyles.paletteRole(project,p.slug))+' · '+p.color
                    },el('span',{className:'mts-palette-dot',style:{background:p.color},'aria-hidden':true})),
                    renderContent:({onClose})=>el(PreviewDismiss,{onClose},el('div',{className:'mts-color-popover'},
                        el(PaletteName,{name:p.name,onChange:name=>update(p.slug,{name})}),el('p',{className:'mts-help'},MTS_GlobalStyles.paletteRole(project,p.slug)),
                        el('code',{className:'mts-palette-hex'},p.color),
                        el(ColorPicker,{color:p.color,enableAlpha:true,onChange:color=>{
                            if(/^#[\da-f]{6}(?:[\da-f]{2})?$/i.test(color))update(p.slug,{color:color.toLowerCase()});
                        }}),
                        el(Button,{variant:'tertiary',isDestructive:true,disabled:['base','contrast'].includes(p.slug),onClick:()=>setProject(current=>removePaletteColor(current,p.slug))},'Supprimer la couleur'),
                        el('p',{className:'mts-help'},['base','contrast'].includes(p.slug)?'Base et Contrast sont les références du fond et du texte du thème.':'Les éléments qui utilisent cette couleur conservent sa valeur actuelle.')))
                }),group!=='all'&&el('div',{className:'mts-palette-description'},el('strong',null,p.name),el('small',null,MTS_GlobalStyles.paletteRole(project,p.slug)))
            ))),
            group!=='primary'&&el(AddColor,{project,setProject,label:'+ Ajouter une couleur',className:'mts-add-color'}));

    }

    function AddMenu({onAdd,capabilities,disabled,position='bottom'}) {
        return el(DropdownMenu,{icon:null,label:position==='top'?'Ajouter à la grille en haut':'Ajouter à la grille en bas',text:'+ Ajouter à la grille',toggleProps:{title:'Ajouter un composant à la planche'},className:'mts-add-menu',disabled,controls:Object.entries(names).filter(([key])=>!['list','ordered-list','quote','preformatted','caption'].includes(key)).map(([key,title])=>({icon:window.MTS_Icons?el(MTS_Icons.Icon,{name:key}):undefined,title:title+((key==='tabs'&&!capabilities.tabs)?' · WordPress 7.1 requis':(key==='accordion'&&!capabilities.accordion)?' · WordPress 6.9 requis':''),isDisabled:disabled||(key==='tabs'&&!capabilities.tabs)||(key==='accordion'&&!capabilities.accordion),onClick:()=>onAdd(key)}))});
    }
    function NumberField({label,value,min=0,max=16,step=.5,onChange,suffix=''}) {
        return el(MTS_InspectorUI.NumberInput,{nullable:true,label:label+(suffix?' ('+suffix+')':''),type:'number',value:value??'',min,max,step,onChange:v=>{if(v===''){onChange(null);return;}if(!Number.isFinite(Number(v))||Number(v)<min||Number(v)>max)return;onChange(Number(v));},__nextHasNoMarginBottom:true});
    }
    function targetKey(item,part='label'){
        if(!item)return null;
        const currentPart=parts[item.type]&&parts[item.type].some(p=>p[0]===part)?part:'label';
        const isLabel=currentPart==='label',isSubmit=item.type==='form'&&currentPart==='submit';
        return item.type==='form'&&currentPart==='labels'?'form-label':currentPart==='caption'?'caption':item.type==='quote'&&currentPart==='signature'?'quote-cite':isSubmit?'button':item.style?(!isLabel?item.type+'-'+currentPart:item.type)+'--'+item.style:!isLabel?item.type+'-'+currentPart:item.type;
    }
    function Inspector({project,setProject,id,state,setState,onRemove,part='label',setPart,computed={},onSource,canRemove=true,onListType,quickControl}) {
        const [newStyle,setNewStyle]=useState(false);const [styleName,setStyleName]=useState('Flèches');const [marker,setMarker]=useState('arrow');
        const item=project.design.canvas.find(n=>n.id===id);if(!item)return null;
        const isList=['list','ordered-list'].includes(item.type),ordered=item.type==='ordered-list',listStyles=MTS_StylesUI.collection(project.design,item.type);
        const listMarkers=ordered?['decimal','decimal-leading-zero','lower-alpha','upper-alpha','lower-roman','upper-roman','none'].map((value,i)=>({value,label:['1, 2, 3','01, 02, 03','a, b, c','A, B, C','i, ii, iii','I, II, III','Sans numéro'][i]})):markers;
        const composite=!!parts[item.type];
        const currentPart=composite&&parts[item.type].some(p=>p[0]===part)?part:'label';
        const isLabel=currentPart==='label';
        const isSubmit=item.type==='form'&&currentPart==='submit';
        const key=targetKey(item,part),baseKey=key.split('--')[0];
        const formStateful=item.type==='form'&&['label','choice','submit'].includes(currentPart);
        const stateful=['link','button','tabs','accordion','navigation','pagination'].includes(item.type)&&isLabel||formStateful;
        const editState=stateful?state:'normal';
        const canFocus=['link','button','tabs','accordion','navigation','pagination'].includes(item.type)&&isLabel||formStateful;
        let props=editState==='normal'?effective(project,key):{...effective(project,key),...Object.fromEntries(Object.entries(effective(project,key,editState)).filter(([,v])=>v!==null))};const base=project.grid.base;
        if(item.type==='table'&&['header','stripe'].includes(currentPart))props={...effective(project,'table'),...props};
        const hasBox=['button','tabs','accordion'].includes(item.type);
        const hasGap=['navigation-container','pagination-container','tabs-list','tabs-container','accordion-container','accordion-item','form-group'].includes(baseKey);
        const gapLabel={'form-group':'Entre les champs','tabs-list':'Entre les onglets','tabs-container':'Barre → panneaux','accordion-container':'Entre les éléments','accordion-item':'Titre → panneau'}[baseKey]||'Entre les items';
        const spaceFields=isList?['indent','gap']:hasGap?['gap']:[];
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[key]:{...p.design.styles[key],[editState]:{...p.design.styles[key]?.[editState],[prop]:value}}}}}));}
        const context={project,key,state:editState,update,setProject,computed,sourceSelected:'body',onSource};
        const spacingControls=spaceFields.length>0&&editState==='normal'&&el(wp.element.Fragment,null,
                el('p',{className:'mts-help'},'Multiples de l’unité · '+base+' px'),
                el('div',{className:'mts-field-pair'},spaceFields.map(prop=>el(NumberField,{key:prop,label:prop==='indent'?'Retrait':gapLabel,value:props[prop],min:0,max:8,step:.5,suffix:'× unité',onChange:v=>update(prop,v)}))));
        const colors=el(PanelBody,{key:key+'-colors',title:'Couleurs',className:'mts-colors-panel',initialOpen:true},(item.type==='separator'||baseKey==='form-choice'||baseKey==='form-placeholder'?['text']:[...(isLabel||isSubmit||['panel','header','caption','labels','help','placeholder','error','choice','signature','submenu','overlay','current'].includes(currentPart)?['text','background']:['background']),]).map(prop=>el(ColorField,{key:prop,label:item.type==='separator'||baseKey==='form-choice'?'color':{text:'color',background:'background',borderColor:'border-color'}[prop],value:props[prop],palette:project.design.palette,allowTransparent:prop==='background',onChange:v=>update(prop,v)})));
        return el(MTS_InspectorUI.Provider,{value:context},el('section',{className:'mts-component-inspector'},
            el(MTS_InspectorUI.Header,{icon:ordered?'list':item.type,title:names[item.type],titleControls:isList&&el('div',{className:'mts-list-type-buttons',role:'group','aria-label':'Type de liste'},[['list','UL','Liste à puces'],['ordered-list','OL','Liste numérotée']].map(([type,label,title])=>el('button',{key:type,type:'button','aria-pressed':item.type===type,'aria-label':label,title,onClick:()=>onListType?.(type)},label))),actions:canRemove&&!['button','list','ordered-list','separator','tabs','accordion'].includes(item.type)&&el(Button,{variant:'tertiary',className:'mts-remove-specimen',isDestructive:true,'aria-label':'Retirer cet exemple de la grille',onClick:onRemove},'× Retirer l’exemple')},
                null),
            ['tabs','accordion'].includes(item.type)&&el(MTS_StylesUI.Manager,{key:item.type+'-styles',project,setProject,family:item.type,value:item.style,sourceKey:item.type,onSelected:()=>setState('normal'),onSelect:(p,slug)=>({...p,design:{...p.design,canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}})}),
            ['separator','button','list','ordered-list'].includes(item.type)&&el(MTS_StylesUI.Choice,{project,setProject,family:item.type,value:item.style,options:[{value:'',label:'Par défaut'},...MTS_StylesUI.collection(project.design,item.type).map(s=>({value:s.slug,label:s.name}))],onChange:style=>{setState('normal');setProject(p=>({...p,design:{...p.design,canvas:p.design.canvas.map(c=>c.id===id?{...c,style}:c)}}));},disabled:MTS_StylesUI.collection(project.design,item.type).length>=16,onAdd:()=>{setStyleName(item.type==='separator'?'Nouveau séparateur':'Nouveau style');if(isList)setMarker(props.marker||(ordered?'decimal':'disc'));setNewStyle(true);},onDeleted:()=>setState('normal')}),
            quickControl,
            composite&&el('section',{className:'mts-section mts-component-part-select'},el(SelectControl,{label:'Partie à modifier',value:currentPart,options:parts[item.type].map(([value,label])=>({value,label})),onChange:value=>{setState('normal');setPart(value);},__nextHasNoMarginBottom:true})),
            isList&&el(PanelBody,{key:'list-markers',title:ordered?'Numérotation':'Puces',initialOpen:true},el(SelectControl,{label:ordered?'Numérotation':'Puces',value:props.marker||(ordered?'decimal':'disc'),options:listMarkers,onChange:v=>update('marker',v)})),
            formStateful?el('section',{className:'mts-section mts-component-states'},el(SelectControl,{label:'État',value:editState,options:(isSubmit?['normal','hover','focus','disabled']:currentPart==='choice'?['normal','focus','disabled']:['normal','focus','invalid','readonly','disabled']).map(value=>({value,label:{normal:'Normal',hover:'Survol',focus:'Focus',invalid:'Erreur',readonly:'Lecture seule',disabled:'Désactivé'}[value]})),onChange:setState,__nextHasNoMarginBottom:true})):(isLabel||isSubmit)&&stateful&&el('section',{className:'mts-section mts-component-states'},el('div',{role:'group','aria-label':'État à modifier'},['normal',...(item.type==='form'&&!isSubmit?[]:['hover']),...(['tabs','accordion','navigation'].includes(item.type)?['active']:[]),...(canFocus?['focus']:[])].map(s=>el(Button,{key:s,variant:state===s?'primary':'tertiary','aria-pressed':state===s,onClick:()=>setState(s)},s==='normal'?'Normal':s==='hover'?'Survol':s==='focus'?'Focus':item.type==='accordion'?'Ouvert':'Actif')))),
            baseKey==='tabs-list'&&el(PanelBody,{key:key+'-layout',title:'Disposition de la barre',initialOpen:true},
                el(SelectControl,{label:'Alignement',value:props.justify||'flex-start',options:[{value:'flex-start',label:'À gauche'},{value:'center',label:'Centré'},{value:'flex-end',label:'À droite'},{value:'space-between',label:'Réparti'}],onChange:value=>update('justify',value)}),
                el(ToggleControl,{label:'Retour à la ligne',checked:props.wrap!=='nowrap',onChange:value=>update('wrap',value?'wrap':'nowrap'),__nextHasNoMarginBottom:true})),
            item.type==='tabs'&&isLabel&&editState==='active'&&el(PanelBody,{key:key+'-indicator',title:'Indicateur actif',initialOpen:true},
                el(ToggleControl,{label:'Afficher l’indicateur',checked:props.indicatorVisible??true,onChange:v=>update('indicatorVisible',v),__nextHasNoMarginBottom:true}),
                (props.indicatorVisible??true)&&el(NumberField,{label:'Épaisseur',value:props.indicatorHeight??2,min:0,max:16,step:1,suffix:'px',onChange:v=>update('indicatorHeight',v)}),
                (props.indicatorVisible??true)&&el(ColorField,{label:'Couleur de l’indicateur',value:props.indicatorColor,palette:project.design.palette,onChange:v=>update('indicatorColor',v)})),
            item.type!=='separator'&&!(item.type==='image'&&currentPart!=='caption')&&(isLabel||isSubmit||['panel','header','caption','labels','help','placeholder','error','signature','submenu','overlay','current'].includes(currentPart))&&el(Typography,{key:key+'-type',props,update,project}),
            (item.type!=='separator'||props.separatorMode!=='image')&&!(item.type==='image'&&isLabel)&&colors,
            item.type==='image'&&isLabel&&el(PanelBody,{title:'Image',initialOpen:true},
                el(MTS_ImageUI.ImageField,{label:'Image de démonstration',previewOnly:true,id:props.imageId||0,onChange:v=>update('imageId',v)}),
                el(TextControl,{label:'Alt (exemple)',value:props.imageAlt??'Image de démonstration',maxLength:400,onChange:v=>update('imageAlt',v),__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-geometry-pair'},el(SelectControl,{label:'aspect-ratio',value:props.aspectRatio||'auto',options:['auto','1/1','4/3','3/2','16/9','9/16'].map(value=>({value,label:value})),onChange:v=>update('aspectRatio',v)}),el(SelectControl,{label:'object-fit',value:props.objectFit||'cover',options:['cover','contain','fill'].map(value=>({value,label:value})),onChange:v=>update('objectFit',v)}))),
            baseKey==='form-choice'&&editState==='normal'&&el(PanelBody,{title:'Cases et radios',initialOpen:true},el(NumberField,{label:'size',value:(props.size??1.125)*16,min:8,max:48,step:1,suffix:'px',onChange:v=>update('size',v===null?null:v/16)})),
            item.type==='table'&&currentPart==='container'&&el(PanelBody,{title:'Disposition du tableau',initialOpen:true},el(SelectControl,{label:'table-layout',value:props.tableLayout||'auto',options:['auto','fixed'].map(value=>({value,label:value})),onChange:v=>update('tableLayout',v)})),
            canFocus&&editState==='focus'&&el(PanelBody,{title:'Contour de focus',initialOpen:true},
                el('div',{className:'mts-geometry-pair'},el(NumberField,{label:'outline-width',value:props.outlineWidth,min:1,max:16,step:1,suffix:'px',onChange:v=>update('outlineWidth',v)}),el(NumberField,{label:'outline-offset',value:props.outlineOffset,min:0,max:16,step:1,suffix:'px',onChange:v=>update('outlineOffset',v)})),
                el(ColorField,{label:'outline-color',value:props.outlineColor,palette:project.design.palette,onChange:v=>update('outlineColor',v)})),
            item.type==='separator'&&el(MTS_ImageUI.Separator,{key:'separator-appearance-'+key,props,update,base}),
            (item.type==='button'||editState==='normal'&&(item.type==='link'||['tabs','accordion'].includes(item.type)&&isLabel))&&el(MTS_ImageUI.Decoration,{key:'icon-'+key+'-'+editState,type:'button',props:editState==='normal'?props:{...effective(project,key),...props},update,base}),
            item.type==='list'&&props.marker==='image'&&el(MTS_ImageUI.Decoration,{key:key+'-image',type:'list',props,update,base}),
            (item.type==='table'&&currentPart==='stripe'||baseKey==='form-choice')?el(MTS_EffectsUI.AdvancedCSS,{props,update}):item.type!=='separator'?el(MTS_EffectsUI.Boxes,{key:key+'-'+editState,project,props,update,spacingChildren:spacingControls}):el('div',null,el(MTS_EffectsUI.Shadow,{project,props,update}),el(MTS_EffectsUI.AdvancedCSS,{props,update})),
            newStyle&&isList&&el(Modal,{title:'Ajouter un style de liste',onRequestClose:()=>setNewStyle(false)},el(TextControl,{label:'Nom du style',value:styleName,onChange:setStyleName,maxLength:60}),el(SelectControl,{label:ordered?'Numérotation':'Puces',value:marker,options:listMarkers,onChange:setMarker}),el(Button,{variant:'primary',disabled:!styleName.trim()||listStyles.length>=16,onClick:()=>{setProject(p=>{let i=1;while(p.design.listStyles.some(s=>s.slug==='mts-liste-'+i))i++;const slug='mts-liste-'+i;return {...p,design:{...p.design,listStyles:[...p.design.listStyles,{slug,name:styleName.trim(),marker,...(ordered?{ordered:true}:{})}],canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};});setState('normal');setNewStyle(false);}},'Créer le style')),
            newStyle&&item.type==='button'&&el(Modal,{title:'Ajouter un style de bouton',onRequestClose:()=>setNewStyle(false)},
                el(TextControl,{label:'Nom du style',value:styleName,onChange:setStyleName,maxLength:60}),
                el('p',{className:'mts-help'},'Copie le style sélectionné et son survol. Les modifications seront propres au nouveau style.'),
                el(Button,{variant:'primary',disabled:!styleName.trim()||project.design.buttonStyles?.length>=16,onClick:()=>{
                    setProject(p=>{let i=1;const current=p.design.buttonStyles||[{slug:'outline',name:'Contour'}];while(current.some(s=>s.slug==='mts-bouton-'+i))i++;
                        const slug='mts-bouton-'+i,styleKey='button--'+slug;
                        return {...p,design:{...p.design,buttonStyles:[...current,{slug,name:styleName.trim()}],styles:{...p.design.styles,[styleKey]:{normal:{...effective(p,key)},hover:{...effective(p,key,'hover')},focus:{...effective(p,key,'focus')}}},canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};
                    });setState('normal');setNewStyle(false);
                }},'Créer le style')),
            newStyle&&item.type==='separator'&&el(Modal,{title:'Ajouter un style de séparateur',onRequestClose:()=>setNewStyle(false)},
                el(TextControl,{label:'Nom du style',value:styleName,onChange:setStyleName,maxLength:60}),
                el(Button,{variant:'primary',disabled:!styleName.trim()||project.design.separatorStyles.length>=16,onClick:()=>{
                    setProject(p=>{let i=1;while(p.design.separatorStyles.some(s=>s.slug==='mts-separateur-'+i))i++;
                        const slug='mts-separateur-'+i;return {...p,design:{...p.design,separatorStyles:[...p.design.separatorStyles,{slug,name:styleName.trim()}],styles:{...p.design.styles,['separator--'+slug]:{normal:{...effective(p,key)}}},canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};
                    });setState('normal');setNewStyle(false);
                }},'Créer le style'))));

    }
    function TextStyleButtons(){
        const ctx=useContext(MTS_InspectorUI.Context);if(!ctx)return null;
        const resolve=prop=>MTS_InspectorUI.resolve(ctx,prop),decoration=(resolve('decoration')||'none').split(' ');
        const controls=[
            {label:'Italique',text:'I',prop:'fontStyle',value:'italic',off:'normal',style:{fontStyle:'italic',fontFamily:'serif'}},
            {label:'Majuscules',text:'TT',prop:'textTransform',value:'uppercase',off:'none'},
            {label:'Minuscules',text:'tt',prop:'textTransform',value:'lowercase',off:'none'},
            {label:'Capitalisation',text:'Tt',prop:'textTransform',value:'capitalize',off:'none'},
            {label:'Souligné',text:'U',prop:'decoration',value:'underline',style:{textDecoration:'underline'}},
            {label:'Barré',text:'S',prop:'decoration',value:'line-through',style:{textDecoration:'line-through'}}
        ];
        const properties=['fontStyle','textTransform','decoration'];
        return el('div',{className:'mts-text-style-controls mts-type-wide'},el('div',{className:'mts-inherit-heading'},el('span',null,'Style du texte'),el(MTS_InspectorUI.ResetButton,{label:'Style du texte',disabled:!MTS_InspectorUI.canReset(ctx,properties),onClick:()=>ctx.setProject(p=>MTS_InspectorUI.chartReset(p,ctx.key,ctx.state||'normal',properties,ctx.sourceSelected))})),
            el('div',{role:'group','aria-label':'Style du texte',className:'mts-text-style-buttons'},controls.map(control=>{const active=control.prop==='decoration'?decoration.includes(control.value):resolve(control.prop)===control.value;return el(Button,{key:control.label,variant:'tertiary','aria-label':control.label,title:control.label,'aria-pressed':active,className:'mts-text-style-button'+(active?' is-active':''),style:control.style,onClick:()=>{if(control.prop==='decoration'){const values=['underline','line-through'].filter(v=>v===control.value?!active:decoration.includes(v));ctx.update('decoration',values.join(' ')||'none');}else ctx.update(control.prop,active?control.off:control.value);}},control.text);})))
    }
    function Typography({props,update,project,dimensions=true,initialOpen=true,leading,children}) {
        const Property=MTS_InspectorUI.Property;
        const ctx=useContext(MTS_InspectorUI.Context),nativeVariant=ctx&&/^(body|heading)--/.test(ctx.key);
        const raw=ctx?.project.design.styles[ctx.key]?.normal||{};
        function chooseRank(value){
            if(value!=='custom'){ctx.update('sizeRank',Number(value));return;}
            const size=effective(ctx.project,ctx.key).size;
            ctx.setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[ctx.key]:{...p.design.styles[ctx.key],normal:{...p.design.styles[ctx.key]?.normal,size,sizeRank:null}}}}}));
        }
        const rankControl=nativeVariant&&el('div',{className:'mts-type-wide'},el(SelectControl,{label:'Rang dans l’échelle',value:raw.sizeRank??'custom',options:[...Array.from({length:9},(_,rank)=>({value:String(rank),label:'Rang '+rank+' · '+MTS_InspectorUI.formatNumber(Math.min(6,MTS_Rhythm.scaleSize(project.scale,rank))*16)+' px'})),{value:'custom',label:'Taille personnalisée'}],onChange:chooseRank,__nextHasNoMarginBottom:true}));
        const fonts=[{value:'',label:'Défaut'},...Object.entries(MTS_CONFIG.fonts).map(([value,f])=>({value,label:f.label}))];
        return el(PanelBody,{title:'Typographie',initialOpen},
            el('div',{className:'mts-type-grid'},leading,rankControl,
                dimensions&&el('div',{className:'mts-type-wide'},el(Property,{prop:'font',label:'font-family',type:'select',options:fonts})),
                dimensions&&el(Property,{prop:'size',label:'Taille de référence',suffix:'px',min:8,max:96,step:1,transform:v=>Math.round(v*1600)/100,reverse:v=>v/16}),
                el(Property,{prop:'weight',label:'font-weight',type:'select',options:['300','400','500','600','700','800','900'].map(v=>({value:v,label:v}))}),
                dimensions&&el(Property,{prop:'line',label:'line-height',min:.8,max:3,step:.1}),
                el(Property,{prop:'letterSpacing',label:'letter-spacing',suffix:'px',min:-32,max:192,step:.1}),
                el(TextStyleButtons)),children);
    }
    function NativeTypography({project,setProject,selected,sourceSelected='body',computed={},onSource}) {
        const props=project.design.styles[selected]?.normal||{},type=project.typography[sourceSelected];
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[selected]:{...p.design.styles[selected],normal:{...p.design.styles[selected]?.normal,[prop]:value,...(prop==='size'?{sizeRank:null}:{})}}}}}));}
        if(selected.includes('--'))return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed,onSource}},
            el(Typography,{props,update,project}));
        function changeType(prop,value){setProject(p=>{
            const next={...p,typography:{...p.typography,[sourceSelected]:{...p.typography[sourceSelected],[prop]:value,...(prop==='size'?{scaleLinked:false}:{})}}};
            // The reference-size control owns native text size, including legacy local overrides.
            const raw=p.design.styles[selected]?.normal;
            if(prop==='size'&&raw&&(raw.size!==undefined||raw.sizeRank!==undefined))next.design={...p.design,styles:{...p.design.styles,[selected]:{...p.design.styles[selected],normal:{...raw,size:null,sizeRank:null}}}};
            return next;
        });}
        function setRank(value){setProject(p=>MTS_Rhythm.resolveScale({...p,typography:{...p.typography,[sourceSelected]:{...p.typography[sourceSelected],scaleLinked:value!=='custom',...(value!=='custom'?{rank:Number(value)}:{})}}}));}
        const Property=MTS_InspectorUI.Property;
        const inheritedFont=sourceSelected==='body'?project.defaultFont:(project.headingFont&&project.headingFont!=='inherit'?project.headingFont:project.defaultFont);
        const fonts=[{value:'inherit',label:(sourceSelected==='body'?'Police du thème · ':'Police des titres · ')+(MTS_CONFIG.fonts[inheritedFont]?.label||inheritedFont)},...Object.entries(MTS_CONFIG.fonts).map(([value,f])=>({value,label:f.label})),...(!MTS_CONFIG.fonts[type.font]&&type.font!=='inherit'?[{value:type.font,label:'Police indisponible'}]:[])];
        const ranks=(sourceSelected==='body'?[0]:Array.from({length:9},(_,i)=>i)).map(rank=>({value:String(rank),label:(rank===0?'Référence · rang 0':'Rang '+rank)+' · '+Math.round(MTS_Rhythm.scaleSize(project.scale,rank)*1600)/100+' px'}));
        return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed,onSource}},
            el('section',{className:'mts-section mts-native-typography'},
                el(SelectControl,{label:'font-family',value:type.font,options:fonts,onChange:font=>changeType('font',font),__nextHasNoMarginBottom:true}),
                el(SelectControl,{label:'Rang dans l’échelle',value:type.scaleLinked?String(type.rank):'custom',options:[...ranks,{value:'custom',label:'Taille personnalisée'}],onChange:setRank,__nextHasNoMarginBottom:true}),
                el('p',{className:'mts-scale-link-status','data-linked':type.scaleLinked},type.scaleLinked?'Lié à l’échelle · rang '+type.rank:'Taille personnalisée'),
                el('div',{className:'mts-type-grid'},
                    el('div',{className:'mts-size-reference-field'},el(MTS_InspectorUI.NumberInput,{label:'Taille de référence (px)',type:'number',title:'Modifier cette taille la détache de l’échelle, sans changer son adaptation fluide.',value:Math.round(type.size*1600)/100,min:8,max:192,step:.1,onChange:v=>{const n=Number(v);if(v!==''&&Number.isFinite(n)&&n>=8&&n<=192)changeType('size',n/16);},__nextHasNoMarginBottom:true}),el(MTS_InspectorUI.SizePreview,{computed})),
                    el(MTS_InspectorUI.NumberInput,{label:'line-height (×)',type:'number',value:type.lineHeight,min:.8,max:3,step:.05,onChange:v=>{const n=Number(v);if(v!==''&&Number.isFinite(n)&&n>=.8&&n<=3)changeType('lineHeight',n);},__nextHasNoMarginBottom:true}),
                    el(Property,{prop:'weight',label:'font-weight',type:'select',options:['300','400','500','600','700','800','900'].map(v=>({value:v,label:v}))}),
                    el(Property,{prop:'letterSpacing',label:'letter-spacing',suffix:'px',min:-32,max:192,step:.1}),
                    el(TextStyleButtons)),
                el('p',{className:'mts-help mts-type-leading'},'Interligne de référence : '+Math.round(MTS_Rhythm.linePixels(project,sourceSelected)*100)/100+' px'+(project.grid.linked?' · calé sur la grille':'')+' · taille : '+MTS_InspectorUI.formatNumber(type.size)+' rem')));
    }
    function NativeColors({project,setProject,selected,sourceSelected='body',computed={}}) {
        const props=project.design.styles[selected]?.normal||{};
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[selected]:{...p.design.styles[selected],normal:{...p.design.styles[selected]?.normal,[prop]:value,...(prop==='size'?{sizeRank:null}:{})}}}}}));}
        return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed}},
            el(PanelBody,{title:'Couleurs',className:'mts-colors-panel',initialOpen:true},['text','background'].map(prop=>el(ColorField,{key:prop,label:prop==='text'?'color':'background',value:props[prop],palette:project.design.palette,allowTransparent:prop==='background',onChange:value=>update(prop,value)}))));
    }
    window.MTS_DesignUI={colorDisplay,PaletteScope:PaletteContext.Provider,normalDefaults,targetKey,AddColor,removePaletteColor,defaults,names,effective,Palette,AddMenu,Inspector,NativeColors,NativeTypography,ColorField};
}());
