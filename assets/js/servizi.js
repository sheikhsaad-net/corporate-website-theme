/* Servizi page — hero art (point sphere with orbiting competence tags, from the approved
   V8 prototype: orb-collapse.js, without the scroll collapse), sector-row light flow and small layout helpers. Loaded only on /servizi/. */
(()=>{
 const reduced=matchMedia('(prefers-reduced-motion: reduce)'),fine=matchMedia('(hover:hover) and (pointer:fine)');
 document.querySelectorAll('.orb-stage').forEach(stage=>{
  const hero=stage.closest('.immersive-hero'),canvas=stage.querySelector('canvas'),ctx=canvas.getContext('2d');if(!ctx)return;
  let scroll=0,dragYaw=0,dragPitch=0,targetYaw=0,targetPitch=0,dragging=false,dragPointer=null,dragX=0,dragY=0;let w=1,h=1,dpr=1,t=0,frame=0,last=0,visible=true,px=0,py=0,tx=0,ty=0,mx=0,my=0,hover=0,hoverTarget=0;
  const points=[],rows=matchMedia('(max-width:760px)').matches?42:68;
  for(let row=1;row<rows;row++){const latitude=row/rows*Math.PI,y=-Math.cos(latitude),s=Math.sin(latitude),columns=Math.max(8,Math.round(s*rows*2.25));for(let column=0;column<columns;column++){const a=(column+(row%2)*.5)/columns*Math.PI*2;points.push({x:Math.cos(a)*s,y,z:Math.sin(a)*s,seed:points.length})}}
  const tags=[...stage.querySelectorAll('.orb-tag')];
  function rotate(x,y,z,spin){const a=spin+px*.20+scroll*.28+dragYaw,c=Math.cos(a),s=Math.sin(a);let xx=x*c+z*s,zz=z*c-x*s;const tilt=-.16+py*.1+dragPitch;return {x:xx,y:y*Math.cos(tilt)-zz*Math.sin(tilt),z:y*Math.sin(tilt)+zz*Math.cos(tilt)}}
  function dimensions(){return {r:Math.max(8,Math.min(w*(w<500?.22:.255),h*.285,(w*.5-(w<500?70:80))/1.55)),cx:w*.50,cy:h*(.46-scroll*.045)}}
  function project(p,D){return {x:D.cx+p.x*D.r,y:D.cy+p.y*D.r,z:p.z,scale:1+p.z*.08}}
  // Concentric circles in five separate 3D planes. Radius is invariant;
  // The planes turn continuously around the sphere's vertical axis, using
  // the original sphere rotation and the same map for tags and lines.
  const orbitalRadii=[1.22,1.32,1.42,1.50,1.55];
  const orbitalTilts=[-1.50,-.85,-.12,.60,1.30];
  const orbitalInclinations=[1.12,.90,1.08,.98,1.15];
  const orbitalDirections=[1,-1,1,-1,1];
  function orbitPhases(){return w<500?[4.241150082,0.314159265,5.969026042,1.727875959,4.08407045]:[1.518436449,5.811946409,5.393067389,5.916666164,1.518436449]}
  const ease=(a,b,v)=>{const q=Math.max(0,Math.min(1,(v-a)/(b-a)));return q*q*(3-2*q)};
  function orbitPoint(i,a,D,spin){
   const tilt=orbitalTilts[i],inclination=orbitalInclinations[i];
   const radius=orbitalRadii[i],x=Math.cos(a)*radius;
   const y=Math.sin(a)*radius*Math.cos(inclination),z=Math.sin(a)*radius*Math.sin(inclination);
   const original=rotate(x*Math.cos(tilt)-y*Math.sin(tilt),x*Math.sin(tilt)+y*Math.cos(tilt),z,spin*.45);
   const close=ease(.08,.66,scroll),radiusFinal=1.10;
   return project({x:original.x*(1-close)+Math.cos(a)*radiusFinal*close,y:original.y*(1-close)+Math.sin(a)*radiusFinal*close,z:original.z*(1-close)},D);
  }
  function orbitHalf(D,spin,front){
   ctx.save();const convergence=ease(.08,.66,scroll);ctx.globalAlpha=(1-ease(.70,.94,scroll))/(1+4*convergence);
   for(let i=0;i<5;i++){
    ctx.beginPath();let previous=orbitPoint(i,0,D,spin);
    for(let j=1;j<=220;j++){
     const p=orbitPoint(i,j/220*Math.PI*2,D,spin);
     if(((previous.z+p.z)/2>=0)===front){ctx.moveTo(previous.x,previous.y);ctx.lineTo(p.x,p.y)}previous=p;
    }
    ctx.strokeStyle=`rgba(142,184,38,${front?.72:.14})`;ctx.lineWidth=front?1.35:.75;ctx.stroke();
    // A restrained travelling highlight makes each direction readable, even
    // though rotating a perfectly uniform circle about its normal is invisible.
    const phase=orbitPhases()[i]+t*.035*orbitalDirections[i];
    for(let j=0;j<24;j++){
     const a=phase-orbitalDirections[i]*(.22+j*.019);
     const p=orbitPoint(i,a,D,spin),q=orbitPoint(i,a-orbitalDirections[i]*.021,D,spin);
     if((p.z>=0)!==front)continue;
     ctx.beginPath();ctx.moveTo(p.x,p.y);ctx.lineTo(q.x,q.y);
     ctx.strokeStyle=`rgba(204,226,158,${(1-j/24)*(front?.7:.16)})`;
     ctx.lineWidth=front?2:1;ctx.stroke();
    }
   }
   ctx.restore();
  }

  function lineCurve(sample,D,spin,alpha){ctx.beginPath();for(let j=0;j<=110;j++){const q=sample(j/110*Math.PI*2);const p=project(rotate(q.x,q.y,q.z,spin),D);if(j===0)ctx.moveTo(p.x,p.y);else ctx.lineTo(p.x,p.y)}ctx.strokeStyle=`rgba(142,184,38,${alpha})`;ctx.lineWidth=1.05;ctx.stroke()}
  function paint(now){frame=0;if(!visible||document.hidden)return;if(now-last<33&&!reduced.matches){frame=requestAnimationFrame(paint);return}const dt=Math.min((now-last)/1000,.05);last=now;if(!reduced.matches&&!dragging)t+=dt;const k=1-Math.exp(-dt*6),dragK=reduced.matches?1:1-Math.exp(-dt*24);dragYaw+=(targetYaw-dragYaw)*dragK;dragPitch+=(targetPitch-dragPitch)*dragK;px+=(tx-px)*k;py+=(ty-py)*k;hover+=(hoverTarget-hover)*(1-Math.exp(-dt*9));scroll+=((Number(hero.dataset.scroll)||0)-scroll)*k;hero.style.setProperty('--orb-scroll',scroll);hero.style.setProperty('--orb-tag-fade',ease(.02,.34,scroll));stage.dataset.collapse=scroll.toFixed(3);stage.dataset.yaw=dragYaw.toFixed(3);stage.dataset.pitch=dragPitch.toFixed(3);ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,w,h);const D=dimensions(),spin=t*.032;
   orbitHalf(D,spin,false);
   ctx.save();const sphereScale=1-.28*ease(.22,.80,scroll);
   ctx.translate(D.cx,D.cy);ctx.scale(sphereScale,sphereScale);ctx.translate(-D.cx,-D.cy);
   ctx.globalAlpha=1-ease(.58,.98,scroll);
   // An opaque, shaded core occludes the rear orbits. Fresnel lighting on
   // real sphere normals concentrates the fine points along the silhouette.
   const aura=ctx.createRadialGradient(D.cx,D.cy,D.r*.88,D.cx,D.cy,D.r*1.12);
   aura.addColorStop(0,'rgba(142,184,38,0)');aura.addColorStop(.43,'rgba(142,184,38,.025)');
   aura.addColorStop(.51,'rgba(222,235,196,.12)');aura.addColorStop(.63,'rgba(142,184,38,.04)');aura.addColorStop(1,'rgba(142,184,38,0)');
   ctx.fillStyle=aura;ctx.beginPath();ctx.arc(D.cx,D.cy,D.r*1.12,0,Math.PI*2);ctx.fill();
   const core=ctx.createRadialGradient(D.cx-D.r*.26,D.cy-D.r*.4,D.r*.04,D.cx,D.cy,D.r);
   core.addColorStop(0,'#12170e');core.addColorStop(.5,'#090d08');core.addColorStop(.88,'#070a06');core.addColorStop(1,'#0b1009');
   ctx.fillStyle=core;ctx.beginPath();ctx.arc(D.cx,D.cy,D.r*.997,0,Math.PI*2);ctx.fill();
   const screen=[];
   for(const p of points){
    const n=rotate(p.x,p.y,p.z,spin),q=project(n,D);
    screen.push({...q,nx:n.x,ny:n.y,nz:n.z,seed:p.seed});
   }
   screen.sort((a,b)=>a.z-b.z);
   const influence=Math.min(225,D.r*1.02);
   if(hover>.01){
    ctx.save();ctx.beginPath();ctx.arc(D.cx,D.cy,D.r*.997,0,Math.PI*2);ctx.clip();
    const reflection=ctx.createRadialGradient(mx,my,0,mx,my,influence);
    reflection.addColorStop(0,`rgba(142,184,38,${hover*.17})`);
    reflection.addColorStop(.28,`rgba(142,184,38,${hover*.10})`);
    reflection.addColorStop(.65,`rgba(142,184,38,${hover*.025})`);
    reflection.addColorStop(1,'rgba(142,184,38,0)');
    ctx.fillStyle=reflection;ctx.fillRect(D.cx-D.r,D.cy-D.r,D.r*2,D.r*2);ctx.restore();
   }
   for(const p of screen){
    const rim=Math.pow(1-Math.abs(p.nz),2.3),front=p.nz>=0;
    const diffuse=Math.max(0,-p.nx*.38-p.ny*.63+p.nz*.67);
    const upper=Math.max(0,-p.ny),light=Math.pow(diffuse,4);
    const dx=p.x-mx,dy=p.y-my,dist=Math.hypot(dx,dy);
    const near=Math.pow(Math.max(0,1-dist/influence),1.6)*hover*(front?1:.04);
    let alpha=front?(.085+rim*.72+light*.30):(.012+rim*.22);
    alpha=Math.min(.98,alpha+near*.88);
    const silver=Math.min(.84,rim*(.25+upper*.55)+light*.32+near*.42);
    const red=Math.round(142+(255-142)*silver),green=Math.round(184+(255-184)*silver),blue=Math.round(38+(255-38)*silver);
    const radius=(w<500?.43:.51)+rim*.35+light*.17+near*.72;
    // Light reacts locally without pushing the surface out of its round form.
    if(front&&((rim>.65&&alpha>.55)||near>.08)){
     ctx.fillStyle=`rgba(${red},${green},${blue},${alpha*.10+near*.08})`;
     ctx.beginPath();ctx.arc(p.x,p.y,radius*(2.8+near*.8),0,Math.PI*2);ctx.fill();
    }
    ctx.fillStyle=`rgba(${red},${green},${blue},${alpha})`;
    ctx.beginPath();ctx.arc(p.x,p.y,radius,0,Math.PI*2);ctx.fill();
   }

   // A final, restrained green breath before the surface dissolves.
   const breath=Math.sin(Math.PI*ease(.30,.82,scroll))*.18;
   if(breath>0){const pulse=ctx.createRadialGradient(D.cx,D.cy,D.r*.55,D.cx,D.cy,D.r*1.07);pulse.addColorStop(0,'rgba(142,184,38,0)');pulse.addColorStop(.8,`rgba(142,184,38,${breath})`);pulse.addColorStop(1,'rgba(142,184,38,0)');ctx.fillStyle=pulse;ctx.beginPath();ctx.arc(D.cx,D.cy,D.r*1.07,0,Math.PI*2);ctx.fill()}
   ctx.restore();
   orbitHalf(D,spin,true);
   // Tags are fixed to points on their own rings. No packing, detours or changing speed.
   const phaseOffsets=orbitPhases();
   const angularSpeed=.035;
   tags.forEach((tag,i)=>{
    const q=orbitPoint(i,phaseOffsets[i]+t*angularSpeed*orbitalDirections[i],D,spin);
    const behind=Math.max(0,Math.min(1,(-q.z+.04)/.82)),depth=behind*behind*(3-2*behind),scale=1-depth*.075;
    tag.style.transform=`translate3d(${q.x.toFixed(2)}px,${q.y.toFixed(2)}px,0) translate(-50%,-50%) scale(${scale.toFixed(3)})`;
    tag.style.opacity=String((1-depth*.64)*(1-ease(.02,.34,scroll)));tag.style.filter=`blur(${(depth*2.4).toFixed(2)}px)`;tag.style.zIndex=String(10+Math.round((q.z+1.5)*10));
    tag.dataset.orbit=String(i+1);tag.dataset.depth=q.z.toFixed(3);tag.dataset.angularSpeed=String(angularSpeed*orbitalDirections[i]);
   });

   stage.classList.add('is-ready');stage.dataset.renderer='point-cloud';stage.dataset.phase=t.toFixed(2);stage.dataset.hover=hover.toFixed(2);if(!reduced.matches||dragging||Math.abs(targetYaw-dragYaw)+Math.abs(targetPitch-dragPitch)>.0001)frame=requestAnimationFrame(paint);
  }
  // One camera rotation shared by the points, orbital lines and tag depth.
  stage.removeAttribute('aria-hidden');stage.setAttribute('role','group');stage.tabIndex=0;
  stage.setAttribute('aria-label','Sfera interattiva: trascina per ruotare e leggere i tag posteriori. Puoi usare anche i tasti freccia.');
  function endDrag(e){
   if(e&&e.pointerId!==dragPointer)return;
   const pointer=dragPointer;dragPointer=null;dragging=false;stage.classList.remove('is-dragging');
   if(e&&e.type==='pointerup'&&fine.matches&&!reduced.matches){
    const box=stage.getBoundingClientRect(),D=dimensions();mx=e.clientX-box.left;my=e.clientY-box.top;
    hoverTarget=Math.hypot(mx-D.cx,my-D.cy)<D.r*1.65?1:0;
   }
   if(pointer!==null&&stage.hasPointerCapture(pointer))stage.releasePointerCapture(pointer);
   start();
  }
  stage.addEventListener('pointerdown',e=>{
   if(!e.isPrimary||e.button!==0)return;
   dragging=true;dragPointer=e.pointerId;dragX=e.clientX;dragY=e.clientY;
   tx=ty=0;hoverTarget=0;stage.classList.add('is-dragging');stage.setPointerCapture(e.pointerId);
   if(e.pointerType==='mouse')stage.focus({preventScroll:true});
   start();
  });
  stage.addEventListener('pointermove',e=>{
   if(!dragging||e.pointerId!==dragPointer)return;
   const sensitivity=Math.min(.014,1.65/dimensions().r);
   targetYaw+=(e.clientX-dragX)*sensitivity;
   targetPitch=Math.max(-1.25,Math.min(1.25,targetPitch-(e.clientY-dragY)*sensitivity));
   dragX=e.clientX;dragY=e.clientY;start();
  },{passive:true});
  stage.addEventListener('pointerup',endDrag);stage.addEventListener('pointercancel',endDrag);stage.addEventListener('lostpointercapture',endDrag);
  stage.addEventListener('keydown',e=>{
   if(!['ArrowLeft','ArrowRight','ArrowUp','ArrowDown'].includes(e.key))return;
   e.preventDefault();
   if(e.key==='ArrowLeft')targetYaw-=.24;if(e.key==='ArrowRight')targetYaw+=.24;
   if(e.key==='ArrowUp')targetPitch=Math.min(1.25,targetPitch+.18);if(e.key==='ArrowDown')targetPitch=Math.max(-1.25,targetPitch-.18);
   start();
  });
  window.addEventListener('blur',()=>{if(dragging)endDrag()});

  function start(){if(!frame&&visible&&!document.hidden)frame=requestAnimationFrame(paint)}
  function resize(){const b=stage.getBoundingClientRect();w=b.width;h=b.height;dpr=Math.min(devicePixelRatio,1.6);canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);start()}
  hero.addEventListener('pointermove',e=>{if(dragging||!fine.matches||reduced.matches)return;const b=hero.getBoundingClientRect(),s=stage.getBoundingClientRect();tx=(e.clientX-b.left)/b.width*2-1;ty=(e.clientY-b.top)/b.height*2-1;mx=e.clientX-s.left;my=e.clientY-s.top;const D=dimensions();hoverTarget=Math.hypot(mx-D.cx,my-D.cy)<D.r*1.65?1:0},{passive:true});hero.addEventListener('pointerleave',()=>{tx=ty=0;hoverTarget=0});
  new ResizeObserver(resize).observe(stage);new IntersectionObserver(e=>{visible=e[0].isIntersecting;if(visible)start();else{cancelAnimationFrame(frame);frame=0}},{threshold:.01}).observe(hero);document.addEventListener('visibilitychange',()=>{cancelAnimationFrame(frame);frame=0;start()});reduced.addEventListener('change',()=>{cancelAnimationFrame(frame);frame=0;tx=ty=0;hover=hoverTarget=0;start()});resize();start();
 });
})();





(()=>{
const reduced=matchMedia('(prefers-reduced-motion:reduce)');
document.querySelectorAll('.sector-row').forEach(row=>{
 const canvas=document.createElement('canvas');canvas.className='sector-flow';canvas.setAttribute('aria-hidden','true');row.prepend(canvas);const ctx=canvas.getContext('2d');if(!ctx)return;
 let w=1,h=1,dpr=1,x=0,y=0,tx=0,ty=0,vx=0,vy=0,alpha=0,active=false,raf=0,last=0,time=0;
 function resize(){const b=row.getBoundingClientRect();w=b.width;h=b.height;dpr=Math.min(devicePixelRatio,1.5);canvas.width=Math.round(w*dpr);canvas.height=Math.round(h*dpr);}
 new ResizeObserver(resize).observe(row);
 function edgeCurve(width,lift){ctx.beginPath();ctx.moveTo(x-width*.5,h-1.5);ctx.bezierCurveTo(x-width*.22,h-1.5-lift,x+width*.2,h-1.5-lift*.65,x+width*.5,h-1.5);}
 function paint(now){raf=0;const dt=Math.min((now-last)/1000||.016,.05);last=now;time+=dt;const damping=1-Math.exp(-dt*22),oldX=x,oldY=y;x+=(tx-x)*damping;y+=(ty-y)*damping;vx+=(Math.max(-20,Math.min(20,(x-oldX)/dt/60))-vx)*(1-Math.exp(-dt*10));vy+=(Math.max(-16,Math.min(16,(y-oldY)/dt/60))-vy)*(1-Math.exp(-dt*10));alpha+=((active?1:0)-alpha)*(1-Math.exp(-dt*(active?14:7)));
  ctx.setTransform(dpr,0,0,dpr,0,0);ctx.clearRect(0,0,w,h);if(alpha<.008&&!active)return;
  const width=Math.min(w*.58,400+Math.abs(vx)*7),lift=3+Math.sin(time*1.3)*1.2+Math.min(3,Math.abs(vy)*.2),center=Math.max(0,Math.min(1,x/w)),left=Math.max(0,Math.min(1,(x-width*.5)/w)),right=Math.max(0,Math.min(1,(x+width*.5)/w));
  ctx.save();ctx.globalAlpha=alpha;const edge=ctx.createLinearGradient(0,0,w,0);edge.addColorStop(0,'#ffffff10');edge.addColorStop(left,'#ffffff18');edge.addColorStop(center,'#ffffffb8');edge.addColorStop(right,'#ffffff18');edge.addColorStop(1,'#ffffff10');ctx.strokeStyle=edge;ctx.lineWidth=1;ctx.beginPath();ctx.moveTo(0,h-1.2);ctx.lineTo(w,h-1.2);ctx.stroke();
  const local=ctx.createLinearGradient(x-width*.5,0,x+width*.5,0);local.addColorStop(0,'#ffffff00');local.addColorStop(.25,'#ffffff0b');local.addColorStop(.5,'#ffffff55');local.addColorStop(.75,'#ffffff0b');local.addColorStop(1,'#ffffff00');ctx.strokeStyle=local;ctx.lineCap='round';
  ctx.filter='blur(13px)';ctx.lineWidth=28;edgeCurve(width,lift);ctx.stroke();ctx.filter='blur(4px)';ctx.lineWidth=6;edgeCurve(width,lift);ctx.stroke();ctx.filter='blur(.4px)';ctx.lineWidth=1.1;edgeCurve(width,lift);ctx.stroke();ctx.restore();
  if(!document.hidden)raf=requestAnimationFrame(paint);
 }
 function start(){if(!raf){last=performance.now();raf=requestAnimationFrame(paint);}}
 row.addEventListener('pointerenter',e=>{if(reduced.matches||e.pointerType==='touch')return;const b=row.getBoundingClientRect();x=tx=e.clientX-b.left;y=ty=e.clientY-b.top;active=true;start();},{passive:true});
 row.addEventListener('pointermove',e=>{if(reduced.matches||e.pointerType==='touch')return;const b=row.getBoundingClientRect();tx=e.clientX-b.left;ty=e.clientY-b.top;active=true;start();},{passive:true});
 row.addEventListener('pointerleave',()=>{active=false;start();});
 document.addEventListener('visibilitychange',()=>{if(document.hidden){cancelAnimationFrame(raf);raf=0;active=false;alpha=0;ctx.clearRect(0,0,canvas.width,canvas.height);}});
 reduced.addEventListener('change',()=>{cancelAnimationFrame(raf);raf=0;active=false;alpha=0;ctx.clearRect(0,0,canvas.width,canvas.height);});resize();
});
})();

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


/* Servizi hero — scroll progress (0 → 1) for the globe collapse, from V8 orb-collapse-scroll.js. */
(()=>{const hero=document.querySelector('.immersive-hero[data-page=servizi]');const scene=hero&&hero.querySelector('.orb-scroll-scene');if(!scene)return;const reduced=matchMedia('(prefers-reduced-motion:reduce)');let scheduled=false;const HOLD=.6;/* stop at the single-ring stage: the globe stays visible and the page then scrolls on */
const update=()=>{scheduled=false;const small=innerWidth<=760;const value=reduced.matches?0:Math.max(0,Math.min(1,((-hero.getBoundingClientRect().top)-(small?160:0))/(small?300:Math.max(1,hero.offsetHeight-scene.offsetHeight))));hero.dataset.scroll=String(value*HOLD);};
addEventListener('scroll',()=>{if(!scheduled){scheduled=true;requestAnimationFrame(update)}},{passive:true});addEventListener('resize',update,{passive:true});reduced.addEventListener('change',update);update();})();
