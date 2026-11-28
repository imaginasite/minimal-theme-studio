/* Connection status only. Credentials are managed by WordPress and the MCP client. */
(function(){
    'use strict';
    const{createElement:el,useState}=wp.element,{ToggleControl,Notice,TextControl}=wp.components;
    function Panel({plain=false}={}){
        const[status,setStatus]=useState(MTS_CONFIG.ai),[busy,setBusy]=useState(false),[error,setError]=useState('');
        async function change(enabled){
            setBusy(true);setError('');
            try{setStatus(await wp.apiFetch({path:'/minimal-theme-studio/v1/ai-settings',method:'POST',data:{enabled},headers:{'X-WP-Nonce':MTS_CONFIG.restNonce}}));}
            catch(e){setError(e.message||'Connexion impossible.');}finally{setBusy(false);}
        }
        return el(plain?'div':MTS_Panels.Panel,plain?{className:'mts-external-settings'}:{title:'Connexion IA',id:'general-ai',initialOpen:false},
            !status.available?el('p',null,'Les Abilities nécessitent WordPress 6.9 ou une version supérieure.'):
            el(ToggleControl,{label:'Autoriser les actions du Studio pour les assistants connectés',checked:status.enabled,disabled:busy||!status.canConfigure,onChange:change,__nextHasNoMarginBottom:true}),
            error&&el(Notice,{status:'error',isDismissible:false},error),
            el('p',{className:'mts-help'},'Abilities WordPress : '+(status.available?'disponibles':'indisponibles')+' · MCP Adapter : '+(status.mcp?'détecté':'non détecté')+'.'),
            el('p',{className:'mts-help'},'Les assistants accèdent uniquement aux projets du compte WordPress connecté. Après une modification externe, rouvrez le projet dans le Studio.'),
            status.available&&status.enabled&&el(TextControl,{label:'Adresse MCP par défaut',value:status.endpoint,readOnly:true,__nextHasNoMarginBottom:true}),
            el('p',{className:'mts-help'},'Pour une connexion MCP, installez et activez MCP Adapter. L’authentification dépend du client : mot de passe d’application WordPress ou solution OAuth compatible. Aucun secret n’est stocké dans Studio.'),
            el(plain?'div':'details',{className:'mts-available-actions'},el(plain?'h3':'summary',null,'Actions disponibles · '+status.abilities.length),el('ul',null,status.abilities.map(name=>el('li',{key:name},el('code',null,name)))),el('p',{className:'mts-help'},'Les modifications concernent le projet enregistré. Installation, activation et suppression restent dans l’interface.')));
    }
    window.MTS_AbilitiesUI={Panel};
})();
