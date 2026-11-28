const assert=require('assert'),{diff}=require('../assets/chat-ui.js');
const base={headingFont:'arial',scale:{ratio:1.25},design:{palette:[{slug:'accent',color:'#000000'}]}};
const candidate={...base,headingFont:'georgia',scale:{ratio:1.2}};
assert.equal(diff(base,candidate).length,2);
assert.equal(diff(candidate,candidate).length,0);
// A no-op refinement relative to a pending proposal still has changes from the draft.
const refined=JSON.parse(JSON.stringify(candidate));assert.equal(diff(base,refined).length,2);
assert.deepEqual(diff({style:{weight:600}},{style:{weight:null}}),[{path:'style.weight',before:600,after:null}]);
assert.equal(diff(base,{...base,design:{palette:[{slug:'accent',color:'#ff0000'}]}})[0].path,'design.palette.0.color');
console.log('PASS full-draft differences, unchanged proposal refinement, explicit null and palette paths');
