/* Connection status only. Credentials are managed by WordPress and the MCP client. */
(function(){
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);
    const{createElement:el,useState}=wp.element,{ToggleControl,Notice,TextControl}=wp.components;
    function Panel({plain=false}={}){
        const[status,setStatus]=useState(MTS_CONFIG.ai),[busy,setBusy]=useState(false),[error,setError]=useState('');
        async function change(enabled){
            setBusy(true);setError('');
            try{setStatus(await wp.apiFetch({path:'/minimal-theme-studio/v1/ai-settings',method:'POST',data:{enabled},headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}}));}
            catch(e){setError(e.message||__( 'Unable to connect.', 'minimal-theme-studio' ));}finally{setBusy(false);}
        }
        return el(plain?'div':MTS_Panels.Panel,plain?{className:'mts-external-settings'}:{title:__( 'AI connection', 'minimal-theme-studio' ),id:'general-ai',initialOpen:false},
            !status.available?el('p',null,__( 'Abilities require WordPress 6.9 or later.', 'minimal-theme-studio' )):
            el(ToggleControl,{label:__( 'Allow Studio actions for connected assistants', 'minimal-theme-studio' ),checked:status.enabled,disabled:busy||!status.canConfigure,onChange:change,__nextHasNoMarginBottom:true}),
            error&&el(Notice,{status:'error',isDismissible:false},error),
            el('p',{className:'mts-help'},__( 'WordPress Abilities: ', 'minimal-theme-studio' )+(status.available?'disponibles':'indisponibles')+' · MCP Adapter : '+(status.mcp?__( 'detected', 'minimal-theme-studio' ):__( 'not detected', 'minimal-theme-studio' ))+'.'),
            el('p',{className:'mts-help'},__( 'Assistants can only access projects for the connected WordPress account. Reopen the project in Studio after an external edit.', 'minimal-theme-studio' )),
            status.available&&status.enabled&&el(TextControl,{label:__( 'Default MCP address', 'minimal-theme-studio' ),value:status.endpoint,readOnly:true,__nextHasNoMarginBottom:true}),
            el('p',{className:'mts-help'},__( 'To connect with MCP, install and activate MCP Adapter. Depending on the client, use a WordPress application password or compatible OAuth. Studio stores no secrets.', 'minimal-theme-studio' )),
            el(plain?'div':'details',{className:'mts-available-actions'},el(plain?'h3':'summary',null,__( 'Available actions · ', 'minimal-theme-studio' )+status.abilities.length),el('ul',null,status.abilities.map(name=>el('li',{key:name},el('code',null,name)))),el('p',{className:'mts-help'},__( 'Changes apply to the saved project. Installation, activation, and deletion remain in the interface.', 'minimal-theme-studio' ))));
    }
    window.MTS_AbilitiesUI={Panel};
})();
