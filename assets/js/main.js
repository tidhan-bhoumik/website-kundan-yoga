const b=document.querySelector('.burger'),n=document.querySelector('.nav');
b&&b.addEventListener('click',()=>{const o=n.classList.toggle('open');b.setAttribute('aria-expanded',o)});
document.querySelectorAll('[data-tabs]').forEach(g=>{
  const t=g.querySelectorAll('[role=tab]'),p=g.querySelectorAll('.panel');
  t.forEach(x=>x.addEventListener('click',()=>{t.forEach(y=>y.setAttribute('aria-selected',y===x));p.forEach(y=>y.hidden=y.id!==x.dataset.t)}));
});
