const assert=require('node:assert/strict'),fs=require('fs'),vm=require('vm');const c={};c.window=c;vm.createContext(c);vm.runInContext(fs.readFileSync(__dirname+'/../assets/adaptation.js','utf8'),c);const a=c.MTS_Adaptation,p={layout:{fluid:false,content:96},adaptation:a.defaults(),typography:{h1:{size:2.5}}};const before=JSON.stringify(p);const reading=a.apply(p,'lecture');assert.equal(JSON.stringify(p),before);assert.equal(reading.typography.h1.size,2.5);assert.equal(reading.layout.content,96);assert.equal(reading.layout.fluid,true);assert.equal(reading.adaptation.spacing,'follow');assert.equal(a.factor(reading,200,'text'),1);assert.equal(a.factor(reading,400,'text'),1);assert.equal(a.factor(reading,2000,'text'),1.125);assert.equal(a.factor(reading,3000,'text'),1.125);assert.equal(a.factor(reading,1200,'text'),1.0625);assert.equal(a.customized(reading),false);reading.adaptation.spacing='stable';assert.equal(a.customized(reading),true);assert.equal(a.factor(reading,2000,'space'),1);const mixed=a.apply(reading,'mixte');assert.equal(a.factor(mixed,2000,'text'),1);assert.equal(a.factor(mixed,2000,'heading'),1.125);assert.equal(a.factor(mixed,2000,'space'),1);assert.equal(a.factor(mixed,2000,'heading-space'),1.125);assert.equal(a.role('h2--special'),'heading');assert.equal(a.role('button--outline'),'text');console.log('Adaptation profiles, immutable reference values, bounded factors, mixed roles and custom state passed.');

const independent=a.setLinked(a.apply(p,'lecture'),false);independent.adaptation.contentMaxScale=1.25;
assert.equal(a.factor(independent,320,'text'),1);assert.equal(a.factor(independent,1200,'text'),1.0625);assert.equal(a.factor(independent,2500,'text'),1.125);
assert.equal(a.factor(independent,320,'reading'),1);assert.equal(a.factor(independent,1200,'reading'),1.125);assert.equal(a.factor(independent,2500,'reading'),1.25);
const legacy={adaptation:{typography:'all',content:'follow',minScale:.9,maxScale:1.4}};assert.equal(a.value(legacy).contentMinScale,.9);assert.equal(a.factor(legacy,2500,'reading'),1.4);
console.log('Independent content/type ceilings, viewport plateaus and legacy reading progression passed.');

const linked=a.apply(p,'lecture');assert.equal(linked.adaptation.linkContentTypography,true);
const changed=a.setOption(linked,'maxScale',1.25);assert.equal(changed.adaptation.contentMaxScale,1.25);assert.equal(a.customized(changed),false);
const reverse=a.setOption(changed,'contentMinScale',.9);assert.equal(reverse.adaptation.minScale,.9);
const detached=a.setLinked(changed,false);assert.equal(detached.adaptation.maxScale,1.25);assert.equal(detached.adaptation.contentMaxScale,1.25);assert.equal(a.customized(detached),true);
const different=a.setOption(detached,'contentMaxScale',1.4);assert.equal(different.adaptation.maxScale,1.25);
const relinked=a.setLinked(different,true);assert.equal(relinked.adaptation.contentMaxScale,1.25);assert.equal(a.customized(relinked),false);
assert.equal(a.setOption(relinked,'typography','stable').adaptation.linkContentTypography,false);
assert.equal(a.setOption(relinked,'content','stable').adaptation.linkContentTypography,false);
assert.equal(JSON.stringify(linked),JSON.stringify(a.apply(p,'lecture')));
console.log('Linked bidirectional scales, linked Lecture identity, lossless detach, relink source, inactivity and immutability passed.');
