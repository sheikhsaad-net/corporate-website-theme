/* Chi siamo — small layout helpers (section pills adapt to their background),
   ported from the approved concept. Loaded only on this page. */
(()=>{
const reduced=matchMedia('(prefers-reduced-motion:reduce)');
// Neutral section pills adapt to the actual surrounding surface.
document.querySelectorAll('.eyebrow').forEach(pill=>{let parent=pill.parentElement;while(parent){const rgba=getComputedStyle(parent).backgroundColor.match(/[\d.]+/g);if(rgba&&rgba.length>=3&&(rgba.length<4||+rgba[3]>.5)){pill.dataset.surface=(+rgba[0]*.2126+ +rgba[1]*.7152+ +rgba[2]*.0722)>150?'light':'dark';break;}parent=parent.parentElement;}});
// Keep mobile visuals below the copy and actions, even when text wraps.
document.querySelectorAll('.immersive-hero').forEach(hero=>{const actions=hero.querySelector('.ih-new-actions');if(!actions)return;const place=()=>{const y=actions.getBoundingClientRect().bottom-hero.getBoundingClientRect().top+36;hero.style.setProperty('--hero-visual-top',`${Math.ceil(y)}px`);};new ResizeObserver(place).observe(actions);window.addEventListener('resize',place,{passive:true});document.fonts.ready.then(place);place();});
document.querySelectorAll('.ih-sccaud').forEach(row=>row.addEventListener('pointermove',e=>{if(reduced.matches)return;const b=row.getBoundingClientRect();row.style.setProperty('--mx',`${(e.clientX-b.left)/b.width*100}%`);row.style.setProperty('--my',`${(e.clientY-b.top)/b.height*100}%`);},{passive:true}));
const nav=document.querySelector('.nav');let pending=false;
function update(){pending=false;if(!nav)return;const sections=[...document.querySelectorAll('main>section')],target=sections.find(el=>{const b=el.getBoundingClientRect();return b.top<=45&&b.bottom>45;});if(target){const rgb=getComputedStyle(target).backgroundColor.match(/[\d.]+/g);let light=false;if(rgb&&rgb.length>=3&&(rgb.length<4||+rgb[3]>.2))light=(+rgb[0]*.2126+ +rgb[1]*.7152+ +rgb[2]*.0722)>150;nav.classList.toggle('is-over-light',light);}}
function schedule(){if(!pending){pending=true;requestAnimationFrame(update);}}window.addEventListener('scroll',schedule,{passive:true});window.addEventListener('resize',schedule);update();
document.querySelectorAll('.ih-reveal').forEach(el=>el.classList.add('is-visible'));
})();


/* Mission: metaverse parallax */
(()=>{
const scene=document.querySelector('.metaverse-scene');if(!scene)return;
const plane=scene.querySelector('.metaverse-parallax'),reduced=matchMedia('(prefers-reduced-motion:reduce)');
let tx=0,ty=0,x=0,y=0,raf=0,last=0,light=0,aim=0;
function draw(now){raf=0;const dt=Math.min((now-last)/1000||.016,.05);last=now;const k=1-Math.exp(-dt*6);x+=(tx-x)*k;y+=(ty-y)*k;light+=(aim-light)*k;plane.style.transform=`rotateX(${-y*4}deg) rotateY(${x*5}deg) translate3d(${x*6}px,${y*4}px,0)`;scene.style.setProperty('--world-light',light.toFixed(3));scene.style.setProperty('--world-x',`${50+x*25}%`);scene.style.setProperty('--world-y',`${45+y*20}%`);if(Math.abs(tx-x)+Math.abs(ty-y)+Math.abs(aim-light)>.002)raf=requestAnimationFrame(draw);}
function start(){if(!raf){last=performance.now();raf=requestAnimationFrame(draw);}}
scene.addEventListener('pointermove',e=>{if(reduced.matches||e.pointerType==='touch')return;const b=scene.getBoundingClientRect();tx=Math.max(-1,Math.min(1,(e.clientX-b.left)/b.width*2-1));ty=Math.max(-1,Math.min(1,(e.clientY-b.top)/b.height*2-1));aim=1;start();},{passive:true});
scene.addEventListener('pointerleave',()=>{tx=ty=aim=0;start();});
reduced.addEventListener('change',()=>{cancelAnimationFrame(raf);raf=0;tx=ty=x=y=aim=light=0;plane.style.transform='none';scene.style.setProperty('--world-light','0');});
new IntersectionObserver(entries=>{scene.classList.toggle('is-offscreen',!entries[0].isIntersecting);scene.querySelectorAll('.metaverse-float,.metaverse-shadow,.metaverse-dust i').forEach(e=>e.style.animationPlayState=entries[0].isIntersecting?'running':'paused');},{threshold:.01}).observe(scene);
})();
