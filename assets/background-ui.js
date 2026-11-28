/* global wp */
(function(){
    'use strict';
    const {createElement:el}=wp.element,{Button,SelectControl,GradientPicker}=wp.components;
    const defaults={color:'palette:base',imageId:0,gradient:'',size:'cover',position:'center center',repeat:'no-repeat',attachment:'scroll'};
    function Panel({project,setProject}){
        const bg={...defaults,...project.siteBackground},palette=project.design.palette;
        const colors=[{value:'',label:''},...palette.map(c=>({value:'palette:'+c.slug,label:c.name})),{value:'transparent',label:'Transparent'}];
        if(bg.color&&!colors.some(c=>c.value===bg.color))colors.push({value:bg.color,label:bg.color});
        const update=(key,value)=>setProject(p=>({...p,siteBackground:{...defaults,...p.siteBackground,[key]:value}}));
        const field=(key,label,options)=>el(SelectControl,{key,label,value:bg[key],options:options.map(([value,label])=>({value,label})),onChange:value=>update(key,value),__nextHasNoMarginBottom:true});
        return el(MTS_Panels.Panel,{title:'Arrière-plan du site',id:'general-background',initialOpen:false},
            el('div',{className:'mts-color-assignment-row mts-background-color'},el('span',{'aria-hidden':true},'Couleur'),el(MTS_GlobalStyles.ColorSelect,{label:'Couleur de fond',value:bg.color,options:colors,palette,onChange:value=>update('color',value||null)})),
            el(MTS_ImageUI.ImageField,{label:'Image de fond',id:bg.imageId,onChange:value=>update('imageId',value)}),
            !!bg.imageId&&el('div',{className:'mts-field-pair'},
                field('size','Taille',[['cover','Couvrir'],['contain','Contenir'],['auto','Taille d’origine']]),
                field('position','Position',[['left top','Haut gauche'],['center top','Haut centre'],['right top','Haut droite'],['left center','Centre gauche'],['center center','Centre'],['right center','Centre droite'],['left bottom','Bas gauche'],['center bottom','Bas centre'],['right bottom','Bas droite']]),
                field('repeat','Répétition',[['no-repeat','Sans répétition'],['repeat','Répéter'],['repeat-x','Horizontale'],['repeat-y','Verticale']]),
                field('attachment','Défilement',[['scroll','Avec la page'],['fixed','Fixe']])),
            el('div',{className:'mts-background-gradient'},el('div',{className:'mts-inherit-heading'},el('span',null,'Dégradé'),!!bg.gradient&&el(Button,{variant:'tertiary',onClick:()=>update('gradient','')},'Retirer le dégradé')),
                !bg.gradient?el(Button,{variant:'secondary',onClick:()=>update('gradient','linear-gradient(135deg, '+(palette.find(c=>c.slug==='base')?.color||'#ffffff')+' 0%, '+(palette.find(c=>c.slug==='accent-2')?.color||'#e8eef5')+' 100%)')},'Ajouter un dégradé'):
                    el(GradientPicker,{value:bg.gradient,onChange:value=>update('gradient',value||''),gradients:[],clearable:false}),
                !!bg.gradient&&!!bg.imageId&&el('p',{className:'mts-help'},'Le dégradé se superpose à l’image. Utilisez des couleurs transparentes pour la laisser visible.')));
    }
    window.MTS_BackgroundUI={Panel};
}());
