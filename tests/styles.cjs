const assert=require('node:assert/strict'),fs=require('node:fs'),vm=require('node:vm');
const code=fs.readFileSync(__dirname+'/../assets/styles-ui.js','utf8');
const context={wp:{element:{createElement(){},useState(){}},components:{}},MTS_Panels:{Panel(){}},MTS_CONFIG:{textSamples:['h1','body','body','h2']}};
context.window=context;vm.createContext(context);vm.runInContext(code,context);const api=context.MTS_StylesUI;
function fixture(family){const slug='custom';return{design:{extraStyles:{heading:[{slug}],body:[{slug}],tabs:[{slug}],accordion:[{slug}]},buttonStyles:[{slug:'outline'},{slug}],listStyles:[{slug}],separatorStyles:[{slug:'wide'},{slug:'dots'},{slug}],styles:Object.fromEntries(api.baseKeys(family).map(k=>[k+'--'+slug,{normal:{weight:'700'}}])),canvas:[{id:'a',type:family,style:slug},{id:'b',type:family,style:slug},{id:'c',type:'button',style:'outline'}],textSelections:{0:slug,1:slug,3:slug}}};}
for(const family of ['button','list','separator','tabs','accordion','heading','body']){
 const p=fixture(family),before=JSON.stringify(p),next=api.remove(p,family,'custom');
 assert.equal(JSON.stringify(p),before,'Original project immutable');
 assert.equal(api.collection(next.design,family).some(s=>s.slug==='custom'),false);
 assert.equal(Object.keys(next.design.styles).some(k=>k.endsWith('--custom')),false);
 if(['heading','body'].includes(family)){assert.equal(Object.keys(next.design.textSelections).length,family==='heading'?1:2);}
 else assert.equal(next.design.canvas.filter(c=>c.type===family&&c.style==='custom').length,0);
 assert.equal(next.design.canvas[2].style,'outline');
}
for(const[family,slug]of[['button','outline'],['separator','wide'],['separator','dots']]){const p=fixture(family);assert.equal(api.remove(p,family,slug),p);}
console.log('Seven style families: deletion, fallback assignments, composite part cleanup, cross-family text isolation, native defaults and immutability passed.');
