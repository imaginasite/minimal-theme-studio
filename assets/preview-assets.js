/* Deduplicate embedded preview media within this editor session only. */
(function(root){
    'use strict';
    function create(){
        let cache=new Map();
        return {
            header:()=> 'v1,'+Array.from(cache.keys()).join(','),
            hydrate(response){
                const supplied=response.assets||{},used=new Map();
                const html=response.html.replace(/mts-asset:([a-f0-9]{64})/g,(_,hash)=>{
                    const value=supplied[hash]||cache.get(hash);
                    if(typeof value!=='string'||!/^data:(font|image)\/[a-z0-9.+-]+;base64,[a-zA-Z0-9+/=]+$/.test(value))throw new Error('Asset d’aperçu indisponible. Réessayez.');
                    used.set(hash,value);return value;
                });
                // Keep only current assets, with a strict count and memory budget.
                cache=new Map();let bytes=0;
                for(const [hash,value] of used){if(cache.size>=64||bytes+value.length>24*1024*1024)continue;cache.set(hash,value);bytes+=value.length;}
                return html;
            },
            clear(){cache.clear();}
        };
    }
    root.MTS_PreviewAssets={create};
    if(typeof module!=='undefined')module.exports=root.MTS_PreviewAssets;
})(typeof window!=='undefined'?window:globalThis);
