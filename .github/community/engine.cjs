'use strict';
// Trusted default-branch code only. PR files are data, never modules or shell input.
const fs = require('node:fs');
const {tasks, project, ci, repoName} = require('./tasks.cjs');
const byPath = new Map(tasks.map(t => [t.file,t]));
const keys = (v, fields) => v && typeof v === 'object' && !Array.isArray(v)
  && Object.keys(v).sort().join('|') === [...fields].sort().join('|');
function validate(task, raw) {
  if (Buffer.byteLength(raw)>48000) throw Error('Keep the JSON under 48 KB.');
  let value;
  try { value=JSON.parse(raw); } catch { throw Error('Use valid UTF-8 JSON with double quotes and no trailing commas.'); }
  function check(v, sample, field) {
    if (Array.isArray(sample)) {
      if (!Array.isArray(v) || v.length<10 || v.length>20) throw Error('Supply 10–20 original cards.');
      v.forEach(item=>check(item,sample[0],'card'));
      if (new Set(v.map(c=>c.question.trim().toLowerCase())).size!==v.length) throw Error('Use distinct questions.');
    } else if (typeof sample==='object') {
      if (!keys(v,Object.keys(sample))) throw Error('Use exactly the fields shown in the task template.');
      for (const [k,s] of Object.entries(sample)) check(v[k],s,k);
    } else if (sample==='REPLACE_ME') {
      const [min,max]=({question:[8,500],answer:[2,1500],tip:[40,320],prediction:[12,320],explanation:[40,600]})[field];
      if (typeof v!=='string' || v.trim().length<min || v.length>max || /REPLACE_ME|https?:|www\.|[<>\x00-\x1f\u202a-\u202e\u2066-\u2069]|PRIVATE KEY|\b(?:gh[pousr]|sk)[_-][\w-]{15,}/i.test(v))
        throw Error('Write original plain text for '+field+' ('+min+'–'+max+' characters, no links, markup or credentials).');
    } else if (sample!==v) throw Error('Keep '+field+' exactly as shown in the template.');
  }
  check(value,task.sample,'root');
  return value;
}
const matches = (i,t) => (i.body||'').includes('<!-- skillhawk-task:'+t.id+' -->') ||
  (i.body||'').includes('<!-- community-task:'+t.id+' -->') || i.title.includes('['+t.id+']');
const pending = (t,prs) => prs.filter(p=>p.paths.includes(t.file) || matches(p,t));
function plan(issues,prs,exists) {
  const active=issues.filter(i=>i.state==='open');
  const held=active.filter(i=>tasks.some(t=>matches(i,t)&&pending(t,prs).length));
  const order=tasks.filter(t=>!exists(t.file)&&!issues.some(i=>matches(i,t))&&!pending(t,prs).length);
  // Never recycle a closed ID. Throttle intake when maintainers already have work.
  const waiting=prs.filter(p=>p.paths.some(f=>byPath.has(f))).length;
  return {held,next:order.slice(0,Math.max(0,Math.min(2,8-active.length,8-waiting)))};
}
function issueBody(t,url) {
  const edit=url+'/new/main?filename='+encodeURIComponent(t.file)+'&value='+encodeURIComponent(JSON.stringify(t.sample,null,2));
  return ['<!-- community-task:'+t.id+' -->','**'+t.time+' · Web editor · No local setup**',t.prompt,
    '1. Comment `/claim` and wait for confirmation. Use `/release` if you change plans.\n2. [Open the prefilled file]('+edit+') or create `'+t.file+'` in your fork.\n3. Replace each placeholder. Keep the fixed fields and use your own words.\n4. Open a one-file pull request with `['+t.id+']` in the title and `Closes #NUMBER` in the description, using this issue’s number.',
    '```json\n'+JSON.stringify(t.sample,null,2)+'\n```',
    'Use plain text without links, personal information or credentials. A maintainer checks accuracy after the automated checks.',
    '[Contribution guide]('+url+'/blob/main/community/README.md) · Created by the community workflow.'].join('\n\n');
}
async function run({github:g,context:c,core},mode,number) {
  const base=c.repo, {owner,repo}=base;
  if (owner!=='Berserk-hub150'||repo.toLowerCase()!==repoName.toLowerCase()) return;
  const url='https://github.com/'+owner+'/'+repo;
  const all=(method,p={})=>g.paginate(method,{...base,...p,per_page:100});
  const {issues:I,pulls:P}=g.rest;
  const pool=async()=> (await all(I.listForRepo,{state:'all',labels:'micro-contribution'})).filter(i=>!i.pull_request);
  const files=n=>all(P.listFiles,{pull_number:n});
  async function queue(){
    const prs=await all(P.list,{state:'open',base:'main'});
    for (const p of prs) p.paths=(await files(p.number)).flatMap(f=>[f.filename,f.previous_filename].filter(Boolean));
    return prs;
  }
  const msg=(n,body)=>I.createComment({...base,issue_number:n,body});
  const tagged=(item,label)=>item.labels.some(l=>l.name===label);
  async function label(name,color) {
    try { await I.getLabel({...base,name}); }
    catch(e){if(e.status!==404)throw e;await I.createLabel({...base,name,color});}
  }
  async function set(i,name,on) {
    if(tagged(i,name)===on)return;
    const opt={...base,issue_number:i.number};
    if(on)await I.addLabels({...opt,labels:[name]});
    else await I.removeLabel({...opt,name});
  }
  if(mode==='claim'){
    const {issue,comment}=c.payload;
    if(issue.pull_request||comment.user.type!=='User'||!tagged(issue,'micro-contribution'))return;
    const cmd=comment.body.trim().toLowerCase(), user=comment.user.login;
    if(!['/claim','/release','/assign','i would like to work on this'].includes(cmd))return;
    const opt={...base,issue_number:issue.number}, {data:i}=await I.get(opt);
    const task=tasks.find(t=>matches(i,t));
    if(!task||i.state!=='open'||!tagged(i,'micro-contribution'))return;
    if(cmd==='/release'){
      if(i.assignees.some(a=>a.login===user))await I.removeAssignees({...opt,assignees:[user]});
      return;
    }
    if(i.assignees.length||tagged(i,'in review')||fs.existsSync(task.file)||pending(task,await queue()).length){
      await g.rest.reactions.createForIssueComment({...base,comment_id:comment.id,content:'eyes'});return;
    }
    const {data:assigned}=await I.addAssignees({...opt,assignees:[user]});
    if(!assigned.assignees.some(a=>a.login===user))throw Error('GitHub could not assign this account.');
    await msg(i.number,'Welcome @'+user+'! You have this task. [Open the guide]('+url+'/blob/main/community/README.md) and include `Closes #'+i.number+'` in your PR. Comment `/release` to free it.\n\nIf '+project+' helps you, a star is welcome and entirely optional.');
    return;
  }
  if(mode==='factory'||mode==='stale'){
    const issues=await pool(), prs=await queue(), {held,next}=plan(issues,prs,fs.existsSync);
    await label('in review','8250df');
    if(mode==='factory')await label('community-auto-merge','0969da');
    for(const i of issues.filter(i=>i.state==='open')){
      const t=tasks.find(t=>matches(i,t));
      if(!t)continue;
      const wait=held.includes(i)||fs.existsSync(t.file);
      await set(i,'in review',wait);
      for(const name of ['good first issue','help wanted','up-for-grabs']) {
        if(wait||tagged(i,'in review'))await set(i,name,!wait);
      }
      if(wait||mode!=='stale'||!i.assignees.length)continue;
      const age=(Date.now()-Date.parse(i.updated_at))/86400000;
      if(age<7)continue;
      const opt={...base,issue_number:i.number};
      const last=(await all(I.listComments,{issue_number:i.number})).at(-1);
      if(last?.user.login==='github-actions[bot]'&&last.body.includes('<!-- availability -->')){
        const {data:fresh}=await I.get(opt);
        if(fresh.updated_at===i.updated_at&&!pending(t,await queue()).length)
          await I.removeAssignees({...opt,assignees:i.assignees.map(a=>a.login)});
      } else await msg(i.number,'<!-- availability -->\nStill working on this? Please reply within seven days to keep your assignment. The issue stays open.');
    }
    if(mode==='factory'&&next.length){
      for(const [name,color] of [['micro-contribution','0e8a16'],['good first issue','7057ff'],['help wanted','008672'],['up-for-grabs','1d76db']])await label(name,color);
      for(const t of next)await I.create({...base,title:t.title+' ['+t.id+']',body:issueBody(t,url),
        labels:['micro-contribution','good first issue','help wanted','up-for-grabs']});
    }
    return;
  }
  const n=c.payload.pull_request?.number || number;
  if(!Number.isInteger(n)||n<1)return;
  const opt={...base,pull_number:n};
  const {data:p}=await P.get(opt);
  if(p.base.ref!=='main')return;
  const changed=await files(n);
  const t=tasks.find(t=>changed.some(f=>f.filename===t.file)||matches(p,t));
  if(!t)return;
  if(p.merged){
    if(mode==='thanks'){
      const comments=await all(I.listComments,{issue_number:n});
      if(!comments.some(x=>x.user.login==='github-actions[bot]'&&x.body.includes('<!-- community-thanks -->')))
        await msg(n,'<!-- community-thanks -->\nThank you @'+p.user.login+' for helping '+project+'! Your merged PR counts toward the [contributors board](https://github.com/Berserk-hub150/skillhawk/blob/main/community/DASHBOARD.md#contributors).');
    }
    return;
  }
  if(p.state!=='open')return;
  const sha=p.head.sha, errors=[];
  const one=changed.length===1 && changed[0].filename===t.file && changed[0].status==='added';
  if(!one)errors.push('Add only `'+t.file+'` as a new file. Other changes need separate review.');
  const issue=(await pool()).find(i=>i.state==='open'&&matches(i,t));
  const refs=[...(p.body||'').matchAll(/\b(?:closes|fixes|resolves)\s+#(\d+)\b/gi)].map(m=>+m[1]);
  if(!issue)errors.push('There is no open matching task. Please ask a maintainer to review the existing submissions.');
  else if(refs.length!==1||refs[0]!==issue.number)errors.push('Use `Closes #'+issue.number+'` in the PR description.');
  if(issue?.assignees.length&&!issue.assignees.some(a=>a.login===p.user.login))errors.push('Please coordinate with the assigned contributor.');
  if(one){
    const {data:tree}=await g.rest.git.getTree({...base,tree_sha:sha,recursive:'1'});
    const f=tree.tree.find(x=>x.path===t.file);
    if(!f||f.mode!=='100644'||f.type!=='blob'||f.size>48000)errors.push('Expected one small regular JSON file.');
    else {
      const {data:b}=await g.rest.git.getBlob({...base,file_sha:f.sha});
      try{validate(t,Buffer.from(b.content,'base64').toString('utf8'));}catch(e){errors.push(e.message);}
    }
  }
  if(mode==='merge'){
    if(errors.length||p.draft||p.mergeable!==true||p.mergeable_state!=='clean')return;
    const reviews=await all(P.listReviews,{pull_number:n});
    const decisions=reviews.filter(r=>['APPROVED','CHANGES_REQUESTED','DISMISSED'].includes(r.state));
    const review=decisions.filter(r=>r.user.login===owner).at(-1);
    if(review?.state!=='APPROVED'||review.commit_id!==sha||decisions.some(r=>r.state==='CHANGES_REQUESTED'))return;
    const runs=await all(g.rest.actions.listWorkflowRuns,{workflow_id:ci,head_sha:sha,event:'pull_request'});
    if(!runs.length||runs[0].conclusion!=='success'||runs[0].head_sha!==sha)return;
    if(pending(t,await queue()).length!==1)return;
    const result=await P.merge({...opt,sha,merge_method:'squash',commit_title:t.title+' (#'+n+')'});
    if(!result.data.merged)throw Error('GitHub declined merge.');
    await msg(n,'Thanks @'+p.user.login+'! Your contribution is now part of '+project+'.');
    return;
  }
  const marker='<!-- community-pr-guard -->';
  const body=marker+'\nThanks @'+p.user.login+' for contributing to '+project+'!\n\n'+(errors.length?
    errors.map(e=>'- '+e).join('\n'):'JSON and task link verified for **'+t.id+'**. A maintainer will review the content. Merge requires approval for this revision and passing CI.');
  const old=(await all(I.listComments,{issue_number:n})).find(x=>x.user.login==='github-actions[bot]'&&x.body.includes(marker));
  if((await P.get(opt)).data.head.sha!==sha)return;
  if(!old)await msg(n,body);
  else if(old.body!==body)await I.updateComment({...base,comment_id:old.id,body});
  if(errors.length)core.setFailed('Please check the contribution feedback.');
}
module.exports={run,plan,validate,issueBody,pending};
