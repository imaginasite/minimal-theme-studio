/* Trusted editor-only controller running inside an opaque, sandboxed iframe. */
(function () {
    'use strict';
    const __ = globalThis.wp?.i18n?.__ ?? (message => globalThis.MTS_PREVIEW?.translations?.[message]?.[0] ?? message);
    const config = window.MTS_PREVIEW;
    const rhythm = window.MTS_Rhythm;
    const adaptation=window.MTS_Adaptation;
    const scaleFor=role=>adaptation.factor(config.project,innerWidth,role,rootSize());
    const gapScale=(key,next)=>scaleFor(key!=='body'||next&&next!=='body'?'heading-space':'space');
    const nodes = Array.from(document.querySelectorAll('main [data-mts-text-index]'));
    const nextNode=index=>nodes[index]?.nextElementSibling===nodes[index+1]?nodes[index+1]:null;
    let lastTextSample='';
    function applyTextSample(){
        const comparison=config.mode==='page'&&view.textSample!=='hierarchy';
        document.documentElement.dataset.mtsComparison=comparison?'on':'off';
        if(lastTextSample!==view.textSample){lastTextSample=view.textSample;window.MTS_TextMetrics?.refresh();}
    }
    const groupParts={links:'a:not(.wp-element-button)',buttons:'.wp-element-button',headings:'.wp-block-heading',text:'p',container:'.wp-block-group > .wp-block-group'};
    const groupFamilies=['section','card'];
    const components = [];let hoverBlock=null;
    for (const item of [...(config.demoItems||[]),...(config.mode!=='colors'?config.project.design?.canvas||[]:[])]) {
        const wrapper = document.querySelector('.mts-sample-' + item.id);
        if (!wrapper) continue;
        wrapper.dataset.mtsComponent = item.id; wrapper.dataset.mtsComponentType = item.type; wrapper.tabIndex = 0;
        wrapper.classList.add('mts-design-sample');
        wrapper.addEventListener('pointerenter',()=>{hoverBlock=wrapper;schedule();});wrapper.addEventListener('pointerleave',()=>{if(hoverBlock===wrapper)hoverBlock=null;schedule();});
        const group=groupFamilies.includes(item.type);
        const targetSelector = group?groupParts.container:{link:'a',button:'.wp-element-button',list:'ul.wp-block-list','ordered-list':'ol.wp-block-list',tabs:'.wp-block-tabs',accordion:'.wp-block-accordion',separator:'.wp-block-separator',quote:'blockquote',preformatted:'pre',caption:'figcaption',form:'form',image:'.wp-block-image',table:'.wp-block-table',navigation:'.wp-block-navigation',pagination:'.wp-block-query-pagination'}[item.type];
        const target=wrapper.matches(targetSelector)?wrapper:wrapper.querySelector(targetSelector)||wrapper;
        const selectors = group?groupParts:item.type === 'tabs' ? {
            label:'.wp-block-tab-list button',list:'.wp-block-tab-list',panels:'.wp-block-tab-panels',panel:'.wp-block-tab-panel',container:'.wp-block-tabs'
        } : item.type === 'accordion' ? {
            label:'.wp-block-accordion-heading__toggle',panel:'.wp-block-accordion-panel',item:'.wp-block-accordion-item',container:'.wp-block-accordion'
        } : item.type==='navigation'?{label:'.wp-block-navigation-item__content',submenu:'.wp-block-navigation__submenu-container',overlay:'.wp-block-navigation__responsive-container',container:'.wp-block-navigation'}:item.type==='pagination'?{label:'a',current:'.page-numbers.current',container:'.wp-block-query-pagination'}:item.type==='quote'?{label:'blockquote > p',signature:'cite'}:item.type==='image'?{label:'img',figure:'.wp-block-image',caption:'figcaption'}:item.type==='table'?{label:'tbody td,tbody th',header:'thead th',stripe:'tbody tr:nth-child(even)>:is(td,th)',container:'.wp-block-table',caption:'figcaption'}:item.type==='form'?{label:'input:not([type=submit]):not([type=checkbox]):not([type=radio]),textarea,select',submit:'input[type=submit]',labels:'label,legend',help:'.form-help',placeholder:'input[placeholder],textarea[placeholder]',choice:'input[type=checkbox],input[type=radio]',group:'fieldset',error:'.form-error,.field-error'}:null;
        const nodesFor = part => selectors?.[part] ? [...(!group&&wrapper.matches(selectors[part])?[wrapper]:[]),...wrapper.querySelectorAll(selectors[part])] : [target];
        const entry = {item,wrapper,target}; components.push(entry);
        if ((!item.id.startsWith('demo-')||config.mode==='colors') && ['link','button'].includes(item.type)) {
            const source = item.type==='button' ? target.closest('.wp-block-button') : target;
            const duplicate = source.cloneNode(true), hoverTarget=item.type==='button'?duplicate.querySelector('.wp-element-button'):duplicate;
            hoverTarget.classList.add('mts-state-hover'); hoverTarget.dataset.mtsState='hover';
            const focusSource=source.cloneNode(true),focusTarget=item.type==='button'?focusSource.querySelector('.wp-element-button'):focusSource;focusTarget.classList.remove('mts-state-hover');focusTarget.classList.add('mts-state-focus');focusTarget.dataset.mtsState='focus';
            const row = document.createElement('div'); row.className='mts-state-row';
            for (const [label,node] of [[__( 'Normal', 'minimal-theme-studio' ),source],[__( 'Hover', 'minimal-theme-studio' ),duplicate],[__( 'Focus', 'minimal-theme-studio' ),focusSource]]) {
                const box=document.createElement('div'); box.className='mts-state-box';
                const text=document.createElement('span'); text.className='mts-state-label'; text.textContent=label;
                box.append(text,node); row.appendChild(box);
            }
            wrapper.replaceChildren(row);
        }
        if(config.mode==='workshop'){
            const names={section:__( 'Section', 'minimal-theme-studio' ),card:__( 'Card', 'minimal-theme-studio' ),link:__( 'Link', 'minimal-theme-studio' ),button:__( 'Button', 'minimal-theme-studio' ),list:__( 'Bulleted list', 'minimal-theme-studio' ),'ordered-list':__( 'Numbered list', 'minimal-theme-studio' ),tabs:__( 'Tabs', 'minimal-theme-studio' ),accordion:__( 'Accordion', 'minimal-theme-studio' ),separator:__( 'Separator', 'minimal-theme-studio' ),quote:__( 'Quote', 'minimal-theme-studio' ),preformatted:__( 'Preformatted code', 'minimal-theme-studio' ),caption:__( 'Caption', 'minimal-theme-studio' ),form:__( 'Form', 'minimal-theme-studio' ),image:__( 'Image and figure', 'minimal-theme-studio' ),table:__( 'Table', 'minimal-theme-studio' ),navigation:__( 'Navigation', 'minimal-theme-studio' ),pagination:__( 'Pagination', 'minimal-theme-studio' )};
            const variants=config.project.design[item.type+__( 'Styles', 'minimal-theme-studio' )]||config.project.design.extraStyles?.[item.type]||[];
            const variant=item.style?variants.find(v=>v.slug===item.style)?.name||item.style:__( 'Default', 'minimal-theme-studio' );
            const section=document.createElement('section');section.className='mts-preview-section mts-preview-component';section.setAttribute('aria-label',(names[item.type]||item.type)+' · '+variant);
            const label=document.createElement('div');label.className='mts-preview-label';
            const title=document.createElement('span');title.textContent=names[item.type]||item.type;
            const detail=document.createElement('span');detail.className='mts-preview-label-detail';detail.textContent=variant;
            label.append(title,detail);
            if(config.project.design.canvas.some(example=>example.id===item.id)){
                const remove=document.createElement('button');remove.type='button';remove.className='mts-remove-component-example';remove.textContent=__( '× Remove example', 'minimal-theme-studio' );remove.setAttribute('aria-label',__( 'Remove this example from the grid', 'minimal-theme-studio' ));
                remove.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();send('remove-component-example',{id:item.id});});label.appendChild(remove);
            }
            wrapper.before(section);section.append(label,wrapper);
        }
        if(item.type==='form'){
            (wrapper.matches('form')?wrapper:wrapper.querySelector('form')).addEventListener('submit',e=>e.preventDefault());
            const error=document.createElement('small');error.className='form-error mts-form-preview-error';error.textContent=__( 'Check the value of this field.', 'minimal-theme-studio' );error.hidden=true;wrapper.querySelector('.mts-form-field').append(error);
            const submit=wrapper.querySelector('input[type=submit]'),hover=submit.cloneNode(true);hover.classList.add('mts-state-hover');hover.dataset.mtsState='hover';hover.value=__( 'Submit · hover', 'minimal-theme-studio' );if(!item.id.startsWith('demo-'))submit.parentElement.appendChild(hover);
        }
        if(item.type==='navigation'){
            for(const [selector,part]of [['.wp-block-navigation-submenu__toggle','submenu'],['.wp-block-navigation__responsive-container-open','overlay'],['.wp-block-navigation__responsive-container-close','label']])wrapper.querySelectorAll(selector).forEach(button=>button.addEventListener('click',event=>{
                event.preventDefault();event.stopPropagation();view.designSelected=item.id;view.designPart=part;view.designState='normal';view.designIndex=0;
                if(part==='submenu')button.setAttribute('aria-expanded','true');send('design-select',{id:item.id,state:'normal',part,index:0});schedule();
            }));
        }
        function showTab(index) {
            const buttons=wrapper.querySelectorAll('[role="tab"]'); const panels=wrapper.querySelectorAll('.wp-block-tab-panel');
            buttons.forEach((b,i)=>{b.setAttribute('aria-selected',String(i===index));b.tabIndex=i===index?0:-1;});
            panels.forEach((p,i)=>{p.hidden=i!==index;});
        }
        function openItems(indices) {
            wrapper.querySelectorAll('.wp-block-accordion-item').forEach((node,i)=>{
                const button=node.querySelector('.wp-block-accordion-heading__toggle'),panel=node.querySelector('.wp-block-accordion-panel');
                if(!button||!panel)return;
                const expanded=indices.includes(i);button.setAttribute('aria-expanded',String(expanded));panel.hidden=!expanded;node.classList.toggle('is-open',expanded);
            });
        }
        function remember() {
            const tab=Math.max(0,nodesFor('label').findIndex(n=>n.getAttribute('aria-selected')==='true'));
            const open=item.type==='accordion'?nodesFor('label').flatMap((n,i)=>n.getAttribute('aria-expanded')==='true'?[i]:[]):[];
            view.componentViews={...view.componentViews,[item.id]:{tab,open}};
            send('component-view',{id:item.id,tab,open});
        }
        if(item.type==='tabs'){
            showTab(0);
            wrapper.querySelectorAll('[role="tab"]').forEach((button,index)=>{
                button.title=__( 'Click once to select the normal style. Click again to activate the tab.', 'minimal-theme-studio' );
                button.addEventListener('click',event=>{
                    const same=view.designSelected===item.id&&view.designPart==='label'&&view.designIndex===index;
                    event.mtsInspectorState=same?'active':'normal';
                    if(same){showTab(index);remember();}schedule();
                });
                button.addEventListener('keydown',event=>{
                    if(!['ArrowLeft','ArrowRight','Home','End'].includes(event.key))return;
                    event.preventDefault();const buttons=wrapper.querySelectorAll('[role="tab"]');
                    const next=event.key==='Home'?0:event.key==='End'?buttons.length-1:(index+(event.key==='ArrowRight'?1:-1)+buttons.length)%buttons.length;
                    buttons[next].focus();
                });
            });
        }
        if(item.type==='accordion'){
            openItems([]);
            wrapper.querySelectorAll('.wp-block-accordion-heading__toggle').forEach((button,index)=>{
                button.title=__( 'Click once to select the normal style. Click again to open the accordion.', 'minimal-theme-studio' );
                button.addEventListener('click',event=>{
                    const same=view.designSelected===item.id&&view.designPart==='label'&&view.designIndex===index;
                    if(!same){event.mtsInspectorState='normal';schedule();return;}
                    const node=button.closest('.wp-block-accordion-item'),panel=node.querySelector('.wp-block-accordion-panel');
                    const expanded=button.getAttribute('aria-expanded')!=='true';button.setAttribute('aria-expanded',String(expanded));panel.hidden=!expanded;node.classList.toggle('is-open',expanded);
                    event.mtsInspectorState=expanded?'active':'normal';remember();schedule();
                });
            });
        }
        entry.applyView=()=>{
            if(item.id.startsWith('demo-')){
                const collection=config.project.design[item.type+__( 'Styles', 'minimal-theme-studio' )]||config.project.design.extraStyles?.[item.type]||[];
                const candidate=Object.hasOwn(view.demoStyles||{},item.id)?view.demoStyles[item.id]:item.style;
                const slug=candidate&&collection.some(s=>s.slug===candidate)?candidate:'';
                const styleNode=item.type==='button'?wrapper.querySelector('.wp-block-button'):target;
                if(styleNode&&slug!==item.style){const targets=config.mode==='colors'&&item.type==='button'?wrapper.querySelectorAll('.wp-block-button'):[styleNode];for(const node of targets){if(item.style)node.classList.remove('is-style-'+item.style);if(slug)node.classList.add('is-style-'+slug);}item.style=slug;}
                if(config.mode!=='colors'&&['button','link'].includes(item.type))for(const state of ['hover','focus'])target.classList.toggle('mts-state-'+state,view.designSelected===item.id&&view.designState===state);
            }

            if(item.type==='form'){
                const selected=view.designSelected===item.id;
                wrapper.querySelectorAll('[data-mts-invalid-example]').forEach(node=>node.setAttribute('aria-invalid',String(!(selected&&view.designPart==='label'&&view.designState!=='invalid'))));
                const permanentError=wrapper.querySelector('.field-error');if(permanentError)permanentError.hidden=selected&&view.designPart==='label'&&view.designState!=='invalid';
                wrapper.querySelectorAll('input,textarea,select').forEach(n=>{
                    const part=n.matches('input[type=submit]')?'submit':n.matches('input[type=checkbox],input[type=radio]')?'choice':'label';
                    for(const state of ['hover','focus','invalid','readonly','disabled'])n.classList.toggle('mts-state-'+state,selected&&view.designPart===part&&view.designState===state&&!(state==='readonly'&&n.matches('select')));
                });
                const error=wrapper.querySelector('.mts-form-preview-error');if(error)error.hidden=!(selected&&(view.designPart==='error'||view.designPart==='label'&&view.designState==='invalid'));
            }
            if(['tabs','accordion'].includes(item.type)){nodesFor('label').forEach((n,i)=>n.classList.toggle('mts-state-focus',view.designSelected===item.id&&view.designPart==='label'&&view.designState==='focus'&&i===(view.designIndex??0)));}
            if(['navigation','pagination'].includes(item.type)){
                nodesFor('label').forEach((node,i)=>{for(const state of ['hover','focus','active'])node.classList.toggle('mts-state-'+state,view.designSelected===item.id&&view.designPart==='label'&&view.designState===state&&i===(view.designIndex??0));});
                if(item.type==='navigation'){
                    const overlay=wrapper.querySelector('.wp-block-navigation__responsive-container'),open=view.designSelected===item.id&&view.designPart==='overlay';
                    overlay?.classList.toggle('is-menu-open',open);wrapper.classList.toggle('mts-nav-overlay-preview',open);
                    if(view.designSelected===item.id&&view.designPart==='submenu')wrapper.querySelector('.wp-block-navigation-submenu__toggle')?.setAttribute('aria-expanded','true');
                }
            }
            const saved=view.componentViews?.[item.id];
            if(item.type==='tabs'){
                const selected=view.designSelected===item.id&&view.designPart==='label',index=Number.isInteger(view.designIndex)?view.designIndex:0;
                showTab(selected&&view.designState==='active'?index:(saved?.tab||0));
                if(selected&&view.designState!=='active')nodesFor('label')[index]?.setAttribute('aria-selected','false');
            }
            if(item.type==='accordion'){
                let indices=saved?.open||[];
                if(view.designSelected===item.id&&view.designPart==='label'){
                    const index=Number.isInteger(view.designIndex)?view.designIndex:0;
                    indices=view.designState==='active'?[...new Set([...indices,index])]:indices.filter(i=>i!==index);
                }
                if(view.designSelected===item.id&&view.designPart==='panel'&&!indices.length)indices=[Number.isInteger(view.designIndex)?view.designIndex:0];
                openItems(indices);
            }
        };
        entry.selectedTarget=()=>{
            if(!selectors)return target;
            const part=selectors[view.designPart]?view.designPart:'label';const candidates=nodesFor(part);
            if(Number.isInteger(view.designIndex)&&candidates[view.designIndex])return candidates[view.designIndex];
            return candidates.find(n=>!n.hidden&&n.matches('[aria-selected="true"],[aria-expanded="true"]'))||candidates.find(n=>!n.hidden)||target;
        };
        function inspect(event){
            if(item.id.startsWith('demo-'))event.stopPropagation();
            if(group&&event.target.closest('a')||item.type==='link'||item.type==='button'||item.type==='navigation'||item.type==='pagination'||(item.type==='form'&&event.target.matches('input[type=submit]')))event.preventDefault();
            // A label's synthetic click on its input must not replace the label selection.
            if(item.type==='form'&&event.target.closest('label,legend')&&!event.target.closest('input,select,textarea'))event.preventDefault();
            let part=group?'container':'label',node=target;
            if(selectors){
                const order=group?Object.keys(groupParts):item.type==='navigation'?['label','submenu','overlay','container']:item.type==='pagination'?['current','label','container']:item.type==='quote'?['signature','label']:item.type==='image'?['caption','label','figure']:item.type==='table'?['caption','header','stripe','label','container']:item.type==='form'?['submit','choice','help','error','label','labels','group']:item.type==='tabs'?['label','panel','list','panels','container']:['label','panel','item','container'];
                for(const candidate of order){const closest=event.target.closest(selectors[candidate]);if(closest&&wrapper.contains(closest)){part=candidate;node=closest;break;}}
            }
            const trigger=event.target.closest('button,a');
            const state=item.type==='form'&&event.target.getAttribute('aria-invalid')==='true'?'invalid':event.mtsInspectorState || (item.id.startsWith('demo-')&&config.mode!=='colors'?'normal': (item.type==='form'&&view.designSelected===item.id&&view.designPart===part&&['label','choice','submit'].includes(part)?view.designState:!['label','submit'].includes(part)?'normal':event.target.closest('[data-mts-state="focus"]')?'focus':event.target.closest('[data-mts-state="hover"]')?'hover':trigger?.matches('[aria-selected="true"],[aria-expanded="true"]')?'active':'normal'));
            const index=Math.max(0,nodesFor(part).indexOf(node));
            view.designSelected=item.id;view.designPart=part;view.designIndex=index;view.designState=state;
            send('design-select',{id:item.id,state,part,index});schedule();
        }
        wrapper.addEventListener('click',inspect);
        wrapper.addEventListener('keydown',event=>{if(event.target!==wrapper||!['Enter',' '].includes(event.key))return;event.preventDefault();inspect(event);});
    }
    const layoutDemo = document.createElement('div');
    layoutDemo.className = 'alignwide mts-layout-demo'; layoutDemo.hidden = true;
    layoutDemo.innerHTML = '<div class="mts-layout-demo-label">Grande largeur <span></span></div><div class="mts-layout-reading">Contenu <span></span></div><div class="mts-layout-columns"><div>Colonne</div><div>Colonne</div></div><div class="mts-layout-demo-gap"></div>';
    document.querySelector('main').appendChild(layoutDemo);
    layoutDemo.querySelector('.mts-layout-columns').style.gap = 'var(--wp--preset--spacing--'+({1:'30',2:'40',3:'50',4:'60',8:'70'}[config.project.layout.gutter])+')';
    const tools = document.createElement('div'); tools.id = 'mts-tools';
    tools.innerHTML = '<div class="mts-grid-layer"></div><div class="mts-guide"></div><div class="mts-selection"><span class="mts-selection-label"></span></div>';
    document.body.appendChild(tools);
    const layer = tools.querySelector('.mts-grid-layer');
    document.body.insertBefore(layer, document.body.firstChild);
    const gridReset=document.createElement('button');gridReset.type='button';gridReset.className='mts-grid-reset';gridReset.title=__( 'Restore the automatic grid position', 'minimal-theme-studio' );gridReset.setAttribute('aria-label',gridReset.title);gridReset.innerHTML='<svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 7v5h-5M20 12a8 8 0 1 0-2 5"/></svg>';
    const gridHandle=document.createElement('button');gridHandle.type='button';gridHandle.className='mts-grid-handle';gridHandle.title=__( 'Move the grid vertically · Up and Down arrows', 'minimal-theme-studio' );gridHandle.setAttribute('aria-label',__( 'Vertical grid offset', 'minimal-theme-studio' ));gridHandle.setAttribute('role','slider');gridHandle.setAttribute('aria-valuemin','-10000');gridHandle.setAttribute('aria-valuemax','10000');gridHandle.innerHTML='<svg viewBox="0 0 16 12" width="14" height="10" fill="currentColor" aria-hidden="true"><circle cx="5" cy="2" r="1"/><circle cx="11" cy="2" r="1"/><circle cx="5" cy="6" r="1"/><circle cx="11" cy="6" r="1"/><circle cx="5" cy="10" r="1"/><circle cx="11" cy="10" r="1"/></svg>';
    tools.append(gridReset,gridHandle);
    let gridDrag=null,gridViewport={top:0,bottom:innerHeight};
    function moveGrid(value){view.gridOffset=Math.max(-10000,Math.min(10000,Math.round(value*100)/100));schedule();}
    function saveGrid(){send('grid-offset',{key:view.gridKey,offset:view.gridOffset||0});}
    gridReset.addEventListener('click',event=>{event.stopPropagation();moveGrid(0);saveGrid();});
    gridHandle.addEventListener('pointerdown',event=>{if(event.button!==0)return;event.preventDefault();event.stopPropagation();gridDrag={y:event.clientY,offset:view.gridOffset||0};gridHandle.setPointerCapture(event.pointerId);});
    gridHandle.addEventListener('pointermove',event=>{if(gridDrag)moveGrid(gridDrag.offset+event.clientY-gridDrag.y);});
    function finishGrid(){if(!gridDrag)return;gridDrag=null;saveGrid();}
    gridHandle.addEventListener('pointerup',finishGrid);gridHandle.addEventListener('pointercancel',finishGrid);gridHandle.addEventListener('lostpointercapture',finishGrid);window.addEventListener('blur',finishGrid);
    gridHandle.addEventListener('keydown',event=>{if(!['ArrowUp','ArrowDown','Home'].includes(event.key))return;event.preventDefault();event.stopPropagation();moveGrid(event.key==='Home'?0:(view.gridOffset||0)+(event.key==='ArrowUp'?-1:1)*(event.shiftKey?10:1));saveGrid();});
    const selection = tools.querySelector('.mts-selection');
    const guide = tools.querySelector('.mts-guide');
    const structure=document.createElement('div');structure.className='mts-structure';tools.appendChild(structure);
    const gapArea=document.createElement('div');gapArea.className='mts-gap-area';gapArea.hidden=true;tools.appendChild(gapArea);
    let hoverGap=null;
    const articleMove=document.createElement('div');articleMove.className='mts-article-move';articleMove.hidden=true;articleMove.setAttribute('role','group');articleMove.setAttribute('aria-label',__( 'Move the block in the article', 'minimal-theme-studio' ));
    for(const [direction,text,title]of [[-1,'↑',__( 'Move this block up', 'minimal-theme-studio' )],[1,'↓',__( 'Move this block down', 'minimal-theme-studio' )]]){
        const button=document.createElement('button');button.type='button';button.textContent=text;button.title=title;button.setAttribute('aria-label',title);button.dataset.direction=direction;
        button.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();if(!view.readOnly&&articleMove.dataset.id)send('move-article-block',{id:articleMove.dataset.id,direction});});articleMove.appendChild(button);
    }tools.appendChild(articleMove);
    const probes=['content','wide'].map(type=>{const node=document.createElement('div');node.style.cssText='position:absolute;visibility:hidden;pointer-events:none;height:0;width:var(--wp--style--global--'+(type==='content'?'content':'wide')+'-size);max-width:none;';document.querySelector('main').appendChild(node);return node;});
    function paintStructure(main,origin){
        structure.hidden=!view.grid||!view.structure;structure.replaceChildren();if(structure.hidden)return;
        const area=main.getBoundingClientRect(),style=getComputedStyle(main),available=Math.max(0,area.width-parseFloat(style.paddingLeft||0)-parseFloat(style.paddingRight||0));
        const start=Math.max(0,origin?.top||0),height=Math.max(0,area.bottom-start);
        probes.forEach((probe,index)=>{const width=Math.min(available,probe.getBoundingClientRect().width);if(!width)return;const box=document.createElement('div');box.className='mts-width-guide'+(index?' is-wide':'');Object.assign(box.style,{left:(area.left+(area.width-width)/2)+'px',top:start+'px',width:width+'px',height:height+'px'});box.dataset.width=index?'wide':'content';structure.appendChild(box);});
        document.querySelectorAll('main .wp-block-columns,main .mts-demo-columns,main .form-grid').forEach(row=>{if(!row.offsetParent||row.closest('.mts-layout-demo'))return;const children=[...row.children].filter(n=>n.offsetParent);children.forEach(child=>{const rect=child.getBoundingClientRect();const box=document.createElement('div');box.className='mts-column-guide';Object.assign(box.style,{left:rect.left+'px',top:rect.top+'px',width:rect.width+'px',height:rect.height+'px'});structure.appendChild(box);});});
    }
    let view = { grid: false, selected: 'h1', textSample:'hierarchy' };
    let active = 0;
    let dragging = null;
    let paintPending = false;
    let lastHeight = 0;
    const keyOf = (node) => node.tagName === 'P' ? 'body' : node.tagName.toLowerCase();
    const send = (type, data) => parent.postMessage({ source: 'mts-preview', channel: config.channel, type, ...data }, '*');
    function selectPalette(event){
        if(config.mode!=='colors')return;
        const target=event.target.closest('.mts-color-reference-grid button.mts-color-reference[data-mts-color]');if(!target)return;
        if(event.target.closest('[data-mts-text-index],.mts-design-sample')||event.target.closest('a,input,textarea,select'))return;
        const slug=target.dataset.mtsColor;
        if(config.project.design.palette.some(color=>color.slug===slug)){event.preventDefault();send('palette-select',{slug});}
    }
    document.querySelectorAll(config.mode==='colors'?'.mts-color-reference-grid button.mts-color-reference[data-mts-color]':'.mts-no-palette-target').forEach(node=>{
        const color=config.project.design.palette.find(c=>c.slug===node.dataset.mtsColor);if(!color)return;
        node.title=__( 'Edit ', 'minimal-theme-studio' )+color.name;node.setAttribute('aria-label',__( 'Edit ', 'minimal-theme-studio' )+color.name);
    });
    document.addEventListener('click',selectPalette);
    document.querySelectorAll('[data-mts-remove-text]').forEach(button=>button.addEventListener('click',event=>{event.preventDefault();event.stopPropagation();send('remove-text-example',{index:Number(button.dataset.mtsRemoveText)});}));
    const number = (value) => Math.round(value * 100) / 100;
    const rootSize = () => parseFloat(getComputedStyle(document.documentElement).fontSize) || 16;
    function componentKey(item,part='label'){
        if(groupFamilies.includes(item.type)&&part==='container')return item.type+(item.style?'--'+item.style:'');
        return item.type==='form'&&part==='labels'?'form-label':part==='caption'?'caption':item.type==='quote'&&part==='signature'?'quote-cite':item.type==='form'&&part==='submit'?'button':(part==='label'?item.type:item.type+'-'+part)+(item.style?'--'+item.style:'');
    }
    function descriptor(node){
        if(!node)return null;
        if(node.matches('[data-mts-text-index]')){const tag=keyOf(node),sourceIndex=Number(node.dataset.mtsTextIndex);return {key:MTS_Flow.textKey(config.project,tag,sourceIndex),tag,sourceIndex};}
        const component=components.find(c=>c.wrapper===node);
        if(component){const type=component.item.type,part=['tabs','accordion','navigation','pagination',...groupFamilies].includes(type)?'container':type==='image'?'figure':type==='table'?'container':'label';return {key:componentKey(component.item,part),tag:type};}
        return {key:'',tag:'component'};
    }
    const inFlow=node=>!!node?.parentElement?.matches('main,article,.wp-site-blocks,.wp-block-group,.wp-block-column,.wp-block-post-content,.is-layout-flow,.is-layout-constrained');
    function flowFor(node,component=null){
        const part=component?view.designPart||'label':'label',root=component?component.wrapper:node;
        const current=component?{key:componentKey(component.item,part),tag:component.item.type}:descriptor(node);
        const isolated=!!root.closest('[data-mts-isolated]'),internal=!!component&&(['signature','caption'].includes(part)||!['label','container','figure'].includes(part)||['tabs','accordion','navigation','pagination','image','table','form'].includes(component.item.type)&&!['container','figure'].includes(part));
        const parentFlow=!isolated&&!internal&&inFlow(root),before=parentFlow?descriptor(root.previousElementSibling):null,after=parentFlow?descriptor(root.nextElementSibling):null;
        const rect=root.getBoundingClientRect(),beforeNode=before?root.previousElementSibling:null,afterNode=after?root.nextElementSibling:null;
        const scale=rootSize()/16*scaleFor(MTS_Flow.native(current.tag)&&current.tag!=='body'?'heading-space':'space');
        return {...current,internal,isolated,before,after,articleId:root.closest('[data-mts-article-block]')?.dataset.mtsArticleBlock||null,
            metrics:{font:parseFloat(getComputedStyle(node).fontSize)/scale,width:root.parentElement.getBoundingClientRect().width/scale},
            gaps:{...(beforeNode?{before:Math.max(0,rect.top-beforeNode.getBoundingClientRect().bottom)/scale}:{}),...(afterNode?{after:Math.max(0,afterNode.getBoundingClientRect().top-rect.bottom)/scale}:{})}};
    }
    function gapInfo(index){
        const node=nodes[index],flow=flowFor(node),key=flow.key,target=MTS_Flow.target(config.project,key,'normal',keyOf(node),flow,'after'),unit=config.project.design.styles[key]?.normal?.marginUnit||'grid';
        const factor=target.kind==='shared'?config.project.grid.base:MTS_Flow.factor(config.project,unit,flow.metrics);
        const raw=target.kind==='shared'?rhythm.gapUnits(config.project,target.previous,target.next):MTS_Flow.sideValue(config.project,key,'normal','after');
        const value=typeof raw==='number'?raw:(flow.gaps.after||0)/factor;
        const role=keyOf(node)!=='body'||target.kind==='shared'&&target.next!=='body'?'heading-space':'space';
        return {flow,key,target,unit,factor,value,reference:value*factor,role,scale:rootSize()/16*scaleFor(role)};
    }
    const handles = nodes.map((node, index) => {
        node.tabIndex=0;
        node.addEventListener('keydown',event=>{if(event.target===node&&['Enter',' '].includes(event.key)){event.preventDefault();view.designSelected=null;active=index;view.selected=keyOf(node);sendSelection(index);schedule();}});
        const button=document.createElement('button');button.className='mts-gap';button.type='button';button.setAttribute('role','slider');button.setAttribute('aria-valuemin','0');button.setAttribute('aria-valuemax',String(32*config.project.grid.base));
        button.addEventListener('pointerdown',event=>{
            if(event.button!==0||dragging||view.readOnly)return;
            event.preventDefault();event.stopPropagation();active=index;view.designSelected=null;view.selected=keyOf(node);sendSelection(index);
            const info=gapInfo(index);dragging={button,pointer:event.pointerId,y:event.clientY,reference:info.reference,scale:info.scale};
            button.setPointerCapture(event.pointerId);button.dataset.dragging='true';send('drag',{active:true});paint();
        });
        button.addEventListener('pointermove',event=>{
            if(!dragging||dragging.button!==button||dragging.pointer!==event.pointerId)return;
            const pixels=dragging.reference+(event.clientY-dragging.y)/dragging.scale;
            changeGap(index,rhythm.snapSpace(pixels,config.project.grid.base,config.project.grid.linked,event.altKey)*config.project.grid.base);
        });
        const finish=()=>{if(!dragging||dragging.button!==button)return;button.dataset.dragging='false';dragging=null;send('drag',{active:false});schedule();};
        button.addEventListener('pointerup',finish);button.addEventListener('pointercancel',finish);button.addEventListener('lostpointercapture',finish);
        button.addEventListener('keydown',event=>{
            if(!['ArrowUp','ArrowDown','Home'].includes(event.key)||view.readOnly)return;
            event.preventDefault();send('focus-gap',{index});const info=gapInfo(index),step=config.project.grid.linked&&!event.altKey?config.project.grid.base/2:1;
            changeGap(index,event.key==='Home'?null:rhythm.snapSpace(info.reference+(event.key==='ArrowUp'?step:-step),config.project.grid.base,config.project.grid.linked,event.altKey)*config.project.grid.base);
        });
        button.addEventListener('focus',()=>{active=index;view.designSelected=null;view.selected=keyOf(node);sendSelection(index);schedule();});
        node.addEventListener('pointerenter',()=>{button.dataset.hovered='true';hoverGap=index;schedule();});node.addEventListener('pointerleave',()=>{button.dataset.hovered='false';hoverGap=null;schedule();});
        button.addEventListener('pointerenter',()=>{hoverGap=index;schedule();});button.addEventListener('pointerleave',()=>{hoverGap=null;schedule();});
        tools.appendChild(button);return button;
    });
    function sendSelection(index){
        const key=keyOf(nodes[index]),next=nextNode(index)?keyOf(nextNode(index)):null;
        send('select',{element:key,rule:rhythm.relationFor(key,next),next,index,sourceIndex:Number(nodes[index].dataset.mtsTextIndex)});
    }
    function changeGap(index,pixels){
        const info=gapInfo(index),value=pixels===null?null:Math.round(pixels/info.factor*1e6)/1e6;
        config.project=MTS_Flow.change(config.project,info.target,value);
        // Live feedback uses the same ownership as the saved CSS. A named style never edits a shared relation.
        nodes.forEach((node,i)=>{
            if(node.closest('[data-mts-isolated]')||!inFlow(node)||!node.nextElementSibling)return;
            const current=gapInfo(i),matches=info.target.kind==='shared'?current.target.kind==='shared':current.key===info.key;
            if(!matches)return;
            const next=node.nextElementSibling,own=descriptor(next),before=own&&MTS_Flow.sideValue(config.project,own.key,'normal','before');
            if(before!==null&&before!==undefined)return;
            const v=current.target.kind==='shared'?rhythm.gapUnits(config.project,current.target.previous,current.target.next)*config.project.grid.base:current.reference;
            next.style.setProperty('margin-block-start',adaptation.length(v/16,config.project,current.role),'important');node.style.setProperty('margin-block-end','0','important');
        });
        send('space',{element:keyOf(nodes[index]),key:info.key,sourceIndex:Number(nodes[index].dataset.mtsTextIndex),value});schedule();
    }
    function schedule() {
        if (paintPending) return;
        paintPending = true; requestAnimationFrame(() => { paintPending = false; paint(); });
    }
    let lastComputed='',lastEffective='',lastBackground='';
    function paint() {
        const base = config.project.grid.base * rootSize() / 16 * scaleFor('space');
        document.documentElement.dataset.mtsAdaptation=adaptation.value(config.project).typography+'-'+adaptation.value(config.project).spacing;
        document.documentElement.style.setProperty('--mts-local-grid',adaptation.length(config.project.grid.base/16,config.project,'heading-space'));
        const firstP=nodes.find(n=>n.tagName==='P'&&n.offsetParent)||nodes.find(n=>n.tagName==='P'),firstH=nodes.find(n=>n.tagName==='H1'&&n.offsetParent)||nodes.find(n=>n.tagName==='H1');
        const effective={width:innerWidth,text:firstP?parseFloat(getComputedStyle(firstP).fontSize):config.project.typography.body.size*rootSize()*scaleFor('text'),heading:firstH?parseFloat(getComputedStyle(firstH).fontSize):config.project.typography.h1.size*rootSize()*scaleFor(adaptation.role('h1')),grid:base,headingGrid:config.project.grid.base*rootSize()/16*scaleFor('heading-space')};
        const effectiveSignature=JSON.stringify(effective);if(effectiveSignature!==lastEffective){lastEffective=effectiveSignature;send('effective-style',{values:effective});}
        const bodyBackground=getComputedStyle(document.body).backgroundColor;
        const canvasBackground=bodyBackground==='rgba(0, 0, 0, 0)'||bodyBackground==='transparent'?'rgb(255, 255, 255)':bodyBackground;
        if(canvasBackground!==lastBackground){lastBackground=canvasBackground;send('preview-background',{color:canvasBackground});}
        const textOnly=document.documentElement.dataset.mtsComparison==='on';
        document.documentElement.dataset.mtsColumns=view.columns&&!textOnly?'on':'off';
        document.querySelectorAll('[data-mts-columns]').forEach(n=>n.title=__( 'Gutter: ', 'minimal-theme-studio' )+number(config.project.layout.gutter*base)+' px');
        document.documentElement.dataset.mtsGrid = view.grid ? 'on' : 'off';
        document.documentElement.dataset.mtsRhythm=view.grid&&view.rhythm?'on':'off';
        layer.hidden = !view.grid||!view.rhythm;gridReset.hidden=gridHandle.hidden=layer.hidden;
        const pageOrigin=!textOnly&&config.mode==='page'?document.querySelector('.mts-landing-page'):null;
        const origin=(pageOrigin||nodes.find(n=>n.offsetParent))?.getBoundingClientRect();
        layer.style.backgroundPosition = (origin?origin.left:0)+'px '+((origin?origin.top:-scrollY)+(view.gridOffset||0))+'px';
        layer.style.clipPath = 'inset(' + Math.max(0, origin?origin.top:base * 4 - scrollY) + 'px 0 0 0)';
        gridReset.style.top=Math.max(gridViewport.top+4,Math.min(gridViewport.bottom-44,(origin?.top||0)-24))+'px';
        gridHandle.style.top=Math.max(gridViewport.top+28,Math.min(gridViewport.bottom-22,(origin?.top||0)+32+(view.gridOffset||0)))+'px';
        gridHandle.setAttribute('aria-valuenow',String(view.gridOffset||0));gridHandle.setAttribute('aria-valuetext',(view.gridOffset||0)+' pixels');
        gridReset.disabled=!(view.gridOffset||0);
        layer.style.backgroundImage = ['linear-gradient(to bottom, rgba(8,145,178,.24) 1px, transparent 1px)','linear-gradient(to bottom, rgba(8,145,178,.12) 1px, transparent 1px)'].join(',');
        layer.style.backgroundSize = '100% '+base*4+'px,100% '+base+'px';
        paintStructure(document.querySelector('main'),origin);
        layoutDemo.hidden = !view.layoutPreview||textOnly;
        if (view.layoutPreview) {
            layoutDemo.querySelector('.mts-layout-demo-label span').textContent = Math.round(layoutDemo.getBoundingClientRect().width) + ' px';
            layoutDemo.querySelector('.mts-layout-reading span').textContent = Math.round(layoutDemo.querySelector('.mts-layout-reading').getBoundingClientRect().width) + ' px';
            layoutDemo.querySelector('.mts-layout-demo-gap').textContent = __( 'Gutter: ', 'minimal-theme-studio' ) + Math.round(config.project.layout.gutter * base) + ' px';
        }
        components.forEach(component=>component.applyView());
        const main = document.querySelector('main');
        const mr = main.getBoundingClientRect();
        const rects = nodes.map((node) => node.getBoundingClientRect());
        const component = components.find(c=>c.item.id===view.designSelected&&c.wrapper.offsetParent);
        if(!nodes[active]?.offsetParent)active=Math.max(0,nodes.findIndex(n=>n.offsetParent&&keyOf(n)===view.selected));
        const chosen = component ? component.selectedTarget().getBoundingClientRect() : nodes[active]?.offsetParent?rects[active]:null;
        let computedNode=component?component.selectedTarget():nodes[active];
        if(component&&view.designState==='hover')computedNode=component.wrapper.querySelector('.mts-state-hover')||computedNode;
        if(computedNode){
            // Measure the requested state independently of the pointer or an
            // expanded/active example. The temporary clone never reaches export.
            let measurement=null;
            const stateful=component&&(['button','link'].includes(component.item.type)||view.designPart==='submit'||(component.item.type==='form'&&['label','choice'].includes(view.designPart))||(['tabs','accordion'].includes(component.item.type)&&view.designPart==='label'));
            if(stateful){
                measurement=computedNode.cloneNode(true);
                measurement.classList.toggle('mts-state-focus',view.designState==='focus');
                measurement.classList.toggle('mts-state-hover',view.designState==='hover');
                measurement.classList.toggle('mts-state-active',view.designState==='active');
                for(const state of ['disabled','readonly','invalid'])measurement.classList.toggle('mts-state-'+state,view.designState===state);
                if(component.item.type==='tabs')measurement.setAttribute('aria-selected',String(view.designState==='active'));
                if(component.item.type==='accordion')measurement.setAttribute('aria-expanded',String(view.designState==='active'));
                Object.assign(measurement.style,{position:'absolute',left:'-100000px',top:'0',visibility:'hidden',pointerEvents:'none',transition:'none',animation:'none'});
                computedNode.parentElement.appendChild(measurement);
            }
            const c=getComputedStyle(measurement||computedNode,component?.item.type==='form'&&view.designPart==='placeholder'?'::placeholder':null),px=parseFloat(c.fontSize)||16;
            const values={sizePixels:px,size:px/16/scaleFor(component?'text':adaptation.role(view.selected||keyOf(nodes[active]))),line:(parseFloat(c.lineHeight)||px*1.5)/px,linePixels:parseFloat(c.lineHeight)||px*1.5,weight:c.fontWeight,fontStyle:c.fontStyle,textTransform:c.textTransform,letterSpacing:parseFloat(c.letterSpacing)||0,decoration:c.textDecorationLine==='none'?'none':['underline','line-through'].filter(v=>c.textDecorationLine.includes(v)).join(' ')||'none',text:c.color,background:c.backgroundColor,flow:flowFor(computedNode,component)};
            if(measurement)measurement.remove();
            const signature=JSON.stringify(values);if(signature!==lastComputed){lastComputed=signature;send('computed-style',{values});}
        }
        selection.hidden = !chosen;
        if (chosen) {
            Object.assign(selection.style, { left: chosen.left + 'px', top: chosen.top + 'px', width: chosen.width + 'px', height: chosen.height + 'px' });
            const height = parseFloat(getComputedStyle(computedNode||nodes[active]).lineHeight);
            selection.querySelector('.mts-selection-label').textContent = component ? {section:__( 'Section', 'minimal-theme-studio' ),card:__( 'Card', 'minimal-theme-studio' ),link:__( 'LINK', 'minimal-theme-studio' ),button:__( 'BUTTON', 'minimal-theme-studio' ),list:__( 'LIST', 'minimal-theme-studio' ),tabs:__( 'TABS', 'minimal-theme-studio' ),accordion:__( 'ACCORDION', 'minimal-theme-studio' ),separator:__( 'SEPARATOR', 'minimal-theme-studio' ),quote:__( 'QUOTE', 'minimal-theme-studio' ),preformatted:__( 'CODE', 'minimal-theme-studio' ),caption:__( 'CAPTION', 'minimal-theme-studio' ),form:__( 'FORM', 'minimal-theme-studio' ),image:__( 'IMAGE', 'minimal-theme-studio' ),table:__( 'TABLE', 'minimal-theme-studio' ),navigation:__( 'NAVIGATION', 'minimal-theme-studio' ),pagination:__( 'PAGINATION', 'minimal-theme-studio' )}[component.item.type] + ({signature:' · SIGNATURE',panel:__( ' · PANEL', 'minimal-theme-studio' ),list:' · BARRE',panels:' · ZONE',container:' · ENSEMBLE',item:__( ' · ELEMENT', 'minimal-theme-studio' ),submit:' · ENVOI'}[view.designPart]||'') : view.selected === 'body' ? 'P' : view.selected.toUpperCase();
            selection.querySelector('.mts-selection-label').title = __( 'Line height: ', 'minimal-theme-studio' ) + number(height) + ' px';

        }
        const articleBlock=(component?component.wrapper:nodes[active])?.closest('.mts-typography-article > [data-mts-article-block]');
        articleMove.hidden=view.readOnly||config.mode!=='page'||view.textSample==='hierarchy'||!articleBlock||!articleBlock.offsetParent;
        if(!articleMove.hidden){const rect=articleBlock.getBoundingClientRect(),siblings=[...articleBlock.parentElement.children],index=siblings.indexOf(articleBlock);articleMove.dataset.id=articleBlock.dataset.mtsArticleBlock;Object.assign(articleMove.style,{left:Math.max(2,rect.right-58)+'px',top:Math.max(gridViewport.top+3,Math.min(rect.bottom-30,rect.top-29))+'px'});articleMove.children[0].disabled=index===0;articleMove.children[1].disabled=index===siblings.length-1;}
        guide.hidden = true;
        const first=nodes.find(n=>n.offsetParent)?.getBoundingClientRect();
        if (first) Object.assign(guide.style, { left: first.left + 'px', top: first.top + 'px', width: first.width + 'px', height: Math.max(0, mr.bottom - first.top) + 'px' });
        rects.forEach((rect, index) => {
            nodes[index].toggleAttribute('data-mts-selected', !component && index === active);
            const info=gapInfo(index),next=nodes[index].nextElementSibling;
            handles[index].hidden=view.readOnly||!view.grid||!view.rhythm||info.target.blocked||info.flow.isolated||!inFlow(nodes[index])||!next||!nodes[index].offsetParent;
            if(handles[index].hidden)return;
            const actualGap=Math.max(0,next.getBoundingClientRect().top-rect.bottom),units=info.reference/config.project.grid.base;
            Object.assign(handles[index].style,{left:rect.right-42+'px',top:rect.bottom+actualGap/2+'px'});
            handles[index].dataset.selected=String(!component&&index===active);
            handles[index].setAttribute('aria-valuenow',String(number(info.reference)));
            const scope=info.target.kind==='shared'?MTS_Flow.label(info.target.previous)+' → '+MTS_Flow.label(info.target.next)+__( ' · shared rhythm', 'minimal-theme-studio' ):MTS_Flow.label(keyOf(nodes[index]))+' → '+MTS_Flow.label(info.flow.after?.tag)+' · '+(info.key.includes('--')?__( 'this style', 'minimal-theme-studio' ):__( 'this element', 'minimal-theme-studio' ));
            handles[index].setAttribute('aria-label',__( 'Spacing: ', 'minimal-theme-studio' )+scope);handles[index].setAttribute('aria-valuetext',number(info.reference)+__( ' reference px', 'minimal-theme-studio' ));
            handles[index].textContent='↕ '+number(units).toLocaleString(document.documentElement.lang || undefined)+'×';
            handles[index].title=scope+__( ' · reference: ', 'minimal-theme-studio' )+number(info.reference)+__( ' px · rendered: ', 'minimal-theme-studio' )+number(actualGap)+__( ' px · drag or press ↑↓ · Alt: free movement', 'minimal-theme-studio' );
        });
        const hovered=hoverGap!==null?hoverGap:dragging?handles.indexOf(dragging.button):null;gapArea.hidden=true;
        if(view.grid&&view.rhythm&&hovered!==null&&rects[hovered]&&!handles[hovered]?.hidden){const rect=rects[hovered],next=nodes[hovered].nextElementSibling,gap=next?Math.max(0,next.getBoundingClientRect().top-rect.bottom):0;if(gap>0){gapArea.hidden=false;Object.assign(gapArea.style,{left:rect.left+'px',top:rect.bottom+'px',width:rect.width+'px',height:gap+'px'});}}
        if(gapArea.hidden&&view.grid&&view.rhythm&&hoverBlock?.offsetParent){const rect=hoverBlock.getBoundingClientRect(),gap=parseFloat(getComputedStyle(hoverBlock).marginTop)||0;if(gap>0){gapArea.hidden=false;Object.assign(gapArea.style,{left:rect.left+'px',top:rect.top-gap+'px',width:rect.width+'px',height:gap+'px'});}}
        const height = Math.ceil(Math.max(600, mr.bottom + scrollY + 24));
        if (height !== lastHeight) { lastHeight = height; send('height', { height }); }
    }
    document.addEventListener('submit',event=>event.preventDefault());
    document.addEventListener('click', (event) => {
        const node = event.target.closest('main [data-mts-text-index]');
        if (!node) return;
        view.designSelected=null; active = nodes.indexOf(node); view.selected = keyOf(node); sendSelection(active); schedule();
    });
    window.addEventListener('message', (event) => {
        const data = event.data;
        if (event.source !== parent || !data || data.source !== 'mts-studio' || data.channel !== config.channel) return;
        if(data.type==='grid-viewport'&&Number.isFinite(data.top)&&Number.isFinite(data.bottom)){gridViewport={top:data.top,bottom:data.bottom};schedule();return;}
        if(data.type==='focus-design-example'){const node=Array.from(document.querySelectorAll('.mts-design-sample')).find(n=>n.classList.contains('mts-sample-'+data.id));if(node&&node.offsetParent){node.focus({preventScroll:true});requestAnimationFrame(()=>requestAnimationFrame(()=>{const rect=node.getBoundingClientRect();send('scroll-example',{top:rect.top,height:rect.height,smooth:!matchMedia('(prefers-reduced-motion: reduce)').matches});}));send('design-example-focused',{id:data.id});}return;}
        if(data.type==='focus-text-example'){const node=nodes.find(n=>Number(n.dataset.mtsTextIndex)===data.index&&n.offsetParent);if(node){node.focus({preventScroll:true});requestAnimationFrame(()=>requestAnimationFrame(()=>{const rect=node.getBoundingClientRect();send('scroll-example',{top:rect.top,height:rect.height,smooth:!matchMedia('(prefers-reduced-motion: reduce)').matches});}));send('text-example-focused',{index:data.index});}return;}
        if(data.type==='focus-article-block'&&MTS_Flow.articleKeys.includes(data.id)){
            const node=document.querySelector('[data-mts-article-block="'+data.id+'"]');
            if(node?.offsetParent){requestAnimationFrame(()=>requestAnimationFrame(()=>{paint();const focused=node.matches('[data-mts-text-index]')?node:node.querySelector('[tabindex],cite')||node;focused.focus({preventScroll:true});const rect=node.getBoundingClientRect();if(rect.top<gridViewport.top+34||rect.bottom>gridViewport.bottom-8)send('scroll-example',{top:rect.top,height:rect.height,smooth:!matchMedia('(prefers-reduced-motion: reduce)').matches});}));send('article-block-focused',{id:data.id});}return;
        }
        if (data.type === 'focus-gap') {
            const index = Number.isInteger(data.index) ? data.index : -1;
            if (index >= 0 && index < handles.length) handles[index].focus({ preventScroll: true });
            return;
        }
        if (data.type !== 'view') return;
        view = { ...view, ...data.view };
        applyTextSample();
        const bySource=Number.isInteger(view.sourceIndex)?nodes.findIndex(n=>n.offsetParent&&Number(n.dataset.mtsTextIndex)===view.sourceIndex):-1;
        if(bySource>=0)active=bySource;
        else if (Number.isInteger(view.activeIndex) && nodes[view.activeIndex] && keyOf(nodes[view.activeIndex]) === view.selected) active = view.activeIndex;
        else if (nodes[active] && keyOf(nodes[active]) !== view.selected || view.activeIndex === null) active = Math.max(0, nodes.findIndex((node) => node.offsetParent&&keyOf(node) === view.selected));
        schedule();
    });
    document.addEventListener('keydown', (event) => {
        if (event.key.toLowerCase() === 'g' && !event.ctrlKey && !event.metaKey && !event.altKey) { event.preventDefault(); send('toggle-grid', {}); }
    });
    window.addEventListener('blur', () => {
        if (dragging) { dragging.button.dataset.dragging = 'false'; dragging = null; send('drag', { active: false }); }
    });
    new ResizeObserver(schedule).observe(document.querySelector('main'));
    window.addEventListener('keydown',event=>{
        if(event.defaultPrevented||event.altKey||!(event.ctrlKey||event.metaKey)||event.target.closest('input,select,textarea,[contenteditable=true]'))return;
        const key=event.key.toLowerCase(),direction=key==='z'?(event.shiftKey?'redo':'undo'):key==='y'&&!event.shiftKey?'redo':null;
        if(direction){event.preventDefault();send('history',{direction});}
    });
    window.addEventListener('resize', schedule);
    window.addEventListener('scroll', schedule, { passive: true });
    document.fonts.ready.then(schedule);
    window.addEventListener('mts:metrics-ready', schedule);
    send('ready', {}); schedule();
}());
