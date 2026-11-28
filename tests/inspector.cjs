const assert=require('node:assert/strict'),fs=require('node:fs'),vm=require('node:vm');
const c={wp:{element:{createElement(){},createContext(){return{}},useContext(){},useState(){}},components:{}},MTS_Panels:{Panel(){}},MTS_EffectsUI:{shadowDefaults(){return[]}},MTS_CONFIG:{fonts:{system:{},serif:{}}}};c.window=c;vm.createContext(c);
for(const f of ['styles-ui','inspector-ui','global-styles','design-ui'])vm.runInContext(fs.readFileSync(__dirname+'/../assets/'+f+'.js','utf8'),c);
const a=c.MTS_InspectorUI,p={defaultFont:'serif',typography:{body:{font:'mono',size:1,lineHeight:1.5}},design:{palette:[{slug:'base'},{slug:'contrast'},{slug:'accent'},{slug:'accent-2'}],styles:{button:{normal:{size:1.25,font:'serif',text:'palette:accent'},hover:{letterSpacing:2}},'button--outline':{hover:{size:1.5}}},extraStyles:{heading:[],body:[],tabs:[],accordion:[]},listStyles:[]}};
const before=JSON.stringify(p),ctx={project:p,key:'button',state:'hover',computed:{size:2,background:'rgba(0, 0, 0, 0)'}};
assert.equal(a.resolve(ctx,'size'),1.25,'Missing hover value inherits normal');assert.equal(a.resolve(ctx,'font'),'serif');assert.equal(a.resolve(ctx,'text'),'palette:accent');assert.equal(a.resolve(ctx,'letterSpacing'),2);assert.equal(a.resolve(ctx,'background'),'palette:accent','Built-in hover is preserved');assert.equal(JSON.stringify(p),before,'Reading inherited values is pure');
const next=a.reset(p,'button','hover',['letterSpacing']);assert.equal(JSON.stringify(p),before,'Reset is immutable');assert.equal(next.design.styles.button.hover,undefined);assert.equal(next.design.styles.button.normal.size,1.25);assert.equal(next.design.styles['button--outline'].hover.size,1.5,'Other style untouched');
assert.equal(a.resolve({project:p,key:'quote',state:'normal',computed:{size:1.75,text:'rgb(20, 30, 40)',background:'rgba(0, 0, 0, 0)'}},'size'),1.75);assert.equal(a.resolve({project:p,key:'quote',computed:{text:'rgb(20, 30, 40)'}},'text'),'#141e28');assert.equal(a.resolve({project:p,key:'quote',computed:{background:'rgba(0, 0, 0, 0)'}},'background'),'transparent');assert.equal(a.resolve({project:p,key:'caption'},'font'),'serif','Component default follows root font, not paragraph override');assert.equal(a.resolve({project:p,key:'preformatted'},'font'),'mono','Code built-in default preserved');assert.equal(a.own({size:null},'size'),false);
console.log('Inspector references: no mutation while reading, correct state/default cascade, computed fallback, immutable targeted reset, component root font and code default passed.');

const native=JSON.parse(JSON.stringify(p));native.typography.body={font:'inherit',size:1,lineHeight:1.5};native.design.extraStyles.body=[{slug:'leading'}];native.design.styles['body--leading']={normal:{size:1.1875}};
for(const computed of [{line:1.111111,size:1.4},{line:2.987654,size:.9}]){const ctx={project:native,key:'body--leading',sourceSelected:'body',computed};assert.equal(a.resolve(ctx,'line'),24/19,'Native variant inheritance uses reference geometry, not viewport measurement');assert.equal(a.formatNumber(a.resolve(ctx,'line')),'1.26');}
assert.equal(a.formatNumber(19.687654),'19.69');assert.equal(a.formatNumber(null),'');console.log('Stable reference inheritance and two-decimal display passed.');

// Chart restore and field removal are distinct, immutable operations.
c.MTS_CONFIG.charts={atelier:{reference:{styles:{h3:{normal:{weight:'600',letterSpacing:-.5,decoration:'none'}}},defaultFont:'serif',headingFont:'serif'},palette:[{slug:'accent',color:'#123456'}]}};
const q=JSON.parse(JSON.stringify(p));q.chart={id:'atelier'};q.design.styles.h3={normal:{weight:'700',letterSpacing:null,decoration:null,customCss:'opacity:.8;'}};
const qBefore=JSON.stringify(q),restored=a.chartReset(q,'h3','normal',['weight','letterSpacing','decoration'],'h3');
assert.equal(JSON.stringify(q),qBefore);assert.equal(restored.design.styles.h3.normal.weight,'600');assert.equal(restored.design.styles.h3.normal.letterSpacing,-.5);assert.equal(restored.design.styles.h3.normal.decoration,'none');assert.equal(restored.design.styles.h3.normal.customCss,'opacity:.8;');assert.equal(restored.design.styles.button.normal.size,1.25);
assert.equal(a.chartReset(q,'h3','normal',['background'],'h3').design.styles.h3.normal.background,undefined,'Absent chart field stays unspecified');
console.log('Targeted chart restoration, empty chart values and unrelated properties preserved passed.');

assert.equal(a.canReset({project:restored,key:'h3',state:'normal',sourceSelected:'h3'},['weight','letterSpacing','decoration']),false,'Chart values disable reset');
assert.equal(a.canReset({project:q,key:'h3',state:'normal',sourceSelected:'h3'},['weight']),true,'Edited value enables reset');
assert.equal(a.canReset({project:q,key:'h3',state:'normal',sourceSelected:'h3'},['letterSpacing']),true,'Cleared chart value enables reset');
const noValue=JSON.parse(JSON.stringify(restored));noValue.design.styles.h3.normal.background=null;assert.equal(a.canReset({project:noValue,key:'h3'},['background']),false,'Unspecified and null are equivalent');
const rounded=JSON.parse(JSON.stringify(restored));rounded.design.styles.h3.normal.letterSpacing=-.50000001;assert.equal(a.canReset({project:rounded,key:'h3'},['letterSpacing']),false,'Sub-precision rounding does not enable reset');
assert.equal(a.canReset({project:restored,key:'h3'},['weight','letterSpacing']),false,'Unchanged groups disable reset');assert.equal(a.canReset({project:q,key:'h3'},['weight','letterSpacing']),true,'Changed groups enable reset');console.log('Conditional reset availability and numeric precision passed.');

// Colour references remain visually discoverable without authoring local values.
const displayPalette=[{slug:'accent',name:'Accent 1',color:'#2271b1'},{slug:'contrast',name:'Contrast',color:'#1d2327'}];
let dot=c.MTS_DesignUI.colorDisplay(null,'palette:accent',displayPalette);
assert.equal(dot.local,false);assert.equal(dot.color,'#2271b1');assert.equal(dot.name,'');assert.equal(dot.effectiveName,'Accent 1');
dot=c.MTS_DesignUI.colorDisplay('palette:contrast','palette:accent',displayPalette);
assert.equal(dot.local,true);assert.equal(dot.name,'Contrast');assert.equal(dot.color,'#1d2327');
assert.equal(c.MTS_DesignUI.colorDisplay('', 'transparent',displayPalette).color,'transparent');
assert.equal(a.resolve({project:p,key:'quote',computed:{text:'rgba(20, 30, 40, 0.5)'}},'text'),'#141e2880','Effective colour dot preserves opacity');
assert.equal(JSON.stringify(p),before,'Resolving display never fills empty local fields');
console.log('Effective colour dots, empty local fields, named overrides and alpha preserved passed.');

assert.equal(c.MTS_DesignUI.effective(p,'accordion','active').indicatorColor,undefined,'Accordion variants cannot copy a tabs-only indicator');
assert.equal(c.MTS_DesignUI.effective(p,'tabs','active').indicatorColor,'palette:accent','Tabs retain the active indicator');
