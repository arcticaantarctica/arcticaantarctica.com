const test = require('node:test');
const assert = require('node:assert/strict');
const fs = require('node:fs');
const path = require('node:path');
const os = require('node:os');
const { execFileSync } = require('node:child_process');
const root = path.join(__dirname, '../..');
const domain = path.basename(root);
const read = file => fs.readFileSync(path.join(root, file), 'utf8');

function report(month, visitors, visits, pages) {
  return 'AWSTATS DATA FILE 8.0\nBEGIN_GENERAL 3\nLastUpdate '+month+'28135227 1 0 1 0 0\nTotalVisits '+visits+'\nTotalUnique '+visitors+'\nEND_GENERAL\nBEGIN_DAY 2\n'+month+'01 '+(pages-10)+' 999 1000 '+(visits-1)+'\n'+month+'02 10 99 100 1\nEND_DAY\nBEGIN_VISITOR 1\n192.0.2.15 8 11 999\nEND_VISITOR\n';
}
function load(directory) {
  return JSON.parse(execFileSync('php', ['-r', 'require $argv[1]; echo json_encode(readWebsiteTrafficStats($argv[2], $argv[3]));', path.join(root,'traffic_stats_data.php'), directory, domain], {encoding:'utf8'}));
}
test('Reads only this domain and keeps migration reports separate', t => {
  const directory=fs.mkdtempSync(path.join(os.tmpdir(),'website-traffic-'));
  t.after(()=>fs.rmSync(directory,{recursive:true,force:true}));
  const current=domain==='peko.net'?domain:domain+'.peko.net';
  const old=domain+'.flamencopeko.net';
  for(const [name,content] of [
    ['awstats122025.'+current+'.txt',report('202512',757,1129,27985)],
    ['awstats122025.'+old+'.txt',report('202512',9,10,50)],
    ['awstats102023.'+old+'.txt',report('202310',12,13,60)],
    ['awstats112025.'+current+'.txt',report('202511',549,837,5423)],
    ['awstats112025.'+old+'.txt','invalid'],
    ['awstats012025.other-example.net.peko.net.txt',report('202501',999,999,999)],
    ['awstats012025.'+current+'.txt',report('202502',888,999,999)],
  ]) fs.writeFileSync(path.join(directory,name),content);
  const result=load(directory);
  assert.deepEqual(result,[
    {month:'2025-12',unique:757,visits:1129,pages:27985,updated:'2025-12-28 13:52',split:'current'},
    {month:'2025-12',unique:9,visits:10,pages:50,updated:'2025-12-28 13:52',split:'archive'},
    {month:'2025-11',unique:549,visits:837,pages:5423,updated:'2025-11-28 13:52'},
    {month:'2023-10',unique:12,visits:13,pages:60,updated:'2023-10-28 13:52'}
  ]);
  assert.doesNotMatch(JSON.stringify(result),/192\.0\.2\.15|BEGIN_VISITOR/);
  assert.deepEqual(load(path.join(directory,'missing')),[]);
  if(domain!=='peko.net'){
    fs.writeFileSync(path.join(directory,'awstats122025.'+domain+'.txt'),report('202512',3,4,40));
    assert.equal(load(directory)[2].split,'standalone');
  }
});
test('Traffic Stats is the last TOC destination and other site data is not public',()=>{
  const toc=read(fs.existsSync(path.join(root,'burger.php'))?'burger.php':'toc.php');
  const page=read('stats.php');
  const routes=read('.htaccess');
  assert.match(page,new RegExp("\\$trafficSiteDomain\\s*=\\s*'"+domain.replaceAll('.','\\.')+"'"));
  assert.match(routes,/traffic_stats_\(\?:data\|view\)/);
  assert.match(read('traffic_stats_view.php'),/dirname\(__DIR__\) \. '\/tmp\/awstats\/ssl'/);
  assert.match(read('traffic_stats_view.php'),/title="<\?= trafficStatsEscape/);
  assert.match(read('traffic_stats_view.php'),/Statistics are not available right now/);
  assert.match(read('traffic_stats.css'),/#traffic-stats\s*\{[^}]*padding:\s*0;/);
  assert.match(toc,/Stats[\s\S]*?cake_diagram|cake_diagram[\s\S]*?Stats/);
  if(domain==='kissbandstree.com') {
    assert.match(toc,/href="\/tree"[\s\S]*?href="\/stats"[\s\S]*?<\/ul>/);
    assert.match(page,/Active bands/);
    assert.match(page,/Website traffic/);
  } else assert.match(toc,/['"]Updates['"][^\n]*[\r\n]+\s*\['\/?stats', 'Stats', 'cake_diagram'\],\s*\]/);
});
