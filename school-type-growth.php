<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>PSAT and SAT Growth by School Type</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css?v=5">
<style>
:root{--page:#f9f9f7;--surface:#fcfcfb;--ink:#0b0b0b;--ink-2:#52514e;--muted:#898781;--grid:#e1e0d9;--axis:#c3c2b7;--border:rgba(11,11,11,.1);--need-lower:#2a78d6;--need-moderate:#eb6834;--need-high:#1baf7a;--need-none:#b5b3ab;--pos:#2a78d6;--wash:#f0efec;--tip-bg:#0b0b0b;--tip-ink:#f0efec}*{box-sizing:border-box}body{margin:0;background:var(--page);color:var(--ink);font:16px/1.55 system-ui,-apple-system,"Segoe UI",sans-serif}main{max-width:980px;margin:auto;padding:35px 20px 55px}.eyebrow{color:var(--ink-2);font-size:12px;font-weight:650;letter-spacing:1.4px;margin:0 0 9px}h1{font-size:clamp(27px,4vw,38px);line-height:1.2;letter-spacing:-.7px;margin:0 0 22px}h2{font-size:15px;margin:0 0 9px}.card{background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:24px}.seg{display:inline-flex;border:1px solid var(--border);border-radius:8px;overflow:hidden}.seg button{font:inherit;font-size:14px;padding:10px 14px;border:0;background:transparent;color:var(--ink-2);cursor:pointer}.seg button+button{border-left:1px solid var(--border)}.seg button[aria-pressed="true"]{background:var(--pos);color:white;font-weight:600}button:disabled{opacity:.5;cursor:wait}.sub{font-size:14px;color:var(--ink-2);margin:20px 0 8px}.meta{font-size:13px;color:var(--muted);margin:8px 0 14px}.controls{display:flex;flex-wrap:wrap;gap:8px;margin:14px 0 18px}.chip{display:inline-flex;align-items:center;gap:7px;font:inherit;font-size:12px;border:1px solid var(--border);border-radius:20px;background:transparent;color:var(--ink);padding:5px 10px;cursor:pointer}.chip:hover{background:var(--wash)}.chip[aria-pressed="false"]{color:var(--muted)}.chip[aria-pressed="false"] .sw{opacity:.25}.count{color:var(--muted)}.sw{width:9px;height:9px;border-radius:50%;display:inline-block}#swarm{width:100%;position:relative}#swarm svg{display:block;width:100%;height:auto;overflow:visible}.axis-label{font-size:11px;fill:var(--muted);font-variant-numeric:tabular-nums}.band-title{font-size:14px;font-weight:650;fill:var(--ink)}.band-meta{font-size:12px;fill:var(--ink-2)}.halo{paint-order:stroke;stroke:var(--surface);stroke-width:5px;stroke-linejoin:round}.dot{stroke:var(--surface);stroke-width:1.5}.growth-dot{transform-box:view-box;transform-origin:0 0;transition:transform 650ms cubic-bezier(.22,.65,.3,1),opacity 300ms;cursor:help}.growth-dot:focus{stroke:var(--ink);stroke-width:2.5}.seg button:focus-visible,.chip:focus-visible,.growth-dot:focus-visible{outline:3px solid var(--pos);outline-offset:3px}.fig-note{font-size:12px;color:var(--muted);margin:13px 0 0}.takeaway{font-size:12px;color:var(--ink-2);border-top:1px solid var(--grid);padding-top:14px;margin-top:14px}.source{font-size:11px;color:var(--muted);margin:14px 0 0}#tip{position:fixed;z-index:10;pointer-events:none;opacity:0;max-width:285px;background:var(--tip-bg);color:var(--tip-ink);font-size:12px;line-height:1.6;padding:10px 13px;border-radius:8px}#growthError{background:#fff0f0;border:1px solid #e1aaaa;color:#8e2727;border-radius:8px;padding:12px}.preview-note{font-size:12px;color:var(--muted);margin:0 0 16px}@media(prefers-reduced-motion:reduce){.growth-dot{transition:none!important}}@media(max-width:600px){main{padding:25px 12px}.card{padding:16px}.seg{display:flex;flex-direction:column}.seg button+button{border-left:0;border-top:1px solid var(--border)}}
.growth-insights{margin-top:23px;padding:20px;border:1px solid var(--border);border-radius:10px;background:#f4f6f8}.growth-insights h2{font-size:18px;margin:0 0 8px}.insights-context,.insights-caution{font-size:12px;color:var(--ink-2);margin:0 0 12px}#growthTakeaways{margin:0;padding-left:19px;font-size:14px;color:var(--ink-2)}#growthTakeaways li{padding-left:3px;margin:0 0 13px}#growthTakeaways li:last-child{margin-bottom:0}#growthTakeaways strong{color:var(--ink);font-weight:650}.insights-caution{border-top:1px solid var(--grid);padding-top:12px;margin:15px 0 0}@media(max-width:600px){.growth-insights{padding:16px}#growthTakeaways{font-size:13px}}.data-unit{font-size:14px;color:var(--ink-2);padding:12px 14px;margin:0 0 20px;border-left:3px solid var(--pos);background:#edf3fb}.need-definitions{margin:12px 0 18px;font-size:12px;color:var(--ink-2);padding:12px 14px;background:#f4f5f5;border-radius:8px}.need-definitions summary{font-size:13px;font-weight:650;color:var(--ink);cursor:pointer}.need-definitions p{margin:10px 0}.need-table{width:100%;border-collapse:collapse;text-align:left;margin-top:10px;font-size:12px}.need-table caption{text-align:left;font-size:11px;color:var(--muted);margin-bottom:5px}.need-table th,.need-table td{padding:7px 9px;border-bottom:1px solid var(--grid);vertical-align:top}.need-table thead th{font-weight:650;color:var(--ink)}.need-table tbody th{font-weight:550}.definition-note{font-size:11px}.meaning-panel{margin-top:22px;padding:17px 18px;background:#edf3fb;border-left:3px solid var(--pos);border-radius:0 8px 8px 0}.meaning-panel h2,.student-panel h2{font-size:18px;margin:0 0 9px}.meaning-panel p{font-size:14px;line-height:1.7;margin:0}.student-panel{margin-top:22px;padding:20px;border:1px solid var(--border);border-radius:10px}.student-panel ol{padding-left:20px;margin:0;font-size:14px;line-height:1.7;color:var(--ink-2)}.student-panel ol li{margin-bottom:14px;padding-left:3px}.student-panel ol li:last-child{margin-bottom:0}.student-panel strong{color:var(--ink)}.student-panel h3{font-size:14px;margin:22px 0 6px}.examples-context,.fit-note{font-size:12px;line-height:1.65;color:var(--ink-2);margin:0 0 12px}.fit-note{margin:12px 0 0}.school-examples{list-style:none;margin:0;padding:0}.school-examples li{display:flex;align-items:center;justify-content:space-between;gap:12px;padding:12px 0;border-top:1px solid var(--grid)}.school-examples strong{display:block;font-size:13px}.school-examples span{display:block;font-size:12px;color:var(--ink-2);margin-top:3px}.locate-school{font:inherit;font-size:12px;white-space:nowrap;padding:7px 10px;border:1px solid var(--pos);color:var(--pos);background:white;border-radius:6px;cursor:pointer}.locate-school:hover{background:#edf3fb}.locate-school:focus-visible,.need-definitions summary:focus-visible{outline:3px solid var(--pos);outline-offset:3px}@media(max-width:600px){.student-panel{padding:16px}.student-panel ol,.meaning-panel p{font-size:13px}.school-examples li{align-items:flex-start;flex-direction:column}.data-unit{font-size:13px}}</style></head><body>
  <!-- NAVIGATION BAR -->
  <div id="nav">
    <div class="container">
      <a href="index.php" id="logo"><img src="images/logo.png" alt="Trajectory logo">Trajectory</a>
      <div id="nav-links">
        <a href="data.php" class="active">Data</a>
        <a href="findings.php">Findings</a>
        <a href="simulator.php">Simulator</a>
        <a href="resources.php">Sources</a>
      </div>
      <div class="clear"></div>
    </div>
  </div>
<main>
<p class="eyebrow">TRAJECTORY</p><h1>PSAT and SAT Growth by School Type</h1>
<p class="data-unit"><strong>School averages:</strong> one dot is one school’s later average total score minus its earlier average total score. The row markers and dashed overall line are medians of those school-level changes, not individual student results.</p>
<p class="preview-note">Preview using the supplied school records.</p>
<section class="card" aria-label="Growth by school type">
<h2>Pick the growth window</h2>
<div id="growthWindows" class="seg" role="group" aria-label="Pick the growth window">
<button type="button" data-window="p10-p11" aria-pressed="false">PSAT 10 → PSAT 11</button>
<button type="button" data-window="p11-sat" aria-pressed="false">PSAT 11 → SAT</button>
<button type="button" data-window="p10-sat" aria-pressed="true">PSAT 10 → SAT</button>
</div>
<p id="growthError" role="alert" hidden></p>
<p id="growthDescription" class="sub"></p>
<p id="growthStatus" class="meta" role="status" aria-live="polite"></p>
<div id="needChips" class="controls" role="group" aria-label="Dim or emphasize school financial-need levels"></div>
<details class="need-definitions" open>
<summary>What financial need means</summary>
<p>These are <strong>school-level categories</strong> based on the percentage of students recorded as low-income in the dataset’s <em>% low-income (free/reduced meals)</em> field.</p>
<table class="need-table"><caption>Project-defined cutoffs confirmed by the group</caption><thead><tr><th scope="col">Financial-need category</th><th scope="col">Share of students classified as low-income</th></tr></thead><tbody>
<tr><th scope="row">Lower need</th><td>Under 30%</td></tr>
<tr><th scope="row">Moderate need</th><td>30% to under 60%</td></tr>
<tr><th scope="row">High need</th><td>60% or more</td></tr>
<tr><th scope="row">No need data</th><td>Low-income information or a need classification is unavailable</td></tr>
</tbody></table>
<p class="definition-note">These school-population categories help administrators choose peer schools with a comparable financial-need context.</p>
</details>
<div id="swarm"></div>
<p id="growthCoverage" class="fig-note"></p>
<section class="meaning-panel" aria-labelledby="meaningHeading">
<h2 id="meaningHeading">What this means</h2>
<p id="whatThisMeans"></p>
</section>
<section class="student-panel" aria-labelledby="actionsHeading">
<h2 id="actionsHeading">What school administrators should do next</h2>
<ol id="studentActions"></ol>
<h3>High-growth peer schools to investigate</h3>
<p class="examples-context">Up to three schools above the overall median for the selected window, among the need levels you have left undimmed. Check school type and financial-need context before selecting these schools as peers. Their score changes are leads for investigation, not evidence that a particular support caused growth.</p>
<ul id="schoolExamples" class="school-examples"></ul>
<p class="fit-note">Before adapting a peer school’s approach, review staffing, costs, scheduling, and equitable access at your own school.</p>
</section>
<aside class="growth-insights" aria-labelledby="insightsHeading">
<h2 id="insightsHeading">Trends &amp; takeaways</h2>
<p class="insights-context">Updates for the selected window. Medians give each eligible school equal weight; need-level buttons only dim dots.</p>
<ul id="growthTakeaways"></ul>
<p class="insights-caution">These patterns describe differences between reported school means. They do not establish why scores changed or measure individual student growth.</p>
</aside>
<p id="take1" class="takeaway"></p>
</section>
<p id="growthSource" class="source"></p>
</main><div id="tip" role="tooltip"></div>
<script>const GrowthWindows = (() => {
  const WINDOWS = [
    {key:'p10-p11', from:'p10', to:'p11', label:'PSAT 10 → PSAT 11', fromLabel:'PSAT 10', toLabel:'PSAT 11'},
    {key:'p11-sat', from:'p11', to:'sat', label:'PSAT 11 → SAT', fromLabel:'PSAT 11', toLabel:'SAT'},
    {key:'p10-sat', from:'p10', to:'sat', label:'PSAT 10 → SAT', fromLabel:'PSAT 10', toLabel:'SAT'}
  ];
  const TYPES = ['Traditional','Magnet','Charter','Technical','Other'];
  const group = row => TYPES.includes(row.type) ? row.type : 'Other';
  const validScore = value => typeof value === 'number' && Number.isFinite(value) && value > 0;
  const median = values => {
    if(!values.length)return null;
    const sorted=[...values].sort((a,b)=>a-b), middle=sorted.length>>1;
    return sorted.length%2?sorted[middle]:(sorted[middle-1]+sorted[middle])/2;
  };
  function rowsFor(data,key){
    const window=WINDOWS.find(w=>w.key===key);
    if(!window)throw new Error('Unknown growth window');
    return data.filter(row=>validScore(row[window.from])&&validScore(row[window.to]))
      .map(row=>({...row,windowGain:row[window.to]-row[window.from]}));
  }
  function domainFor(data){
    const gains=WINDOWS.flatMap(w=>rowsFor(data,w.key).map(row=>row.windowGain));
    return {min:Math.min(-50,Math.floor(Math.min(0,...gains)/50)*50),max:Math.max(50,Math.ceil(Math.max(0,...gains)/50)*50)};
  }
  function summary(rows){
    const overall=median(rows.map(row=>row.windowGain));
    const technical=rows.filter(row=>row.type==='Technical');
    const high=rows.filter(row=>row.need==='High');
    return {count:rows.length,median:overall,technicalMedian:median(technical.map(row=>row.windowGain)),highCount:high.length,highAbove:overall===null?0:high.filter(row=>row.windowGain>overall).length};
  }
  function insights(data,key){
    const window=WINDOWS.find(w=>w.key===key);
    const rows=rowsFor(data,key), stats=summary(rows);
    const types=TYPES.map(type=>{
      const members=rows.filter(row=>group(row)===type);
      return {type,count:members.length,median:median(members.map(row=>row.windowGain))};
    }).filter(type=>type.count>0);
    const highest=types.length?Math.max(...types.map(type=>type.median)):null;
    const lowest=types.length?Math.min(...types.map(type=>type.median)):null;
    // Compare timing on exactly the same schools in both shorter intervals.
    const matched=data.filter(row=>['p10','p11','sat'].every(field=>validScore(row[field])));
    const early=median(matched.map(row=>row.p11-row.p10));
    const late=median(matched.map(row=>row.sat-row.p11));
    return {window,...stats,types,
      highestTypes:types.filter(type=>type.median===highest),
      lowestTypes:types.filter(type=>type.median===lowest),
      typeGap:types.length?highest-lowest:null,
      positive:rows.filter(row=>row.windowGain>0).length,
      negative:rows.filter(row=>row.windowGain<0).length,
      unchanged:rows.filter(row=>row.windowGain===0).length,
      min:rows.length?Math.min(...rows.map(row=>row.windowGain)):null,
      max:rows.length?Math.max(...rows.map(row=>row.windowGain)):null,
      timing:{count:matched.length,early,late}
    };
  }
  function pack(rows,scale,radius){
    if(!rows.length)return {points:[],half:radius+3};
    const med=median(rows.map(row=>row.windowGain));
    const ordered=[...rows].sort((a,b)=>Math.abs(a.windowGain-med)-Math.abs(b.windowGain-med)||String(a.school).localeCompare(String(b.school))||a.id-b.id);
    const points=[],distance=2*radius+1.5;
    for(const row of ordered){
      const x=scale(row.windowGain),blocks=[];
      for(const p of points){
        const dx=Math.abs(p.x-x);
        if(dx<distance){const half=Math.sqrt(distance*distance-dx*dx);blocks.push([p.y-half,p.y+half]);}
      }
      const candidates=[0];blocks.forEach(([lo,hi])=>candidates.push(lo,hi));
      candidates.sort((a,b)=>Math.abs(a)-Math.abs(b));
      const y=candidates.find(candidate=>blocks.every(([lo,hi])=>candidate<=lo+1e-6||candidate>=hi-1e-6))??0;
      points.push({x,y,row});
    }
    return {points,half:Math.max(...points.map(point=>Math.abs(point.y)))+radius+3};
  }
  // Reserve the maximum band height across all three windows. Rows and the
  // common x-axis stay in place while each school's dot changes position.
  function layout(data,width){
    const W=Math.max(280,width),left=28,right=32,radius=W<520?3.5:4.5;
    const domain=domainFor(data),scale=value=>left+(value-domain.min)/(domain.max-domain.min)*(W-left-right);
    const windows=WINDOWS.map(w=>({window:w,rows:rowsFor(data,w.key),groups:{}}));
    let y=46;
    const bands=TYPES.map(type=>{
      let half=12;
      windows.forEach(w=>{const rows=w.rows.filter(row=>group(row)===type);w.groups[type]={...pack(rows,scale,radius),rows,median:median(rows.map(row=>row.windowGain))};half=Math.max(half,w.groups[type].half);});
      const band={type,titleY:y+14,center:y+30+half,half};
      y=band.center+half+24;
      return band;
    });
    return {width:W,height:y,domain,scale,radius,bands,windows};
  }
  return {WINDOWS,TYPES,group,validScore,median,rowsFor,domainFor,summary,insights,layout};
})();
if(typeof module!=='undefined'&&module.exports)module.exports=GrowthWindows;

function initialiseGrowthPage(DATA){

const NEEDS=[{key:'Lower',label:'Lower need',v:'--need-lower'},{key:'Moderate',label:'Moderate need',v:'--need-moderate'},{key:'High',label:'High need',v:'--need-high'},{key:'No data',label:'No need data',v:'--need-none'}];
const needVar=need=>(NEEDS.find(n=>n.key===need)||NEEDS[3]).v;
const esc=value=>String(value??'').replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const nameOf=row=>row.school||'School not specified';
const signed=value=>value===null?'—':(value>0?'+':value<0?'−':'')+Math.abs(value).toLocaleString('en-US',{maximumFractionDigits:1});
DATA.forEach((row,i)=>row.id=i+1);
const tip=document.getElementById('tip');
function hideTip(){tip.style.opacity=0;}
function showTip(html,x,y){
  tip.innerHTML=html;tip.style.opacity=1;
  const box=tip.getBoundingClientRect();
  tip.style.left=Math.max(10,Math.min(x+14,innerWidth-box.width-12))+'px';
  tip.style.top=Math.max(10,Math.min(y+14,innerHeight-box.height-12))+'px';
}
// Standalone growth-by-school-type chart with three selectable growth windows.
let activeGrowthWindow='p10-sat';
const activeNeeds=new Set(NEEDS.map(n=>n.key));
const swarmHost=document.getElementById('swarm');
const chips=document.getElementById('needChips');
const windowControls=document.getElementById('growthWindows');
const svgNS='http://www.w3.org/2000/svg';
let swarmSVG=null,gridLayer=null,medianLayer=null,labelLayer=null,dotLayer=null;
const dotNodes=new Map();
let currentGrowthRows=new Map();
const reduceMotion=()=>typeof matchMedia==='function'&&matchMedia('(prefers-reduced-motion: reduce)').matches;
function svgNode(tag,attributes,parent){
  const node=document.createElementNS(svgNS,tag);
  Object.entries(attributes||{}).forEach(([key,value])=>node.setAttribute(key,value));
  if(parent)parent.appendChild(node);
  return node;
}
function addText(parent,x,y,text,attributes={}){
  const node=svgNode('text',{x,y,...attributes},parent);node.textContent=text;return node;
}
function initSwarm(){
  swarmHost.replaceChildren();
  swarmSVG=svgNode('svg',{role:'group','aria-label':'Growth windows by school type'},swarmHost);
  gridLayer=svgNode('g',{},swarmSVG);
  medianLayer=svgNode('g',{},swarmSVG);
  labelLayer=svgNode('g',{},swarmSVG);
  dotLayer=svgNode('g',{},swarmSVG);
  DATA.forEach(row=>{
    const node=svgNode('circle',{cx:0,cy:0,r:4.5,class:'dot growth-dot','data-id':row.id,fill:`var(${needVar(row.need)})`,role:'img',tabindex:'-1'},dotLayer);
    node.style.opacity=0;node.style.pointerEvents='none';
    dotNodes.set(row.id,node);
  });
}
function updateNeedVisibility(){
  DATA.forEach(row=>{
    const node=dotNodes.get(row.id),valid=currentGrowthRows.has(row.id),visible=valid&&activeNeeds.has(row.need);
    node.style.opacity=valid?(visible?1:.12):0;
    node.style.pointerEvents=visible?'auto':'none';
    node.setAttribute('tabindex',visible?'0':'-1');
    node.setAttribute('aria-hidden',visible?'false':'true');
  });
}
function growthTip(row){
  const window=GrowthWindows.WINDOWS.find(w=>w.key===activeGrowthWindow);
  return `<b>${esc(nameOf(row))}</b><br><span class="t-muted">${esc(row.town||'')} · ${esc(row.type)} · ${esc(row.need)} need</span><br>${window.fromLabel} school mean ${row[window.from]} → ${window.toLabel} school mean ${row[window.to]}<br><b>Change in school average (${esc(window.label)}): ${signed(row.windowGain)} points</b>`;
}
function renderStudentGuidance(key){
  const info=GrowthWindows.insights(DATA,key);
  const window=info.window;
  const meaning=document.getElementById('whatThisMeans');
  const actions=document.getElementById('studentActions');
  const examples=document.getElementById('schoolExamples');
  const number=value=>value.toLocaleString('en-US',{maximumFractionDigits:1});
  if(!info.count){
    meaning.textContent='There are no schools with both school-average scores for this window. Choose another window to compare the available school summaries.';
    actions.replaceChildren();examples.replaceChildren();
    return;
  }
  let pattern;
  if(info.typeGap>0){
    pattern=`Across ${info.count} schools, the median change in school-average total score is ${signed(info.median)} points. School-type medians differ by ${number(info.typeGap)} points in this window.`;
  }else{
    pattern=`Across ${info.count} schools, the median change in school-average total score is ${signed(info.median)} points in this window.`;
  }
  meaning.textContent=pattern+' Administrators can use these patterns to identify peer schools and audit when support is provided. The chart alone does not establish which practices caused the differences.';
  const nextSteps={
    'p10-p11':'Review PSAT 10 section diagnostics with grade 10–11 teachers, choose a priority skill area, and pilot scheduled support before PSAT 11. Assign a staff lead and record participation and barriers to access.',
    'p11-sat':'Use PSAT 11 section diagnostics to identify priority skill gaps. Pilot school-day SAT preparation or targeted tutoring before the SAT, assign a coordinator, and track participation and students who cannot attend.',
    'p10-sat':'Map diagnostic feedback and support from PSAT 10 through the SAT. Identify a gap between testing checkpoints and pilot one coordinated support change with a staff lead, a schedule, and a review date.'
  };
  const prompts=[
    ['Choose comparable peer schools',`Use the financial-need buttons and school-type rows to identify schools with a context similar to yours and larger school-average changes during ${window.label}. Verify the tested cohorts, participation rates, and sample sizes at both endpoints before treating schools as comparable.`],
    ['Investigate the supports behind the pattern',`Contact two or three relevant schools from the examples below. Ask what preparation, tutoring, diagnostic review, or fee support was offered during ${window.label}; when it began; how often it met; who participated; and what staffing and costs were required. The chart does not identify the cause of their results.`],
    ['Pilot support in the selected window',nextSteps[key]],
    ['Set measures and review before expanding','Before launch, set a review date and success measures for participation, access, and performance on a consistent assessment. Review results alongside cohort composition and tester counts, and use a comparison group where feasible to assess the pilot before expanding it.']
  ];
  actions.replaceChildren(...prompts.map(([title,text])=>{
    const li=document.createElement('li'),strong=document.createElement('strong');
    strong.textContent=title+'. ';li.append(strong,document.createTextNode(text));return li;
  }));
  const candidates=GrowthWindows.rowsFor(DATA,key)
    .filter(row=>activeNeeds.has(row.need)&&row.windowGain>info.median)
    .sort((a,b)=>b.windowGain-a.windowGain||a.school.localeCompare(b.school)).slice(0,3);
  if(!candidates.length){
    const li=document.createElement('li');li.textContent='No schools above the overall median are currently undimmed. Turn on another need level or choose a different growth window to find examples.';
    examples.replaceChildren(li);return;
  }
  examples.replaceChildren(...candidates.map(row=>{
    const li=document.createElement('li'),name=document.createElement('strong'),description=document.createElement('span'),button=document.createElement('button');
    name.textContent=row.school;
    description.textContent=`${row.town?row.town+' · ':''}${row.type} · ${row.need} need · ${signed(row.windowGain)} points between school averages`;
    button.type='button';button.className='locate-school';button.textContent='Locate dot';
    button.setAttribute('aria-label','Locate '+row.school+' on the chart');
    button.addEventListener('click',()=>{
      const dot=dotNodes.get(row.id);if(!dot)return;
      dot.focus({preventScroll:true});
      dot.scrollIntoView({block:'center',behavior:reduceMotion()?'auto':'smooth'});
    });
    const words=document.createElement('div');words.append(name,description);li.append(words,button);return li;
  }));
}

function renderGrowthInsights(key){
  const info=GrowthWindows.insights(DATA,key);
  const host=document.getElementById('growthTakeaways');
  if(!info.count){
    host.innerHTML='<li>No schools have both scores for this window. Choose another window to see trends.</li>';
    return;
  }
  const number=value=>value.toLocaleString('en-US',{maximumFractionDigits:1});
  const typeNames=types=>types.map(type=>`${type.type} (${type.count} schools)`).join(', ');
  const items=[];
  const percent=number(info.positive/info.count*100);
  items.push(['Overall trend',`For ${info.window.label}, the median change is ${signed(info.median)} points across ${info.count} schools. ${info.positive} schools (${percent}%) show a positive change.`]);
  let typeText;
  if(info.types.length===1){
    const type=info.types[0];
    typeText=`Only ${type.type} schools have paired scores (${type.count} schools); their median change is ${signed(type.median)} points.`;
  }else if(info.typeGap===0){
    typeText=`All ${info.types.length} represented school types have the same median change: ${signed(info.types[0].median)} points. The number of schools differs by type.`;
  }else{
    typeText=`The highest school-type median is ${signed(info.highestTypes[0].median)} points for ${typeNames(info.highestTypes)}. The lowest is ${signed(info.lowestTypes[0].median)} for ${typeNames(info.lowestTypes)}—a ${number(info.typeGap)}-point gap between type medians.`;
  }
  items.push(['School-type differences',typeText]);
  const timing=info.timing;
  let timingText;
  if(!timing.count){
    timingText='No schools have all three scores, so the two shorter windows cannot be compared on a common set of schools.';
  }else if(key==='p10-p11'){
    timingText=`Among the same ${timing.count} schools with all three scores, the median change is ${signed(timing.early)} points in this window, compared with ${signed(timing.late)} from PSAT 11 to SAT.`;
  }else if(key==='p11-sat'){
    timingText=`Among the same ${timing.count} schools with all three scores, the median change is ${signed(timing.late)} points in this window, compared with ${signed(timing.early)} from PSAT 10 to PSAT 11.`;
  }else{
    timingText=`Among the same ${timing.count} schools with all three scores, median changes are ${signed(timing.early)} points from PSAT 10 to PSAT 11 and ${signed(timing.late)} from PSAT 11 to SAT. These interval medians do not necessarily add to the median for the full window.`;
  }
  items.push(['When changes occur',timingText]);
  items.push(['Variation within the pattern',`School changes range from ${signed(info.min)} to ${signed(info.max)} points. ${info.negative} schools show a negative change and ${info.unchanged} show no change, so the overall median does not describe every school.`]);
  host.replaceChildren(...items.map(([heading,text])=>{
    const li=document.createElement('li');
    const strong=document.createElement('strong');strong.textContent=heading+'. ';
    li.append(strong,document.createTextNode(text));return li;
  }));
}

function updateGrowthText(window,rows){
  const stats=GrowthWindows.summary(rows);
  document.getElementById('growthDescription').textContent=`${window.label} · Each dot shows the change between one school’s average total scores. Rows show school type; colors show school-level financial need.`;
  document.getElementById('growthStatus').textContent=`${rows.length} schools with both school-average scores · Median school-level change ${stats.median===null?'—':signed(stats.median)} points`;
  document.getElementById('growthCoverage').textContent=`${DATA.length-rows.length} schools are missing an endpoint for this window. The horizontal scale stays the same when you switch windows.`;
  chips.innerHTML=NEEDS.map(n=>`<button type="button" class="chip" aria-pressed="${activeNeeds.has(n.key)}" data-need="${esc(n.key)}"><span class="sw" style="background:var(${n.v})"></span>${esc(n.label)} <span class="count">${rows.filter(row=>row.need===n.key).length}</span></button>`).join('');
  document.getElementById('take1').textContent='Hover, tap, or keyboard-focus a dot for its school and score change. Differences between school means do not necessarily track the same individual students.';
  renderGrowthInsights(window.key);
  renderStudentGuidance(window.key);
}
function drawSwarm(animate=false){
  hideTip();
  if(!swarmSVG)initSwarm();
  const model=GrowthWindows.layout(DATA,swarmHost.clientWidth||900);
  const selected=model.windows.find(w=>w.window.key===activeGrowthWindow);
  currentGrowthRows=new Map(selected.rows.map(row=>[row.id,row]));
  swarmSVG.setAttribute('viewBox',`0 0 ${model.width} ${model.height}`);
  swarmSVG.setAttribute('height',model.height);
  swarmSVG.setAttribute('aria-label',`${selected.window.label}, ${selected.rows.length} schools, grouped by type`);
  gridLayer.replaceChildren();medianLayer.replaceChildren();labelLayer.replaceChildren();
  for(let value=model.domain.min;value<=model.domain.max;value+=50){
    svgNode('line',{x1:model.scale(value),x2:model.scale(value),y1:34,y2:model.height-12,stroke:value===0?'var(--axis)':'var(--grid)','stroke-width':value===0?1.5:1},gridLayer);
    addText(gridLayer,model.scale(value),27,value===0?'0':signed(value),{class:'axis-label','text-anchor':'middle'});
  }
  addText(gridLayer,28,11,model.width<520?'School-average change':'Change in school-average total score (points)',{class:'axis-label'});
  const overall=GrowthWindows.median(selected.rows.map(row=>row.windowGain));
  if(overall!==null){
    svgNode('line',{x1:model.scale(overall),x2:model.scale(overall),y1:35,y2:model.height-12,stroke:'var(--ink-2)','stroke-width':1.5,'stroke-dasharray':'4 4'},medianLayer);
    // Put the label below the ticks to avoid covering the shared axis title.
    addText(labelLayer,model.width-28,11,`${model.width<520?'Median':'Median school change'} ${signed(overall)}`,{class:'axis-label halo','text-anchor':'end'});
  }
  const animateDots=animate&&!reduceMotion();
  DATA.forEach(row=>{dotNodes.get(row.id).style.transition=animateDots?'':'none';});
  for(const band of model.bands){
    const group=selected.groups[band.type];
    addText(labelLayer,28,band.titleY,`${band.type} · ${group.rows.length} schools`,{class:'band-title halo',style:model.width<520?'font-size:11px':''});
    addText(labelLayer,model.width-28,band.titleY,group.median===null?'no paired scores':'median '+signed(group.median),{class:'band-meta halo','text-anchor':'end',style:model.width<520?'font-size:11px':''});
    if(group.median!==null)svgNode('line',{x1:model.scale(group.median),x2:model.scale(group.median),y1:band.center-band.half,y2:band.center+band.half,stroke:'var(--ink)','stroke-width':2},medianLayer);
    group.points.forEach(point=>{
      const node=dotNodes.get(point.row.id);
      node.setAttribute('r',model.radius);
      node.style.transform=`translate(${point.x}px, ${band.center+point.y}px)`;
      node.setAttribute('aria-label',`${point.row.school}: change in school-average scores, ${selected.window.label}, ${signed(point.row.windowGain)} points; ${selected.window.fromLabel} ${point.row[selected.window.from]}, ${selected.window.toLabel} ${point.row[selected.window.to]}`);
    });
  }
  updateNeedVisibility();
  updateGrowthText(selected.window,selected.rows);
  windowControls.querySelectorAll('button').forEach(button=>button.setAttribute('aria-pressed',String(button.dataset.window===activeGrowthWindow)));
  // Preserve circle nodes between updates, so their CSS transforms can animate.
  if(!animateDots)requestAnimationFrame(()=>dotNodes.forEach(node=>{node.style.transition='';}));
}
windowControls.addEventListener('click',event=>{
  const button=event.target.closest('button[data-window]');
  if(!button||button.dataset.window===activeGrowthWindow)return;
  activeGrowthWindow=button.dataset.window;
  drawSwarm(true);
});
chips.addEventListener('click',event=>{
  const button=event.target.closest('button[data-need]');if(!button)return;
  const need=button.dataset.need;
  activeNeeds.has(need)?activeNeeds.delete(need):activeNeeds.add(need);
  button.setAttribute('aria-pressed',String(activeNeeds.has(need)));
  updateNeedVisibility();hideTip();
  renderStudentGuidance(activeGrowthWindow);
});
swarmHost.addEventListener('pointermove',event=>{
  const dot=event.target.closest('circle[data-id]');
  if(!dot)return hideTip();
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row&&activeNeeds.has(row.need))showTip(growthTip(row),event.clientX,event.clientY);
});
swarmHost.addEventListener('pointerleave',hideTip);
swarmHost.addEventListener('pointerdown',event=>{
  const dot=event.target.closest('circle[data-id]');if(!dot)return;
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row&&activeNeeds.has(row.need))showTip(growthTip(row),event.clientX,event.clientY);
});
swarmHost.addEventListener('focusin',event=>{
  const dot=event.target.closest('circle[data-id]');if(!dot)return;
  const row=currentGrowthRows.get(Number(dot.dataset.id));
  if(row){const box=dot.getBoundingClientRect();showTip(growthTip(row),box.x+box.width/2,box.y);}
});
swarmHost.addEventListener('focusout',hideTip);
document.addEventListener('keydown',event=>{if(event.key==='Escape')hideTip();});

drawSwarm();
let resizeTimer;addEventListener('resize',()=>{clearTimeout(resizeTimer);resizeTimer=setTimeout(()=>drawSwarm(false),120);});
addEventListener('scroll',hideTip,{passive:true});
}

initialiseGrowthPage([{"school": "Ansonia High School", "town": "Ansonia", "type": "Traditional", "need": "Moderate", "lowinc": 59.3, "testers": 143, "p10": 846, "p11": 866, "sat": 905, "gain": 59}, {"school": "Emmett O'Brien Technical High School", "town": "Ansonia", "type": "Technical", "need": "Moderate", "lowinc": 43.7, "testers": 142, "p10": 861, "p11": 877, "sat": 903, "gain": 42}, {"school": "Avon High School", "town": "Avon", "type": "Traditional", "need": "Lower", "lowinc": 14.5, "testers": 228, "p10": 1073, "p11": 1148, "sat": 1197, "gain": 124}, {"school": "Woodland Regional High School", "town": "Beacon Falls", "type": "Traditional", "need": "Lower", "lowinc": 20.7, "testers": 167, "p10": 984, "p11": 1134, "sat": 1085, "gain": 101}, {"school": "Berlin High School", "town": "Berlin", "type": "Traditional", "need": "Lower", "lowinc": 22.6, "testers": 201, "p10": 982, "p11": 1028, "sat": 1079, "gain": 97}, {"school": "Bethel High School", "town": "Bethel", "type": "Traditional", "need": "Moderate", "lowinc": 31.7, "testers": 226, "p10": 972, "p11": 1018, "sat": 1060, "gain": 88}, {"school": "Academy of International Studies 6-12", "town": "Bloomfield", "type": "Magnet", "need": "High", "lowinc": 64.0, "testers": 75, "p10": 884, "p11": 914, "sat": 943, "gain": 59}, {"school": "Bloomfield High School", "town": "Bloomfield", "type": "Traditional", "need": "Moderate", "lowinc": 56.3, "testers": 130, "p10": 877, "p11": 900, "sat": 927, "gain": 50}, {"school": "Global Experience Magnet School", "town": "Bloomfield", "type": "Magnet", "need": "High", "lowinc": 64.6, "testers": 24, "p10": 868, "p11": 931, "sat": 902, "gain": 34}, {"school": "Bolton High School", "town": "Bolton", "type": "Traditional", "need": "Lower", "lowinc": 27.4, "testers": 59, "p10": 972, "p11": 1018, "sat": 1055, "gain": 83}, {"school": "Branford High School", "town": "Branford", "type": "Traditional", "need": "Moderate", "lowinc": 37.7, "testers": 220, "p10": 947, "p11": 1009, "sat": 1064, "gain": 117}, {"school": "Aerospace/Hydrospace, Engineering and Physical Sciences Magnet High School", "town": "Bridgeport", "type": "Magnet", "need": "High", "lowinc": 71.9, "testers": 84, "p10": null, "p11": 914, "sat": 945, "gain": null}, {"school": "Bassick High School", "town": "Bridgeport", "type": "Traditional", "need": "High", "lowinc": 92.1, "testers": 167, "p10": null, "p11": 749, "sat": 772, "gain": null}, {"school": "Biotechnology, Research & Zoological Studies Magnet High School", "town": "Bridgeport", "type": "Magnet", "need": "High", "lowinc": 75.5, "testers": 106, "p10": null, "p11": 961, "sat": 985, "gain": null}, {"school": "Bridgeport Military Academy", "town": "Bridgeport", "type": "Traditional", "need": "High", "lowinc": 88.5, "testers": 67, "p10": null, "p11": 749, "sat": 785, "gain": null}, {"school": "Bullard-Havens Technical High School", "town": "Bridgeport", "type": "Technical", "need": "High", "lowinc": 63.1, "testers": 173, "p10": 809, "p11": 827, "sat": 863, "gain": 54}, {"school": "Capital Preparatory Harbor School", "town": "Bridgeport", "type": "Charter", "need": "High", "lowinc": 68.5, "testers": 42, "p10": 793, "p11": 903, "sat": 927, "gain": 134}, {"school": "Central High School", "town": "Bridgeport", "type": "Traditional", "need": "High", "lowinc": 81.4, "testers": 396, "p10": null, "p11": 859, "sat": 868, "gain": null}, {"school": "Information Technology & Software Engineering Magnet High School", "town": "Bridgeport", "type": "Magnet", "need": "High", "lowinc": 68.1, "testers": 101, "p10": null, "p11": 901, "sat": 943, "gain": null}, {"school": "The Bridge Academy", "town": "Bridgeport", "type": "Charter", "need": "High", "lowinc": 85.4, "testers": 37, "p10": 782, "p11": 828, "sat": 872, "gain": 90}, {"school": "Warren Harding High School", "town": "Bridgeport", "type": "Traditional", "need": "High", "lowinc": 88.8, "testers": 238, "p10": null, "p11": 717, "sat": 768, "gain": null}, {"school": "Bristol Central High School", "town": "Bristol", "type": "Traditional", "need": "Moderate", "lowinc": 53.3, "testers": 262, "p10": 894, "p11": 935, "sat": 995, "gain": 101}, {"school": "Bristol Eastern High School", "town": "Bristol", "type": "Traditional", "need": "Moderate", "lowinc": 48.1, "testers": 232, "p10": 907, "p11": 964, "sat": 1000, "gain": 93}, {"school": "Brookfield High School", "town": "Brookfield", "type": "Traditional", "need": "Lower", "lowinc": 24.0, "testers": 193, "p10": 997, "p11": 1033, "sat": 1111, "gain": 114}, {"school": "Lewis S. Mills High School", "town": "Burlington", "type": "Traditional", "need": "Lower", "lowinc": 14.8, "testers": 155, "p10": 990, "p11": 1033, "sat": 1096, "gain": 106}, {"school": "Canton High School", "town": "Canton", "type": "Traditional", "need": "Lower", "lowinc": 21.9, "testers": 112, "p10": 1009, "p11": null, "sat": 1126, "gain": 117}, {"school": "Plainfield High School", "town": "Central Village", "type": "Traditional", "need": "Moderate", "lowinc": 51.8, "testers": 175, "p10": 857, "p11": 891, "sat": 917, "gain": 60}, {"school": "Parish Hill Middle/High School", "town": "Chaplin", "type": "Traditional", "need": "Moderate", "lowinc": 55.4, "testers": 26, "p10": 936, "p11": 986, "sat": 1063, "gain": 127}, {"school": "Cheshire High School", "town": "Cheshire", "type": "Traditional", "need": "Lower", "lowinc": 16.7, "testers": 329, "p10": 1017, "p11": 1086, "sat": 1148, "gain": 131}, {"school": "The Morgan School", "town": "Clinton", "type": "Traditional", "need": "Moderate", "lowinc": 40.0, "testers": 157, "p10": 956, "p11": 974, "sat": 1040, "gain": 84}, {"school": "Bacon Academy", "town": "Colchester", "type": "Traditional", "need": "Lower", "lowinc": 24.3, "testers": 177, "p10": 976, "p11": 1066, "sat": 1047, "gain": 71}, {"school": "Coventry High School", "town": "Coventry", "type": "Traditional", "need": "Lower", "lowinc": 22.5, "testers": 119, "p10": 958, "p11": 1028, "sat": 1077, "gain": 119}, {"school": "Cromwell High School", "town": "Cromwell", "type": "Traditional", "need": "Lower", "lowinc": 29.9, "testers": 121, "p10": 954, "p11": 1012, "sat": 1065, "gain": 111}, {"school": "Alternative Center for Excellence", "town": "Danbury", "type": "Alternative", "need": "No data", "lowinc": null, "testers": 14, "p10": 785, "p11": 756, "sat": 827, "gain": 42}, {"school": "Danbury High School", "town": "Danbury", "type": "Traditional", "need": "Moderate", "lowinc": 55.1, "testers": 691, "p10": 865, "p11": 913, "sat": 955, "gain": 90}, {"school": "Henry Abbott Technical High School", "town": "Danbury", "type": "Technical", "need": "Moderate", "lowinc": 37.9, "testers": 163, "p10": 862, "p11": 887, "sat": 913, "gain": 51}, {"school": "H. H. Ellis Technical High School", "town": "Danielson", "type": "Technical", "need": "Moderate", "lowinc": 37.8, "testers": 144, "p10": 877, "p11": 895, "sat": 909, "gain": 32}, {"school": "Quinebaug Middle College", "town": "Danielson", "type": "Early College", "need": "Moderate", "lowinc": 38.2, "testers": 48, "p10": 861, "p11": 870, "sat": 898, "gain": 37}, {"school": "Darien High School", "town": "Darien", "type": "Traditional", "need": "Lower", "lowinc": 3.9, "testers": 343, "p10": 1133, "p11": 1194, "sat": 1257, "gain": 124}, {"school": "Killingly High School", "town": "Dayville", "type": "Traditional", "need": "Moderate", "lowinc": 42.9, "testers": 151, "p10": 888, "p11": 929, "sat": 991, "gain": 103}, {"school": "Valley Regional High School", "town": "Deep River", "type": "Traditional", "need": "Lower", "lowinc": 27.3, "testers": 137, "p10": 987, "p11": 1054, "sat": 1106, "gain": 119}, {"school": "Derby High School", "town": "Derby", "type": "Traditional", "need": "Moderate", "lowinc": 53.6, "testers": 81, "p10": 848, "p11": 842, "sat": 900, "gain": 52}, {"school": "Coginchaug Regional High School", "town": "Durham", "type": "Traditional", "need": "Lower", "lowinc": 15.7, "testers": 122, "p10": 994, "p11": 1036, "sat": 1104, "gain": 110}, {"school": "East Granby High School", "town": "East Granby", "type": "Traditional", "need": "Lower", "lowinc": 26.1, "testers": 51, "p10": 1048, "p11": 1042, "sat": 1084, "gain": 36}, {"school": "East Hampton High School", "town": "East Hampton", "type": "Traditional", "need": "Lower", "lowinc": 21.7, "testers": 115, "p10": 962, "p11": 1019, "sat": 1059, "gain": 97}, {"school": "Connecticut IB Academy", "town": "East Hartford", "type": "Magnet", "need": "Moderate", "lowinc": 41.0, "testers": 41, "p10": 1020, "p11": 1055, "sat": 1128, "gain": 108}, {"school": "Connecticut River Academy at Goodwin University", "town": "East Hartford", "type": "Magnet", "need": "Moderate", "lowinc": 57.0, "testers": 110, "p10": 864, "p11": 895, "sat": 937, "gain": 73}, {"school": "East Hartford High School", "town": "East Hartford", "type": "Traditional", "need": "Moderate", "lowinc": 56.7, "testers": 457, "p10": 835, "p11": 843, "sat": 891, "gain": 56}, {"school": "Pathways Academy of Technology and Design", "town": "East Hartford", "type": "Magnet", "need": "High", "lowinc": 80.2, "testers": 85, "p10": 853, "p11": 912, "sat": 953, "gain": 100}, {"school": "East Haven High School", "town": "East Haven", "type": "Traditional", "need": "Moderate", "lowinc": 54.2, "testers": 216, "p10": 848, "p11": 879, "sat": 910, "gain": 62}, {"school": "East Lyme High School", "town": "East Lyme", "type": "Traditional", "need": "Lower", "lowinc": 24.3, "testers": 237, "p10": 1010, "p11": 1053, "sat": 1105, "gain": 95}, {"school": "East Windsor High School", "town": "East Windsor", "type": "Traditional", "need": "High", "lowinc": 62.2, "testers": 65, "p10": 844, "p11": 929, "sat": 970, "gain": 126}, {"school": "Ellington High School", "town": "Ellington", "type": "Traditional", "need": "Lower", "lowinc": 22.0, "testers": 182, "p10": 968, "p11": 1002, "sat": 1065, "gain": 97}, {"school": "Enfield High School", "town": "Enfield", "type": "Traditional", "need": "Moderate", "lowinc": 47.3, "testers": 325, "p10": 908, "p11": 966, "sat": 1016, "gain": 108}, {"school": "Fairfield Ludlowe High School", "town": "Fairfield", "type": "Traditional", "need": "Lower", "lowinc": 12.5, "testers": 364, "p10": 1038, "p11": 1112, "sat": 1180, "gain": 142}, {"school": "Housatonic Valley Regional High School", "town": "Falls Village", "type": "Traditional", "need": "Lower", "lowinc": 29.8, "testers": 88, "p10": 1096, "p11": 989, "sat": 1017, "gain": -79}, {"school": "Farmington High School", "town": "Farmington", "type": "Traditional", "need": "Lower", "lowinc": 20.8, "testers": 293, "p10": 1034, "p11": 1059, "sat": 1173, "gain": 139}, {"school": "Glastonbury High School", "town": "Glastonbury", "type": "Traditional", "need": "Lower", "lowinc": 15.8, "testers": 496, "p10": 1094, "p11": 1160, "sat": 1176, "gain": 82}, {"school": "Granby Memorial High School", "town": "Granby", "type": "Traditional", "need": "Lower", "lowinc": 15.2, "testers": 160, "p10": 1001, "p11": 1066, "sat": 1135, "gain": 134}, {"school": "Greenwich High School", "town": "Greenwich", "type": "Traditional", "need": "Lower", "lowinc": 22.8, "testers": 673, "p10": 1025, "p11": 1116, "sat": 1174, "gain": 149}, {"school": "Griswold High School", "town": "Griswold", "type": "Traditional", "need": "Moderate", "lowinc": 52.6, "testers": 121, "p10": 881, "p11": 939, "sat": 966, "gain": 85}, {"school": "Ella T. Grasso Technical High School", "town": "Groton", "type": "Technical", "need": "Moderate", "lowinc": 51.6, "testers": 121, "p10": 839, "p11": 859, "sat": 894, "gain": 55}, {"school": "Marine Science Magnet High School", "town": "Groton", "type": "Magnet", "need": "Moderate", "lowinc": 30.7, "testers": 66, "p10": 979, "p11": 1069, "sat": 1138, "gain": 159}, {"school": "Robert E. Fitch High School", "town": "Groton", "type": "Traditional", "need": "High", "lowinc": 60.0, "testers": 204, "p10": 921, "p11": 974, "sat": 1019, "gain": 98}, {"school": "Guilford High School", "town": "Guilford", "type": "Traditional", "need": "Lower", "lowinc": 14.6, "testers": 280, "p10": 1073, "p11": 1125, "sat": 1164, "gain": 91}, {"school": "Eli Whitney Technical High School", "town": "Hamden", "type": "Technical", "need": "High", "lowinc": 70.0, "testers": 126, "p10": 766, "p11": 793, "sat": 823, "gain": 57}, {"school": "Hamden High School", "town": "Hamden", "type": "Traditional", "need": "Moderate", "lowinc": 46.9, "testers": 360, "p10": 896, "p11": 954, "sat": 986, "gain": 90}, {"school": "A. I. Prince Technical High School", "town": "Hartford", "type": "Technical", "need": "High", "lowinc": 71.2, "testers": 145, "p10": 790, "p11": 826, "sat": 837, "gain": 47}, {"school": "Achievement First Hartford Academy", "town": "Hartford", "type": "Charter", "need": "High", "lowinc": 79.6, "testers": 45, "p10": 859, "p11": 919, "sat": 961, "gain": 102}, {"school": "Bulkeley High School", "town": "Hartford", "type": "Traditional", "need": "High", "lowinc": 81.0, "testers": 14, "p10": 709, "p11": 739, "sat": 691, "gain": -18}, {"school": "Capital Preparatory Magnet School", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 80.0, "testers": 43, "p10": 809, "p11": 856, "sat": 865, "gain": 56}, {"school": "Classical Magnet School", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 77.4, "testers": 70, "p10": 845, "p11": 891, "sat": 929, "gain": 84}, {"school": "Global Communications Academy", "town": "Hartford", "type": "Traditional", "need": "No data", "lowinc": null, "testers": 33, "p10": 727, "p11": 774, "sat": 848, "gain": 121}, {"school": "Greater Hartford Academy of the Arts High School - Full Day", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 64.0, "testers": 117, "p10": 869, "p11": 906, "sat": 932, "gain": 63}, {"school": "Hartford Magnet Trinity College Academy", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 77.3, "testers": 121, "p10": 883, "p11": 914, "sat": 949, "gain": 66}, {"school": "", "town": "Hartford", "type": "Traditional", "need": "High", "lowinc": 78.2, "testers": 17, "p10": 713, "p11": 740, "sat": 799, "gain": 86}, {"school": "", "town": "Hartford", "type": "Traditional", "need": "High", "lowinc": 78.2, "testers": 13, "p10": 714, "p11": 728, "sat": 712, "gain": -2}, {"school": "", "town": "Hartford", "type": "Traditional", "need": "High", "lowinc": 78.2, "testers": 15, "p10": 713, "p11": 730, "sat": 737, "gain": 24}, {"school": "Kinsella Magnet School of Performing Arts: High School Campus", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 85.5, "testers": 43, "p10": 832, "p11": 844, "sat": 877, "gain": 45}, {"school": "Sport and Medical Sciences Academy", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 84.2, "testers": 105, "p10": 868, "p11": 888, "sat": 937, "gain": 69}, {"school": "University High School of Science and Engineering", "town": "Hartford", "type": "Magnet", "need": "High", "lowinc": 62.8, "testers": 106, "p10": 1010, "p11": 1054, "sat": 1120, "gain": 110}, {"school": "RHAM High School", "town": "Hebron", "type": "Traditional", "need": "Lower", "lowinc": 18.1, "testers": 247, "p10": 1072, "p11": 1116, "sat": 1157, "gain": 85}, {"school": "Haddam-Killingworth High School", "town": "Higganum", "type": "Traditional", "need": "Lower", "lowinc": 13.7, "testers": 160, "p10": 989, "p11": 1057, "sat": 1107, "gain": 118}, {"school": "Lyman Memorial High School", "town": "Lebanon", "type": "Traditional", "need": "Lower", "lowinc": 28.0, "testers": 76, "p10": 1000, "p11": 1004, "sat": 1032, "gain": 32}, {"school": "Ledyard High School", "town": "Ledyard", "type": "Traditional", "need": "Lower", "lowinc": 27.9, "testers": 177, "p10": 944, "p11": 968, "sat": 1021, "gain": 77}, {"school": "Litchfield High School", "town": "Litchfield", "type": "Traditional", "need": "Lower", "lowinc": 27.6, "testers": 80, "p10": 985, "p11": 1086, "sat": 1097, "gain": 112}, {"school": "Wamogo Regional High School", "town": "Litchfield", "type": "Traditional", "need": "Lower", "lowinc": 27.6, "testers": 108, "p10": 950, "p11": 990, "sat": 1031, "gain": 81}, {"school": "Daniel Hand High School", "town": "Madison", "type": "Traditional", "need": "Lower", "lowinc": 5.5, "testers": 282, "p10": 1064, "p11": 1147, "sat": 1175, "gain": 111}, {"school": "Great Path Academy at CT State Manchester", "town": "Manchester", "type": "Early College", "need": "High", "lowinc": 72.3, "testers": 75, "p10": 847, "p11": 870, "sat": 927, "gain": 80}, {"school": "Howell Cheney Technical High School", "town": "Manchester", "type": "Technical", "need": "Moderate", "lowinc": 41.6, "testers": 127, "p10": 833, "p11": 866, "sat": 891, "gain": 58}, {"school": "Manchester High School", "town": "Manchester", "type": "Traditional", "need": "Moderate", "lowinc": 58.5, "testers": 332, "p10": 869, "p11": 925, "sat": 965, "gain": 96}, {"school": "Francis T. Maloney High School", "town": "Meriden", "type": "Traditional", "need": "High", "lowinc": 73.5, "testers": 280, "p10": 824, "p11": 860, "sat": 891, "gain": 67}, {"school": "H. C. Wilcox Technical High School", "town": "Meriden", "type": "Technical", "need": "Moderate", "lowinc": 45.6, "testers": 183, "p10": 852, "p11": 901, "sat": 935, "gain": 83}, {"school": "Orville H. Platt High School", "town": "Meriden", "type": "Traditional", "need": "High", "lowinc": 80.9, "testers": 216, "p10": 813, "p11": 838, "sat": 882, "gain": 69}, {"school": "Middletown High School", "town": "Middletown", "type": "Traditional", "need": "Moderate", "lowinc": 51.2, "testers": 309, "p10": 871, "p11": 925, "sat": 978, "gain": 107}, {"school": "Vinal Technical High School", "town": "Middletown", "type": "Technical", "need": "Moderate", "lowinc": 35.8, "testers": 104, "p10": 840, "p11": 848, "sat": 882, "gain": 42}, {"school": "Joseph A. Foran High School", "town": "Milford", "type": "Traditional", "need": "Lower", "lowinc": 28.2, "testers": 216, "p10": 952, "p11": 1004, "sat": 1061, "gain": 109}, {"school": "Platt Technical High School", "town": "Milford", "type": "Technical", "need": "Moderate", "lowinc": 47.1, "testers": 173, "p10": 843, "p11": 866, "sat": 889, "gain": 46}, {"school": "Masuk High School", "town": "Monroe", "type": "Traditional", "need": "Lower", "lowinc": 4.1, "testers": 223, "p10": 1037, "p11": 1074, "sat": 1139, "gain": 102}, {"school": "Nathan Hale-Ray High School", "town": "Moodus", "type": "Traditional", "need": "Lower", "lowinc": 29.4, "testers": 77, "p10": 953, "p11": 990, "sat": 1051, "gain": 98}, {"school": "Naugatuck High School", "town": "Naugatuck", "type": "Traditional", "need": "Moderate", "lowinc": 54.2, "testers": 295, "p10": 859, "p11": 915, "sat": 922, "gain": 63}, {"school": "Academy of Science and Innovation", "town": "New Britain", "type": "Magnet", "need": "High", "lowinc": 63.5, "testers": 121, "p10": 862, "p11": 925, "sat": 947, "gain": 85}, {"school": "E. C. Goodwin Technical High School", "town": "New Britain", "type": "Technical", "need": "Moderate", "lowinc": 52.8, "testers": 144, "p10": 802, "p11": 830, "sat": 844, "gain": 42}, {"school": "New Britain High School", "town": "New Britain", "type": "Traditional", "need": "High", "lowinc": 71.5, "testers": 437, "p10": 785, "p11": 808, "sat": 857, "gain": 72}, {"school": "New Canaan High School", "town": "New Canaan", "type": "Traditional", "need": "No data", "lowinc": null, "testers": 290, "p10": 1132, "p11": 1173, "sat": 1244, "gain": 112}, {"school": "New Fairfield High School", "town": "New Fairfield", "type": "Traditional", "need": "Lower", "lowinc": 19.9, "testers": 190, "p10": 979, "p11": 1043, "sat": 1079, "gain": 100}, {"school": "Amistad Academy", "town": "New Haven", "type": "Charter", "need": "High", "lowinc": 78.6, "testers": 150, "p10": 881, "p11": 899, "sat": 974, "gain": 93}, {"school": "Common Ground High School", "town": "New Haven", "type": "Charter", "need": "High", "lowinc": 64.3, "testers": 41, "p10": 779, "p11": 784, "sat": 865, "gain": 86}, {"school": "Cooperative High School - Inter-District Magnet", "town": "New Haven", "type": "Magnet", "need": "High", "lowinc": 72.3, "testers": 148, "p10": 828, "p11": 858, "sat": 892, "gain": 64}, {"school": "High School In The Community", "town": "New Haven", "type": "Magnet", "need": "High", "lowinc": 80.1, "testers": 51, "p10": 770, "p11": 809, "sat": 829, "gain": 59}, {"school": "Highville Charter School", "town": "New Haven", "type": "Charter", "need": "No data", "lowinc": null, "testers": 15, "p10": 771, "p11": 765, "sat": 848, "gain": 77}, {"school": "Hill Regional Career High School", "town": "New Haven", "type": "Magnet", "need": "High", "lowinc": 82.1, "testers": 153, "p10": 817, "p11": 857, "sat": 876, "gain": 59}, {"school": "James Hillhouse High School", "town": "New Haven", "type": "Traditional", "need": "High", "lowinc": 81.4, "testers": 156, "p10": 741, "p11": 775, "sat": 792, "gain": 51}, {"school": "Metropolitan Business Academy", "town": "New Haven", "type": "Magnet", "need": "High", "lowinc": 80.5, "testers": 98, "p10": 784, "p11": 841, "sat": 871, "gain": 87}, {"school": "New Haven Academy", "town": "New Haven", "type": "Magnet", "need": "High", "lowinc": 63.2, "testers": 61, "p10": 795, "p11": 871, "sat": 907, "gain": 112}, {"school": "Sound School", "town": "New Haven", "type": "Magnet", "need": "Moderate", "lowinc": 54.2, "testers": 83, "p10": 876, "p11": 921, "sat": 965, "gain": 89}, {"school": "Wilbur Cross High School", "town": "New Haven", "type": "Traditional", "need": "High", "lowinc": 75.7, "testers": 301, "p10": 791, "p11": 820, "sat": 843, "gain": 52}, {"school": "New London High School", "town": "New London", "type": "Traditional", "need": "High", "lowinc": 91.2, "testers": 131, "p10": 735, "p11": 764, "sat": 818, "gain": 83}, {"school": "Science and Technology Magnet Pathway for High School Grades", "town": "New London", "type": "Magnet", "need": "High", "lowinc": 78.4, "testers": 76, "p10": 892, "p11": 968, "sat": 991, "gain": 99}, {"school": "New Milford High School", "town": "New Milford", "type": "Traditional", "need": "Lower", "lowinc": 28.0, "testers": 325, "p10": 945, "p11": 1014, "sat": 1068, "gain": 123}, {"school": "Newington High School", "town": "Newington", "type": "Traditional", "need": "Moderate", "lowinc": 37.1, "testers": 304, "p10": 951, "p11": 1013, "sat": 1073, "gain": 122}, {"school": "North Branford High School", "town": "North Branford", "type": "Traditional", "need": "Lower", "lowinc": 28.2, "testers": 133, "p10": null, "p11": 972, "sat": 1026, "gain": null}, {"school": "Tourtellotte Memorial High School", "town": "North Grosvenordale", "type": "Traditional", "need": "Moderate", "lowinc": 40.8, "testers": 42, "p10": 916, "p11": 937, "sat": 975, "gain": 59}, {"school": "North Haven High School", "town": "North Haven", "type": "Traditional", "need": "Lower", "lowinc": 24.2, "testers": 245, "p10": 928, "p11": 989, "sat": 1033, "gain": 105}, {"school": "Wheeler High School", "town": "North Stonington", "type": "Traditional", "need": "Lower", "lowinc": 18.6, "testers": 46, "p10": 994, "p11": 1065, "sat": 1120, "gain": 126}, {"school": "Brien McMahon High School", "town": "Norwalk", "type": "Traditional", "need": "Moderate", "lowinc": 50.0, "testers": 328, "p10": 871, "p11": 909, "sat": 961, "gain": 90}, {"school": "Center for Global Studies", "town": "Norwalk", "type": "Magnet", "need": "Moderate", "lowinc": 36.0, "testers": 58, "p10": null, "p11": 1076, "sat": 1094, "gain": null}, {"school": "Norwalk High School", "town": "Norwalk", "type": "Traditional", "need": "Moderate", "lowinc": 50.9, "testers": 354, "p10": 883, "p11": null, "sat": 970, "gain": 87}, {"school": "Norwich Free Academy", "town": "Norwich", "type": "Endowed", "need": "Moderate", "lowinc": 58.3, "testers": 576, "p10": 900, "p11": 950, "sat": 989, "gain": 89}, {"school": "Norwich Technical High School", "town": "Norwich", "type": "Technical", "need": "Moderate", "lowinc": 34.8, "testers": 139, "p10": 879, "p11": 898, "sat": 921, "gain": 42}, {"school": "Three Rivers Middle College Magnet School", "town": "Norwich", "type": "Early College", "need": "Moderate", "lowinc": 48.9, "testers": 34, "p10": null, "p11": 986, "sat": 1021, "gain": null}, {"school": "Montville High School", "town": "Oakdale", "type": "Traditional", "need": "Moderate", "lowinc": 43.0, "testers": 126, "p10": 902, "p11": 938, "sat": 1004, "gain": 102}, {"school": "Lyme-Old Lyme High School", "town": "Old Lyme", "type": "Traditional", "need": "Lower", "lowinc": 12.8, "testers": 126, "p10": 1043, "p11": 1128, "sat": 1167, "gain": 124}, {"school": "Old Saybrook Senior High School", "town": "Old Saybrook", "type": "Traditional", "need": "Lower", "lowinc": 22.5, "testers": 119, "p10": 960, "p11": 1007, "sat": 1085, "gain": 125}, {"school": "Oxford High School", "town": "Oxford", "type": "Traditional", "need": "Lower", "lowinc": 17.9, "testers": 130, "p10": 949, "p11": 985, "sat": 1016, "gain": 67}, {"school": "Stonington High School", "town": "Pawcatuck", "type": "Traditional", "need": "Lower", "lowinc": 24.5, "testers": 160, "p10": 1025, "p11": 1058, "sat": 1098, "gain": 73}, {"school": "Plainville High School", "town": "Plainville", "type": "Traditional", "need": "Moderate", "lowinc": 43.3, "testers": 160, "p10": 932, "p11": 974, "sat": 1004, "gain": 72}, {"school": "Portland High School", "town": "Portland", "type": "Traditional", "need": "Moderate", "lowinc": 31.6, "testers": 87, "p10": 968, "p11": 1005, "sat": 1031, "gain": 63}, {"school": "Putnam High School", "town": "Putnam", "type": "Traditional", "need": "Moderate", "lowinc": 59.3, "testers": 59, "p10": 867, "p11": 905, "sat": 921, "gain": 54}, {"school": "Joel Barlow High School", "town": "Redding", "type": "Traditional", "need": "Lower", "lowinc": 10.9, "testers": 200, "p10": 1055, "p11": 1137, "sat": 1192, "gain": 137}, {"school": "Ridgefield High School", "town": "Ridgefield", "type": "Traditional", "need": "Lower", "lowinc": 8.9, "testers": 377, "p10": 1112, "p11": 1177, "sat": 1230, "gain": 118}, {"school": "Rocky Hill High School", "town": "Rocky Hill", "type": "Traditional", "need": "Lower", "lowinc": 24.5, "testers": 178, "p10": 945, "p11": 993, "sat": 1056, "gain": 111}, {"school": "Newtown High School", "town": "Sandy Hook", "type": "Traditional", "need": "Lower", "lowinc": 15.8, "testers": 410, "p10": 1052, "p11": 1108, "sat": 1158, "gain": 106}, {"school": "Seymour High School", "town": "Seymour", "type": "Traditional", "need": "Moderate", "lowinc": 50.8, "testers": 163, "p10": 908, "p11": 978, "sat": 1019, "gain": 111}, {"school": "Shelton High School", "town": "Shelton", "type": "Traditional", "need": "Moderate", "lowinc": 37.5, "testers": 360, "p10": 975, "p11": 1071, "sat": 1071, "gain": 96}, {"school": "Simsbury High School", "town": "Simsbury", "type": "Traditional", "need": "Lower", "lowinc": 17.9, "testers": 363, "p10": 1050, "p11": 1114, "sat": 1175, "gain": 125}, {"school": "Somers High School", "town": "Somers", "type": "Traditional", "need": "Lower", "lowinc": 5.3, "testers": 99, "p10": 995, "p11": 1046, "sat": 1076, "gain": 81}, {"school": "South Windsor High School", "town": "South Windsor", "type": "Traditional", "need": "Lower", "lowinc": 19.5, "testers": 321, "p10": null, "p11": 1055, "sat": 1121, "gain": null}, {"school": "Pomperaug Regional High School", "town": "Southbury", "type": "Traditional", "need": "Lower", "lowinc": 14.7, "testers": 315, "p10": 1018, "p11": 1078, "sat": 1139, "gain": 121}, {"school": "Southington High School", "town": "Southington", "type": "Traditional", "need": "Lower", "lowinc": 25.7, "testers": 502, "p10": 962, "p11": 1027, "sat": 1081, "gain": 119}, {"school": "Stafford High School", "town": "Stafford Springs", "type": "Traditional", "need": "Moderate", "lowinc": 39.2, "testers": 94, "p10": 919, "p11": 981, "sat": 1045, "gain": 126}, {"school": "Stamford High School", "town": "Stamford", "type": "Traditional", "need": "Moderate", "lowinc": 53.6, "testers": 409, "p10": 880, "p11": 939, "sat": 984, "gain": 104}, {"school": "The Academy of Information, Technology & Engineering", "town": "Stamford", "type": "Magnet", "need": "Moderate", "lowinc": 48.2, "testers": 149, "p10": 940, "p11": 1002, "sat": 1074, "gain": 134}, {"school": "Westhill High School", "town": "Stamford", "type": "Traditional", "need": "Moderate", "lowinc": 53.6, "testers": 451, "p10": 912, "p11": 943, "sat": 979, "gain": 67}, {"school": "E. O. Smith High School", "town": "Storrs", "type": "Traditional", "need": "Lower", "lowinc": 27.3, "testers": 276, "p10": 1047, "p11": 1213, "sat": 1142, "gain": 95}, {"school": "Bunnell High School", "town": "Stratford", "type": "Traditional", "need": "Moderate", "lowinc": 46.6, "testers": 249, "p10": 868, "p11": 928, "sat": 977, "gain": 109}, {"school": "Stratford High School", "town": "Stratford", "type": "Traditional", "need": "Moderate", "lowinc": 51.5, "testers": 233, "p10": 859, "p11": 905, "sat": 937, "gain": 78}, {"school": "Terryville High School", "town": "Terryville", "type": "Traditional", "need": "Moderate", "lowinc": 54.3, "testers": 93, "p10": 908, "p11": 955, "sat": 994, "gain": 86}, {"school": "Thomaston High School", "town": "Thomaston", "type": "Traditional", "need": "Moderate", "lowinc": 35.8, "testers": 49, "p10": 973, "p11": 1000, "sat": 1030, "gain": 57}, {"school": "Tolland High School", "town": "Tolland", "type": "Traditional", "need": "Lower", "lowinc": 16.4, "testers": 203, "p10": 989, "p11": 1061, "sat": 1134, "gain": 145}, {"school": "Oliver Wolcott Technical High School", "town": "Torrington", "type": "Technical", "need": "Moderate", "lowinc": 36.4, "testers": 147, "p10": 868, "p11": 880, "sat": 903, "gain": 35}, {"school": "Torrington High School", "town": "Torrington", "type": "Traditional", "need": "High", "lowinc": 62.3, "testers": 179, "p10": 902, "p11": 901, "sat": 951, "gain": 49}, {"school": "Trumbull High School", "town": "Trumbull", "type": "Traditional", "need": "Lower", "lowinc": 21.6, "testers": 471, "p10": 1010, "p11": 1078, "sat": 1145, "gain": 135}, {"school": "Rockville High School", "town": "Vernon", "type": "Traditional", "need": "Moderate", "lowinc": 52.6, "testers": 190, "p10": 901, "p11": 943, "sat": 999, "gain": 98}, {"school": "Lyman Hall High School", "town": "Wallingford", "type": "Traditional", "need": "Moderate", "lowinc": 35.8, "testers": 248, "p10": 934, "p11": 983, "sat": 1033, "gain": 99}, {"school": "Mark T. Sheehan High School", "town": "Wallingford", "type": "Traditional", "need": "Moderate", "lowinc": 31.5, "testers": 196, "p10": 936, "p11": 983, "sat": 1047, "gain": 111}, {"school": "Shepaug Valley School", "town": "Washington", "type": "Traditional", "need": "Lower", "lowinc": 18.3, "testers": 76, "p10": 980, "p11": 1057, "sat": 1106, "gain": 126}, {"school": "Crosby High School", "town": "Waterbury", "type": "Traditional", "need": "High", "lowinc": 83.0, "testers": 265, "p10": 749, "p11": 760, "sat": 783, "gain": 34}, {"school": "John F. Kennedy High School", "town": "Waterbury", "type": "Traditional", "need": "High", "lowinc": 81.8, "testers": 316, "p10": 786, "p11": 796, "sat": 828, "gain": 42}, {"school": "W. F. Kaynor Technical High School", "town": "Waterbury", "type": "Technical", "need": "Moderate", "lowinc": 51.7, "testers": 176, "p10": 889, "p11": 934, "sat": 947, "gain": 58}, {"school": "Waterbury Arts Magnet School", "town": "Waterbury", "type": "Magnet", "need": "High", "lowinc": 68.0, "testers": 109, "p10": 866, "p11": 893, "sat": 937, "gain": 71}, {"school": "Waterbury Career Academy", "town": "Waterbury", "type": "Traditional", "need": "High", "lowinc": 78.0, "testers": 180, "p10": 866, "p11": 920, "sat": 962, "gain": 96}, {"school": "Wilby High School", "town": "Waterbury", "type": "Traditional", "need": "High", "lowinc": 84.9, "testers": 247, "p10": 759, "p11": 742, "sat": 782, "gain": 23}, {"school": "Waterford High School", "town": "Waterford", "type": "Traditional", "need": "Moderate", "lowinc": 30.6, "testers": 201, "p10": 997, "p11": 1095, "sat": 1046, "gain": 49}, {"school": "Watertown High School", "town": "Watertown", "type": "Traditional", "need": "Moderate", "lowinc": 40.4, "testers": 195, "p10": 919, "p11": 957, "sat": 985, "gain": 66}, {"school": "Conard High School", "town": "West Hartford", "type": "Traditional", "need": "Moderate", "lowinc": 33.5, "testers": 337, "p10": 999, "p11": 1082, "sat": 1122, "gain": 123}, {"school": "Hall High School", "town": "West Hartford", "type": "Traditional", "need": "Lower", "lowinc": 23.6, "testers": 351, "p10": 1019, "p11": 1098, "sat": 1152, "gain": 133}, {"school": "West Haven High School", "town": "West Haven", "type": "Traditional", "need": "Moderate", "lowinc": 52.2, "testers": 341, "p10": 825, "p11": 873, "sat": 916, "gain": 91}, {"school": "Suffield High School", "town": "West Suffield", "type": "Traditional", "need": "Lower", "lowinc": 17.2, "testers": 181, "p10": 973, "p11": 1039, "sat": 1091, "gain": 118}, {"school": "Westbrook High School", "town": "Westbrook", "type": "Traditional", "need": "Moderate", "lowinc": 47.0, "testers": 50, "p10": null, "p11": 1055, "sat": 1076, "gain": null}, {"school": "Weston High School", "town": "Weston", "type": "Traditional", "need": "Lower", "lowinc": 1.7, "testers": 178, "p10": 1089, "p11": null, "sat": 1220, "gain": 131}, {"school": "Staples High School", "town": "Westport", "type": "Traditional", "need": "Lower", "lowinc": 3.0, "testers": 420, "p10": 1146, "p11": 1184, "sat": 1241, "gain": 95}, {"school": "Wethersfield High School", "town": "Wethersfield", "type": "Traditional", "need": "Lower", "lowinc": 25.9, "testers": 274, "p10": 968, "p11": 996, "sat": 1049, "gain": 81}, {"school": "Arts at the Capitol Theater Magnet School (ACT)", "town": "Willimantic", "type": "Magnet", "need": "Moderate", "lowinc": 31.7, "testers": 40, "p10": 870, "p11": 928, "sat": 938, "gain": 68}, {"school": "Windham High School", "town": "Willimantic", "type": "Traditional", "need": "High", "lowinc": 71.6, "testers": 119, "p10": 763, "p11": 807, "sat": 853, "gain": 90}, {"school": "Windham Technical High School", "town": "Willimantic", "type": "Technical", "need": "Moderate", "lowinc": 42.2, "testers": 105, "p10": 837, "p11": 856, "sat": 875, "gain": 38}, {"school": "Wilton High School", "town": "Wilton", "type": "Traditional", "need": "Lower", "lowinc": 6.3, "testers": 298, "p10": 1119, "p11": 1164, "sat": 1220, "gain": 101}, {"school": "Academy of Aerospace and Engineering", "town": "Windsor", "type": "Magnet", "need": "High", "lowinc": 60.9, "testers": 98, "p10": 960, "p11": 1019, "sat": 1081, "gain": 121}, {"school": "Windsor High School", "town": "Windsor", "type": "Traditional", "need": "Moderate", "lowinc": 51.2, "testers": 274, "p10": 862, "p11": 905, "sat": 963, "gain": 101}, {"school": "Windsor Locks High School", "town": "Windsor Locks", "type": "Traditional", "need": "Moderate", "lowinc": 44.9, "testers": 97, "p10": 891, "p11": 925, "sat": 951, "gain": 60}, {"school": "Explorations", "town": "Winsted", "type": "Charter", "need": "Moderate", "lowinc": 58.4, "testers": 20, "p10": 901, "p11": 837, "sat": 880, "gain": -21}, {"school": "Northwestern Regional High School", "town": "Winsted", "type": "Traditional", "need": "Lower", "lowinc": 23.5, "testers": 141, "p10": 1029, "p11": 1067, "sat": 1127, "gain": 98}, {"school": "The Gilbert School", "town": "Winsted", "type": "Endowed", "need": "Moderate", "lowinc": 56.4, "testers": 93, "p10": 867, "p11": 912, "sat": 962, "gain": 95}, {"school": "Wolcott High School", "town": "Wolcott", "type": "Traditional", "need": "Moderate", "lowinc": 30.9, "testers": 198, "p10": 933, "p11": 999, "sat": 1056, "gain": 123}, {"school": "Amity Regional High School", "town": "Woodbridge", "type": "Traditional", "need": "Lower", "lowinc": 16.8, "testers": 365, "p10": null, "p11": 1087, "sat": 1145, "gain": null}, {"school": "Nonnewaug High School", "town": "Woodbury", "type": "Traditional", "need": "Lower", "lowinc": 17.8, "testers": 144, "p10": 959, "p11": 992, "sat": 1040, "gain": 81}, {"school": "The Woodstock Academy", "town": "Woodstock", "type": "Endowed", "need": "Lower", "lowinc": 4.5, "testers": 316, "p10": 974, "p11": 1008, "sat": 1064, "gain": 90}]);
document.getElementById("growthSource").textContent="Source: the 197 school records supplied with your project.";</script>
</body></html>