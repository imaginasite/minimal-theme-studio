const assert=require('assert'),api=require('../assets/preview-assets.js'),cache=api.create();
const a='a'.repeat(64),b='b'.repeat(64),image='data:image/png;base64,YQ==',font='data:font/ttf;base64,Yg==';
assert.equal(cache.hydrate({html:`<img src="mts-asset:${a}"><style>url(mts-asset:${b})</style>`,assets:{[a]:image,[b]:font}}),`<img src="${image}"><style>url(${font})</style>`);
assert(cache.header().includes(a));assert.equal(cache.hydrate({html:`mts-asset:${a}`,assets:{}}),image);assert(!cache.header().includes(b));
assert.throws(()=>cache.hydrate({html:`mts-asset:${b}`,assets:{}}));assert(cache.header().includes(a));
const assets={},refs=[];for(let i=0;i<80;i++){const h=i.toString(16).padStart(64,'0');assets[h]=image;refs.push('mts-asset:'+h);}cache.hydrate({html:refs.join(' '),assets});assert.equal(cache.header().split(',').length,65);
cache.clear();assert.equal(cache.header(),'v1,');console.log('PASS asset reconstruction, reuse, stale eviction, missing asset guard and 64-entry bound');
