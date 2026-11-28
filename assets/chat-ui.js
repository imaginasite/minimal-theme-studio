/* Local conversation state; proposals use the shared project validator. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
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
            const picker=wp.media({title:__( 'Reference image', 'minimal-theme-studio' ),button:{text:__( 'Use as reference', 'minimal-theme-studio' )},library:{type:['image/jpeg','image/png','image/webp']},multiple:false});
            picker.on('select',()=>{const item=picker.state().get('selection').first().toJSON();setImage({id:item.id,url:item.sizes?.medium?.url||item.url,name:item.title||__( 'Reference image', 'minimal-theme-studio' )});});picker.open();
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
                if(base!==serialize(latest.current))setError(__( 'The project changed during generation. Request a new proposal to include the changes.', 'minimal-theme-studio' ));
            }catch(e){if(mounted.current&&e.name!=='AbortError'){setError(e.message||__( 'Proposal unavailable.', 'minimal-theme-studio' ));setDiagnostic(e.data?.diagnostic||null);if(e.data?.diagnostic){setConfigError(true);setProviderOpen(true);setConnection(null);}}}
            finally{if(mounted.current)setBusy(false);}
        }
        async function inspect(mode){
            if(busy)return;setProviderOpen(true);setConfigError(false);setBusy(true);setError('');setDiagnostic(null);setTestResult('');controller.current=new AbortController();
            try{const result=await wp.apiFetch({path:'/minimal-theme-studio/v1/chat',method:'POST',signal:controller.current.signal,headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},data:{project,prompt:'Connection test',provider,model,mode,timeout}});
                if(!mounted.current)return;
                if(mode==='models'){if(!result.models?.length)throw new Error(__( 'No text model is available for this provider. Check its configuration and try again.', 'minimal-theme-studio' ));setModels(result.models);}else {setConnection({provider:result.provider,model:result.model});setTestResult(__( 'Test successful · ', 'minimal-theme-studio' )+result.provider+' · '+result.model+__( '. A full proposal may use more of your quota.', 'minimal-theme-studio' ));}
            }catch(e){if(mounted.current&&e.name!=='AbortError'){setError(e.message||__( 'Test unavailable.', 'minimal-theme-studio' ));setDiagnostic(e.data?.diagnostic||null);setConfigError(true);setProviderOpen(true);setConnection(null);}}
            finally{if(mounted.current)setBusy(false);}
        }
        function clear(){setPrompt('');setMessages([]);setCandidate(null);setImage(null);setError('');setDiagnostic(null);onClosePreview();}
        async function saveSettings(){setBusy(true);setError('');try{await wp.apiFetch({path:'/minimal-theme-studio/v1/tool-settings',method:'POST',headers:{'X-WP-Nonce':MTS_CONFIG.restNonce},data:{provider,model,maxTokens,timeout}});setTestResult(__( 'Settings saved. Reload any open Studio tabs to use them.', 'minimal-theme-studio' ));}catch(e){setError(e.message);setConfigError(true);}finally{setBusy(false);}}
        if(settingsMode)return el('section',{className:'mts-chat mts-tool-chat-settings'},
            el('div',{className:'mts-chat-provider-content'},
            !status.available||!status.supported?el(Notice,{status:'warning',isDismissible:false},__( 'The WordPress AI Client is unavailable or disabled.', 'minimal-theme-studio' )):
            !status.providers.length&&el(Notice,{status:'warning',isDismissible:false},__( 'Configure an AI provider in WordPress, then reload Studio.', 'minimal-theme-studio' )),
            el(SelectControl,{label:__( 'Provider', 'minimal-theme-studio' ),value:provider,options:[{value:'',label:__( 'Automatic · WordPress', 'minimal-theme-studio' )},...status.providers.map(p=>({value:p.id,label:p.name}))],onChange:v=>{setProvider(v);setModel('');setModels([]);setTestResult('');setConnection(null);setError('');setDiagnostic(null);},disabled:busy,__nextHasNoMarginBottom:true}),
            provider&&(models.length?el(SelectControl,{label:__( 'Model', 'minimal-theme-studio' ),value:model,options:[{value:'',label:__( 'Choose a model', 'minimal-theme-studio' ),disabled:true},...models.map(m=>({value:m.id,label:m.name+' · '+m.id}))],onChange:v=>{setModel(v);setTestResult('');setConnection(null);setError('');setDiagnostic(null);},disabled:busy,__nextHasNoMarginBottom:true}):el(Button,{variant:'secondary',disabled:busy,onClick:()=>inspect('models')},__( 'Load models', 'minimal-theme-studio' ))),
            el('div',{className:'mts-chat-actions'},provider&&models.length>0&&el(Button,{variant:'tertiary',disabled:busy,onClick:()=>inspect('models')},__( 'Refresh templates', 'minimal-theme-studio' )),el(Button,{variant:'secondary',disabled:busy||!!provider&&!model||!status.available||!status.supported||!status.providers.length,onClick:()=>inspect('test')},__( 'Test connection', 'minimal-theme-studio' ))),
            el('p',{className:'mts-help'},__( 'The test sends a short prompt and uses your API quota. It omits the design and image. Models in the list may incur charges.', 'minimal-theme-studio' )),
            testResult&&el(Notice,{status:'success',isDismissible:false},testResult),
            error&&configError&&el(Notice,{status:'error',isDismissible:false},el('p',null,error),diagnostic&&el('small',null,__( 'Diagnostic: ', 'minimal-theme-studio' ),diagnostic.category,' · ',diagnostic.code,diagnostic.httpStatus?' · HTTP '+diagnostic.httpStatus:'')),
            el('div',{className:'mts-chat-options'},
                el(SelectControl,{label:__( 'Maximum response', 'minimal-theme-studio' ),value:String(maxTokens),options:[{value:'2048',label:__( '2,048 tokens · default', 'minimal-theme-studio' )},{value:'4096',label:__( '4,096 tokens', 'minimal-theme-studio' )},{value:'8192',label:__( '8,192 tokens', 'minimal-theme-studio' )}],onChange:v=>setMaxTokens(Number(v)),disabled:busy,__nextHasNoMarginBottom:true}),
                el(SelectControl,{label:__( 'Timeout', 'minimal-theme-studio' ),value:String(timeout),options:[{value:'0',label:__( 'WordPress default', 'minimal-theme-studio' )},{value:'60',label:__( '60 seconds', 'minimal-theme-studio' )},{value:'90',label:__( '90 seconds', 'minimal-theme-studio' )}],onChange:v=>setTimeoutSeconds(Number(v)),disabled:busy,__nextHasNoMarginBottom:true}),
                el('p',{className:'mts-help'},__( 'A higher budget may increase API usage. PHP and server timeout limits still apply. Failed requests are not retried automatically.', 'minimal-theme-studio' ))),
                el('a',{href:status.settingsUrl,target:'_blank',rel:'noopener noreferrer'},__( 'Configure providers ', 'minimal-theme-studio' ),el('span',{className:'dashicons dashicons-external','aria-hidden':true}))),el(Button,{variant:'primary',disabled:busy||!!provider&&!model,onClick:saveSettings},__( 'Save AI settings', 'minimal-theme-studio' )));
        return el('section',{className:'mts-chat'+(providerOpen?'':' is-provider-collapsed'),'aria-label':__( 'Design assistant', 'minimal-theme-studio' )},
            el('div',{className:'mts-chat-heading'},el('h2',null,__( 'Design assistant', 'minimal-theme-studio' )),el(Button,{variant:'tertiary',className:'mts-chat-new',disabled:busy,onClick:clear},el('span',{className:'dashicons dashicons-editor-removeformatting','aria-hidden':true}),__( 'New', 'minimal-theme-studio' ))),
            el('div',{className:'mts-chat-settings-link'},
                el('div',{className:'mts-chat-provider-row'},el('span',{className:'mts-help'},(status.providers.find(p=>p.id===provider)?.name||__( 'WordPress · Automatic', 'minimal-theme-studio' ))+(model?' · '+model:'')),
                    status.canConfigure&&el('a',{className:'mts-chat-modify',href:status.pluginSettingsUrl,target:'_blank',rel:'noopener noreferrer',title:__( 'Change the provider and model in the plugin settings', 'minimal-theme-studio' )},__( 'Edit ↗', 'minimal-theme-studio' ))),
                error&&configError&&el(Notice,{status:'error',isDismissible:false},error,diagnostic&&el('small',null,__( 'Diagnostic: ', 'minimal-theme-studio' )+diagnostic.category+' · '+diagnostic.code))),
            el('div',{className:'mts-chat-log',ref:log,hidden:!messages.length,'aria-live':'polite'},messages.map((m,i)=>el('div',{key:i,className:'mts-chat-message is-'+m.role},el('strong',null,m.role==='user'?__( 'You', 'minimal-theme-studio' ):__( 'Assistant', 'minimal-theme-studio' )),el('p',null,m.content)))),
            candidate&&el('section',{className:'mts-chat-proposal'},el('strong',null,candidate.changesCount?__( 'Proposal · ', 'minimal-theme-studio' )+candidate.changesCount+' modification'+(candidate.changesCount>1?'s':''):__( 'No changes proposed', 'minimal-theme-studio' )),
                candidate.provider&&el('p',{className:'mts-help'},candidate.provider+' · '+candidate.model),
                stale&&el(Notice,{status:'warning',isDismissible:false},__( 'The project changed. Request a new proposal.', 'minimal-theme-studio' )),
                candidate.changes.length>0&&el('details',null,el('summary',null,__( 'See changes', 'minimal-theme-studio' )),el('ul',null,candidate.changes.slice(0,30).map((c,i)=>el('li',{key:i},el('code',null,c.path),' : ',String(c.before??__( 'default', 'minimal-theme-studio' )),' → ',String(c.after??__( 'default', 'minimal-theme-studio' ))))),candidate.changesCount>30&&el('p',{className:'mts-help'},__( 'Preview limited to the first 30 changes.', 'minimal-theme-studio' ))),
                candidate.changesCount>0&&el('div',{className:'mts-chat-actions'},el(Button,{variant:'secondary',disabled:busy||stale,onClick:()=>{if(previewing){onClosePreview();}else{onPreview(candidate.project);}}},previewing?__( 'Close preview', 'minimal-theme-studio' ):__( 'Preview changes', 'minimal-theme-studio' )),el(Button,{variant:'primary',disabled:busy||stale,onClick:()=>{onApply(candidate.project);setCandidate(null);}},__( 'Apply', 'minimal-theme-studio' ))),
                candidate.changesCount>0&&el('p',{className:'mts-help'},__( 'Refine the proposal with another message or apply it and save the project. You can still undo the change.', 'minimal-theme-studio' ))),
            image&&el('div',{className:'mts-chat-image'},el('img',{src:image.url,alt:__( 'Reference: ', 'minimal-theme-studio' )+image.name}),el('span',null,image.name),el(Button,{variant:'tertiary',disabled:busy,onClick:()=>setImage(null),'aria-label':__( 'Remove reference image', 'minimal-theme-studio' )},'×')),
            el('div',{className:'mts-chat-prompt-label'},el('label',{htmlFor:requestId},__( 'Your request', 'minimal-theme-studio' )),
                el(Tooltip,{className:'mts-chat-suggestions',text:__( 'Describe the mood or attach a screenshot. For example, “A warm editorial style with simple headings and burgundy buttons.”', 'minimal-theme-studio' )},
                    el(Button,{variant:'tertiary',className:'mts-chat-prompt-info','aria-label':__( 'Suggestions for your request', 'minimal-theme-studio' )},el('span',{className:'dashicons dashicons-info-outline','aria-hidden':true})))),
            el(TextareaControl,{id:requestId,value:prompt,rows:4,maxLength:3000,onChange:setPrompt,disabled:busy,placeholder:__( 'Describe the design or changes…', 'minimal-theme-studio' ),__nextHasNoMarginBottom:true,onKeyDown:e=>{if(e.key==='Enter'&&(e.ctrlKey||e.metaKey)){e.preventDefault();send();}}}),
            el('div',{className:'mts-chat-actions'},el(Button,{variant:'secondary',disabled:busy,onClick:chooseImage},image?__( 'Change image', 'minimal-theme-studio' ):__( 'Attach an image', 'minimal-theme-studio' )),el(Button,{variant:'primary',disabled:busy||!!provider&&!model||!prompt.trim()||!status.available||!status.supported||!status.providers.length,onClick:send},busy?el(Spinner):__( 'Propose changes', 'minimal-theme-studio' ))),
            el('p',{className:'mts-help mts-chat-disclosure'},__( 'The selected provider receives the project settings, recent messages, and the attached image. In automatic mode WordPress selects the provider. Usage depends on your API agreement. This version does not visit URLs.', 'minimal-theme-studio' )),
            error&&!configError&&el(Notice,{status:'error',isDismissible:false},el('p',null,error),diagnostic&&el('small',null,__( 'Diagnostic: ', 'minimal-theme-studio' ),diagnostic.category,' · ',diagnostic.code,diagnostic.httpStatus?' · HTTP '+diagnostic.httpStatus:'')));
    }
    window.MTS_ChatUI={Chat};
})();
