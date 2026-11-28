/* global wp, MTS_CONFIG */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const {createElement:el,useState,useEffect}=wp.element;
    const {Button,TextControl,TextareaControl,Modal,Notice,Spinner}=wp.components;
    const request=data=>wp.apiFetch({path:'/minimal-theme-studio/v1/projects',method:'POST',data,headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}});
    function Home({Editor}){
        const config=MTS_CONFIG;
        const [projects,setProjects]=useState(config.projects||[]),[current,setCurrent]=useState(null),[dialog,setDialog]=useState(null),[name,setName]=useState(''),[busy,setBusy]=useState(false),[error,setError]=useState('');
        const [info,setInfo]=useState(null);
        async function editInfo(project){if(info?.id===project.id){setInfo(null);return;}setBusy(true);setError('');try{const record=await request({operation:'open',id:project.id});setInfo({id:record.id,revision:record.revision,values:record.project.themeInfo,screenshotUrl:record.screenshotUrl||''});}catch(e){setError(e.message||__( 'Unable to load.', 'minimal-theme-studio' ));}finally{setBusy(false);}}
        async function saveInfo(event){event.preventDefault();setBusy(true);setError('');try{const result=await request({operation:'theme-info',id:info.id,revision:info.revision,themeInfo:info.values});setProjects(result.projects);setInfo(null);}catch(e){setError(e.message||__( 'Unable to save.', 'minimal-theme-studio' ));}finally{setBusy(false);}}
        const [notice,setNotice]=useState(''),[installPlan,setInstallPlan]=useState(null),[replaceConfirmed,setReplaceConfirmed]=useState(false);
        const installRequest=data=>wp.apiFetch({path:'/minimal-theme-studio/v1/install',method:'POST',data,headers:{'X-WP-Nonce':config.restNonce}});
        async function installSaved(plan,confirmed=false){
            setBusy(true);setError('');
            try{await installRequest({operation:'install',project:plan.snapshot,token:plan.token,confirmReplace:confirmed});setInstallPlan(null);setNotice(__( 'Theme “', 'minimal-theme-studio' )+plan.snapshot.name+__( ' ” installed. The active theme is unchanged.', 'minimal-theme-studio' ));}
            catch(e){setError(e.message||__( 'Installation unavailable.', 'minimal-theme-studio' ));}finally{setBusy(false);}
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
                    if(!response.ok||!(response.headers.get('content-type')||'').includes('application/zip')){const doc=new DOMParser().parseFromString(await response.text(),'text/html');throw new Error((doc.querySelector('.wp-die-message')||doc.body).textContent.trim().slice(0,400)||__( 'Export failed.', 'minimal-theme-studio' ));}
                    const url=URL.createObjectURL(await response.blob()),link=document.createElement('a');link.href=url;link.download=(response.headers.get('content-disposition')||'').match(/filename="([^"]+)"/)?.[1]||'minimal-theme.zip';document.body.appendChild(link);link.click();link.remove();setTimeout(()=>URL.revokeObjectURL(url),10000);
                    setNotice(__( 'Saved version of “', 'minimal-theme-studio' )+record.project.name+__( ' ” exported.', 'minimal-theme-studio' ));
                }
            }catch(e){setError(e.message||__( 'Action unavailable.', 'minimal-theme-studio' ));}finally{setBusy(false);}
        }
        function chooseScreenshot(){
            const projectId=info.id;
            const frame=wp.media({title:__( 'Theme image', 'minimal-theme-studio' ),button:{text:__( 'Use this image', 'minimal-theme-studio' )},library:{type:['image/png','image/jpeg']},multiple:false});
            frame.on('select',()=>{const image=frame.state().get('selection').first().toJSON();if(!['image/png','image/jpeg'].includes(image.mime)){setError(__( 'Choose a PNG or JPG image.', 'minimal-theme-studio' ));return;}setInfo(previous=>previous?.id===projectId?{...previous,values:{...previous.values,screenshotId:image.id},screenshotUrl:image.sizes?.medium?.url||image.url}:previous);});
            frame.open();
        }
        function projectUrl(id){const url=new URL(window.location.href);if(id)url.searchParams.set('project',id);else url.searchParams.delete('project');return url.href;}
        useEffect(()=>{const id=new URL(window.location.href).searchParams.get('project');if(id)run({operation:'open',id},true);},[]);
        async function run(data,open=false){
            setBusy(true);setError('');
            try{const result=await request(data);if(open){config.images=result.images;setCurrent(result);window.history.replaceState(null,'',projectUrl(result.id));}else setProjects(result.projects);setDialog(null);}
            catch(e){setError(e.message||__( 'Action unavailable.', 'minimal-theme-studio' ));}
            finally{setBusy(false);}
        }
        async function back(){window.history.replaceState(null,'',projectUrl(null));setCurrent(null);await run({operation:'list'});}
        if(current)return el(wp.element.Fragment,null,el(Editor,{key:current.id,record:current,onBack:back}),el('footer',{className:'mts-plugin-footer'},'Minimal Theme Studio · '+config.version));
        function naming(operation,project){setName(project?(operation==='rename'?project.name:project.name+' — copie'):__( 'My new theme', 'minimal-theme-studio' ));setDialog({operation,project});setError('');}
        return el('div',{className:'mts-app mts-projects'},
            el('header',{className:'mts-projects-header'},
                el('div',{className:'mts-projects-brand'},el('span',null,'Minimal Theme Studio'),config.canConfigure&&el('a',{href:config.settingsUrl},__( 'Settings', 'minimal-theme-studio' ))),
                el('div',{className:'mts-projects-title-row'},el('h1',null,__( 'My projects', 'minimal-theme-studio' )),el(Button,{variant:'secondary',disabled:busy||projects.length>=config.projectLimit,onClick:()=>naming('create')},__( 'Add a project', 'minimal-theme-studio' )))),
            projects.length>=config.projectLimit&&el(Notice,{status:'info',isDismissible:false},__( 'Limit of ', 'minimal-theme-studio' )+config.projectLimit+__( ' projects reached. Existing projects can still be edited and exported. Delete a project to create another.', 'minimal-theme-studio' )),
            notice&&el(Notice,{status:'success',onRemove:()=>setNotice('')},notice),
            error&&el(Notice,{status:'error',onRemove:()=>setError('')},error),busy&&el(Spinner),
            !projects.length&&!busy&&el('p',{className:'mts-project-empty'},__( 'No projects yet. Create your first theme.', 'minimal-theme-studio' )),
            projects.length>0&&el('ul',{className:'mts-project-grid'},
                projects.map(project=>el('li',{key:project.id,className:'mts-project-item'},
                    el('div',{className:'mts-project-heading'},project.screenshotUrl&&el('img',{className:'mts-project-thumbnail',src:project.screenshotUrl,alt:'',width:40,height:40}),el('div',null,el('a',{href:projectUrl(project.id),className:'mts-project-title','aria-disabled':busy||undefined,onClick:event=>{if(busy){event.preventDefault();return;}if(event.ctrlKey||event.metaKey||event.shiftKey||event.altKey)return;event.preventDefault();run({operation:'open',id:project.id},true);},'aria-label':__( 'Open ', 'minimal-theme-studio' )+project.name},project.name),
                        el('div',{className:'mts-project-date',title:__( 'Last saved', 'minimal-theme-studio' )},new Date(project.updated).toLocaleString(document.documentElement.lang || undefined)),
                        el('div',{className:'mts-project-row-actions'},
                            el(Button,{variant:'link',disabled:busy,onClick:()=>naming('rename',project),'aria-label':__( 'Rename ', 'minimal-theme-studio' )+project.name},__( 'Rename', 'minimal-theme-studio' )),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy,onClick:()=>editInfo(project),'aria-expanded':info?.id===project.id,'aria-controls':'mts-info-'+project.id},__( 'Theme information', 'minimal-theme-studio' )),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy||!config.zipAvailable,onClick:()=>savedAction(project,'export'),title:__( 'Export the last saved version', 'minimal-theme-studio' )},__( 'Export ZIP', 'minimal-theme-studio' )),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',disabled:busy||!config.zipAvailable||!config.canInstall,onClick:()=>savedAction(project,'install'),title:config.canInstall?__( 'Install the last saved version', 'minimal-theme-studio' ):__( 'Your account cannot install themes', 'minimal-theme-studio' )},__( 'Install', 'minimal-theme-studio' )),
                            el('span',{'aria-hidden':true},' | '),
                            el(Button,{variant:'link',isDestructive:true,disabled:busy,onClick:()=>{setError('');setDialog({operation:'delete',project});},'aria-label':__( 'Delete ', 'minimal-theme-studio' )+project.name},__( 'Delete', 'minimal-theme-studio' ))))),
                    info?.id===project.id&&el('form',{id:'mts-info-'+project.id,className:'mts-project-info',onSubmit:saveInfo},
                        el('div',{className:'mts-project-image-control'},el('strong',null,__( 'Theme image', 'minimal-theme-studio' )),el('p',null,__( '1,200 × 900 px recommended — PNG or JPG.', 'minimal-theme-studio' )),
                            info.screenshotUrl&&el('img',{className:'mts-project-image-preview',src:info.screenshotUrl,alt:__( 'Theme image preview', 'minimal-theme-studio' )}),
                            el('div',{className:'mts-project-row-actions'},el(Button,{type:'button',variant:info.values.screenshotId?'link':'secondary',disabled:busy,onClick:chooseScreenshot},info.values.screenshotId?__( 'Replace', 'minimal-theme-studio' ):__( 'Choose an image', 'minimal-theme-studio' )),!!info.values.screenshotId&&el(Button,{type:'button',variant:'link',disabled:busy,onClick:()=>setInfo(previous=>({...previous,values:{...previous.values,screenshotId:0},screenshotUrl:''}))},__( 'Remove', 'minimal-theme-studio' )))),
                        el(TextareaControl,{label:__( 'Description', 'minimal-theme-studio' ),value:info.values.description,rows:3,maxLength:2000,disabled:busy,onChange:value=>setInfo(previous=>({...previous,values:{...previous.values,description:value}}))}),
                        el('div',{className:'mts-project-info-fields'},[['author',__( 'Author', 'minimal-theme-studio' )],['authorUri',__( 'Author website', 'minimal-theme-studio' )],['themeVersion',__( 'Theme version', 'minimal-theme-studio' )],['themeUri',__( 'Theme website', 'minimal-theme-studio' )],['license',__( 'License', 'minimal-theme-studio' )],['licenseUri',__( 'License URL', 'minimal-theme-studio' )]].map(([key,label])=>el(TextControl,{key,label,type:key.endsWith('Uri')?'url':'text',value:info.values[key],maxLength:500,disabled:busy,onChange:value=>setInfo(previous=>({...previous,values:{...previous.values,[key]:value}}))}))),
                        el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'secondary',type:'submit',disabled:busy,isBusy:busy},__( 'Save', 'minimal-theme-studio' )),el(Button,{variant:'tertiary',type:'button',disabled:busy,onClick:()=>setInfo(null)},__( 'Cancel', 'minimal-theme-studio' ))))))),
            installPlan&&el(Modal,{title:__( 'Replace the existing theme?', 'minimal-theme-studio' ),onRequestClose:()=>{if(!busy){setInstallPlan(null);setError('');}},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                el('p',null,__( 'The theme “', 'minimal-theme-studio' )+installPlan.target.name+__( '” already exists in the directory ', 'minimal-theme-studio' )+installPlan.target.slug+'.'),
                installPlan.target.inUse&&el(Notice,{status:'warning',isDismissible:false},__( 'The site uses this theme. Replacing it will change the site\'s appearance immediately.', 'minimal-theme-studio' )),
                el('p',null,__( 'Files in this directory will be replaced. Gutenberg keeps saved styles and templates, which may still take precedence.', 'minimal-theme-studio' )),
                el(wp.components.CheckboxControl,{label:__( 'I confirm that I want to replace this theme\'s files.', 'minimal-theme-studio' ),checked:replaceConfirmed,onChange:setReplaceConfirmed,disabled:busy,__nextHasNoMarginBottom:true}),
                error&&el(Notice,{status:'error',isDismissible:false},error),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>{setInstallPlan(null);setError('');}},__( 'Cancel', 'minimal-theme-studio' )),el(Button,{variant:'primary',disabled:busy||!replaceConfirmed,isBusy:busy,onClick:()=>installSaved(installPlan,true)},__( 'Replace theme', 'minimal-theme-studio' )))),
            dialog&&el(Modal,{title:dialog.operation==='delete'?__( 'Delete the project?', 'minimal-theme-studio' ):dialog.operation==='duplicate'?__( 'Duplicate project', 'minimal-theme-studio' ):dialog.operation==='rename'?__( 'Rename theme', 'minimal-theme-studio' ):__( 'New project', 'minimal-theme-studio' ),onRequestClose:()=>{if(!busy)setDialog(null);},shouldCloseOnClickOutside:!busy,shouldCloseOnEsc:!busy},
                projects.length>=config.projectLimit&&el(Notice,{status:'info',isDismissible:false},__( 'Limit of ', 'minimal-theme-studio' )+config.projectLimit+__( ' projects reached. Existing projects can still be edited and exported. Delete a project to create another.', 'minimal-theme-studio' )),
            error&&el(Notice,{status:'error',isDismissible:false},error),
                dialog.operation==='delete'?el('p',null,__( 'The project “', 'minimal-theme-studio' )+dialog.project.name+__( ' ” will be permanently deleted. Media and previously exported themes will be kept.', 'minimal-theme-studio' )):el(TextControl,{label:__( 'Theme name', 'minimal-theme-studio' ),value:name,maxLength:160,onChange:setName,disabled:busy,__nextHasNoMarginBottom:true}),
                el('div',{className:'mts-project-dialog-actions'},el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setDialog(null)},__( 'Cancel', 'minimal-theme-studio' )),el(Button,{variant:'primary',isDestructive:dialog.operation==='delete',disabled:busy||(dialog.operation!=='delete'&&!name.trim()),isBusy:busy,onClick:()=>run({operation:dialog.operation,id:dialog.project?.id,revision:dialog.project?.revision,name:name.trim(),confirm:dialog.operation==='delete'},!['delete','rename'].includes(dialog.operation))},dialog.operation==='delete'?__( 'Delete permanently', 'minimal-theme-studio' ):dialog.operation==='duplicate'?__( 'Duplicate and open', 'minimal-theme-studio' ):dialog.operation==='rename'?__( 'Rename', 'minimal-theme-studio' ):__( 'Create and open', 'minimal-theme-studio' )))));
    }
    window.MTS_ProjectsUI={Home};
}());
