/* Local conversation state; proposals use the shared project validator. */
(function(){
    'use strict';
    function diff(before,after,path='',out=[]){
        if(JSON.stringify(before)===JSON.stringify(after))return out;
        if((before&&typeof before==='object'||after&&typeof after==='object')&&(!before||typeof before==='object')&&(!after||typeof after==='object')){
            for(const key of new Set([...Object.keys(before||{}),...Object.keys(after||{})]))diff(before?.[key],after?.[key],path?path+'.'+key:key,out);
        }else out.push({path,before:before??null,after:after??null});
        return out;
    }
    if(typeof module!=='undefined')module.exports={diff};
    if(typeof wp==='undefined')return;
    const{createElement:el,useState,useRef,useEffect}=wp.element,{Button,TextareaControl,SelectControl,Notice,Spinner,Tooltip}=wp.components;
    const serialize=p=>JSON.stringify(p);
    function Chat({project,selection,onApply,onPreview,onClosePreview,isPreviewing,settingsMode=false}){
        const status=MTS_CONFIG.chat,[provider,setProvider]=useState(MTS_CONFIG.chat.defaults?.provider||''),[prompt,setPrompt]=useState(''),[messages,setMessages]=useState([]),[image,setImage]=useState(null),[candidate,setCandidate]=useState(null),[busy,setBusy]=useState(false),[error,setError]=useState('');
        const previewing=isPreviewing,requestId=wp.element.useId();
        const [providerOpen,setProviderOpen]=useState(true),[connection,setConnection]=useState(null),[configError,setConfigError]=useState(false);
        const [model,setModel]=useState(MTS_CONFIG.chat.defaults?.model||''),[models,setModels]=useState(MTS_CONFIG.chat.defaults?.model?[{id:MTS_CONFIG.chat.defaults.model,name:MTS_CONFIG.chat.defaults.model}]:[]),[testResult,setTestResult]=useState('');
        const [maxTokens,setMaxTokens]=useState(MTS_CONFIG.chat.defaults?.maxTokens||2048),[timeout,setTimeoutSeconds]=useState(MTS_CONFIG.chat.defaults?.timeout||0),[diagnostic,setDiagnostic]=useState(null);
        const log=useRef(null),latest=useRef(project),mounted=useRef(true),controller=useRef(null);latest.current=project;
        useEffect(()=>{mounted.current=true;return()=>{mounted.current=false;controller.current?.abort();};},[]);
        useEffect(()=>{if(log.current)log.current.scrollTop=log.current.scrollHeight;},[messages]);
        const stale=!!candidate&&candidate.base!==serialize(project);
        useEffect(()=>{if(stale&&previewing){onClosePreview();}},[stale,previewing]);
        function chooseImage(){
            const picker=wp.media({title:'Image de référence',button:{text:'Utiliser comme référence'},library:{type:['image/jpeg','image/png','image/webp']},multiple:false});
            picker.on('select',()=>{const item=picker.state().get('selection').first().toJSON();setImage({id:item.id,url:item.sizes?.medium?.url||item.url,name:item.title||'Image de référence'});});picker.open();
        }
        async function send(){
            if(busy||!prompt.trim())return;
            const text=prompt.trim(),base=serialize(project),working=candidate&&!stale?candidate.project:project,history=messages.slice(-8).map(({role,content})=>({role,content}));
            while(history.length&&new TextEncoder().encode(JSON.stringify(history)).length>32768)history.shift();
            setBusy(true);setError('');setDiagnostic(null);setConfigError(false);if(connection)setProviderOpen(false);controller.current=new AbortController();
            try{
                const result=await wp.apiFetch({path:'/minimal-theme-studio/v1/chat',method:'POST',headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},signal:controller.current.signal,data:{project:working,prompt:text,provider,imageId:image?.id||0,messages:history,selection,maxTokens,timeout,model}});
                if(!mounted.current)return;
                setConnection({provider:result.provider,model:result.model});setProviderOpen(false);
                setMessages(previous=>[...previous,{role:'user',content:text},{role:'assistant',content:result.summary}].slice(-12));setPrompt('');
                const differences=diff(project,result.project),next={...result,base,changes:differences.slice(0,200),changesCount:differences.length,changesTruncated:differences.length>200};setCandidate(next);onClosePreview();
                if(base!==serialize(latest.current))setError('Le projet a changé pendant la génération. Demandez une nouvelle proposition pour prendre en compte ces modifications.');
            }catch(e){if(mounted.current&&e.name!=='AbortError'){setError(e.message||'Proposition indisponible.');setDiagnostic(e.data?.diagnostic||null);if(e.data?.diagnostic){setConfigError(true);setProviderOpen(true);setConnection(null);}}}
            finally{if(mounted.current)setBusy(false);}
        }
        async function inspect(mode){
            if(busy)return;setProviderOpen(true);setConfigError(false);setBusy(true);setError('');setDiagnostic(null);setTestResult('');controller.current=new AbortController();
            try{const result=await wp.apiFetch({path:'/minimal-theme-studio/v1/chat',method:'POST',signal:controller.current.signal,headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},data:{project,prompt:'Connection test',provider,model,mode,timeout}});
                if(!mounted.current)return;
                if(mode==='models'){if(!result.models?.length)throw new Error('Aucun modèle texte disponible pour ce fournisseur. Vérifiez sa configuration puis réessayez.');setModels(result.models);}else {setConnection({provider:result.provider,model:result.model});setTestResult('Test réussi · '+result.provider+' · '+result.model+'. Une proposition complète peut nécessiter davantage de quota.');}
            }catch(e){if(mounted.current&&e.name!=='AbortError'){setError(e.message||'Test indisponible.');setDiagnostic(e.data?.diagnostic||null);setConfigError(true);setProviderOpen(true);setConnection(null);}}
            finally{if(mounted.current)setBusy(false);}
        }
        function clear(){setPrompt('');setMessages([]);setCandidate(null);setImage(null);setError('');setDiagnostic(null);onClosePreview();}
        async function saveSettings(){setBusy(true);setError('');try{await wp.apiFetch({path:'/minimal-theme-studio/v1/tool-settings',method:'POST',headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},data:{provider,model,maxTokens,timeout}});setTestResult('Réglages enregistrés. Rechargez les onglets Studio déjà ouverts pour les utiliser.');}catch(e){setError(e.message);setConfigError(true);}finally{setBusy(false);}}
        if(settingsMode)return el('section',{className:'mts-chat mts-tool-chat-settings'},
            el('div',{className:'mts-chat-provider-content'},
            !status.available||!status.supported?el(Notice,{status:'warning',isDismissible:false},'Le client IA de WordPress est indisponible ou désactivé.'):
            !status.providers.length&&el(Notice,{status:'warning',isDismissible:false},'Configurez un fournisseur IA dans WordPress, puis rechargez le Studio.'),
            el(SelectControl,{label:'Fournisseur',value:provider,options:[{value:'',label:'Automatique · WordPress'},...status.providers.map(p=>({value:p.id,label:p.name}))],onChange:v=>{setProvider(v);setModel('');setModels([]);setTestResult('');setConnection(null);setError('');setDiagnostic(null);},disabled:busy,__nextHasNoMarginBottom:true}),
            provider&&(models.length?el(SelectControl,{label:'Modèle',value:model,options:[{value:'',label:'Choisir un modèle',disabled:true},...models.map(m=>({value:m.id,label:m.name+' · '+m.id}))],onChange:v=>{setModel(v);setTestResult('');setConnection(null);setError('');setDiagnostic(null);},disabled:busy,__nextHasNoMarginBottom:true}):el(Button,{variant:'secondary',disabled:busy,onClick:()=>inspect('models')},'Charger les modèles')),
            el('div',{className:'mts-chat-actions'},provider&&models.length>0&&el(Button,{variant:'tertiary',disabled:busy,onClick:()=>inspect('models')},'Actualiser les modèles'),el(Button,{variant:'secondary',disabled:busy||!!provider&&!model||!status.available||!status.supported||!status.providers.length,onClick:()=>inspect('test')},'Tester la connexion')),
            el('p',{className:'mts-help'},'Le test envoie une courte consigne sans le design ni l’image. Il utilise le quota API. La liste des modèles ne garantit pas leur gratuité.'),
            testResult&&el(Notice,{status:'success',isDismissible:false},testResult),
            error&&configError&&el(Notice,{status:'error',isDismissible:false},el('p',null,error),diagnostic&&el('small',null,'Diagnostic : ',diagnostic.category,' · ',diagnostic.code,diagnostic.httpStatus?' · HTTP '+diagnostic.httpStatus:'')),
            el('div',{className:'mts-chat-options'},
                el(SelectControl,{label:'Réponse maximale',value:String(maxTokens),options:[{value:'2048',label:'2 048 tokens · défaut'},{value:'4096',label:'4 096 tokens'},{value:'8192',label:'8 192 tokens'}],onChange:v=>setMaxTokens(Number(v)),disabled:busy,__nextHasNoMarginBottom:true}),
                el(SelectControl,{label:'Délai d’attente',value:String(timeout),options:[{value:'0',label:'Défaut WordPress'},{value:'60',label:'60 secondes'},{value:'90',label:'90 secondes'}],onChange:v=>setTimeoutSeconds(Number(v)),disabled:busy,__nextHasNoMarginBottom:true}),
                el('p',{className:'mts-help'},'Un budget plus élevé peut augmenter la consommation API. Le délai reste soumis aux limites de PHP et du serveur. Aucun nouvel appel automatique après un échec.')),
                el('a',{href:status.settingsUrl,target:'_blank',rel:'noopener noreferrer'},'Configurer les fournisseurs ',el('span',{className:'dashicons dashicons-external','aria-hidden':true}))),el(Button,{variant:'primary',disabled:busy||!!provider&&!model,onClick:saveSettings},'Enregistrer les réglages IA'));
        return el('section',{className:'mts-chat'+(providerOpen?'':' is-provider-collapsed'),'aria-label':'Assistant de design'},
            el('div',{className:'mts-chat-heading'},el('h2',null,'Assistant de design'),el(Button,{variant:'tertiary',className:'mts-chat-new',disabled:busy,onClick:clear},el('span',{className:'dashicons dashicons-editor-removeformatting','aria-hidden':true}),'Nouveau')),
            el('div',{className:'mts-chat-settings-link'},
                el('div',{className:'mts-chat-provider-row'},el('span',{className:'mts-help'},(status.providers.find(p=>p.id===provider)?.name||'WordPress · Automatique')+(model?' · '+model:'')),
                    status.canConfigure&&el('a',{className:'mts-chat-modify',href:status.pluginSettingsUrl,target:'_blank',rel:'noopener noreferrer',title:'Modifier le fournisseur et le modèle dans les réglages du plugin'},'Modifier ↗')),
                error&&configError&&el(Notice,{status:'error',isDismissible:false},error,diagnostic&&el('small',null,'Diagnostic : '+diagnostic.category+' · '+diagnostic.code))),
            el('div',{className:'mts-chat-log',ref:log,hidden:!messages.length,'aria-live':'polite'},messages.map((m,i)=>el('div',{key:i,className:'mts-chat-message is-'+m.role},el('strong',null,m.role==='user'?'Vous':'Assistant'),el('p',null,m.content)))),
            candidate&&el('section',{className:'mts-chat-proposal'},el('strong',null,candidate.changesCount?'Proposition · '+candidate.changesCount+' modification'+(candidate.changesCount>1?'s':''):'Aucune modification proposée'),
                candidate.provider&&el('p',{className:'mts-help'},candidate.provider+' · '+candidate.model),
                stale&&el(Notice,{status:'warning',isDismissible:false},'Le projet a changé. Demandez une nouvelle proposition.'),
                candidate.changes.length>0&&el('details',null,el('summary',null,'Voir les changements'),el('ul',null,candidate.changes.slice(0,30).map((c,i)=>el('li',{key:i},el('code',null,c.path),' : ',String(c.before??'défaut'),' → ',String(c.after??'défaut')))),candidate.changesCount>30&&el('p',{className:'mts-help'},'Aperçu limité aux 30 premiers changements.')),
                candidate.changesCount>0&&el('div',{className:'mts-chat-actions'},el(Button,{variant:'secondary',disabled:busy||stale,onClick:()=>{if(previewing){onClosePreview();}else{onPreview(candidate.project);}}},previewing?'Fermer l’aperçu':'Prévisualiser'),el(Button,{variant:'primary',disabled:busy||stale,onClick:()=>{onApply(candidate.project);setCandidate(null);}},'Appliquer')),
                candidate.changesCount>0&&el('p',{className:'mts-help'},'Affinez la proposition par un autre message, ou appliquez-la puis enregistrez le projet. Annuler reste disponible.')),
            image&&el('div',{className:'mts-chat-image'},el('img',{src:image.url,alt:'Référence : '+image.name}),el('span',null,image.name),el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setImage(null),'aria-label':'Retirer l’image de référence'},'×')),
            el('div',{className:'mts-chat-prompt-label'},el('label',{htmlFor:requestId},'Votre demande'),
                el(Tooltip,{className:'mts-chat-suggestions',text:'Décris l’ambiance souhaitée ou joins une capture : « Un style éditorial chaleureux, titres sobres et boutons bordeaux. »'},
                    el(Button,{variant:'tertiary',className:'mts-chat-prompt-info','aria-label':'Suggestions pour votre demande'},el('span',{className:'dashicons dashicons-info-outline','aria-hidden':true})))),
            el(TextareaControl,{id:requestId,value:prompt,rows:4,maxLength:3000,onChange:setPrompt,disabled:busy,placeholder:'Décris le design ou les ajustements…',__nextHasNoMarginBottom:true,onKeyDown:e=>{if(e.key==='Enter'&&(e.ctrlKey||e.metaKey)){e.preventDefault();send();}}}),
            el('div',{className:'mts-chat-actions'},el(Button,{variant:'secondary',disabled:busy,onClick:chooseImage},image?'Changer l’image':'Joindre une image'),el(Button,{variant:'primary',disabled:busy||!!provider&&!model||!prompt.trim()||!status.available||!status.supported||!status.providers.length,onClick:send},busy?el(Spinner):'Proposer')),
            el('p',{className:'mts-help mts-chat-disclosure'},'Les réglages du projet, les échanges récents et l’image jointe sont transmis au fournisseur choisi, ou sélectionné par WordPress en mode automatique. La consommation dépend de votre contrat API. Les URL ne sont pas consultées dans cette version.'),
            error&&!configError&&el(Notice,{status:'error',isDismissible:false},el('p',null,error),diagnostic&&el('small',null,'Diagnostic : ',diagnostic.category,' · ',diagnostic.code,diagnostic.httpStatus?' · HTTP '+diagnostic.httpStatus:'')));
    }
    window.MTS_ChatUI={Chat};
})();
