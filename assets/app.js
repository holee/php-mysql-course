(function(){
  var KEY='php-course-done',done={};
  try{done=JSON.parse(localStorage.getItem(KEY)||'{}')||{}}catch(e){}
  function save(){try{localStorage.setItem(KEY,JSON.stringify(done))}catch(e){}}
  var menu=document.getElementById('menu'),side=document.getElementById('side');
  if(menu&&side)menu.onclick=function(){menu.setAttribute('aria-expanded',side.classList.toggle('open'))};
  function paint(){document.querySelectorAll('[data-lesson]').forEach(function(a){a.classList.toggle('done',!!done[a.dataset.lesson])})}
  var b=document.getElementById('done');
  function label(){b.textContent=done[b.dataset.id]?'✓ បានរៀនចប់':'សម្គាល់ថារៀនចប់'}
  if(b){label();b.onclick=function(){done[b.dataset.id]=!done[b.dataset.id];save();label();paint()}}
  paint();
  document.querySelectorAll('.code').forEach(function(c){
    if(c.classList.contains('out')||!navigator.clipboard)return;
    var k=document.createElement('button');k.className='copy';k.type='button';k.textContent='ចម្លង';
    k.onclick=function(){navigator.clipboard.writeText(c.querySelector('pre').innerText).then(function(){k.textContent='បានចម្លង';setTimeout(function(){k.textContent='ចម្លង'},1500)})};
    c.appendChild(k)});
})();
