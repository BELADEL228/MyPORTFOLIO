/* --- Typing + keypress animation for name & DevOps --- */
function initTyping(){
  const nameEl = document.getElementById('nameTyping');
  if(!nameEl) return;
  const text = ' <AbelDev/>';

  // clear previous timers if any
  if(Array.isArray(nameEl._typingTimeouts)){
    nameEl._typingTimeouts.forEach(id=>clearTimeout(id));
  }
  nameEl._typingTimeouts = [];

  let i = 0;
  function step(){
    if(i<=text.length){
      nameEl.textContent = text.slice(0,i);
      i++;
      const t = setTimeout(step, 150 + Math.random()*60);
      nameEl._typingTimeouts.push(t);
    } else {
      const t2 = setTimeout(()=>{ nameEl.textContent=''; i=0; step(); }, 2200);
      nameEl._typingTimeouts.push(t2);
    }
  }
  step();
}

/* --- Navigation indicator movement (dotted underline) --- */
/* --- Navigation indicator movement (dotted underline) + dynamic page loader --- */
function initNavButtons(){
  const buttons = Array.from(document.querySelectorAll('.nav-btn'));
  const indicator = document.getElementById('navIndicator');
  buttons.forEach((b, idx)=>{
    // position indicator on click
    const onClick = (e)=>{
      // move indicator visually
      const start = -80; const gap = 77; // tuned offsets
      if(indicator) indicator.style.transform = `translateY(${start + idx*gap}px)`;

      // if nav uses data-page, load via AJAX and replace #app
      const page = b.dataset.page;
      if(page){
        e.preventDefault();
        loadPage(page);
        return;
      }

      // otherwise fallback to old behavior using data-target (scroll)
      const t = b.dataset.target;
      const sec = document.getElementById(t);
      if(sec) sec.scrollIntoView({behavior:'smooth',block:'center'});
    };

    b.addEventListener('click', onClick);
    b.addEventListener('keypress', (ev)=>{ if(ev.key === 'Enter' || ev.key === ' ') onClick(ev); });
  });
}

// Load page URL and replace #app content with transition + history
let isLoadingPage = false;
async function loadPage(url, push=true){
  if(isLoadingPage) return;
  const container = document.getElementById('app');
  if(!container) return;
  const loader = document.querySelector('.page-loader');

  isLoadingPage = true;
  // start fade out
  container.classList.add('content-fade', 'fade-out');
  if(loader) loader.classList.add('visible');

  try{
    const resp = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
    const html = await resp.text();
    const parser = new DOMParser();
    const doc = parser.parseFromString(html, 'text/html');

    // try to find the main app content from fetched document
    const newMain = doc.querySelector('#app') || doc.querySelector('main') || doc.querySelector('.hero-inner');
    const newInner = newMain ? newMain.innerHTML : html;

    // wait the fade duration (~340ms) before swapping
    await new Promise(r=>setTimeout(r, 360));
    container.innerHTML = newInner;

    // mark as visible
    container.classList.remove('fade-out');
    container.classList.add('fade-in');

    // update URL
    if(push) history.pushState({url}, '', url);

    // re-init interactions for newly injected content
    reInitPage();
    // if the requested URL had a hash, scroll to that anchor in the new content
    try{
      const hashIndex = url.indexOf('#');
      if(hashIndex !== -1){
        const anchor = url.slice(hashIndex + 1);
        const el = document.getElementById(anchor);
        if(el) el.scrollIntoView({behavior:'smooth', block:'center'});
      }
    }catch(e){/* ignore */}
  }catch(err){
    console.error('Page load failed', err);
  }finally{
    if(loader) loader.classList.remove('visible');
    // remove temporary fade-in class after shown
    setTimeout(()=>{ container.classList.remove('fade-in'); }, 380);
    isLoadingPage = false;
  }
}
//function view cv
function afficherPDF() {
  const pdfViewer = document.getElementById('pdfViewer');
  if (pdfViewer) {
    pdfViewer.innerHTML = '<iframe src="assets/fichiers/CV_Abel_Belei_Design.pdf" width="100%" height="500px"></iframe>';
    pdfViewer.style.display = 'block';
  }
  else{
    pdfViewer.style.display = '';
  }
}

// PDF Modal functions - open/close with smooth animations
function openPdfModal(){
  const modal = document.getElementById('pdfModal');
  const iframe = document.getElementById('pdfIframe');
  if(modal && iframe){
    iframe.src = 'assets/fichiers/CV_Abel_Belei_Design.pdf';
    modal.classList.add('active');
    document.body.style.overflow = 'hidden'; // prevent scrolling behind modal
  }
}

function closePdfModal(){
  const modal = document.getElementById('pdfModal');
  if(modal){
    modal.classList.remove('active');
    document.body.style.overflow = ''; // restore scrolling
    // clear iframe src after animation
    setTimeout(()=>{
      document.getElementById('pdfIframe').src = '';
    }, 400);
  }
}

// Close modal when clicking outside (on the backdrop)
document.addEventListener('click', (e)=>{
  const modal = document.getElementById('pdfModal');
  if(modal && modal.classList.contains('active') && e.target === modal){
    closePdfModal();
  }
});

// Close modal with Escape key
document.addEventListener('keydown', (e)=>{
  if(e.key === 'Escape'){
    const modal = document.getElementById('pdfModal');
    if(modal && modal.classList.contains('active')){
      closePdfModal();
    }
  }
});

// Handle back/forward
window.addEventListener('popstate', (e)=>{
  const url = location.pathname + location.search;
  loadPage(url, false);
});

/* --- Skills data and interaction --- */
const SKILLS = {
  html: {name:'HTML', color:'#e44d26', percent:92, desc:'Langage de balisage pour structurer le contenu. Expériences: création de layouts, sémantique, accessibilité.'},
  css: {name:'CSS', color:'#264de4', percent:88, desc:'Stylisation et mise en page, animations, responsive design, frameworks CSS.'},
  js: {name:'JavaScript', color:'#f0db4f', percent:82, desc:'Langage de script côté client: DOM, fetch, modules, interaction et logique.'},
  php: {name:'PHP', color:'#777bb4', percent:78, desc:'Langage serveur pour back-end, gestion de formulaires, sessions, et intégration bases de données.'},
  c: {name:'C', color:'#3776ab', percent:70, desc:'Scripting, automatisation, data processing et quelques projets ML/AI.'},
  java: {name:'JAVA', color:'#fbc02d', percent:65, desc:'Programmation orientée objet, développement d\'applications et gestion de bases de données.'},
  git: {name:'Git and GitHub', color:'#f34f29', percent:80, desc:'Contrôle de version, collaboration, gestion de branches, pull requests et workflows Git.'},
  docker: {name:'Docker', color:'#2496ed', percent:75, desc:'Containerisation d\'applications, Dockerfiles, images et déploiements.'},
  kubernetes: {name:'Kubernetes', color:'#326de6', percent:60, desc:'Orchestration de conteneurs, déploiements, services et pods.'}
};
function initSkills(){
  const buttons = Array.from(document.querySelectorAll('.skill-btn'));
  buttons.forEach(btn=>{
    btn.addEventListener('click', ()=>{
      const key = btn.dataset.skill;
      const data = SKILLS[key];
      if(!data) return;
      // update panel if elements exist
      const title = document.getElementById('skillTitle');
      const desc = document.getElementById('skillDesc');
      const long = document.getElementById('skillLong');
      const bar = document.getElementById('skillBar');
      const percent = document.getElementById('skillPercent');
      if(title) title.textContent = data.name;
      if(desc) desc.textContent = data.desc;
      if(long) long.textContent = `Mon niveau: ${data.percent}% — Projets et expériences associés.`;
      if(bar){ bar.style.width = data.percent + '%'; bar.style.background = `linear-gradient(90deg, ${data.color}, rgba(255,255,255,0.06))`; }
      if(percent) percent.textContent = data.percent + '%';

      // small pulse effect on button
      btn.animate([{transform:'scale(1)'},{transform:'scale(1.05)'},{transform:'scale(1)'}],{duration:420});
    });
  });

  // initialize progress bar if present
  const initBar = document.getElementById('skillBar');
  if(initBar) initBar.style.width = '0%';
}

/* --- Scroll detection to move nav indicator based on viewport sections --- */
window.addEventListener('scroll', ()=>{
  const indicator = document.getElementById('navIndicator');
  if(!indicator) return;
  const scroll = window.scrollY;
  const max = document.body.scrollHeight - window.innerHeight;
  const pct = max ? (scroll/max) : 0;
  const min = -100, maxY = 60;
  const y = min + (maxY - min)*pct;
  indicator.style.transform = `translateY(${y}px)`;
});

function initSkillInfoToggle(){
  const box = document.querySelector('.skill-info');
  if(!box) return;
  // when a skill button is clicked we already update in initSkills, here we only ensure open animation
  document.querySelectorAll('.skill-btn').forEach(btn=>{
    btn.addEventListener('click', ()=>{
      box.classList.remove('open');
      setTimeout(()=>{ box.classList.add('open'); }, 150);
    });
  });
}

// Reinitialize page-level interactions after dynamic load
function reInitPage(){
  // typing
  initTyping();
  // skills
  initSkills();
  initSkillInfoToggle();
  // navigation buttons
  initNavButtons();
}

// Initialize everything on first load
function init(){
  initTyping();
  initSkills();
  initSkillInfoToggle();
  initNavButtons();
}

init();