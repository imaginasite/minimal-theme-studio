/* global wp */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const {createElement:el}=wp.element,{Button,SelectControl,GradientPicker}=wp.components;
    const defaults={color:'palette:base',imageId:0,gradient:'',size:'cover',position:'center center',repeat:'no-repeat',attachment:'scroll'};
    function Panel({project,setProject}){
        const bg={...defaults,...project.siteBackground},palette=project.design.palette;
        const colors=[{value:'',label:''},...palette.map(c=>({value:'palette:'+c.slug,label:c.name})),{value:'transparent',label:__( 'Transparent', 'minimal-theme-studio' )}];
        if(bg.color&&!colors.some(c=>c.value===bg.color))colors.push({value:bg.color,label:bg.color});
        const update=(key,value)=>setProject(p=>({...p,siteBackground:{...defaults,...p.siteBackground,[key]:value}}));
        const field=(key,label,options)=>el(SelectControl,{key,label,value:bg[key],options:options.map(([value,label])=>({value,label})),onChange:value=>update(key,value),__nextHasNoMarginBottom:true});
        return el(MTS_Panels.Panel,{title:__( 'Site background', 'minimal-theme-studio' ),id:'general-background',initialOpen:false},
            el('div',{className:'mts-color-assignment-row mts-background-color'},el('span',{'aria-hidden':true},__( 'Color', 'minimal-theme-studio' )),el(MTS_GlobalStyles.ColorSelect,{label:__( 'Background color', 'minimal-theme-studio' ),value:bg.color,options:colors,palette,onChange:value=>update('color',value||null)})),
            el(MTS_ImageUI.ImageField,{label:__( 'Background image', 'minimal-theme-studio' ),id:bg.imageId,onChange:value=>update('imageId',value)}),
            !!bg.imageId&&el('div',{className:'mts-field-pair'},
                field('size',__( 'Size', 'minimal-theme-studio' ),[['cover',__( 'Cover', 'minimal-theme-studio' )],['contain',__( 'Contain', 'minimal-theme-studio' )],['auto',__( 'Original size', 'minimal-theme-studio' )]]),
                field('position',__( 'Position', 'minimal-theme-studio' ),[['left top',__( 'Top left', 'minimal-theme-studio' )],['center top',__( 'Top center', 'minimal-theme-studio' )],['right top',__( 'Top right', 'minimal-theme-studio' )],['left center',__( 'Center left', 'minimal-theme-studio' )],['center center',__( 'Center', 'minimal-theme-studio' )],['right center',__( 'Center right', 'minimal-theme-studio' )],['left bottom',__( 'Bottom left', 'minimal-theme-studio' )],['center bottom',__( 'Bottom center', 'minimal-theme-studio' )],['right bottom',__( 'Bottom right', 'minimal-theme-studio' )]]),
                field('repeat',__( 'Repeat', 'minimal-theme-studio' ),[['no-repeat',__( 'No repeat', 'minimal-theme-studio' )],['repeat',__( 'Repeat', 'minimal-theme-studio' )],['repeat-x',__( 'Horizontal', 'minimal-theme-studio' )],['repeat-y',__( 'Vertical', 'minimal-theme-studio' )]]),
                field('attachment',__( 'Scrolling', 'minimal-theme-studio' ),[['scroll',__( 'With the page', 'minimal-theme-studio' )],['fixed',__( 'Fixed', 'minimal-theme-studio' )]])),
            el('div',{className:'mts-background-gradient'},el('div',{className:'mts-inherit-heading'},el('span',null,__( 'Gradient', 'minimal-theme-studio' )),!!bg.gradient&&el(Button,{variant:'tertiary',onClick:()=>update('gradient','')},__( 'Remove gradient', 'minimal-theme-studio' ))),
                !bg.gradient?el(Button,{variant:'secondary',onClick:()=>update('gradient','linear-gradient(135deg, '+(palette.find(c=>c.slug==='base')?.color||'#ffffff')+' 0%, '+(palette.find(c=>c.slug==='accent-2')?.color||'#e8eef5')+' 100%)')},__( 'Add a gradient', 'minimal-theme-studio' )):
                    el(GradientPicker,{value:bg.gradient,onChange:value=>update('gradient',value||''),gradients:[],clearable:false}),
                !!bg.gradient&&!!bg.imageId&&el('p',{className:'mts-help'},__( 'The gradient overlays the image. Use transparent colors to keep the image visible.', 'minimal-theme-studio' ))));
    }
    window.MTS_BackgroundUI={Panel};
}());
