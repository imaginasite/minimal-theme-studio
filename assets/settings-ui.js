(function(){'use strict';const el=wp.element.createElement;
function Settings(){return el('div',{className:'mts-tool-settings'},
    el('p',{className:'mts-settings-back'},el('a',{href:MTS_CONFIG.studioUrl},'← Projets du Studio')),
    el('section',{'aria-labelledby':'mts-ai-settings-title'},el('h2',{id:'mts-ai-settings-title'},'Assistant IA'),el(MTS_ChatUI.Chat,{settingsMode:true,project:MTS_CONFIG.project})),
    el('section',{'aria-labelledby':'mts-external-settings-title'},el('h2',{id:'mts-external-settings-title'},'Assistants externes'),el(MTS_AbilitiesUI.Panel,{plain:true})),
    el('section',{'aria-labelledby':'mts-settings-info-title'},el('h2',{id:'mts-settings-info-title'},'Informations'),el('p',null,'Version '+MTS_CONFIG.version),
        el('dl',{className:'mts-settings-limits'},[['Projet','1 Mo · CSS personnalisé : 64 Ko'],['Images','8 Mo au total · SVG : 1 Mo par fichier'],['Aperçu','3 Mo et 4 mégapixels par image · 4 Mo au total'],['Polices','4 Mo par fichier · 8 Mo au total · 12 familles']].map(([name,value])=>el('div',{key:name},el('dt',null,name),el('dd',null,value)))),
        el('p',{className:'description'},'Ces réglages concernent le plugin et ne sont pas inclus dans les thèmes exportés. Les clés API sont gérées dans les connecteurs WordPress.')));}
wp.element.createRoot(document.getElementById('mts-settings-root')).render(el(Settings));})();
