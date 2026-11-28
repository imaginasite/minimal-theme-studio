const assert=require('assert'),g=require('../assets/global-styles.js');
const p={globalStyles:{...g.defaults,text:'#483020',surface:'#f0e0d0',buttonBackground:'#713921'},design:{styles:{}},siteBackground:{color:null}};
assert.deepEqual(g.effective({text:'palette:contrast'},p,'list'),{});assert.equal(g.effective({background:'palette:accent-2'},p,'table-header').background,'#f0e0d0');
p.design.styles.list={normal:{text:'#334455'}};assert.equal(g.effective({text:'#334455'},p,'list').text,'#334455');p.design.styles.list.normal.text=null;assert.deepEqual(g.effective({text:null},p,'list'),{});
assert.equal(g.paletteRole(p,'contrast'),'Free to use');assert(!g.paletteRole(p,'base').split(', ').includes('Background'));p.siteBackground.color='palette:base';assert(g.paletteRole(p,'base').split(', ').includes('Background'));
console.log('Global role mapping, explicit/empty fields and dynamic palette usage passed.');
