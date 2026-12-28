const menu = document.querySelector('.menu-toggle');
const nav = document.querySelector('#nav');
function closeMenu() {
  menu.setAttribute('aria-expanded', 'false');
  nav.classList.remove('open');
}
menu.addEventListener('click', () => {
  const open = menu.getAttribute('aria-expanded') === 'true';
  if (open) closeMenu();
  else {
    menu.setAttribute('aria-expanded', 'true');
    nav.classList.add('open');
  }
});
nav.querySelectorAll('a').forEach(a => a.addEventListener('click', closeMenu));
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && menu.getAttribute('aria-expanded') === 'true') {
    closeMenu();
    menu.focus();
  }
});

const navLinks = [...document.querySelectorAll('.navlink')];
const observedSections = [...document.querySelectorAll('#home,#produk,#rasa,#faq,#beli')];
if ('IntersectionObserver' in window) {
  const navObserver = new IntersectionObserver(entries => {
    entries.filter(e => e.isIntersecting).forEach(e => {
      navLinks.forEach(a => {
        const active = a.getAttribute('href') === '#' + e.target.id;
        a.classList.toggle('active', active);
        if (active) a.setAttribute('aria-current', 'location');
        else a.removeAttribute('aria-current');
      });
    });
  }, {rootMargin:'-18% 0px -70% 0px'});
  observedSections.forEach(section => navObserver.observe(section));
}

const productImage = document.querySelector('.product-image');
const options = [...document.querySelectorAll('.product-option')];
const rangePhoto = productImage?.querySelector('img');
function showProduct(option) {
  const photo = option?.dataset.photo;
  if (!rangePhoto) return;
  rangePhoto.src = photo || rangePhoto.dataset.original;
  rangePhoto.alt = photo ? option.querySelector('b').textContent : rangePhoto.dataset.alt;
  productImage.classList.toggle('individual', Boolean(photo));
}
if (rangePhoto) {
  rangePhoto.dataset.original = rangePhoto.src;
  rangePhoto.dataset.alt = rangePhoto.alt;
  rangePhoto.addEventListener('error', () => {
    if (productImage.classList.contains('individual')) showProduct(null);
  });
  if (options[0]?.dataset.photo) showProduct(options[0]);
}
options.forEach(option => {
  option.querySelector('button').addEventListener('click', () => {
    const active = option.classList.contains('selected');
    options.forEach(o => {
      const selected = !active && o === option;
      o.classList.toggle('selected', selected);
      o.querySelector('button').setAttribute('aria-expanded', String(selected));
      o.querySelector('.product-detail').hidden = !selected;
      o.querySelector('.plus').textContent = selected ? '−' : '+';
    });
    showProduct(active ? null : option);
    productImage.dataset.focus = active ? 'all' : option.dataset.product;
  });
});

// Laravel persists the language for the catalog, stores and dynamic CMS content.
const lang = document.documentElement.lang;
document.querySelectorAll('[data-lang]').forEach(button => {
  button.setAttribute('aria-pressed', String(button.dataset.lang === lang));
  button.addEventListener('click', () => {
    if (button.dataset.lang !== lang) window.location.assign(button.dataset.url);
  });
});
if (lang === 'en') {
  document.querySelectorAll('[data-en]').forEach(el => {
    const parts = el.dataset.en.split('|');
    el.textContent = parts[0];
    if (parts.length > 1) {
      const emphasis = document.createElement('span');
      emphasis.textContent = parts[1];
      el.append(document.createElement('br'), emphasis);
    }
  });
}

// Subtle motion is limited to the photography and the section entrances.
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
if (!document.querySelector('[data-scroll-story]') && !reduceMotion.matches && 'IntersectionObserver' in window) {
  const motionItems = [...document.querySelectorAll('.product-photo,.taste-img,.taste-copy,.buy .section-head')];
  const revealObserver = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.remove('reveal-pending');
        revealObserver.unobserve(entry.target);
      }
    });
  }, {threshold:0,rootMargin:'0px 0px -20px 0px'});
  motionItems.forEach(el => {
    el.dataset.reveal = '';
    if (el.getBoundingClientRect().top >= window.innerHeight - 20) {
      el.classList.add('reveal-pending');
      revealObserver.observe(el);
    }
  });
  reduceMotion.addEventListener?.('change', e => {
    if (e.matches) {
      revealObserver.disconnect();
      document.querySelectorAll('.reveal-pending').forEach(el => el.classList.remove('reveal-pending'));
    }
  });
}

// Native scroll-driven scene: perspective projection of the supplied packshot and fruit photo.
(function initStory(){
  const story = document.querySelector('.story');
  const sticky = document.querySelector('.story-sticky');
  const stage = document.querySelector('.product-stage');
  const header = document.querySelector('.header');
  if (!story || !sticky || !stage || !header) return;
  const chapters = [...story.querySelectorAll('[data-story-chapter]')];
  const chapterButtons = [...story.querySelectorAll('[data-chapter]')];
  const lowViewport = window.matchMedia('(max-height: 470px)');
  const narrow = window.matchMedia('(max-width: 830px)');
  const clamp = (v, min=0, max=1) => Math.min(max, Math.max(min, v));
  const smoothstep = t => t*t*(3-2*t);
  const mix = (a,b,t) => a + (b-a)*t;
  const frames = [
    {p:0,     x:0,    y:0,     z:0,   rx:0,   ry:-8,  rz:-1,  scale:1,    fo:0,fx:0,fy:0,fz:-160,fr:-14,ft:-8,fs:.76,dc:1,sh:1},
    {p:.26,   x:.035, y:-.035, z:45,  rx:3,   ry:12,  rz:-3,  scale:1.02, fo:.10,fx:-.12,fy:-.03,fz:-125,fr:-14,ft:-5,fs:.9,dc:1.05,sh:.92},
    {p:.50,   x:.165, y:.092,  z:-35, rx:-4,  ry:-20, rz:4,   scale:.79,  fo:1,fx:-.22,fy:-.13,fz:-58,fr:9,ft:-4,fs:1.08,dc:1.10,sh:.84},
    {p:.68,   x:.105, y:.025,  z:10,  rx:1,   ry:14,  rz:2,   scale:.90,  fo:.76,fx:-.24,fy:-.09,fz:-135,fr:-7,ft:3,fs:.98,dc:1.02,sh:.90},
    {p:1,     x:0,    y:0,     z:25,  rx:0,   ry:0,   rz:0,   scale:.99,  fo:0,fx:-.1,fy:0,fz:-180,fr:0,ft:0,fs:.8,dc:1,sh:1}
  ];
  let enabled = false;
  let active = -1;
  let navHeight = 0;
  let stageWidth = 0;
  let stageHeight = 0;
  let heroTop = 0;
  let travel = 0;
  let raf = 0;
  let targetP = 0;
  let renderedP = 0;
  let pointerX = 0, pointerY = 0;
  const palette = [
    {bg:'#fff097',disc:'#fff8c7'},
    {bg:'#e5efb9',disc:'#f8fad6'},
    {bg:'#fff4ae',disc:'#f4e58c'}
  ];
  function setChapter(index){
    if (index === active) return;
    active = index;
    chapters.forEach((c,i) => {
      const on = i === index;
      c.classList.toggle('active',on);
      c.setAttribute('aria-hidden',String(!on));
      c.inert = !on;
    });
    chapterButtons.forEach((b,i) => b.setAttribute('aria-pressed',String(i === index)));
    sticky.style.setProperty('--story-bg',palette[index].bg);
    sticky.style.setProperty('--disc-bg',palette[index].disc);
  }
  function sample(p) {
    let hi = 1;
    while(hi < frames.length-1 && p > frames[hi].p) hi++;
    const a=frames[hi-1],b=frames[hi],t=smoothstep(clamp((p-a.p)/(b.p-a.p)));
    const f={};
    for(const k in a) if(k !== 'p') f[k]=mix(a[k],b[k],t);
    return f;
  }
  function render(p){
    const f=sample(p);
    const mobile=narrow.matches;
    const xScale=mobile ? .67 : 1;
    const depthScale=mobile ? .55 : 1;
    const prop=(k,v)=>stage.style.setProperty(k,v);
    prop('--pack-x',(f.x*stageWidth*xScale + pointerX*4)+'px');
    prop('--pack-y',(f.y*stageHeight*(mobile ? .75 : 1) + pointerY*3)+'px');
    prop('--pack-z',(f.z*depthScale)+'px');
    prop('--pack-rx',(f.rx*(mobile ? .74 : 1) + pointerY*1.2)+'deg');
    prop('--pack-ry',(f.ry*(mobile ? .75 : 1) + pointerX*3)+'deg');
    prop('--pack-rz',f.rz+'deg');
    prop('--pack-scale',f.scale);
    prop('--fruit-opacity',f.fo);
    prop('--fruit-x',(f.fx*stageWidth*(mobile ? .84 : 1))+'px');
    prop('--fruit-y',(f.fy*stageHeight)+'px');
    prop('--fruit-z',(f.fz*depthScale)+'px');
    prop('--fruit-ry',f.fr+'deg');
    prop('--fruit-rz',f.ft+'deg');
    prop('--fruit-scale',f.fs);
    prop('--disc-scale',f.dc);
    prop('--shadow-x',(f.x*stageWidth*.78*xScale)+'px');
    prop('--shadow-scale',f.sh);
    prop('--shadow-opacity',.84 - f.fo*.13);
    const index = p < .335 ? 0 : p < .70 ? 1 : 2;
    setChapter(index);
    const bounds=[0,.335,.70,1];
    chapterButtons.forEach((b,i)=>{
      const fill=clamp((p-bounds[i])/(bounds[i+1]-bounds[i]));
      b.style.setProperty('--chapter-fill',fill);
    });
  }
  function animate(){
    raf=0;
    if(!enabled)return;
    const difference=targetP-renderedP;
    if(Math.abs(difference)>.0005) renderedP+=difference*.19;
    else renderedP=targetP;
    render(renderedP);
    if(renderedP!==targetP) raf=requestAnimationFrame(animate);
  }
  function schedule(){if(!raf && enabled)raf=requestAnimationFrame(animate)}
  function updateProgress(immediate=false){
    if(!enabled)return;
    targetP=clamp((window.scrollY+navHeight-heroTop)/Math.max(1,travel));
    if(immediate){renderedP=targetP;render(renderedP)}
    else schedule();
  }
  function measure(){
    navHeight=Math.round(header.getBoundingClientRect().height);
    document.documentElement.style.setProperty('--navbar-height',navHeight+'px');
    heroTop=story.getBoundingClientRect().top+window.scrollY;
    stageWidth=stage.clientWidth;
    stageHeight=stage.clientHeight;
    stage.style.setProperty('--pack-maxwidth',Math.max(180,stageHeight*1.20)+'px');
    travel=story.offsetHeight-sticky.offsetHeight;
    updateProgress(true);
  }
  function configure(){
    enabled=!reduceMotion.matches&&!lowViewport.matches;
    story.classList.toggle('story-enabled',enabled);
    if(enabled){
      measure();
    }else{
      if(raf)cancelAnimationFrame(raf);
      raf=0;
      active=-1;
      renderedP=targetP=0;
      stage.removeAttribute('style');
      setChapter(0);
    }
  }
  chapterButtons.forEach((button,i)=>button.addEventListener('click',()=>{
    if(!enabled)return;
    const targets=[0,.50,.89];
    window.scrollTo({top:Math.max(0,heroTop-navHeight+targets[i]*travel),behavior:'smooth'});
  }));
  window.addEventListener('scroll',()=>{updateProgress()},{passive:true});
  window.addEventListener('resize',configure,{passive:true});
  window.addEventListener('load',()=>{if(enabled)measure()},{once:true});
  reduceMotion.addEventListener?.('change',configure);
  lowViewport.addEventListener?.('change',configure);
  if(window.matchMedia('(hover:hover) and (pointer:fine)').matches){
    stage.addEventListener('pointermove',e=>{
      if(!enabled)return;
      const box=stage.getBoundingClientRect();
      pointerX=clamp((e.clientX-box.left)/box.width-.5,-.5,.5);
      pointerY=clamp((e.clientY-box.top)/box.height-.5,-.5,.5);schedule();
    });
    stage.addEventListener('pointerleave',()=>{pointerX=pointerY=0;schedule()});
  }
  configure();
})();
