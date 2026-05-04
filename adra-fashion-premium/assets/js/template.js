(function(){
const d=document,b=d.body,h=d.querySelector('.site-header'),nav=d.querySelector('.nav'),menu=d.querySelector('.menu'),reduced=matchMedia('(prefers-reduced-motion: reduce)').matches;
function sc(){
h&&h.classList.toggle('is-scrolled',scrollY>10)}
sc();
addEventListener('scroll',sc,{
passive:true}
);
if(menu&&nav){
menu.addEventListener('click',()=>{
const o=nav.classList.toggle('open');
menu.classList.toggle('open',o);
menu.setAttribute('aria-expanded',o);
b.classList.toggle('menu-open',o)}
);
nav.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{
nav.classList.remove('open');
menu.classList.remove('open');
menu.setAttribute('aria-expanded','false');
b.classList.remove('menu-open')}
));
addEventListener('keydown',e=>{
if(e.key==='Escape'){
nav.classList.remove('open');
menu.classList.remove('open');
menu.setAttribute('aria-expanded','false');
b.classList.remove('menu-open')}
}
)}
d.querySelectorAll('[data-nav]').forEach(a=>{
if(a.dataset.nav===b.dataset.page){
a.classList.add('active');
a.setAttribute('aria-current','page')}
}
);
d.querySelectorAll('a[href^="#"]').forEach(a=>a.addEventListener('click',e=>{
const t=d.querySelector(a.getAttribute('href'));
if(t){
e.preventDefault();
scrollTo({
top:t.getBoundingClientRect().top+scrollY-(h?h.offsetHeight+14:0),behavior:reduced?'auto':'smooth'}
)}
}
));
const slider=d.querySelector('.hero');
if(slider){
const slides=[...slider.querySelectorAll('.slide')],dots=[...slider.querySelectorAll('.dot')];
let i=0,timer;
function show(n){
i=(n+slides.length)%slides.length;
slides.forEach((s,k)=>{
s.classList.toggle('active',k===i);
s.setAttribute('aria-hidden',k===i?'false':'true')}
);
dots.forEach((x,k)=>x.classList.toggle('active',k===i))}
function start(){
if(reduced||slides.length<2)return;
clearInterval(timer);
timer=setInterval(()=>show(i+1),5600)}
slider.querySelector('[data-next]')?.addEventListener('click',()=>{
show(i+1);
start()}
);
slider.querySelector('[data-prev]')?.addEventListener('click',()=>{
show(i-1);
start()}
);
dots.forEach((x,k)=>x.addEventListener('click',()=>{
show(k);
start()}
));
slider.addEventListener('mouseenter',()=>clearInterval(timer));
slider.addEventListener('mouseleave',start);
show(0);
start()}
const fs=[...d.querySelectorAll('[data-filter]')],items=[...d.querySelectorAll('[data-cat]')];
fs.forEach(f=>f.addEventListener('click',()=>{
fs.forEach(x=>x.classList.toggle('active',x===f));
items.forEach(it=>{
it.style.display=f.dataset.filter==='all'||it.dataset.cat===f.dataset.filter?'':'none'}
)}
));
const els=[...d.querySelectorAll('.reveal')];
if('IntersectionObserver'in window&&!reduced){
const io=new IntersectionObserver(es=>es.forEach(e=>{
if(e.isIntersecting){
e.target.classList.add('visible');
io.unobserve(e.target)}
}
),{
threshold:.12}
);
els.forEach(e=>io.observe(e))}
else els.forEach(e=>e.classList.add('visible'))}
)();
