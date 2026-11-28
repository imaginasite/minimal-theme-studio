(function(){'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => message);const el=wp.element.createElement;
function Settings(){return el('div',{className:'mts-tool-settings'},
    el('p',{className:'mts-settings-back'},el('a',{href:MTS_CONFIG.studioUrl},__( '← Studio projects', 'minimal-theme-studio' ))),
    el('section',{'aria-labelledby':'mts-ai-settings-title'},el('h2',{id:'mts-ai-settings-title'},__( 'AI assistant', 'minimal-theme-studio' )),el(MTS_ChatUI.Chat,{settingsMode:true,project:MTS_CONFIG.project})),
    el('section',{'aria-labelledby':'mts-external-settings-title'},el('h2',{id:'mts-external-settings-title'},__( 'External assistants', 'minimal-theme-studio' )),el(MTS_AbilitiesUI.Panel,{plain:true})),
    el('section',{'aria-labelledby':'mts-settings-info-title'},el('h2',{id:'mts-settings-info-title'},__( 'Theme information', 'minimal-theme-studio' )),el('p',null,__( 'Version ', 'minimal-theme-studio' )+MTS_CONFIG.version),
        el('dl',{className:'mts-settings-limits'},[[__( 'Project', 'minimal-theme-studio' ),__( '1 MB · Custom CSS: 64 KB', 'minimal-theme-studio' )],[__( 'Images', 'minimal-theme-studio' ),__( '8 MB total · SVG: 1 MB per file', 'minimal-theme-studio' )],[__( 'Preview', 'minimal-theme-studio' ),__( '3 MB and 4 megapixels per image · 4 MB total', 'minimal-theme-studio' )],[__( 'Fonts', 'minimal-theme-studio' ),__( '4 MB per file · 8 MB total · 12 families', 'minimal-theme-studio' )]].map(([name,value])=>el('div',{key:name},el('dt',null,name),el('dd',null,value)))),
        el('p',{className:'description'},__( 'These settings apply to the plugin. WordPress Connectors manages API keys.', 'minimal-theme-studio' ))));}
wp.element.createRoot(document.getElementById('mts-settings-root')).render(el(Settings));})();
