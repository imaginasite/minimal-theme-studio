/* global wp */
(function () {
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const { createElement: el, useState, useContext, useEffect, useRef } = wp.element;
    const { Button, TextControl, SelectControl, Dropdown, DropdownMenu, ColorPicker, Modal, ToggleControl } = wp.components;
    const PanelBody=MTS_Panels.Panel,PaletteContext=wp.element.createContext(null);
    function PreviewDismiss({onClose,children}){
        const close=useRef(onClose);close.current=onClose;
        useEffect(()=>{const dismiss=()=>close.current();document.addEventListener('mts-preview-selection',dismiss);return()=>document.removeEventListener('mts-preview-selection',dismiss);},[]);
        return children;
    }
    const names = { link:__( 'Link', 'minimal-theme-studio' ), button:__( 'Button', 'minimal-theme-studio' ), tabs:__( 'Tabs', 'minimal-theme-studio' ), accordion:__( 'Accordion', 'minimal-theme-studio' ), list:__( 'List', 'minimal-theme-studio' ), 'ordered-list':__( 'List', 'minimal-theme-studio' ),separator:__( 'Separator', 'minimal-theme-studio' ),quote:__( 'Quote', 'minimal-theme-studio' ),preformatted:__( 'Preformatted code', 'minimal-theme-studio' ),caption:__( 'Caption', 'minimal-theme-studio' ),form:__( 'Form', 'minimal-theme-studio' ),image:__( 'Image and figure', 'minimal-theme-studio' ),table:__( 'Table', 'minimal-theme-studio' ),navigation:__( 'Navigation', 'minimal-theme-studio' ),pagination:__( 'Pagination', 'minimal-theme-studio' ),section:__( 'Section', 'minimal-theme-studio' ),card:__( 'Card', 'minimal-theme-studio' ) };
    const markers = [{value:'disc',label:__( 'Round bullets', 'minimal-theme-studio' )},{value:'circle',label:__( 'Circles', 'minimal-theme-studio' )},{value:'square',label:__( 'Squares', 'minimal-theme-studio' )},{value:'decimal',label:__( 'Numbers', 'minimal-theme-studio' )},{value:'arrow',label:__( 'Arrows →', 'minimal-theme-studio' )},{value:'check',label:__( 'Checklist ✓', 'minimal-theme-studio' )},{value:'dash',label:__( 'Dashes', 'minimal-theme-studio' )},{value:'none',label:__( 'No bullets', 'minimal-theme-studio' )},{value:'image',label:__( 'Custom image', 'minimal-theme-studio' )}];
    const defaults = () => ({palette:[{slug:'base',name:'Base',color:'#ffffff'},{slug:'contrast',name:'Contrast',color:'#1d2327'},{slug:'accent',name:'Accent 1',color:'#2271b1'},{slug:'accent-2',name:'Accent 2',color:'#f0f0f1'},{slug:'accent-3',name:'Accent 3',color:'#d5d9de'},{slug:'accent-7',name:'Accent 7',color:'#26714b'},{slug:'accent-8',name:'Accent 8',color:'#b43843'},{slug:'accent-9',name:'Accent 9',color:'#986400'}],shadows:MTS_EffectsUI.shadowDefaults(),styles:{},extraStyles:MTS_StylesUI.defaults(),textSelections:{},articleOrder:[],separatorStyles:[{slug:'wide',name:'Large'},{slug:'dots',name:__( 'Dotted', 'minimal-theme-studio' )}],buttonStyles:[{slug:'outline',name:__( 'Outline', 'minimal-theme-studio' )}],listStyles:[],canvas:[]});
    const groupParts=[['container',__( 'Container', 'minimal-theme-studio' )],['headings',__( 'Headings', 'minimal-theme-studio' )],['text',__( 'Text', 'minimal-theme-studio' )],['links',__( 'Links', 'minimal-theme-studio' )],['buttons',__( 'Buttons', 'minimal-theme-studio' )]];
    const parts = {
        section:groupParts,
        card:groupParts,
        navigation:[['label',__( 'Menu links', 'minimal-theme-studio' )],['submenu',__( 'Submenu', 'minimal-theme-studio' )],['overlay',__( 'Mobile menu', 'minimal-theme-studio' )],['container',__( 'Container', 'minimal-theme-studio' )]],
        pagination:[['label',__( 'Links and numbers', 'minimal-theme-studio' )],['current',__( 'Current page', 'minimal-theme-studio' )],['container',__( 'Container', 'minimal-theme-studio' )]],
        quote:[['label',__( 'Text', 'minimal-theme-studio' )],['signature',__( 'Signature', 'minimal-theme-studio' )]],
        image:[['label',__( 'Image', 'minimal-theme-studio' )],['figure',__( 'Figure', 'minimal-theme-studio' )],['caption',__( 'Caption', 'minimal-theme-studio' )]],
        table:[['label',__( 'Cells', 'minimal-theme-studio' )],['header',__( 'Header', 'minimal-theme-studio' )],['stripe',__( 'Alternating rows', 'minimal-theme-studio' )],['container',__( 'Container', 'minimal-theme-studio' )],['caption',__( 'Caption', 'minimal-theme-studio' )]],
        form:[['label',__( 'Fields', 'minimal-theme-studio' )],['labels',__( 'Labels', 'minimal-theme-studio' )],['help',__( 'Help text', 'minimal-theme-studio' )],['placeholder',__( 'Placeholder', 'minimal-theme-studio' )],['choice',__( 'Checkboxes and radio buttons', 'minimal-theme-studio' )],['group',__( 'Groups', 'minimal-theme-studio' )],['error',__( 'Error messages', 'minimal-theme-studio' )],['submit',__( 'Submit button', 'minimal-theme-studio' )]],
        tabs:[['label',__( 'Tab', 'minimal-theme-studio' )],['list',__( 'Tab bar', 'minimal-theme-studio' )],['panel',__( 'Content panel', 'minimal-theme-studio' )],['panels',__( 'Panel area', 'minimal-theme-studio' )],['container',__( 'Outer container', 'minimal-theme-studio' )]],
        accordion:[['label',__( 'Heading', 'minimal-theme-studio' )],['panel',__( 'Content panel', 'minimal-theme-studio' )],['item',__( 'Item: heading and panel', 'minimal-theme-studio' )],['container',__( 'Outer container', 'minimal-theme-studio' )]]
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
        const name=current?.name||(shown==='transparent'?__( 'Transparent', 'minimal-theme-studio' ):shown||'');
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
        const picker=el('div',{className:'mts-color-control-row'},el(Dropdown,{className:'mts-color-field',popoverProps:{placement:'bottom-end'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'tertiary',onClick:()=>{setAdding(false);onToggle();},'aria-expanded':isOpen,'aria-label':label+(display.effectiveName?': '+display.effectiveName:''),title:(hasValue?'':__( 'Color in use: ', 'minimal-theme-studio' ))+display.effectiveName+(current?' · '+current.color:''),className:'mts-color-toggle'},el('span',{className:'mts-color-chip'+(!color?' is-empty':''),style:{background:color||undefined},'aria-hidden':true}),el('span',null,name)),renderContent:({onClose})=>el(PreviewDismiss,{onClose},adding?el(ColorCreation,{project:ctx?.project||scope.project,onClose:()=>setAdding(false),onCreate:(name,color)=>{create(name,color);setAdding(false);}}):el('div',{className:'mts-color-popover'},
            el('strong',null,__( 'Theme', 'minimal-theme-studio' )),el('div',{className:'mts-color-choices'},palette.map(p=>el(Button,{key:p.slug,onClick:()=>onChange('palette:'+p.slug),'aria-label':p.name,title:p.name+' · '+p.color,className:'mts-color-choice','aria-pressed':value==='palette:'+p.slug},el('span',{className:'mts-color-chip',style:{background:p.color}}))),allowTransparent&&el(Button,{onClick:()=>onChange('transparent'),className:'mts-color-choice mts-color-transparent','aria-label':__( 'Transparent background', 'minimal-theme-studio' ),title:__( 'Transparent background', 'minimal-theme-studio' ),'aria-pressed':value==='transparent'},el('span',{className:'mts-color-chip mts-transparent-chip','aria-hidden':true}))),
            el('div',{className:'mts-color-popup-actions'},(ctx?.setProject||scope?.setProject)&&el(Button,{variant:'tertiary',disabled:palette.length>=24,onClick:()=>setAdding(true)},__( '+ Add', 'minimal-theme-studio' )),hasValue&&el(Button,{variant:'tertiary',title:__( 'Remove the color assignment from this element', 'minimal-theme-studio' ),onClick:()=>onChange(null)},el(MTS_InspectorUI.ResetIcon),__( 'Clear', 'minimal-theme-studio' ))),
            scope&&el(Button,{variant:'link',className:'mts-manage-palette',onClick:()=>{onClose();scope.manage();}},__( 'Manage palette', 'minimal-theme-studio' ),el('svg',{width:12,height:12,viewBox:'0 0 24 24',fill:'none',stroke:'currentColor',strokeWidth:1.8,strokeLinecap:'round',strokeLinejoin:'round','aria-hidden':true},el('path',{d:'M6 18 18 6M6 6h12v12'})))))}));
        return ctx&&prop?el(MTS_InspectorUI.Color,{prop,label,value,onChange},picker):picker;
    }
    function PaletteName({name,onChange}) {
        const [draft,setDraft]=useState(name);
        return el(TextControl,{label:__( 'Color name', 'minimal-theme-studio' ),value:draft,maxLength:60,onChange:setDraft,onBlur:()=>{if(draft.trim())onChange(draft.trim());else setDraft(name);},__nextHasNoMarginBottom:true});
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
        return el('div',{className:'mts-color-popover mts-new-color-popover'},el('strong',null,__( 'New color', 'minimal-theme-studio' )),
            el(TextControl,{label:__( 'Color name', 'minimal-theme-studio' ),value:name,maxLength:60,onChange:setName,__nextHasNoMarginBottom:true}),
            el(ColorPicker,{color,enableAlpha:true,onChange:value=>{if(/^#[\da-f]{6}(?:[\da-f]{2})?$/i.test(value))setColor(value.toLowerCase());}}),
            el('div',{className:'mts-new-color-actions'},el(Button,{variant:'tertiary',onClick:onClose},__( 'Cancel', 'minimal-theme-studio' )),el(Button,{variant:'primary',disabled:!name.trim(),onClick:()=>{onCreate(name.trim(),color);onClose();}},__( 'Confirm', 'minimal-theme-studio' ))));
    }
    function AddColor({project,setProject,position='bottom',label=__( '+ Add to grid', 'minimal-theme-studio' ),className='mts-add-menu'}){
        return el(Dropdown,{className,popoverProps:{placement:position==='top'?'bottom-end':'top-end'},renderToggle:({isOpen,onToggle})=>el(Button,{variant:'secondary',disabled:project.design.palette.length>=24,onClick:onToggle,'aria-expanded':isOpen,'aria-label':position==='top'?__( 'Add a color to the top of the grid', 'minimal-theme-studio' ):__( 'Add a color to the bottom of the grid', 'minimal-theme-studio' ),title:__( 'Add a color to the theme palette', 'minimal-theme-studio' )},label),renderContent:({onClose})=>el(ColorCreation,{project,onClose,onCreate:(name,color)=>setProject(p=>{if(p.design.palette.length>=24)return p;let index=1;while(p.design.palette.some(c=>c.slug==='accent-'+index))index++;return {...p,design:{...p.design,palette:[...p.design.palette,{slug:'accent-'+index,name,color}]}};})})});
    }
    function Palette({project,setProject,nested=false,group='all'}) {
        const primary=['base','contrast','accent','accent-2','accent-3'];
        const palette=project.design.palette.filter(c=>['all','unified'].includes(group)||(group==='primary'?primary.includes(c.slug):!primary.includes(c.slug)));
        const Wrapper=group==='unified'?wp.element.Fragment:group==='all'?PanelBody:MTS_Panels.Section;
        function update(slug,patch){setProject(p=>({...p,design:{...p.design,palette:p.design.palette.map(c=>c.slug===slug?{...c,...patch}:c)}}));}
        return el(Wrapper,group==='unified'?null:{title:group==='primary'?__( 'Main palette', 'minimal-theme-studio' ):group==='extra'?__( 'Additional colors', 'minimal-theme-studio' ):__( 'Theme colors', 'minimal-theme-studio' ),nested,className:'mts-palette-section'+(group==='all'?'':' mts-grouped-palette'),initialOpen:true},
            el('div',{className:'mts-palette-grid'+(group==='all'?'':' mts-color-palette-list')},palette.map(p=>el('div',{className:'mts-palette-card',key:p.slug},
                el(Dropdown,{popoverProps:{placement:'top-end'},
                    renderToggle:({isOpen,onToggle})=>el(Button,{
                        className:'mts-palette-swatch',onClick:onToggle,'aria-expanded':isOpen,
                        'data-mts-palette':p.slug,'aria-label':__( 'Edit ', 'minimal-theme-studio' )+p.name,title:p.name+' · '+(MTS_GlobalStyles.paletteRole(project,p.slug))+' · '+p.color
                    },el('span',{className:'mts-palette-dot',style:{background:p.color},'aria-hidden':true})),
                    renderContent:({onClose})=>el(PreviewDismiss,{onClose},el('div',{className:'mts-color-popover'},
                        el(PaletteName,{name:p.name,onChange:name=>update(p.slug,{name})}),el('p',{className:'mts-help'},MTS_GlobalStyles.paletteRole(project,p.slug)),
                        el('code',{className:'mts-palette-hex'},p.color),
                        el(ColorPicker,{color:p.color,enableAlpha:true,onChange:color=>{
                            if(/^#[\da-f]{6}(?:[\da-f]{2})?$/i.test(color))update(p.slug,{color:color.toLowerCase()});
                        }}),
                        el(Button,{variant:'tertiary',isDestructive:true,disabled:['base','contrast'].includes(p.slug),onClick:()=>setProject(current=>removePaletteColor(current,p.slug))},__( 'Delete color', 'minimal-theme-studio' )),
                        el('p',{className:'mts-help'},['base','contrast'].includes(p.slug)?__( 'Base and Contrast are the theme background and text references.', 'minimal-theme-studio' ):__( 'Elements that use this color keep its current value.', 'minimal-theme-studio' ))))
                }),group!=='all'&&el('div',{className:'mts-palette-description'},el('strong',null,p.name),el('small',null,MTS_GlobalStyles.paletteRole(project,p.slug)))
            ))),
            group!=='primary'&&el(AddColor,{project,setProject,label:__( '+ Add a color', 'minimal-theme-studio' ),className:'mts-add-color'}));

    }

    function AddMenu({onAdd,capabilities,disabled,position='bottom'}) {
        return el(DropdownMenu,{icon:null,label:position==='top'?__( 'Add to the top of the grid', 'minimal-theme-studio' ):__( 'Add to the bottom of the grid', 'minimal-theme-studio' ),text:__( '+ Add to grid', 'minimal-theme-studio' ),toggleProps:{title:__( 'Add a component to the board', 'minimal-theme-studio' )},className:'mts-add-menu',disabled,controls:Object.entries(names).filter(([key])=>!['list','ordered-list','quote','preformatted','caption'].includes(key)).map(([key,title])=>({icon:window.MTS_Icons?el(MTS_Icons.Icon,{name:key}):undefined,title:title+((key==='tabs'&&!capabilities.tabs)?' · WordPress 7.1 requis':(key==='accordion'&&!capabilities.accordion)?' · WordPress 6.9 requis':''),isDisabled:disabled||(key==='tabs'&&!capabilities.tabs)||(key==='accordion'&&!capabilities.accordion),onClick:()=>onAdd(key)}))});
    }
    function NumberField({label,value,min=0,max=16,step=.5,onChange,suffix=''}) {
        return el(MTS_InspectorUI.NumberInput,{nullable:true,label:label+(suffix?' ('+suffix+')':''),type:'number',value:value??'',min,max,step,onChange:v=>{if(v===''){onChange(null);return;}if(!Number.isFinite(Number(v))||Number(v)<min||Number(v)>max)return;onChange(Number(v));},__nextHasNoMarginBottom:true});
    }
    const defaultPart=type=>parts[type]===groupParts?'container':'label';
    function targetKey(item,part){
        if(!item)return null;
        const currentPart=parts[item.type]&&parts[item.type].some(p=>p[0]===part)?part:defaultPart(item.type);
        if(parts[item.type]===groupParts){
            const base=currentPart==='container'?item.type:item.type+'-'+currentPart;
            return item.style?base+'--'+item.style:null;
        }
        const isLabel=currentPart==='label',isSubmit=item.type==='form'&&currentPart==='submit';
        return item.type==='form'&&currentPart==='labels'?'form-label':currentPart==='caption'?'caption':item.type==='quote'&&currentPart==='signature'?'quote-cite':isSubmit?'button':item.style?(!isLabel?item.type+'-'+currentPart:item.type)+'--'+item.style:!isLabel?item.type+'-'+currentPart:item.type;
    }
    function Inspector({project,setProject,id,state,setState,onRemove,part='label',setPart,computed={},onSource,canRemove=true,onListType,quickControl}) {
        const [newStyle,setNewStyle]=useState(false);const [styleName,setStyleName]=useState(__( 'Arrows', 'minimal-theme-studio' ));const [marker,setMarker]=useState('arrow');
        const item=project.design.canvas.find(n=>n.id===id);if(!item)return null;
        const isList=['list','ordered-list'].includes(item.type),ordered=item.type==='ordered-list',listStyles=MTS_StylesUI.collection(project.design,item.type);
        const listMarkers=ordered?['decimal','decimal-leading-zero','lower-alpha','upper-alpha','lower-roman','upper-roman','none'].map((value,i)=>({value,label:['1, 2, 3','01, 02, 03','a, b, c','A, B, C','i, ii, iii','I, II, III',__( 'No number', 'minimal-theme-studio' )][i]})):markers;
        const composite=!!parts[item.type],group=parts[item.type]===groupParts;
        const currentPart=composite&&parts[item.type].some(p=>p[0]===part)?part:defaultPart(item.type);
        const isLabel=currentPart==='label';
        const isSubmit=item.type==='form'&&currentPart==='submit';
        const key=targetKey(item,part)||item.type,baseKey=key.split('--')[0];
        const formStateful=item.type==='form'&&['label','choice','submit'].includes(currentPart);
        const stateful=['link','button','tabs','accordion','navigation','pagination'].includes(item.type)&&isLabel||formStateful;
        const editState=stateful?state:'normal';
        const canFocus=['link','button','tabs','accordion','navigation','pagination'].includes(item.type)&&isLabel||formStateful;
        let props=editState==='normal'?effective(project,key):{...effective(project,key),...Object.fromEntries(Object.entries(effective(project,key,editState)).filter(([,v])=>v!==null))};const base=project.grid.base;
        if(item.type==='table'&&['header','stripe'].includes(currentPart))props={...effective(project,'table'),...props};
        const groupEditable=!group||!!item.style;
        const hasGap=group&&currentPart==='container'||['navigation-container','pagination-container','tabs-list','tabs-container','accordion-container','accordion-item','form-group'].includes(baseKey);
        const gapLabel={'form-group':__( 'Between fields', 'minimal-theme-studio' ),'tabs-list':__( 'Between tabs', 'minimal-theme-studio' ),'tabs-container':__( 'Bar → panels', 'minimal-theme-studio' ),'accordion-container':__( 'Between items', 'minimal-theme-studio' ),'accordion-item':__( 'Heading → panel', 'minimal-theme-studio' )}[baseKey]||__( 'Between items', 'minimal-theme-studio' );
        const spaceFields=isList?['indent','gap']:hasGap?['gap']:[];
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[key]:{...p.design.styles[key],[editState]:{...p.design.styles[key]?.[editState],[prop]:value}}}}}));}
        const context={project,key,state:editState,update,setProject,computed,sourceSelected:'body',onSource};
        const spacingControls=spaceFields.length>0&&editState==='normal'&&el(wp.element.Fragment,null,
                el('p',{className:'mts-help'},__( 'Multiples of the unit · ', 'minimal-theme-studio' )+base+' px'),
                el('div',{className:'mts-field-pair'},spaceFields.map(prop=>el(NumberField,{key:prop,label:prop==='indent'?__( 'Indent', 'minimal-theme-studio' ):gapLabel,value:props[prop],min:0,max:8,step:.5,suffix:__( '× unit', 'minimal-theme-studio' ),onChange:v=>update(prop,v)}))));
        const colors=el(PanelBody,{key:key+'-colors',title:__( 'Colors', 'minimal-theme-studio' ),className:'mts-colors-panel',initialOpen:true},(item.type==='separator'||baseKey==='form-choice'||baseKey==='form-placeholder'?['text']:[...(group||isLabel||isSubmit||['panel','header','caption','labels','help','placeholder','error','choice','signature','submenu','overlay','current'].includes(currentPart)?['text','background']:['background']),]).map(prop=>el(ColorField,{key:prop,label:item.type==='separator'||baseKey==='form-choice'?'color':{text:'color',background:'background',borderColor:'border-color'}[prop],value:props[prop],palette:project.design.palette,allowTransparent:prop==='background',onChange:v=>update(prop,v)})));
        return el(MTS_InspectorUI.Provider,{value:context},el('section',{className:'mts-component-inspector'},
            el(MTS_InspectorUI.Header,{icon:ordered?'list':item.type,title:names[item.type],titleControls:isList&&el('div',{className:'mts-list-type-buttons',role:'group','aria-label':__( 'List type', 'minimal-theme-studio' )},[['list','UL',__( 'Bulleted list', 'minimal-theme-studio' )],['ordered-list','OL',__( 'Numbered list', 'minimal-theme-studio' )]].map(([type,label,title])=>el('button',{key:type,type:'button','aria-pressed':item.type===type,'aria-label':label,title,onClick:()=>onListType?.(type)},label))),actions:canRemove&&!['button','list','ordered-list','separator','tabs','accordion'].includes(item.type)&&el(Button,{variant:'tertiary',className:'mts-remove-specimen',isDestructive:true,'aria-label':__( 'Remove this example from the grid', 'minimal-theme-studio' ),onClick:onRemove},__( '× Remove example', 'minimal-theme-studio' ))},
                null),
            MTS_StylesUI.compositeFamilies.includes(item.type)&&el(MTS_StylesUI.Manager,{key:item.type+'-styles',project,setProject,family:item.type,value:item.style,sourceKey:item.type,onSelected:()=>setState('normal'),onSelect:(p,slug)=>({...p,design:{...p.design,canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}})}),
            ['separator','button','list','ordered-list'].includes(item.type)&&el(MTS_StylesUI.Choice,{project,setProject,family:item.type,value:item.style,options:[{value:'',label:__( 'Default', 'minimal-theme-studio' )},...MTS_StylesUI.collection(project.design,item.type).map(s=>({value:s.slug,label:s.name}))],onChange:style=>{setState('normal');setProject(p=>({...p,design:{...p.design,canvas:p.design.canvas.map(c=>c.id===id?{...c,style}:c)}}));},disabled:MTS_StylesUI.collection(project.design,item.type).length>=16,onAdd:()=>{setStyleName(item.type==='separator'?__( 'New separator', 'minimal-theme-studio' ):__( 'New style', 'minimal-theme-studio' ));if(isList)setMarker(props.marker||(ordered?'decimal':'disc'));setNewStyle(true);},onDeleted:()=>setState('normal')}),
            !group&&quickControl,
            composite&&el('section',{className:'mts-section mts-component-part-select'},el(SelectControl,{label:__( 'Part to edit', 'minimal-theme-studio' ),value:currentPart,options:parts[item.type].map(([value,label])=>({value,label})),onChange:value=>{setState('normal');setPart(value);},__nextHasNoMarginBottom:true})),
            isList&&el(PanelBody,{key:'list-markers',title:ordered?__( 'Numbering', 'minimal-theme-studio' ):__( 'Bullets', 'minimal-theme-studio' ),initialOpen:true},el(SelectControl,{label:ordered?__( 'Numbering', 'minimal-theme-studio' ):__( 'Bullets', 'minimal-theme-studio' ),value:props.marker||(ordered?'decimal':'disc'),options:listMarkers,onChange:v=>update('marker',v)})),
            group&&groupEditable&&quickControl,
            !groupEditable&&el('p',{className:'mts-help'},__( 'Add a style to customize this group.', 'minimal-theme-studio' )),
            formStateful?el('section',{className:'mts-section mts-component-states'},el(SelectControl,{label:__( 'State', 'minimal-theme-studio' ),value:editState,options:(isSubmit?['normal','hover','focus','disabled']:currentPart==='choice'?['normal','focus','disabled']:['normal','focus','invalid','readonly','disabled']).map(value=>({value,label:{normal:__( 'Normal', 'minimal-theme-studio' ),hover:__( 'Hover', 'minimal-theme-studio' ),focus:__( 'Focus', 'minimal-theme-studio' ),invalid:__( 'Error', 'minimal-theme-studio' ),readonly:__( 'Read only', 'minimal-theme-studio' ),disabled:__( 'Disabled', 'minimal-theme-studio' )}[value]})),onChange:setState,__nextHasNoMarginBottom:true})):(isLabel||isSubmit)&&stateful&&el('section',{className:'mts-section mts-component-states'},el('div',{role:'group','aria-label':__( 'State to edit', 'minimal-theme-studio' )},['normal',...(item.type==='form'&&!isSubmit?[]:['hover']),...(['tabs','accordion','navigation'].includes(item.type)?['active']:[]),...(canFocus?['focus']:[])].map(s=>el(Button,{key:s,variant:state===s?'primary':'tertiary','aria-pressed':state===s,onClick:()=>setState(s)},s==='normal'?__( 'Normal', 'minimal-theme-studio' ):s==='hover'?__( 'Hover', 'minimal-theme-studio' ):s==='focus'?__( 'Focus', 'minimal-theme-studio' ):item.type==='accordion'?__( 'Open', 'minimal-theme-studio' ):__( 'Active', 'minimal-theme-studio' ))))),
            baseKey==='tabs-list'&&el(PanelBody,{key:key+'-layout',title:__( 'Tab bar layout', 'minimal-theme-studio' ),initialOpen:true},
                el(SelectControl,{label:__( 'Alignment', 'minimal-theme-studio' ),value:props.justify||'flex-start',options:[{value:'flex-start',label:__( 'On the left', 'minimal-theme-studio' )},{value:'center',label:__( 'Centered', 'minimal-theme-studio' )},{value:'flex-end',label:__( 'On the right', 'minimal-theme-studio' )},{value:'space-between',label:__( 'Space between', 'minimal-theme-studio' )}],onChange:value=>update('justify',value)}),
                el(ToggleControl,{label:__( 'Wrap', 'minimal-theme-studio' ),checked:props.wrap!=='nowrap',onChange:value=>update('wrap',value?'wrap':'nowrap'),__nextHasNoMarginBottom:true})),
            item.type==='tabs'&&isLabel&&editState==='active'&&el(PanelBody,{key:key+'-indicator',title:__( 'Active indicator', 'minimal-theme-studio' ),initialOpen:true},
                el(ToggleControl,{label:__( 'Show indicator', 'minimal-theme-studio' ),checked:props.indicatorVisible??true,onChange:v=>update('indicatorVisible',v),__nextHasNoMarginBottom:true}),
                (props.indicatorVisible??true)&&el(NumberField,{label:__( 'Thickness', 'minimal-theme-studio' ),value:props.indicatorHeight??2,min:0,max:16,step:1,suffix:'px',onChange:v=>update('indicatorHeight',v)}),
                (props.indicatorVisible??true)&&el(ColorField,{label:__( 'Indicator color', 'minimal-theme-studio' ),value:props.indicatorColor,palette:project.design.palette,onChange:v=>update('indicatorColor',v)})),
            groupEditable&&item.type!=='separator'&&!(item.type==='image'&&currentPart!=='caption')&&(group&&currentPart!=='container'||isLabel||isSubmit||['panel','header','caption','labels','help','placeholder','error','signature','submenu','overlay','current'].includes(currentPart))&&el(Typography,{key:key+'-type',props,update,project}),
            groupEditable&&(item.type!=='separator'||props.separatorMode!=='image')&&!(item.type==='image'&&isLabel)&&colors,
            item.type==='image'&&isLabel&&el(PanelBody,{title:__( 'Image', 'minimal-theme-studio' ),initialOpen:true},
                el(MTS_ImageUI.ImageField,{label:__( 'Demo image', 'minimal-theme-studio' ),previewOnly:true,id:props.imageId||0,onChange:v=>update('imageId',v)}),
                el(TextControl,{label:__( 'Alt text (example)', 'minimal-theme-studio' ),value:props.imageAlt??__( 'Demo image', 'minimal-theme-studio' ),maxLength:400,onChange:v=>update('imageAlt',v),__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-geometry-pair'},el(SelectControl,{label:'aspect-ratio',value:props.aspectRatio||'auto',options:['auto','1/1','4/3','3/2','16/9','9/16'].map(value=>({value,label:value})),onChange:v=>update('aspectRatio',v)}),el(SelectControl,{label:'object-fit',value:props.objectFit||'cover',options:['cover','contain','fill'].map(value=>({value,label:value})),onChange:v=>update('objectFit',v)}))),
            baseKey==='form-choice'&&editState==='normal'&&el(PanelBody,{title:__( 'Checkboxes and radio buttons', 'minimal-theme-studio' ),initialOpen:true},el(NumberField,{label:'size',value:(props.size??1.125)*16,min:8,max:48,step:1,suffix:'px',onChange:v=>update('size',v===null?null:v/16)})),
            item.type==='table'&&currentPart==='container'&&el(PanelBody,{title:__( 'Table layout', 'minimal-theme-studio' ),initialOpen:true},el(SelectControl,{label:'table-layout',value:props.tableLayout||'auto',options:['auto','fixed'].map(value=>({value,label:value})),onChange:v=>update('tableLayout',v)})),
            canFocus&&editState==='focus'&&el(PanelBody,{title:__( 'Focus outline', 'minimal-theme-studio' ),initialOpen:true},
                el('div',{className:'mts-geometry-pair'},el(NumberField,{label:'outline-width',value:props.outlineWidth,min:1,max:16,step:1,suffix:'px',onChange:v=>update('outlineWidth',v)}),el(NumberField,{label:'outline-offset',value:props.outlineOffset,min:0,max:16,step:1,suffix:'px',onChange:v=>update('outlineOffset',v)})),
                el(ColorField,{label:'outline-color',value:props.outlineColor,palette:project.design.palette,onChange:v=>update('outlineColor',v)})),
            item.type==='separator'&&el(MTS_ImageUI.Separator,{key:'separator-appearance-'+key,props,update,base}),
            (item.type==='button'||editState==='normal'&&(item.type==='link'||['tabs','accordion'].includes(item.type)&&isLabel))&&el(MTS_ImageUI.Decoration,{key:'icon-'+key+'-'+editState,type:'button',props:editState==='normal'?props:{...effective(project,key),...props},update,base}),
            item.type==='list'&&props.marker==='image'&&el(MTS_ImageUI.Decoration,{key:key+'-image',type:'list',props,update,base}),
            groupEditable&&((item.type==='table'&&currentPart==='stripe'||baseKey==='form-choice')?el(MTS_EffectsUI.AdvancedCSS,{props,update}):item.type!=='separator'?el(MTS_EffectsUI.Boxes,{key:key+'-'+editState,project,props,update,spacingChildren:spacingControls}):el('div',null,el(MTS_EffectsUI.Shadow,{project,props,update}),el(MTS_EffectsUI.AdvancedCSS,{props,update}))),
            newStyle&&isList&&el(Modal,{title:__( 'Add a list style', 'minimal-theme-studio' ),onRequestClose:()=>setNewStyle(false)},el(TextControl,{label:__( 'Style name', 'minimal-theme-studio' ),value:styleName,onChange:setStyleName,maxLength:60}),el(SelectControl,{label:ordered?__( 'Numbering', 'minimal-theme-studio' ):__( 'Bullets', 'minimal-theme-studio' ),value:marker,options:listMarkers,onChange:setMarker}),el(Button,{variant:'primary',disabled:!styleName.trim()||listStyles.length>=16,onClick:()=>{setProject(p=>{let i=1;while(p.design.listStyles.some(s=>s.slug==='mts-liste-'+i))i++;const slug='mts-liste-'+i;return {...p,design:{...p.design,listStyles:[...p.design.listStyles,{slug,name:styleName.trim(),marker,...(ordered?{ordered:true}:{})}],canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};});setState('normal');setNewStyle(false);}},__( 'Create style', 'minimal-theme-studio' ))),
            newStyle&&item.type==='button'&&el(Modal,{title:__( 'Add a button style', 'minimal-theme-studio' ),onRequestClose:()=>setNewStyle(false)},
                el(TextControl,{label:__( 'Style name', 'minimal-theme-studio' ),value:styleName,onChange:setStyleName,maxLength:60}),
                el('p',{className:'mts-help'},__( 'Copies the selected style and its hover state. Edits apply to the new style.', 'minimal-theme-studio' )),
                el(Button,{variant:'primary',disabled:!styleName.trim()||project.design.buttonStyles?.length>=16,onClick:()=>{
                    setProject(p=>{let i=1;const current=p.design.buttonStyles||[{slug:'outline',name:__( 'Outline', 'minimal-theme-studio' )}];while(current.some(s=>s.slug==='mts-bouton-'+i))i++;
                        const slug='mts-bouton-'+i,styleKey='button--'+slug;
                        return {...p,design:{...p.design,buttonStyles:[...current,{slug,name:styleName.trim()}],styles:{...p.design.styles,[styleKey]:{normal:{...effective(p,key)},hover:{...effective(p,key,'hover')},focus:{...effective(p,key,'focus')}}},canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};
                    });setState('normal');setNewStyle(false);
                }},__( 'Create style', 'minimal-theme-studio' ))),
            newStyle&&item.type==='separator'&&el(Modal,{title:__( 'Add a separator style', 'minimal-theme-studio' ),onRequestClose:()=>setNewStyle(false)},
                el(TextControl,{label:__( 'Style name', 'minimal-theme-studio' ),value:styleName,onChange:setStyleName,maxLength:60}),
                el(Button,{variant:'primary',disabled:!styleName.trim()||project.design.separatorStyles.length>=16,onClick:()=>{
                    setProject(p=>{let i=1;while(p.design.separatorStyles.some(s=>s.slug==='mts-separateur-'+i))i++;
                        const slug='mts-separateur-'+i;return {...p,design:{...p.design,separatorStyles:[...p.design.separatorStyles,{slug,name:styleName.trim()}],styles:{...p.design.styles,['separator--'+slug]:{normal:{...effective(p,key)}}},canvas:p.design.canvas.map(c=>c.id===id?{...c,style:slug}:c)}};
                    });setState('normal');setNewStyle(false);
                }},__( 'Create style', 'minimal-theme-studio' )))));

    }
    function TextStyleButtons(){
        const ctx=useContext(MTS_InspectorUI.Context);if(!ctx)return null;
        const resolve=prop=>MTS_InspectorUI.resolve(ctx,prop),decoration=(resolve('decoration')||'none').split(' ');
        const controls=[
            {label:__( 'Italic', 'minimal-theme-studio' ),text:'I',prop:'fontStyle',value:'italic',off:'normal',style:{fontStyle:'italic',fontFamily:'serif'}},
            {label:__( 'Uppercase', 'minimal-theme-studio' ),text:'TT',prop:'textTransform',value:'uppercase',off:'none'},
            {label:__( 'Lowercase', 'minimal-theme-studio' ),text:'tt',prop:'textTransform',value:'lowercase',off:'none'},
            {label:__( 'Capitalize', 'minimal-theme-studio' ),text:'Tt',prop:'textTransform',value:'capitalize',off:'none'},
            {label:__( 'Underline', 'minimal-theme-studio' ),text:'U',prop:'decoration',value:'underline',style:{textDecoration:'underline'}},
            {label:__( 'Strikethrough', 'minimal-theme-studio' ),text:'S',prop:'decoration',value:'line-through',style:{textDecoration:'line-through'}}
        ];
        const properties=['fontStyle','textTransform','decoration'];
        return el('div',{className:'mts-text-style-controls mts-type-wide'},el('div',{className:'mts-inherit-heading'},el('span',null,__( 'Text style', 'minimal-theme-studio' )),el(MTS_InspectorUI.ResetButton,{label:__( 'Text style', 'minimal-theme-studio' ),disabled:!MTS_InspectorUI.canReset(ctx,properties),onClick:()=>ctx.setProject(p=>MTS_InspectorUI.chartReset(p,ctx.key,ctx.state||'normal',properties,ctx.sourceSelected))})),
            el('div',{role:'group','aria-label':__( 'Text style', 'minimal-theme-studio' ),className:'mts-text-style-buttons'},controls.map(control=>{const active=control.prop==='decoration'?decoration.includes(control.value):resolve(control.prop)===control.value;return el(Button,{key:control.label,variant:'tertiary','aria-label':control.label,title:control.label,'aria-pressed':active,className:'mts-text-style-button'+(active?' is-active':''),style:control.style,onClick:()=>{if(control.prop==='decoration'){const values=['underline','line-through'].filter(v=>v===control.value?!active:decoration.includes(v));ctx.update('decoration',values.join(' ')||'none');}else ctx.update(control.prop,active?control.off:control.value);}},control.text);})))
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
        const rankControl=nativeVariant&&el('div',{className:'mts-type-wide'},el(SelectControl,{label:__( 'Scale rank', 'minimal-theme-studio' ),value:raw.sizeRank??'custom',options:[...Array.from({length:9},(_,rank)=>({value:String(rank),label:__( 'Rank ', 'minimal-theme-studio' )+rank+' · '+MTS_InspectorUI.formatNumber(Math.min(6,MTS_Rhythm.scaleSize(project.scale,rank))*16)+' px'})),{value:'custom',label:__( 'Custom size', 'minimal-theme-studio' )}],onChange:chooseRank,__nextHasNoMarginBottom:true}));
        const fonts=[{value:'',label:__( 'Default', 'minimal-theme-studio' )},...Object.entries(MTS_CONFIG.fonts).map(([value,f])=>({value,label:f.label}))];
        return el(PanelBody,{title:__( 'Typography', 'minimal-theme-studio' ),initialOpen},
            el('div',{className:'mts-type-grid'},leading,rankControl,
                dimensions&&el('div',{className:'mts-type-wide'},el(Property,{prop:'font',label:'font-family',type:'select',options:fonts})),
                dimensions&&el(Property,{prop:'size',label:__( 'Reference size', 'minimal-theme-studio' ),suffix:'px',min:8,max:96,step:1,transform:v=>Math.round(v*1600)/100,reverse:v=>v/16}),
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
        const fonts=[{value:'inherit',label:(sourceSelected==='body'?__( 'Theme font · ', 'minimal-theme-studio' ):__( 'Heading font · ', 'minimal-theme-studio' ))+(MTS_CONFIG.fonts[inheritedFont]?.label||inheritedFont)},...Object.entries(MTS_CONFIG.fonts).map(([value,f])=>({value,label:f.label})),...(!MTS_CONFIG.fonts[type.font]&&type.font!=='inherit'?[{value:type.font,label:__( 'Font unavailable', 'minimal-theme-studio' )}]:[])];
        const ranks=(sourceSelected==='body'?[0]:Array.from({length:9},(_,i)=>i)).map(rank=>({value:String(rank),label:(rank===0?__( 'Base size · rank 0', 'minimal-theme-studio' ):__( 'Rank ', 'minimal-theme-studio' )+rank)+' · '+Math.round(MTS_Rhythm.scaleSize(project.scale,rank)*1600)/100+' px'}));
        return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed,onSource}},
            el('section',{className:'mts-section mts-native-typography'},
                el(SelectControl,{label:'font-family',value:type.font,options:fonts,onChange:font=>changeType('font',font),__nextHasNoMarginBottom:true}),
                el(SelectControl,{label:__( 'Scale rank', 'minimal-theme-studio' ),value:type.scaleLinked?String(type.rank):'custom',options:[...ranks,{value:'custom',label:__( 'Custom size', 'minimal-theme-studio' )}],onChange:setRank,__nextHasNoMarginBottom:true}),
                el('p',{className:'mts-scale-link-status','data-linked':type.scaleLinked},type.scaleLinked?__( 'Linked to the scale · rank ', 'minimal-theme-studio' )+type.rank:__( 'Custom size', 'minimal-theme-studio' )),
                el('div',{className:'mts-type-grid'},
                    el('div',{className:'mts-size-reference-field'},el(MTS_InspectorUI.NumberInput,{label:__( 'Reference size (px)', 'minimal-theme-studio' ),type:'number',title:__( 'Editing this size detaches it from the scale and keeps its fluid behavior.', 'minimal-theme-studio' ),value:Math.round(type.size*1600)/100,min:8,max:192,step:.1,onChange:v=>{const n=Number(v);if(v!==''&&Number.isFinite(n)&&n>=8&&n<=192)changeType('size',n/16);},__nextHasNoMarginBottom:true}),el(MTS_InspectorUI.SizePreview,{computed})),
                    el(MTS_InspectorUI.NumberInput,{label:'line-height (×)',type:'number',value:type.lineHeight,min:.8,max:3,step:.05,onChange:v=>{const n=Number(v);if(v!==''&&Number.isFinite(n)&&n>=.8&&n<=3)changeType('lineHeight',n);},__nextHasNoMarginBottom:true}),
                    el(Property,{prop:'weight',label:'font-weight',type:'select',options:['300','400','500','600','700','800','900'].map(v=>({value:v,label:v}))}),
                    el(Property,{prop:'letterSpacing',label:'letter-spacing',suffix:'px',min:-32,max:192,step:.1}),
                    el(TextStyleButtons)),
                el('p',{className:'mts-help mts-type-leading'},__( 'Reference line height: ', 'minimal-theme-studio' )+Math.round(MTS_Rhythm.linePixels(project,sourceSelected)*100)/100+' px'+(project.grid.linked?__( ' · snapped to the grid', 'minimal-theme-studio' ):'')+__( ' · size: ', 'minimal-theme-studio' )+MTS_InspectorUI.formatNumber(type.size)+' rem')));
    }
    function NativeColors({project,setProject,selected,sourceSelected='body',computed={}}) {
        const props=project.design.styles[selected]?.normal||{};
        function update(prop,value){setProject(p=>({...p,design:{...p.design,styles:{...p.design.styles,[selected]:{...p.design.styles[selected],normal:{...p.design.styles[selected]?.normal,[prop]:value,...(prop==='size'?{sizeRank:null}:{})}}}}}));}
        return el(MTS_InspectorUI.Provider,{value:{project,key:selected,state:'normal',update,setProject,sourceSelected,computed}},
            el(PanelBody,{title:__( 'Colors', 'minimal-theme-studio' ),className:'mts-colors-panel',initialOpen:true},['text','background'].map(prop=>el(ColorField,{key:prop,label:prop==='text'?'color':'background',value:props[prop],palette:project.design.palette,allowTransparent:prop==='background',onChange:value=>update(prop,value)}))));
    }
    window.MTS_DesignUI={colorDisplay,PaletteScope:PaletteContext.Provider,normalDefaults,targetKey,defaultPart,AddColor,removePaletteColor,defaults,names,effective,Palette,AddMenu,Inspector,NativeColors,NativeTypography,ColorField};
}());
