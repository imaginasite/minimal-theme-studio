/* global wp, MTS_CONFIG */
(function(){
    'use strict';
    const {createElement:el,useState,useEffect}=wp.element;
    const {Button,TextControl,TextareaControl,Modal,Notice,Spinner}=wp.components;
    const request=data=>wp.apiFetch({path:'/minimal-theme-studio/v1/projects',method:'POST',data,headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}});
    function Home({Editor}){
        const config=MTS_CONFIG;
        const [projects,setProjects]=useState(config.projects||[]),[current,setCurrent]=useState(null),[dialog,setDialog]=useState(null),[name,setName]=useState(''),[busy,setBusy]=useState(false),[error,setError]=useState('');
        const [info,setInfo]=useState(null);
        async function editInfo(project){if(info?.id===project.id){setInfo(null);return;}setBusy(true);setError('');try{const record=await request({operation:'open',id:project.id});setInfo({id:record.id,revision:record.revision,values:record.project.themeInfo,screenshotUrl:record.screenshotUrl||''});}catch(e){setError(e.message||'Chargement impossible.');}finally{setBusy(false);}}
        async function saveInfo(event){event.preventDefault();setBusy(true);setError('');try{const result=await request({operation:'theme-info',id:info.id,revision:info.revision,themeInfo:info.values});setProjects(result.projects);setInfo(null);}catch(e){setError(e.message||'Enregistrement impossible.');}finally{setBusy(false);}}
        const [notice,setNotice]=useState(''),[installPlan,setInstallPlan]=useState(null),[replaceConfirmed,setReplaceConfirmed]=useState(false);
        const installRequest=data=>wp.apiFetch({path:'/minimal-theme-studio/v1/install',method:'POST',data,headers:{'X-WP-Nonce':config.restNonce}});
        async function installSaved(plan,confirmed=false){
            setBusy(true);setError('');
            try{await installRequest({operation:'install',project:plan.snapshot,token:plan.token,confirmReplace:confirmed});setInstallPlan(null);setNotice('Thème « '+plan.snapshot.name+' » installé. Le thème actif reste inchangé.');}
            catch(e){setError(e.message||'Installation impossible.');}finally{setBusy(false);}
        }
        async function savedAction(project,action){
            setBusy(true);setError('');setNotice('');setReplaceConfirmed(false);
            try{
                const record=await request({operation:'open',id:project.id});
                if(action==='install'){
                    const plan=await installRequest({operation:'inspect',project:record.project});const prepared={...plan,snapshot:record.project};
                    if(plan.target.exists)setInstallPlan(prepared);else await installSaved(prepared);
                }else{
                    const body=new URLSearchParams({action:'mts_export',_wpnonce:config.exportNonce,project:JSON.stringify(record.project)});
                    const response=await fetch(config.exportUrl,{method:'POST',credentials:'same-origin',body});
                    if(!response.ok||!(response.headers.get('content-type')||'').includes('application/zip')){const doc=new DOMParser().parseFromString(await response.text(),'text/html');throw new Error((doc.querySelector('.wp-die-message')||doc.body).textContent.trim().slice(0,400)||'Échec de l’export.');}
                    const url=URL.createObjectURL(await response.blob()),link=document.createElement('a');link.href=url;link.download=(response.headers.get('content-disposition')||'').match(/filename="([^"]+)"/)?.[1]||'minimal-theme.zip';document.body.appendChild(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(url),10000);
                    setNotice('Version enregistrée de « '+record.project.name+' » exportée.');
                }
            }catch(e){setError(e.message||'Action impossible.');}finally{setBusy(false);}
        }
        function chooseScreenshot(){
            const projectId=info.id;
            const frame=wp.media({title:'Image du thème',button:{text:'Utiliser cette image'},library:{type:['image/png','image/jpeg']},multiple:false});
            frame.on('select',()=>{const image=frame.state().get('selection').first().toJSON();if(!['image/png','image/jpeg'].includes(image.mime)){setError('Choisissez une image PNG ou JPG.');return;}setInfo(previous=>previous?.id===projectId?{...previous,values:{...previous.values,screenshotId:image.id},screenshotUrl:image.sizes?.medium?.url||image.url}:previous);});
            frame.open();
        }
        function projectUrl(id){const url=new URL(window.location.href);if(id)url.searchParams.set('project',id);else url.searchParams.delete('project');return url.href;}
        useEffect(()=>{const id=new URL(window.location.href).searchParams.get('project');if(id)run({operation:'open',id},true);},[]);
        async function run(data,open=false){
            setBusy(true);setError('');
            try{const result=await request(data);if(open){config.images=result.images;setCurrent(result);window.history.replaceState(null,'',projectUrl(result.id));}else setProjects(result.projects);setDialog(null);}
            catch(e){setError(e.message||'Action impossible.');}
            finally{setBusy(false);}
        }
        async function back(){window.history.replaceState(null,'',projectUrl(null));setCurrent(null);await run({operation:'list'});}
        if(current)return el(wp.element.Fragment,null,el(Editor,{key:current.id,record:current,onBack:back}),el('footer',{className:'mts-plugin-footer'},'Minimal Theme Studio · '+config.version));
        function naming(operation,project){setName(project?(operation==='rename'?project.name:project.name+' — copie'):'Mon nouveau thème');setDialog({operation,project});setError('');}
        return el('div',{className:'mts-app mts-projects'},
            el('header',{className:'mts-projects-header'},
                el('div',{className:'mts-projects-brand'},el('span',null,'Minimal Theme Studio'),config.canConfigure&&el('a',{href:config.settingsUrl},'Réglages')),
                el('div',{className:'mts-projects-title-row'},el('h1',null,'Mes projets'),el(Button,{variant:'secondary',disabled:busy||projects.length>=config.projectLimit,onClick:()=>naming('create')},'Ajouter un projet'))),
            projects.length>=config.projectLimit&&el(Notice,{status:'info',isDismissible:false},'Limite de '+config.projectLimit+' projets atteinte. Les projets existants restent modifiables et exportables. Supprimez un projet pour en créer un autre.'),
            notice&&el(Notice,{status:'success',onRemove:()=>setNotice('')},notice),
            error&&el(Notice,{status:'error',onRemove:()=>setError('')},error),busy&&el(Spinner),
            !projects.length&&!busy&&el('p',{className:'mts-project-empty'},'Aucun projet. Créez votre premier thème.'),
            projects.length>0&&el('ul',{className:'mts-project-grid'},
                projects.map(project=>el('li',{key:project.id,className:'mts-project-item'},
                    el('div',{className:'mts-project-heading'},project.screenshotUrl&&el('img',{className:'mts-project-thumbnail',src:project.screenshotUrl,alt:'',width:40,height:40}),el('div',null,el('a',{href:projectUrl(project.id),className:'mts-project-title','aria-disabled':busy||undefined,onClick:event=>{if(busy){event.preventDefault();return;}if(event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;event.preventDefault();run({operation:'open',id:project.id},true);},'aria-label':'Ouvrir '+project.name},project.name),
                        el('div',{className:'mts-project-date',title:'Dernier enregistrement'},new Date(project.updated).toLocaleString('fr-FR')),
                        el('div',{className:'mts-project-row-actions'},
                            el(Button,{variant:'link',disabled:busy,onClick:()=>naming('rename',project),'aria-label':'Renommer '+project.name},'Renommer'),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy,onClick:()=>editInfo(project),'aria-expanded':info?.id===project.id,'aria-controls':'mts-info-'+project.id},'Informations'),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy||!config.zipAvailable,onClick:()=>savedAction(project,'export'),title:'Exporter la dernière version enregistrée'},'Exporter ZIP'),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy||!config.zipAvailable||!config.canInstall,onClick:()=>savedAction(project,'install'),title:config.canInstall?'Installer la dernière version enregistrée':'Votre compte ne peut pas installer de thèmes'},'Installer'),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',isDestructive:true,disabled:busy,onClick:()=>{setError('');setDialog({operation:'delete',project});},'aria-label':'Supprimer '+project.name},'Supprimer')))),
                    info?.id===project.id&&el('form',{id:'mts-info-'+project.id,className:'mts-project-info',onSubmit:saveInfo},
                        el('div',{className:'mts-project-image-control'},el('strong',null,'Image du thème'),el('p',null,'1 200 × 900 px recommandés — PNG ou JPG.'),
                            info.screenshotUrl&&el('img',{className:'mts-project-image-preview',src:info.screenshotUrl,alt:'Aperçu de l’image du thème'}),
                            el('div',{className:'mts-project-row-actions'},el(Button,{type:'button',variant:info.values.screenshotId?'link':'secondary',disabled:busy,onClick:chooseScreenshot},info.values.screenshotId?'Remplacer':'Choisir une image'),!!info.values.screenshotId&&el(Button,{type:'button',variant:'link',disabled:busy,onClick:()=>setInfo(previous=>({...previous,values:{...previous.values,screenshotId:0},screenshotUrl:''}))},'Retirer'))),
                        el(TextareaControl,{label:'Description',value:info.values.description,rows:3,maxLength:2000,disabled:busy,onChange:value=>setInfo(previous=>({...previous,values:{...previous.values,description:value}}))}),
                        el('div',{className:'mts-project-info-fields'},[['author','Auteur'],['authorUri','Site de l’auteur'],['themeVersion','Version du thème'],['themeUri','Site du thème'],['license','Licence'],['licenseUri','URL de la licence']].map(([key,label])=>el(TextControl,{key,label,type:key.endsWith('Uri')?'url':'text',value:info.values[key],maxLength:500,disabled:busy,onChange:value=>setInfo(previous=>({...previous,values:{...previous.values,[key]:value}}))}))),
                        el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'secondary',type:'submit',disabled:busy,isBusy:busy},'Enregistrer'),el(Button,{variant:'tertiary',type:'button',disabled:busy,onClick:()=>setInfo(null)},'Annuler')))))),
            installPlan&&el(Modal,{title:'Remplacer le thème existant ?',onRequestClose:()=>{if(!busy){setInstallPlan(null);setError('');}},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,'Le thème « '+installPlan.target.name+' » existe dans le dossier '+installPlan.target.slug+'.'),
                installPlan.target.inUse&&el(Notice,{status:'warning',isDismissible:false},'Ce thème est utilisé par le site. Le remplacement modifiera immédiatement son apparence.'),
                el('p',null,'Les fichiers de ce dossier seront remplacés. Les styles et modèles enregistrés dans Gutenberg sont conservés et peuvent rester prioritaires.'),
                el(wp.components.CheckboxControl,{label:'Je confirme le remplacement des fichiers de ce thème.',checked:replaceConfirmed,onChange:setReplaceConfirmed,disabled:busy,__nextHasNoMarginBottom:true}),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>{setInstallPlan(null);setError('');}},'Annuler'),el(Button,{variant:'primary',disabled:busy||!replaceConfirmed,isBusy:busy,onClick:()=>installSaved(installPlan,true)},'Remplacer le thème'))),
            dialog&&el(Modal,{title:dialog.operation==='delete'?'Supprimer le projet ?':dialog.operation==='duplicate'?'Dupliquer le projet':dialog.operation==='rename'?'Renommer le thème':'Nouveau projet',onRequestClose:()=>{if(!busy)setDialog(null);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                projects.length>=config.projectLimit&&el(Notice,{status:'info',isDismissible:false},'Limite de '+config.projectLimit+' projets atteinte. Les projets existants restent modifiables et exportables. Supprimez un projet pour en créer un autre.'),
            error&&el(Notice,{status:'error',isDismissible:false},error),
                dialog.operation==='delete'?el('p',null,'Le projet « '+dialog.project.name+' » sera supprimé définitivement. Les médias et les thèmes déjà exportés seront conservés.'):el(TextControl,{label:'Nom du thème',value:name,maxLength:160,onChange:setName,disabled:busy,__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setDialog(null)},'Annuler'),el(Button,{variant:'primary',isDestructive:dialog.operation==='delete',disabled:busy||(dialog.operation!=='delete'&&!name.trim()),isBusy:busy,onClick:()=>run({operation:dialog.operation,id:dialog.project?.id,revision:dialog.project?.revision,name:name.trim(),confirm:dialog.operation==='delete'},!['delete','rename'].includes(dialog.operation))},dialog.operation==='delete'?'Supprimer définitivement':dialog.operation==='duplicate'?'Dupliquer et ouvrir':dialog.operation==='rename'?'Renommer':'Créer et ouvrir'))));
    }
    window.MTS_ProjectsUI={Home};
}());
