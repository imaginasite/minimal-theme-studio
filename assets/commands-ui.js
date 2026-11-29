/* Exact commands use no AI. Free wording uses the configured provider and the same scoped adapter. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const {createElement:el,useState,useRef,useEffect}=wp.element;
    const normalize=value=>value.normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase().replace(/[’]/g,"'").trim();
    const groupParts={container:['conteneur','container'],headings:['titres','titre','headings','heading'],text:['texte','text','paragraphes','paragraphs'],links:['liens','lien','links','link'],buttons:['boutons','bouton','buttons','button']};
    const partAliases={
        section:groupParts,card:groupParts,
        form:{placeholder:['placeholder','texte indicatif'],submit:["bouton d'envoi",'bouton envoyer','submit','bouton'],labels:['libelles','labels','label','legende'],help:['texte aide',"texte d'aide",'aide','help'],choice:['cases et radios','cases','radios','checkbox'],group:['fieldset','groupe','group'],error:["message d'erreur",'message erreur','erreurs'],label:['champs','champ','inputs','input']},
        tabs:{list:["barre d'onglets",'barre des onglets','barre','tab list'],panels:['panneaux','panels'],panel:['panneau','panel'],container:['conteneur','container'],label:['onglets','onglet','tab']},
        accordion:{panel:['panneau','contenu','panel'],item:['element','item'],container:['conteneur','container'],label:['titre','entete','heading']},
        table:{header:['en-tete','entete','header','th'],stripe:['lignes alternees','lignes paires','stripe'],caption:['legende','caption'],container:['conteneur','container'],label:['cellules','cellule','td']},
        image:{caption:['legende','caption'],figure:['figure'],label:['image']},quote:{signature:['signature','auteur','cite'],label:['citation','quote']},
        navigation:{submenu:['sous-menu','submenu'],overlay:['menu mobile','overlay'],container:['conteneur','container'],label:['lien','link']},
        pagination:{current:['page courante','page active','current'],container:['conteneur','container'],label:['lien','link']}
    };
    const stateAliases={hover:['au survol','survol','hover'],active:['actif','active','ouvert'],focus:['au focus','focus'],invalid:['invalide','invalid'],readonly:['lecture seule','readonly'],disabled:['desactive','disabled'],normal:['normal']};
    const boundary=(source,word)=>source===word||source.startsWith(word+' ')||source.startsWith(word+':');
    function prefix(source,aliases){
        const entries=Object.entries(aliases).flatMap(([key,words])=>words.map(word=>[key,word])).sort((a,b)=>b[1].length-a[1].length);
        for(const[key,word]of entries)if(boundary(source,word))return{key,rest:source.slice(word.length).replace(/^\s*:\s*/,'').trimStart()};
        return null;
    }
    function colorToken(source,project){
        const hex=source.match(/^#([0-9a-f]{8}|[0-9a-f]{6}|[0-9a-f]{4}|[0-9a-f]{3})(?![0-9a-z])/);
        if(hex){let v=hex[1];if(v.length<=4)v=[...v].map(c=>c+c).join('');return{value:'#'+v,n:hex[0].length};}
        const words=[['transparent','transparent'],['noir','#000000'],['black','#000000'],['blanc','#ffffff'],['white','#ffffff'],['reset',null],['default',null],['par defaut',null]];
        for(const c of project.design.palette)for(const name of[c.name,c.slug,'palette:'+c.slug])words.push([normalize(name),'var:preset|color|'+c.slug]);
        const main=project.design.palette.find(c=>c.slug==='accent'||c.slug==='primary'),second=project.design.palette.find(c=>c.slug==='accent-2'||c.slug==='secondary');
        if(main)for(const name of['main','primary','principal','principale'])words.push([name,'var:preset|color|'+main.slug]);
        if(second)for(const name of['secondary','secondaire'])words.push([name,'var:preset|color|'+second.slug]);
        words.sort((a,b)=>b[0].length-a[0].length);
        for(const[word,value]of words)if(boundary(source,word))return{value,n:word.length};
        return null;
    }
    const lengthToken=source=>{const m=source.match(/^(-?(?:\d+(?:\.\d+)?|\.\d+))\s*(px|rem|em|%|u)?(?![a-z\d.])/);return m?{value:Number(m[1])+(m[2]||'px'),n:m[0].length}:null;};
    const put=(style,group,key,value)=>{style[group]={...style[group],[key]:value};};
    /** Return null unless the ENTIRE command is understood. No partial application or guessed value. */
    function parse(prompt,selection,project,fonts={}){
        let source=prompt.replace(/\bTT\b/g,'uppercase').replace(/\bTt\b/g,'capitalize').replace(/\btt\b/g,'lowercase');
        source=normalize(source).replace(/(\d),(\d)/g,'$1.$2').replace(/\b(font|line|letter|text|border|background)[ _]+(weight|size|family|height|spacing|style|transform|decoration|color|radius|width)\b/g,'$1-$2').replace(/\btoutes? les bordures\b/g,'border').replace(/\btous les elements\b/g,'');
        const clauses=source.split(/[;\n]+/).map(s=>s.trim()).filter(Boolean),edits=[];
        if(!clauses.length)return null;
        let part=selection.part||(partAliases[selection.type]===groupParts?'container':'label'),state=selection.state||'normal',explicitPart=false;
        for(let rest of clauses){
            const style={},values={};let count=0,explicitState=false;
            for(let i=0;i<3;i++){
                const p=prefix(rest,partAliases[selection.type]||{});if(p){if(p.key!==part&&!explicitState)state='normal';part=p.key;explicitPart=true;rest=p.rest;continue;}
                const s=prefix(rest,stateAliases);if(s){state=s.key;explicitState=true;rest=s.rest;continue;}break;
            }
            while(rest){
                rest=rest.replace(/^[\s,:]+/,'');if(!rest)break;
                let m;
                if((m=rest.match(/^(?:retire|supprime|enleve) (?:l'espace |le |la |l')?(avant|apres|retrait|ombre|gap)\b/))){values[({avant:'before',apres:'after',retrait:'indent',ombre:'shadow'})[m[1]]||m[1]]=null;rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(?:rang(?: dans l'echelle)?|rank)\s*:?\s*(\d+|custom|personnalise)\b/))){values.rank=/^\d+$/.test(m[1])?Number(m[1]):'custom';rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(?:delie|detache|taille personnalisee)\b/))){values.rank='custom';rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(?:lier|lie|relier|relie) a l'echelle\b/))){const rank=selection.style?project.design.styles?.[(selection.type==='body'?'body':'heading')+'--'+selection.style]?.normal?.sizeRank:project.typography?.[selection.type]?.rank;if(!Number.isInteger(rank))return null;values.rank=rank;rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(avant|apres|before|after|retrait|indent|gap)\s*:?\s*/))){const t=lengthToken(rest.slice(m[0].length));if(!t)return null;values[({avant:'before',apres:'after',retrait:'indent'})[m[1]]||m[1]]=t.value;rest=rest.slice(m[0].length+t.n);count++;continue;}
                if((m=rest.match(/^(?:puces?|marker|numerotation)\s*:?\s*(decimal-leading-zero|lower-alpha|upper-alpha|lower-roman|upper-roman|decimal|disc|circle|square|arrow|check|dash|none|image|fleches?|rondes?|carrees?|romains?|sans)\b/))){values.marker=({fleche:'arrow',fleches:'arrow',ronde:'disc',rondes:'disc',carree:'square',carrees:'square',romain:'lower-roman',romains:'lower-roman',sans:'none'})[m[1]]||m[1];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(sans indicateur|indicateur\s*:?\s*(?:masque|invisible|non|visible|oui))\b/))){values.indicatorVisible=!/sans|masque|invisible|non/.test(m[1]);part='label';state='active';explicitPart=true;rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(?:indicateur|indicator-height|epaisseur de l'indicateur)\s*:?\s*/))){const after=rest.slice(m[0].length),t=lengthToken(after),c=colorToken(after,project);if(!t&&!c)return null;values[t?'indicatorHeight':'indicatorColor']=t?t.value:c.value;part='label';state='active';explicitPart=true;rest=rest.slice(m[0].length+(t?t.n:c.n));count++;continue;}
                if((m=rest.match(/^(outline|contour(?: de focus)?)\s*:?\s*/))){let after=rest.slice(m[0].length),found=false;for(let i=0;i<3;i++){const t=lengthToken(after),b=after.match(/^(solid|dashed|dotted|double)\b/),c=colorToken(after,project);if(t){values.outlineWidth=t.value;after=after.slice(t.n).trimStart();}else if(b){values.outlineStyle=b[1];after=after.slice(b[0].length).trimStart();}else if(c){values.outlineColor=c.value;after=after.slice(c.n).trimStart();}else break;found=true;}if(!found)return null;state='focus';rest=after;count++;continue;}
                if((m=rest.match(/^(aspect-ratio|ratio)\s*:?\s*(auto|1\/1|4\/3|3\/2|16\/9|9\/16)\b/))){values.aspectRatio=m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(object-fit|ajustement)\s*:?\s*(cover|contain|fill)\b/))){values.objectFit=m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(table-layout)\s*:?\s*(auto|fixed)\b/))){values.tableLayout=m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(justify|alignement)\s*:?\s*(flex-start|flex-end|space-between|center|gauche|droite|centre)\b/))){values.justify=({gauche:'flex-start',droite:'flex-end',centre:'center'})[m[2]]||m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(wrap|retour a la ligne)\s*:?\s*(nowrap|wrap|oui|non)\b/))){values.wrap=({oui:'wrap',non:'nowrap'})[m[2]]||m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(padding|margin|border|radius)\s+(lies?|delies?)\b/))){values[m[1]+'Linked']=!m[2].startsWith('delie');rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(padding|margin|border)-unit\s*:?\s*(grid|px|rem|em|%)\b/))){values[m[1]+'Unit']=m[2];rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^border-(top|right|bottom|left)(?:-width)?\s*:?\s*/))){const t=lengthToken(rest.slice(m[0].length));if(!t)return null;values.borderSides={...values.borderSides,[m[1]]:t.value};rest=rest.slice(m[0].length+t.n);count++;continue;}
                if((m=rest.match(/^(image-id)\s*:?\s*(\d+)\b/))){values.imageId=Number(m[2]);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(ombre|shadow)\s*:?\s*/))){const after=rest.slice(m[0].length),presets=[['aucune','none'],['none','none'],['custom','custom'],...(project.design.shadows||[]).flatMap(v=>[[normalize(v.name),'shadow:'+v.slug],[v.slug,'shadow:'+v.slug]])].sort((a,b)=>b[0].length-a[0].length);const found=presets.find(([name])=>boundary(after,name));if(!found)return null;values.shadow=found[1];rest=after.slice(found[0].length);count++;continue;}
                if((m=rest.match(/^(?:retire|supprime|enleve) (?:la |le |l')?(couleur|color|background|fond|border-color|font-style|font-weight|text-decoration)\b/))){const map={couleur:['color','text'],color:['color','text'],background:['color','background'],fond:['color','background'],'border-color':['border','color'],'font-style':['typography','fontStyle'],'font-weight':['typography','fontWeight'],'text-decoration':['typography','textDecoration']};put(style,...map[m[1]],null);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(font-weight|weight|graisse|poids)\s*:?\s*(\d{3}|bold|normal)\b/))){put(style,'typography','fontWeight',m[2]==='bold'?'700':m[2]==='normal'?'400':m[2]);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(font-size|size|taille|letter-spacing)\s*:?\s*/))){const t=lengthToken(rest.slice(m[0].length));if(!t)return null;put(style,'typography',m[1]==='letter-spacing'?'letterSpacing':'fontSize',t.value);rest=rest.slice(m[0].length+t.n);count++;continue;}
                if((m=rest.match(/^(line-height|interligne)\s*:?\s*(\d+(?:\.\d+)?)(?![\da-z.])/))){put(style,'typography','lineHeight',Number(m[2]));rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(font-style\s*:?\s*)?(italic|italique|normal)\b/))){put(style,'typography','fontStyle',m[2]==='normal'?'normal':'italic');rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(text-transform\s*:?\s*)?(uppercase|lowercase|capitalize|majuscules|minuscules|none)\b/))){if(m[2]==='none'&&!m[1])return null;put(style,'typography','textTransform',({majuscules:'uppercase',minuscules:'lowercase'})[m[2]]||m[2]);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(text-decoration\s*:?\s*)?(underline|souligne|line-through|barre|none)\b/))){if(m[2]==='none'&&!m[1])return null;const value=({souligne:'underline',barre:'line-through'})[m[2]]||m[2],old=style.typography?.textDecoration;put(style,'typography','textDecoration',old&&old!=='none'&&value!=='none'&&old!==value?'underline line-through':value);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(font-family|font|police)\s*:?\s*/))){let match=null;const after=rest.slice(m[0].length).replace(/^["']/,'');for(const[id,f]of Object.entries(fonts)){for(const name of[id,f.label?.split(' · ')[0],f.family?.split(',')[0]?.replace(/["']/g,'')].filter(Boolean)){const normalized=normalize(name);if(boundary(after,normalized)||after.startsWith(normalized+'"')||after.startsWith(normalized+"'")){if(!match||normalized.length>match.n)match={id,n:normalized.length};}}}if(!match)return null;put(style,'typography','fontFamily','var:preset|font-family|'+match.id);rest=after.slice(match.n).replace(/^["']/,'');count++;continue;}
                if((m=rest.match(/^(border-radius|radius|rayon|border-width)\s*:?\s*/))){const t=lengthToken(rest.slice(m[0].length));if(!t)return null;put(style,'border',m[1]==='border-width'?'width':'radius',t.value);rest=rest.slice(m[0].length+t.n);count++;continue;}
                if((m=rest.match(/^(border-style)\s*:?\s*(solid|dashed|dotted|double|none)\b/))){put(style,'border','style',m[2]);rest=rest.slice(m[0].length);count++;continue;}
                if((m=rest.match(/^(border|bordure)(?![-\w])\s*:?\s*/))){let after=rest.slice(m[0].length),found=false;for(let i=0;i<3;i++){const t=lengthToken(after),s=after.match(/^(solid|dashed|dotted|double|none)\b/),c=colorToken(after,project);if(t){put(style,'border','width',t.value);after=after.slice(t.n).trimStart();}else if(s){put(style,'border','style',s[1]);after=after.slice(s[0].length).trimStart();}else if(c){put(style,'border','color',c.value);after=after.slice(c.n).trimStart();}else break;found=true;}if(!found)return null;rest=after;count++;continue;}
                if((m=rest.match(/^(padding|margin)(?:-(top|right|bottom|left))?\s*:?\s*/))){let after=rest.slice(m[0].length),values=[];for(let i=0;i<(m[2]?1:4);i++){const t=lengthToken(after);if(!t)break;values.push(t.value);after=after.slice(t.n).trimStart();}if(!values.length)return null;let value=values[0];if(m[2])value={...style.spacing?.[m[1]],[m[2]]:value};else if(values.length>1)value={top:values[0],right:values[1],bottom:values[2]||values[0],left:values[3]||values[1]};put(style,'spacing',m[1],value);rest=after;count++;continue;}
                m=rest.match(/^(color|couleur|texte|background-color|background|fond|border-color)\b\s*:?\s*/);
                const color=colorToken(m?rest.slice(m[0].length):rest,project);
                if(color){const prop=m?.[1]||'color';put(style,prop==='border-color'?'border':'color',prop==='border-color'?'color':['background','background-color','fond'].includes(prop)?'background':'text',color.value);rest=rest.slice((m?.[0].length||0)+color.n);count++;continue;}
                return null;
            }
            if(!count)return null;
            const map={typography:{fontFamily:'fontFamily',fontSize:'fontSize',lineHeight:'lineHeight',fontWeight:'fontWeight',letterSpacing:'letterSpacing',fontStyle:'fontStyle',textTransform:'textTransform',textDecoration:'textDecoration'},color:{text:'text',background:'background'},border:{color:'borderColor',width:'borderWidth',style:'borderStyle',radius:'radius'},spacing:{margin:'margin',padding:'padding',blockGap:'gap'}};
            for(const[group,entries]of Object.entries(style))for(const[id,v]of Object.entries(entries))values[map[group][id]]=v;
            const wildcard=selection.type==='form'&&!explicitPart&&part==='label'&&Object.keys(values).length===1&&Object.hasOwn(values,'borderColor');
            edits.push({part:wildcard?'*':part,state,values});
        }
        return edits.length<=24?edits:null;
    }
    function useCommands({project,selection,identity,onApply}){
        const [prompt,setPrompt]=useState(''),[busy,setBusy]=useState(false),[message,setMessage]=useState(''),[error,setError]=useState(false);
        const current=useRef(null),generation=useRef(0),controller=useRef(null);
        current.current={project,selection,identity,onApply};
        useEffect(()=>{generation.current++;controller.current?.abort();setPrompt('');setMessage('');setError(false);setBusy(false);return()=>controller.current?.abort();},[identity]);
        async function submit(){
            if(busy||!prompt.trim())return;
            let captured=current.current;const selectionKey=s=>JSON.stringify([s.type,s.style,s.part,s.state]),baseline=JSON.stringify(captured.project),scopeKey=selectionKey(captured.selection),ticket=++generation.current;
            const edits=parse(prompt,captured.selection,captured.project,window.MTS_CONFIG.fonts);let request={project:captured.project,selection:captured.selection,prompt:prompt.trim(),...(edits?{edits}:{})};
            setBusy(true);setMessage(edits?__( 'Applying…', 'minimal-theme-studio' ):__( 'Interpreting with AI…', 'minimal-theme-studio' ));setError(false);controller.current=new AbortController();
            try{
                const contextual=/^(body|h[1-6])$/.test(captured.selection.type)&&(edits?edits.some(e=>Object.hasOwn(e.values,'before')||Object.hasOwn(e.values,'after')):/avant|apr[eèé]s|before|after|espacement/i.test(prompt));
                if(contextual&&!captured.selection.flow){
                    for(let i=0;i<90&&!current.current.selection.flow&&ticket===generation.current;i++)await new Promise(resolve=>setTimeout(resolve,16));
                    if(ticket!==generation.current)return;
                    if(selectionKey(current.current.selection)!==scopeKey||JSON.stringify(current.current.project)!==baseline)throw new Error(__( 'The selection or its settings changed. Run the command again.', 'minimal-theme-studio' ));
                    captured=current.current;if(!captured.selection.flow)throw new Error(__( 'The preview is updating. Run the spacing command again when it is ready.', 'minimal-theme-studio' ));request={...request,selection:captured.selection};
                }
                const result=await wp.apiFetch({path:'/minimal-theme-studio/v1/command',method:'POST',headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},data:request,signal:controller.current.signal});
                if(ticket!==generation.current)return;
                if(current.current.identity!==captured.identity||selectionKey(current.current.selection)!==scopeKey||JSON.stringify(current.current.project)!==baseline)throw new Error(__( 'The selection or its settings changed. Run the command again.', 'minimal-theme-studio' ));
                if(result.changesCount){current.current.onApply(result.project,result.selection);setPrompt('');}
                setMessage(result.summary||__( 'Settings applied.', 'minimal-theme-studio' ));
            }catch(e){if(ticket!==generation.current||e.name==='AbortError')return;setError(true);setMessage(e.message||__( 'Unable to apply the command.', 'minimal-theme-studio' ));}
            finally{if(ticket===generation.current)setBusy(false);}
        }
        const placeholder=selection.type==='form'?'placeholder italic ; border #999':selection.type==='tabs'?__( 'active tab background accent 1', 'minimal-theme-studio' ):/^h[1-6]$/.test(selection.type)?'rang 7 ; font weight 400 italic':selection.type==='list'||selection.type==='ordered-list'?__( 'indent 24px; after 16px', 'minimal-theme-studio' ):'font weight 400 italic #456577';
        const field=el('section',{className:'mts-quick-command','aria-label':__( 'Element command', 'minimal-theme-studio' )},
            el('label',{htmlFor:'mts-element-command'},__( 'Edit with a command', 'minimal-theme-studio' )),
            el('div',{className:'mts-command-input'},el('textarea',{id:'mts-element-command',value:prompt,rows:2,maxLength:2000,placeholder,onChange:e=>setPrompt(e.target.value),onKeyDown:e=>{if(e.key==='Enter'&&!e.shiftKey&&!e.nativeEvent?.isComposing){e.preventDefault();submit();}},'aria-describedby':'mts-command-help mts-command-result'}),
                el('button',{type:'button',disabled:busy||!prompt.trim(),onClick:submit,className:'mts-command-submit','aria-label':__( 'Apply command', 'minimal-theme-studio' ),title:__( 'Apply (Enter)', 'minimal-theme-studio' )},busy?'…':'↑')),
            el('p',{id:'mts-command-help',className:'mts-command-help',title:__( 'Press Enter to apply or Shift + Enter for a new line. Free-form requests send this component’s settings to the configured AI provider.', 'minimal-theme-studio' )},__( 'Direct or AI commands · Enter to apply', 'minimal-theme-studio' )),
            el('p',{id:'mts-command-result',className:'mts-command-result'+(error?' is-error':''),role:error?'alert':'status','aria-live':'polite'},message));
        return field;
    }
    window.MTS_Commands={parse,useCommands};
}());
