const test=require('node:test');
const assert=require('node:assert/strict');
const {tasks,repoName}=require('./tasks.cjs');
const {plan,validate,issueBody,run}=require('./engine.cjs');
const t=tasks[0];
function valid(t){
  const v=JSON.parse(JSON.stringify(t.sample).replaceAll('REPLACE_ME','One original example with practical steps and a detailed explanation.'));
  if(v.cards)v.cards=Array.from({length:10},(_,i)=>({...v.cards[0],question:'What is example '+i+'?'}));
  return JSON.stringify(v);
}
test('unique tasks with working templates',()=>{
  for(const key of ['id','file'])assert.equal(new Set(tasks.map(t=>t[key])).size,tasks.length);
  for(const item of tasks){
    assert.match(item.file,/^community\/[\w/-]+\.json$/);
    assert.ok(issueBody(item,'https://github.com/test/test').includes('/claim'));
    assert.throws(()=>validate(item,JSON.stringify(item.sample)));
    validate(item,valid(item));
  }
});
test('rejects links, extra fields and non-JSON',()=>{
  for(const bad of ['{', 'null', valid(t).replace('One original','https://invalid.example'),JSON.stringify({...JSON.parse(valid(t)),extra:true})])
    assert.throws(()=>validate(t,bad));
});
const issue={number:1,title:'Example ['+t.id+']',state:'open',assignees:[],labels:[]};
const pr={number:8,paths:[t.file],title:'unrelated title',head:{sha:'abc'},base:{ref:'main'},state:'open',mergeable:true,mergeable_state:'clean',body:'Closes #1',user:{login:'test'}};
test('path match wins even without task ID and prevents recycling',()=>{
  const free=()=>false;
  assert.equal(plan([issue],[pr],free).held.length,1);
  assert.ok(!plan([], [pr],free).next.includes(t));
  assert.ok(!plan([{...issue,state:'closed'}],[],free).next.includes(t));
  assert.equal(plan(Array(8).fill(issue),[],free).next.length,0);
  assert.equal(plan([],Array(8).fill(pr),free).next.length,0);
  assert.equal(plan([],[],()=>true).next.length,0);
  assert.equal(plan([],[],free).next.length,2);
});
test('only an approved current revision with one regular file, passing CI and no competitors merges',async()=>{
  const owner='Berserk-hub150';
  for(const reason of ['old','no-ci','second-file','duplicate','symlink','draft','wrong-issue','ok']){
    let merged=0;
    const data=x=>async()=>({data:x});
    const p={...pr,draft:reason==='draft',body:reason==='wrong-issue'?'Closes #30':pr.body};
    const files=[{filename:t.file,status:'added'}];
    const g={paginate:async fn=>fn(),rest:{
      pulls:{get:data(p),listFiles:()=>reason==='second-file'?[...files,{filename:'package-lock.json'}]:files,
        list:()=>reason==='duplicate'?[p,p]:[p],listReviews:()=>[{user:{login:owner},state:'APPROVED',commit_id:reason==='old'?'old':'abc'}],
        merge:async opt=>{assert.equal(opt.sha,'abc');merged++;return {data:{merged:true}};}},
      git:{getTree:data({tree:[{path:t.file,mode:reason==='symlink'?'120000':'100644',type:'blob',size:900}]}),getBlob:data({content:Buffer.from(valid(t)).toString('base64')})},
      issues:{listForRepo:()=>[issue],createComment:async()=>{}},
      actions:{listWorkflowRuns:()=>[{conclusion:reason==='no-ci'?'failure':'success',head_sha:'abc'}]}
    }};
    await run({github:g,context:{repo:{owner,repo:repoName},payload:{}}},'merge',8);
    assert.equal(merged,reason==='ok'?1:0,reason);
  }
});
