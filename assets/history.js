/* Bounded, session-only history. Serialized snapshots cannot be mutated by later edits. */
(function(){
    'use strict';
    const MAX_STEPS=50,MAX_BYTES=16*1024*1024;
    const initial=present=>({present,past:[],future:[],group:null});
    function bounded(state){
        let bytes=[...state.past,...state.future].reduce((sum,s)=>sum+s.length*2,0);
        while(state.past.length+state.future.length>MAX_STEPS||bytes>MAX_BYTES){
            const dropped=state.past.length?state.past.shift():state.future.shift();
            if(dropped===undefined)break;bytes-=dropped.length*2;
        }return state;
    }
    function reducer(state,action){
        if(action.type==='edit'){
            const current=state.present[action.field],value=typeof action.update==='function'?action.update(current):action.update;
            const present={...state.present,[action.field]:value};
            if(JSON.stringify(present)===JSON.stringify(state.present))return state;
            const merged=action.group&&state.group===action.group;
            return bounded({present,past:merged?[...state.past]:[...state.past,JSON.stringify(state.present)],future:[],group:action.group||null});
        }
        const undo=action.type==='undo',from=undo?state.past:state.future;
        if(!['undo','redo'].includes(action.type)||!from.length)return state;
        const past=[...state.past],future=[...state.future],snapshot=JSON.stringify(state.present);
        const present=JSON.parse(undo?past.pop():future.pop());
        if(undo)future.push(snapshot);else past.push(snapshot);
        return bounded({present,past,future,group:null});
    }
    window.MTS_History={initial,reducer,MAX_STEPS,MAX_BYTES};
}());
