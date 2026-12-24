<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
<title>Portfolio — Votre Nom | Développeur Web & Mobile</title>
<meta name="description" content="Portfolio de développeur web et mobile : présentation, CV, projets, services et contact.">
<style>
/* ============================================================
   VARIABLES & RESET
   ============================================================ */
:root{
  --bg:#0a0e17;
  --bg-2:#0f1523;
  --card:#141b2b;
  --card-hover:#1a2336;
  --border:rgba(255,255,255,.08);
  --text:#e8edf7;
  --muted:#93a0b8;
  --accent:#6c5ce7;
  --accent-2:#00d4ff;
  --accent-3:#ff6b9d;
  --grad:linear-gradient(120deg,#6c5ce7,#00d4ff);
  --radius:18px;
  --shadow:0 18px 45px rgba(0,0,0,.45);
  --trans:.35s cubic-bezier(.4,0,.2,1);
}

*{margin:0;padding:0;box-sizing:border-box}

html{
  scroll-behavior:smooth;
  scroll-padding-top:85px;
}

body{
  font-family:'Segoe UI',system-ui,-apple-system,'Helvetica Neue',sans-serif;
  background:var(--bg);
  color:var(--text);
  line-height:1.7;
  overflow-x:hidden;
  -webkit-font-smoothing:antialiased;
}

/* Fond décoratif global */
body::before{
  content:'';
  position:fixed;
  inset:0;
  background:
    radial-gradient(650px circle at 12% 8%,rgba(108,92,231,.16),transparent 55%),
    radial-gradient(650px circle at 88% 85%,rgba(0,212,255,.12),transparent 55%);
  pointer-events:none;
  z-index:-1;
}

img{max-width:100%;display:block}
a{text-decoration:none;color:inherit}
ul{list-style:none}
button,input,textarea{font-family:inherit;font-size:inherit;outline:none}

/* ============================================================
   UTILITAIRES
   ============================================================ */
.container{
  width:100%;
  max-width:1160px;
  margin:0 auto;
  padding:0 24px;
}

section{padding:105px 0;position:relative}

.gradient-text{
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
  color:transparent;
}

.section-head{
  text-align:center;
  max-width:680px;
  margin:0 auto 60px;
}

.section-label{
  display:inline-block;
  font-size:.78rem;
  font-weight:700;
  letter-spacing:.22em;
  text-transform:uppercase;
  color:var(--accent-2);
  margin-bottom:12px;
  padding:6px 16px;
  border:1px solid rgba(0,212,255,.25);
  border-radius:100px;
  background:rgba(0,212,255,.06);
}

.section-head h2{
  font-size:clamp(1.9rem,4.2vw,2.75rem);
  font-weight:800;
  line-height:1.2;
  margin-bottom:16px;
  letter-spacing:-.02em;
}

.section-head p{color:var(--muted);font-size:1.02rem}

/* Boutons */
.btn{
  display:inline-flex;
  align-items:center;
  justify-content:center;
  gap:9px;
  padding:14px 30px;
  border-radius:100px;
  font-weight:600;
  font-size:.95rem;
  cursor:pointer;
  border:1px solid transparent;
  transition:var(--trans);
  white-space:nowrap;
}

.btn-primary{
  background:var(--grad);
  color:#fff;
  box-shadow:0 10px 30px rgba(108,92,231,.35);
}
.btn-primary:hover{
  transform:translateY(-3px);
  box-shadow:0 16px 40px rgba(108,92,231,.5);
}

.btn-ghost{
  background:rgba(255,255,255,.04);
  border-color:var(--border);
  color:var(--text);
}
.btn-ghost:hover{
  background:rgba(255,255,255,.09);
  border-color:rgba(108,92,231,.5);
  transform:translateY(-3px);
}

/* Animation d'apparition au scroll */
.reveal{
  opacity:0;
  transform:translateY(38px);
  transition:opacity .8s ease,transform .8s cubic-bezier(.4,0,.2,1);
}
.reveal.visible{opacity:1;transform:translateY(0)}
.reveal.d1{transition-delay:.1s}
.reveal.d2{transition-delay:.2s}
.reveal.d3{transition-delay:.3s}
.reveal.d4{transition-delay:.4s}

/* ============================================================
   NAVIGATION
   ============================================================ */
header{
  position:fixed;
  top:0;left:0;right:0;
  z-index:1000;
  transition:var(--trans);
  padding:18px 0;
}

header.scrolled{
  padding:10px 0;
  background:rgba(10,14,23,.82);
  backdrop-filter:blur(16px);
  -webkit-backdrop-filter:blur(16px);
  border-bottom:1px solid var(--border);
}

.nav{
  display:flex;
  align-items:center;
  justify-content:space-between;
}

.logo{
  font-size:1.28rem;
  font-weight:800;
  letter-spacing:-.02em;
  display:flex;
  align-items:center;
  gap:10px;
}

.logo-mark{
  width:36px;height:36px;
  border-radius:11px;
  background:var(--grad);
  display:grid;
  place-items:center;
  font-size:1rem;
  font-weight:900;
  color:#fff;
  box-shadow:0 6px 18px rgba(108,92,231,.45);
}

.nav-links{
  display:flex;
  align-items:center;
  gap:6px;
}

.nav-links a{
  padding:9px 15px;
  border-radius:100px;
  font-size:.9rem;
  font-weight:500;
  color:var(--muted);
  transition:var(--trans);
  position:relative;
}
.nav-links a:hover{color:var(--text);background:rgba(255,255,255,.05)}
.nav-links a.active{
  color:var(--text);
  background:rgba(108,92,231,.16);
}

.nav-cta{
  margin-left:10px;
  padding:10px 22px !important;
  background:var(--grad) !important;
  color:#fff !important;
  font-weight:600;
  box-shadow:0 8px 22px rgba(108,92,231,.35);
}
.nav-cta:hover{transform:translateY(-2px)}

/* Burger */
.burger{
  display:none;
  flex-direction:column;
  gap:5px;
  background:none;
  border:none;
  cursor:pointer;
  padding:8px;
  z-index:1100;
}
.burger span{
  display:block;
  width:25px;height:2.5px;
  border-radius:3px;
  background:var(--text);
  transition:var(--trans);
}
.burger.open span:nth-child(1){transform:translateY(7.5px) rotate(45deg)}
.burger.open span:nth-child(2){opacity:0;transform:scaleX(0)}
.burger.open span:nth-child(3){transform:translateY(-7.5px) rotate(-45deg)}

/* ============================================================
   1. ACCUEIL
   ============================================================ */
#accueil{
  min-height:100vh;
  display:flex;
  align-items:center;
  padding-top:120px;
  padding-bottom:80px;
}

.hero-grid{
  display:grid;
  grid-template-columns:1.15fr .85fr;
  gap:60px;
  align-items:center;
}

.hero-badge{
  display:inline-flex;
  align-items:center;
  gap:9px;
  padding:8px 18px;
  border-radius:100px;
  background:rgba(108,92,231,.12);
  border:1px solid rgba(108,92,231,.3);
  font-size:.83rem;
  font-weight:600;
  color:#b8aaff;
  margin-bottom:24px;
}

.dot-live{
  width:8px;height:8px;
  border-radius:50%;
  background:#2ecc71;
  box-shadow:0 0 0 0 rgba(46,204,113,.7);
  animation:pulse 2s infinite;
}
@keyframes pulse{
  0%{box-shadow:0 0 0 0 rgba(46,204,113,.7)}
  70%{box-shadow:0 0 0 10px rgba(46,204,113,0)}
  100%{box-shadow:0 0 0 0 rgba(46,204,113,0)}
}

.hero-title{
  font-size:clamp(2.3rem,5.6vw,4rem);
  font-weight:900;
  line-height:1.1;
  letter-spacing:-.035em;
  margin-bottom:20px;
}

.hero-sub{
  font-size:clamp(1.05rem,2.2vw,1.35rem);
  color:var(--muted);
  margin-bottom:16px;
  min-height:2.1em;
  font-weight:500;
}

.typed{
  color:var(--accent-2);
  font-weight:700;
  border-right:2.5px solid var(--accent-2);
  padding-right:3px;
  animation:caret .9s step-end infinite;
}
@keyframes caret{50%{border-color:transparent}}

.hero-desc{
  color:var(--muted);
  max-width:540px;
  margin-bottom:36px;
  font-size:1rem;
}

.hero-actions{display:flex;flex-wrap:wrap;gap:14px;margin-bottom:42px}

.hero-stats{
  display:flex;
  flex-wrap:wrap;
  gap:38px;
  padding-top:30px;
  border-top:1px solid var(--border);
}

.stat-num{
  font-size:1.9rem;
  font-weight:800;
  line-height:1;
  background:var(--grad);
  -webkit-background-clip:text;
  background-clip:text;
  -webkit-text-fill-color:transparent;
}
.stat-label{
  font-size:.8rem;
  color:var(--muted);
  text-transform:uppercase;
  letter-spacing:.1em;
  margin-top:6px;
}

/* Visuel hero */
.hero-visual{
  display:flex;
  justify-content:center;
  align-items:center;
  position:relative;
}

.hero-orb{
  width:340px;height:340px;
  border-radius:50%;
  background:var(--grad);
  filter:blur(70px);
  opacity:.32;
  position:absolute;
  animation:float 8s ease-in-out infinite;
}

@keyframes float{
  0%,100%{transform:translate(0,0) scale(1)}
  50%{transform:translate(14px,-22px) scale(1.08)}
}

.code-card{
  position:relative;
  width:100%;
  max-width:400px;
  background:linear-gradient(160deg,rgba(20,27,43,.96),rgba(15,21,35,.96));
  border:1px solid var(--border);
  border-radius:var(--radius);
  box-shadow:var(--shadow);
  overflow:hidden;
  animation:float 7s ease-in-out infinite;
}

.code-top{
  display:flex;
  align-items:center;
  gap:7px;
  padding:13px 18px;
  background:rgba(255,255,255,.03);
  border-bottom:1px solid var(--border);
}
.code-top i{width:11px;height:11px;border-radius:50%;display:block}
.code-top i:nth-child(1){background:#ff5f57}
.code-top i:nth-child(2){background:#febc2e}
.code-top i:nth-child(3){background:#28c840}
.code-top span{
  margin-left:auto;
  font-size:.72rem;
  color:var(--muted);
  font-family:ui-monospace,monospace;
}

.code-body{
  padding:22px;
  font-family:ui-monospace,'Courier New',monospace;
  font-size:.8rem;
  line-height:1.85;
  color:#c7d2e5;
  overflow-x:auto;
}
.code-body .k{color:#c792ea}
.code-body .s{color:#c3e88d}
.code-body .f{color:#82aaff}
.code-body .c{color:#5a6785}
.code-body .n{color:#f78c6c}

/* ============================================================
   2. PRÉSENTATION + CV
   ============================================================ */
#presentation{background:var(--bg-2)}

.about-grid{
  display:grid;
  grid-template-columns:.85fr 1.15fr;
  gap:60px;
  align-items:start;
}

.about-photo{
  position:relative;
  border-radius:var(--radius);
  overflow:hidden;
  border:1px solid var(--border);
  background:linear-gradient(150deg,rgba(108,92,231,.3),rgba(0,212,255,.18));
  aspect-ratio:4/4.6;
  display:grid;
  place-items:center;
  box-shadow:var(--shadow);
}

.about-photo::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,transparent 45%,rgba(10,14,23,.85));
}

.about-initials{
  font-size:6rem;
  font-weight:900;
  color:rgba(255,255,255,.9);
  letter-spacing:-.05em;
  text-shadow:0 8px 30px rgba(0,0,0,.4);
}

.about-photo-tag{
  position:absolute;
  bottom:22px;left:22px;right:22px;
  z-index:2;
}
.about-photo-tag strong{display:block;font-size:1.15rem;font-weight:700}
.about-photo-tag span{font-size:.85rem;color:var(--muted)}

.about-text h3{
  font-size:1.55rem;
  font-weight:800;
  margin-bottom:18px;
  letter-spacing:-.02em;
}

.about-text p{color:var(--muted);margin-bottom:16px}
.about-text strong{color:var(--text);font-weight:600}

.about-info{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(160px,1fr));
  gap:14px;
  margin:28px 0 34px;
}

.info-item{
  padding:14px 16px;
  border-radius:12px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
}
.info-item:hover{border-color:rgba(108,92,231,.45);background:rgba(108,92,231,.07)}
.info-item small{
  display:block;
  font-size:.72rem;
  text-transform:uppercase;
  letter-spacing:.12em;
  color:var(--muted);
  margin-bottom:4px;
}
.info-item span{font-size:.92rem;font-weight:600}

/* Compétences */
.skills-title{
  font-size:1.05rem;
  font-weight:700;
  margin-bottom:20px;
  display:flex;
  align-items:center;
  gap:10px;
}
.skills-title::before{
  content:'';
  width:4px;height:18px;
  border-radius:3px;
  background:var(--grad);
}

.skill{margin-bottom:18px}
.skill-head{
  display:flex;
  justify-content:space-between;
  font-size:.88rem;
  margin-bottom:8px;
  font-weight:500;
}
.skill-head span:last-child{color:var(--accent-2);font-weight:700}

.skill-bar{
  height:7px;
  border-radius:100px;
  background:rgba(255,255,255,.07);
  overflow:hidden;
}
.skill-fill{
  height:100%;
  width:0;
  border-radius:100px;
  background:var(--grad);
  transition:width 1.4s cubic-bezier(.4,0,.2,1);
}

.about-actions{display:flex;flex-wrap:wrap;gap:14px;margin-top:34px}

/* ============================================================
   3. PROJETS
   ============================================================ */
.filters{
  display:flex;
  justify-content:center;
  flex-wrap:wrap;
  gap:10px;
  margin-bottom:46px;
}

.filter-btn{
  padding:10px 24px;
  border-radius:100px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--muted);
  font-size:.88rem;
  font-weight:600;
  cursor:pointer;
  transition:var(--trans);
}
.filter-btn:hover{color:var(--text);border-color:rgba(108,92,231,.45)}
.filter-btn.active{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  box-shadow:0 8px 24px rgba(108,92,231,.35);
}

.projects-grid{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(330px,1fr));
  gap:28px;
}

.project-card{
  background:var(--card);
  border:1px solid var(--border);
  border-radius:var(--radius);
  overflow:hidden;
  transition:var(--trans);
  display:flex;
  flex-direction:column;
  animation:fadeIn .5s ease both;
}
.project-card:hover{
  transform:translateY(-8px);
  border-color:rgba(108,92,231,.5);
  box-shadow:0 22px 50px rgba(0,0,0,.5);
}
.project-card.hide{display:none}

@keyframes fadeIn{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}

.project-thumb{
  height:180px;
  position:relative;
  display:grid;
  place-items:center;
  font-size:2.8rem;
  overflow:hidden;
}
.project-thumb::after{
  content:'';
  position:absolute;
  inset:0;
  background:linear-gradient(180deg,transparent,rgba(20,27,43,.7));
}
.p1{background:linear-gradient(135deg,#6c5ce7,#a29bfe)}
.p2{background:linear-gradient(135deg,#00b4d8,#0077b6)}
.p3{background:linear-gradient(135deg,#ff6b9d,#c44569)}
.p4{background:linear-gradient(135deg,#f0932b,#e17055)}
.p5{background:linear-gradient(135deg,#00b894,#009975)}
.p6{background:linear-gradient(135deg,#8e44ad,#5f27cd)}

.project-body{padding:24px;flex:1;display:flex;flex-direction:column}

.project-cat{
  font-size:.72rem;
  font-weight:700;
  letter-spacing:.14em;
  text-transform:uppercase;
  color:var(--accent-2);
  margin-bottom:10px;
}

.project-body h3{
  font-size:1.15rem;
  font-weight:700;
  margin-bottom:10px;
  letter-spacing:-.01em;
}

.project-body p{
  color:var(--muted);
  font-size:.9rem;
  flex:1;
  margin-bottom:18px;
}

.tags{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:20px}
.tag{
  font-size:.72rem;
  font-weight:600;
  padding:5px 12px;
  border-radius:100px;
  background:rgba(108,92,231,.13);
  border:1px solid rgba(108,92,231,.25);
  color:#b8aaff;
}

.project-link{
  display:inline-flex;
  align-items:center;
  gap:8px;
  font-size:.87rem;
  font-weight:600;
  color:var(--accent-2);
  transition:var(--trans);
  align-self:flex-start;
}
.project-link:hover{gap:13px}

/* ============================================================
   4. SERVICES
   ============================================================ */
#services{background:var(--bg-2)}

.services-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
  gap:26px;
}

.service-card{
  position:relative;
  padding:36px 30px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  transition:var(--trans);
  overflow:hidden;
}

.service-card::before{
  content:'';
  position:absolute;
  top:0;left:0;right:0;
  height:3px;
  background:var(--grad);
  transform:scaleX(0);
  transform-origin:left;
  transition:transform .45s cubic-bezier(.4,0,.2,1);
}
.service-card:hover::before{transform:scaleX(1)}

.service-card:hover{
  transform:translateY(-8px);
  background:var(--card-hover);
  border-color:rgba(108,92,231,.4);
  box-shadow:0 22px 50px rgba(0,0,0,.45);
}

.service-icon{
  width:60px;height:60px;
  border-radius:16px;
  display:grid;
  place-items:center;
  font-size:1.65rem;
  margin-bottom:22px;
  background:linear-gradient(135deg,rgba(108,92,231,.22),rgba(0,212,255,.14));
  border:1px solid rgba(108,92,231,.28);
  transition:var(--trans);
}
.service-card:hover .service-icon{transform:scale(1.08) rotate(-6deg)}

.service-card h3{
  font-size:1.18rem;
  font-weight:700;
  margin-bottom:12px;
  letter-spacing:-.01em;
}

.service-card p{color:var(--muted);font-size:.92rem;margin-bottom:20px}

.service-list{display:flex;flex-direction:column;gap:9px}
.service-list li{
  font-size:.87rem;
  color:var(--muted);
  display:flex;
  align-items:flex-start;
  gap:10px;
}
.service-list li::before{
  content:'✓';
  color:var(--accent-2);
  font-weight:800;
  font-size:.85rem;
  margin-top:2px;
}

/* ============================================================
   6. CONTACT
   ============================================================ */
#contact{background:var(--bg-2)}

.contact-grid{
  display:grid;
  grid-template-columns:.9fr 1.1fr;
  gap:50px;
  align-items:start;
}

.contact-info h3{
  font-size:1.6rem;
  font-weight:800;
  margin-bottom:16px;
  letter-spacing:-.02em;
}
.contact-info > p{color:var(--muted);margin-bottom:34px}

.contact-items{display:flex;flex-direction:column;gap:16px;margin-bottom:34px}

.contact-item{
  display:flex;
  align-items:center;
  gap:16px;
  padding:16px 18px;
  border-radius:14px;
  background:rgba(255,255,255,.03);
  border:1px solid var(--border);
  transition:var(--trans);
}
.contact-item:hover{
  border-color:rgba(108,92,231,.45);
  transform:translateX(6px);
  background:rgba(108,92,231,.07);
}
.contact-item .ic{
  width:44px;height:44px;
  flex-shrink:0;
  border-radius:12px;
  display:grid;
  place-items:center;
  font-size:1.15rem;
  background:linear-gradient(135deg,rgba(108,92,231,.25),rgba(0,212,255,.15));
  border:1px solid rgba(108,92,231,.25);
}
.contact-item small{
  display:block;
  font-size:.72rem;
  text-transform:uppercase;
  letter-spacing:.12em;
  color:var(--muted);
}
.contact-item span{font-size:.94rem;font-weight:600}

.socials{display:flex;gap:12px}
.social{
  width:46px;height:46px;
  border-radius:13px;
  display:grid;
  place-items:center;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--muted);
  font-weight:700;
  font-size:.82rem;
  transition:var(--trans);
}
.social:hover{
  background:var(--grad);
  color:#fff;
  border-color:transparent;
  transform:translateY(-4px);
  box-shadow:0 12px 26px rgba(108,92,231,.4);
}

/* Formulaire */
.form-card{
  padding:38px 34px;
  border-radius:var(--radius);
  background:var(--card);
  border:1px solid var(--border);
  box-shadow:var(--shadow);
}

.form-row{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:18px;
}

.field{margin-bottom:20px}
.field label{
  display:block;
  font-size:.82rem;
  font-weight:600;
  margin-bottom:8px;
  color:var(--muted);
}
.field input,
.field textarea,
.field select{
  width:100%;
  padding:13px 16px;
  border-radius:12px;
  background:rgba(255,255,255,.04);
  border:1px solid var(--border);
  color:var(--text);
  font-size:.92rem;
  transition:var(--trans);
  resize:vertical;
}
.field textarea{min-height:130px}
.field input:focus,
.field textarea:focus,
.field select:focus{
  border-color:var(--accent);
  background:rgba(108,92,231,.07);
  box-shadow:0 0 0 3px rgba(108,92,231,.15);
}
.field select option{background:#141b2b;color:var(--text)}
.field input::placeholder,
.field textarea::placeholder{color:#5c6880}

.form-card .btn{width:100%;margin-top:6px}

.form-msg{
  margin-top:16px;
  padding:13px 18px;
  border-radius:12px;
  font-size:.87rem;
  font-weight:600;
  display:none;
}
.form-msg.ok{
  display:block;
  background:rgba(46,204,113,.12);
  border:1px solid rgba(46,204,113,.35);
  color:#2ecc71;
}

/* ============================================================
   FOOTER
   ============================================================ */
footer{
  padding:38px 0;
  border-top:1px solid var(--border);
  background:var(--bg);
}
.footer-inner{
  display:flex;
  align-items:center;
  justify-content:space-between;
  gap:20px;
  flex-wrap:wrap;
  font-size:.85rem;
  color:var(--muted);
}
.footer-inner a:hover{color:var(--accent-2)}

/* Bouton retour en haut */
.to-top{
  position:fixed;
  right:26px;
  bottom:26px;
  width:48px;height:48px;
  border-radius:14px;
  border:1px solid var(--border);
  background:rgba(20,27,43,.9);
  backdrop-filter:blur(10px);
  color:var(--text);
  font-size:1.1rem;
  cursor:pointer;
  display:grid;
  place-items:center;
  opacity:0;
  visibility:hidden;
  transform:translateY(16px);
  transition:var(--trans);
  z-index:900;
}
.to-top.show{opacity:1;visibility:visible;transform:translateY(0)}
.to-top:hover{background:var(--grad);border-color:transparent}

/* ============================================================
   RESPONSIVE
   ============================================================ */
@media (max-width:980px){
  .hero-grid,
  .about-grid,
  .contact-grid{grid-template-columns:1fr;gap:48px}

  .hero-visual{order:-1;margin-bottom:10px}
  .code-card{max-width:100%}
  .hero-orb{width:260px;height:260px}

  .about-photo{max-width:340px;margin:0 auto}

  section{padding:85px 0}
}

@media (max-width:768px){
  .burger{display:flex}

  .nav-links{
    position:fixed;
    inset:0;
    flex-direction:column;
    justify-content:center;
    gap:8px;
    background:rgba(10,14,23,.98);
    backdrop-filter:blur(20px);
    transform:translateX(100%);
    transition:transform .45s cubic-bezier(.4,0,.2,1);
    padding:80px 30px;
  }
  .nav-links.open{transform:translateX(0)}
  .nav-links a{
    font-size:1.15rem;
    padding:14px 26px;
    width:100%;
    text-align:center;
  }
  .nav-cta{margin:14px 0 0;width:100%}

  .hero-stats{gap:26px}
  .stat-num{font-size:1.55rem}

  .form-row{grid-template-columns:1fr}

  .form-card{padding:28px 22px}

  .projects-grid{grid-template-columns:1fr}

  .to-top{right:16px;bottom:16px;width:44px;height:44px}
}

@media (max-width:420px){
  .container{padding:0 18px}
  .hero-actions .btn{width:100%}
  .hero-stats{justify-content:space-between;width:100%}
}
</style>
</head>

<body>

<!-- ============================================================
     NAVIGATION
     ============================================================ -->
<header id="header">
  <div class="container nav">
    <a href="#accueil" class="logo">
      <span class="logo-mark">T</span>
      <span>TOURE<span class="gradient-text"> Dibonan Yann Salomon</span></span>
    </a>

    <nav class="nav-links" id="navLinks">
      <a href="#accueil" class="active">Accueil</a>
      <a href="#presentation">Présentation</a>
      <a href="#projets">Projets</a>
      <a href="#services">Services</a>
      <a href="#contact" class="nav-cta">Me contacter</a>
    </nav>

    <button class="burger" id="burger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>


<!-- ============================================================
     1. ACCUEIL
     ============================================================ -->
<section id="accueil">
  <div class="container hero-grid">

    <div class="hero-content">
      <div class="hero-badge reveal">
        <span class="dot-live"></span>
        Disponible pour de nouveaux projets
      </div>
      @php
        $salutation = Carbon\Carbon::now()->format('H:i') <= "12:00" ? "Bonjour" : (Carbon\Carbon::now()->format('H:i') <= "18:00" ? "Bon après-midi" : "Bonsoir")
      @endphp
      <h1 class="hero-title reveal d1">
        {{ $salutation }}, je suis<br>
        <span class="gradient-text">TOURE Salomon</span>
      </h1>

      <p class="hero-sub reveal d2">
        Je suis <span class="typed" id="typed"></span>
      </p>

      <p class="hero-desc reveal d3">
        Je conçois et développe des expériences digitales performantes et sur mesure :
        sites web, applications mobiles et solutions métier. Du prototype à la mise en
        production, je vous accompagne à chaque étape de votre projet.
      </p>

      <div class="hero-actions reveal d3">
        <a href="#projets" class="btn btn-primary">
          Voir mes projets
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
        </a>
        <a href="#contact" class="btn btn-ghost">
          Demander un devis
        </a>
      </div>

      <div class="hero-stats reveal d4">
        <div>
          <div class="stat-num">Backend</div>
          <div class="stat-label">Orientation principale</div>
        </div>
        <div>
          <div class="stat-num">Laravel</div>
          <div class="stat-label">Framework principal</div>
        </div>
        <div>
          <div class="stat-num">Flutter</div>
          <div class="stat-label">Développement Mobile</div>
        </div>
      </div>
    </div>

    <div class="hero-visual reveal d2">
      <div class="hero-orb"></div>
      <div class="code-card">
        <div class="code-top">
          <i></i><i></i><i></i>
          <span>portfolio.js</span>
        </div>
        <div class="code-body">

<pre style="margin:0;font:inherit">
  <span class="c">// À propos de moi</span>
  <span class="k">const</span> <span class="n">dev</span> = {
    <span class="f">nom</span>: <span class="s">"TOURE Salomon"</span>,
    <span class="f">rôle</span>: <span class="s">"Backend Developer"</span>,
    <span class="f">stack</span>: [
      <span class="s">"PHP"</span>, <span class="s">"Laravel"</span>,
      <span class="s">"MySQL"</span>, <span class="s">"Flutter"</span>
    ],
    <span class="f">passion</span>: <span class="s">"concevoir ✨"</span>,
    <span class="f">dispo</span>: <span class="k">true</span>
  };
</pre>

        </div>
      </div>
    </div>

  </div>
</section>


<!-- ============================================================
     2. MA PRÉSENTATION + MON CV
     ============================================================ -->
<section id="presentation">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">À propos</span>
      <h2>Ma présentation <span class="gradient-text">&amp; mon CV</span></h2>
      <p>Quelques mots sur mon parcours, mes compétences et ma façon de travailler.</p>
    </div>

    <div class="about-grid">

      <!-- Photo / avatar -->
      <div class="about-photo reveal">
        <div class="about-initials">TS</div>
        <div class="about-photo-tag">
          <strong>TOURE Dibonan Yan Salomon</strong>
          <span>Développeur Backend</span>
        </div>
      </div>

      <!-- Texte -->
      <div class="about-text">

        <h3 class="reveal">Développeur passionné, orienté résultats</h3>

        <p class="reveal d1">
          Depuis plus de <strong>5 ans</strong>, je transforme des idées en produits digitaux
          fiables et élégants. J'intervients sur toute la chaîne : de la conception de
          l'interface jusqu'à l'architecture back-end et le déploiement.
        </p>

        <p class="reveal d1">
          Mon approche est simple : <strong>comprendre votre besoin</strong>, proposer une
          solution claire, livrer dans les délais et rester disponible après la mise en
          ligne. Chaque projet est unique, chaque ligne de code aussi.
        </p>

        <div class="about-info reveal d2">
          <div class="info-item"><small>Localisation</small><span>Abidjan, CI</span></div>
          <div class="info-item"><small>Formation</small><span>Licence informatique</span></div>
          <div class="info-item"><small>Spécialité</small><span>DAWN</span></div>
          <div class="info-item"><small>Orientation</small><span>Développement Backend</span></div>
        </div>

        <h4 class="skills-title reveal d2">Compétences techniques</h4>

        <div class="reveal d2">
          <div class="skill">
            <div class="skill-head"><span>PHP / Laravel</span><span>Backend</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="80"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>MySQL</span><span>BDD</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="60"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>API REST / Laravel Sanctum</span><span>Backend</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="70"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>FLutter / Dart</span><span>Mobile</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="45"></div></div>
          </div>
          <div class="skill">
            <div class="skill-head"><span>HTML / CSS / JavaScript</span><span>Frontend</span></div>
            <div class="skill-bar"><div class="skill-fill" data-width="65"></div></div>
          </div>
  <div class="skill">
    <div class="skill-head">
      <span>Git / GitHub</span>
      <span>Versionnement</span>
    </div>
    <div class="skill-bar">
      <div class="skill-fill" data-width="60"></div>
    </div>
  </div>
    <div class="skill">
    <div class="skill-head">
      <span>MERISE / Modélisation de données</span>
      <span>Conception</span>
    </div>
    <div class="skill-bar">
      <div class="skill-fill" data-width="60"></div>
    </div>
  </div>
        </div>

        <div class="about-actions reveal d3">
          <a href="cv.pdf" download class="btn btn-primary">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            Télécharger mon CV
          </a>
          <a href="#contact" class="btn btn-ghost">Discutons de votre projet</a>
        </div>

      </div>
    </div>
  </div>
</section>


<!-- ============================================================
     3. MES PROJETS RÉALISÉS
     ============================================================ -->
<section id="projets">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Portfolio</span>
      <h2>Mes projets <span class="gradient-text">réalisés</span></h2>
      <p>Une sélection de réalisations récentes, du site vitrine à l'application mobile.</p>
    </div>

    <div class="filters reveal">
      <button class="filter-btn active" data-filter="all">Tous</button>
      <button class="filter-btn" data-filter="web">Web</button>
      <button class="filter-btn" data-filter="mobile">Mobile</button>
    </div>


<div class="projects-grid" id="projectsGrid">

  <!-- Projet HomeAccess -->
  <article class="project-card reveal" data-cat="mobile web">
    <div class="project-thumb p1">🏠</div>
    <div class="project-body">
      <div class="project-cat">Application Web & Mobile</div>
      <h3>HomeAccess – Système de pointage familial</h3>
      <p>
        Conception d'un système de pointage familial permettant
        de suivre les entrées et sorties des enfants à l'aide
        de QR Codes. Développement d'une API Laravel et d'une
        application mobile Flutter.
      </p>
      <div class="tags">
        <span class="tag">Laravel</span>
        <span class="tag">Flutter</span>
        <span class="tag">MySQL</span>
        <span class="tag">API REST</span>
        <span class="tag">Sanctum</span>
      </div>
    </div>
  </article>

  <!-- Projet MarketPro -->
  <article class="project-card reveal d1" data-cat="web">
    <div class="project-thumb p4">🛍️</div>
    <div class="project-body">
      <div class="project-cat">Application Web</div>
      <h3>MarketPro – Plateforme E-commerce (Non-terminée)</h3>
      <p>
        Développement d'une plateforme e-commerce multi-vendeurs
        permettant la gestion des boutiques, des abonnements,
        des rôles utilisateurs et des fonctionnalités
        d'administration.
      </p>
      <div class="tags">
        <span class="tag">Laravel</span>
        <span class="tag">PHP</span>
        <span class="tag">MySQL</span>
        <span class="tag">Bootstrap</span>
      </div>
      <a href="https://github.com/toureyann435-svg/MarketPro" class="project-link">Voir le projet →</a>
    </div>
  </article>

  <!-- Projet WhatsApp -->
  <article class="project-card reveal d2" data-cat="web">
    <div class="project-thumb p2">💬</div>
    <div class="project-body">
      <div class="project-cat">Application Web</div>
      <h3>App Chat API – Messagerie</h3>
      <p>
        Développement d'une application de messagerie avec
        gestion des conversations, messages, contacts,
        indicateurs de lecture et fonctionnalités de
        communication entre utilisateurs.
      </p>
      <div class="tags">
        <span class="tag">Laravel</span>
        <span class="tag">MySQL</span>
        <span class="tag">JavaScript</span>
        <span class="tag">Broadcasting</span>
      </div>
      <a href="https://github.com/toureyann435-svg/App_Chat" class="project-link">Voir le projet →</a>
    </div>
  </article>

  <!-- Projet rendez-vous médicaux -->
  <article class="project-card reveal" data-cat="web">
    <div class="project-thumb p3">🏥</div>
    <div class="project-body">
      <div class="project-cat">Application Web</div>
      <h3>Plateforme de rendez-vous médicaux</h3>
      <p>
        Conception et réalisation d'une plateforme web
        de gestion des rendez-vous en ligne pour
        un cabinet médical, avec modélisation MERISE
        et développement sous Laravel.
      </p>
      <div class="tags">
        <span class="tag">Laravel</span>
        <span class="tag">PHP</span>
        <span class="tag">MySQL</span>
        <span class="tag">MERISE</span>
      </div>
      <a href="https://github.com/ALLOUAN/plateforme-rendez-vous-medicaux" class="project-link">Voir le projet →</a>
    </div>
  </article>

</div>

  </div>
</section>


<!-- ============================================================
     4. MES SERVICES
     ============================================================ -->

<section id="services">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Prestations</span>
      <h2>Mes <span class="gradient-text">services</span></h2>
      <p>Des solutions backend fiables pour développer, connecter et améliorer vos applications web.</p>
    </div>

    <div class="services-grid">

      <div class="service-card reveal">
        <div class="service-icon">⚙️</div>
        <h3>Développement Backend</h3>
        <p>Développement de fonctionnalités serveur et d'applications web avec PHP et Laravel.</p>
        <ul class="service-list">
          <li>Développement Laravel</li>
          <li>Gestion des utilisateurs & authentification</li>
          <li>Gestion des rôles & permissions</li>
          <li>Développement de fonctionnalités métier</li>
        </ul>
      </div>

      <div class="service-card reveal d1">
        <div class="service-icon">🔗</div>
        <h3>Conception d'API REST</h3>
        <p>Création d'API permettant aux applications de communiquer et d'échanger des données.</p>
        <ul class="service-list">
          <li>Création d'API avec Laravel</li>
          <li>Authentification API avec Sanctum</li>
          <li>Gestion des requêtes & réponses JSON</li>
          <li>Intégration d'API existantes</li>
        </ul>
      </div>

      <div class="service-card reveal d2">
        <div class="service-icon">🗄️</div>
        <h3>Bases de données</h3>
        <p>Conception et gestion de bases de données adaptées aux besoins des applications.</p>
        <ul class="service-list">
          <li>Conception de bases de données</li>
          <li>Modélisation MERISE</li>
          <li>Gestion des relations SQL</li>
          <li>MySQL & optimisation des requêtes</li>
        </ul>
      </div>

      <div class="service-card reveal">
        <div class="service-icon">🛠️</div>
        <h3>Maintenance & Support</h3>
        <p>Assistance technique pour corriger, maintenir et améliorer des applications existantes.</p>
        <ul class="service-list">
          <li>Correction de bugs</li>
          <li>Maintenance d'applications Laravel</li>
          <li>Amélioration de fonctionnalités</li>
          <li>Assistance technique & débogage</li>
        </ul>
      </div>

    </div>
  </div>
</section>



<!-- ============================================================
     6. CONTACT
     ============================================================ -->
<section id="contact">
  <div class="container">

    <div class="section-head reveal">
      <span class="section-label">Contact</span>
      <h2>Travaillons <span class="gradient-text">ensemble</span></h2>
      <p>Un projet en tête ? Écrivez-moi et recevez une réponse sous 24 h.</p>
    </div>

    <div class="contact-grid">

      <div class="contact-info reveal">
        <h3>Restons en contact</h3>
        <p>
          Que ce soit pour une application web, une API REST, une base de données
          ou une demande de maintenance, ma boîte mail est toujours ouverte.
        </p>

        <div class="contact-items">
          <a href="mailto:touredibonan1@gmail.com" class="contact-item">
            <span class="ic">✉️</span>
            <span><small>Email</small><span>touredibonan1@gmail.com</span></span>
          </a>
          <a href="tel:+2250778735534" class="contact-item">
            <span class="ic">📞</span>
            <span><small>Téléphone</small><span>+225 07 78 73 55 34</span></span>
          </a>
          <div class="contact-item">
            <span class="ic">📍</span>
            <span><small>Localisation</small><span>Abidjan, Côte d'Ivoire</span></span>
          </div>
        </div>


<div class="socials">
  <a href="https://github.com/toureyann435-svg" class="social" aria-label="GitHub" target="_blank" rel="noopener noreferrer">
    <i class="fa-brands fa-github"></i>
  </a>

  <a href="https://linkedin.com/" class="social" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer">
    <i class="fa-brands fa-linkedin-in"></i>
  </a>

  <a href="https://wa.me/2250778735534" class="social" aria-label="WhatsApp" target="_blank" rel="noopener noreferrer">
    <i class="fa-brands fa-whatsapp"></i>
  </a>
</div>

      </div>

      <form class="form-card reveal d1" id="contactForm" novalidate>
        <div class="form-row">
          <div class="field">
            <label for="nom">Nom complet *</label>
            <input type="text" id="nom" name="nom" placeholder="Jean Dupont" required>
          </div>
          <div class="field">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" placeholder="jean@exemple.com" required>
          </div>
        </div>

        <div class="form-row">
          <div class="field">
            <label for="type">Type de projet</label>
            <select id="type" name="type">
              <option value="Développement Backend">Développement Backend</option>
              <option value="API REST">API REST</option>
              <option value="Base de données">Base de données</option>
              <option value="Maintenance">Maintenance / Support</option>
              <option value="Autre">Autre</option>
            </select>
          </div>
        </div>

        <div class="field">
          <label for="message">Votre message *</label>
          <textarea id="message" name="message" placeholder="Décrivez votre projet en quelques lignes..." required></textarea>
        </div>

        <button type="submit" class="btn btn-primary">
          Envoyer le message
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>

        <div class="form-msg" id="formMsg"></div>
      </form>

    </div>
  </div>
</section>


<!-- ============================================================
     FOOTER
     ============================================================ -->
<footer>
  <div class="container footer-inner">
    <p>© <span id="year"></span> TOURE Salomon — Tous droits réservés.</p>
    <p>Conçu &amp; développé avec <span style="color:#ff6b9d">♥</span> en HTML, CSS &amp; JavaScript.</p>
  </div>
</footer>

<button class="to-top" id="toTop" aria-label="Retour en haut">↑</button>


<script>
/* ============================================================
   1. NAVIGATION — header, burger, liens actifs
   ============================================================ */
const header = document.getElementById('header');
const burger = document.getElementById('burger');
const navLinks = document.getElementById('navLinks');
const toTop = document.getElementById('toTop');

// Header au scroll + bouton retour en haut
window.addEventListener('scroll', () => {
  const y = window.scrollY;
  header.classList.toggle('scrolled', y > 40);
  toTop.classList.toggle('show', y > 500);
});

// Menu mobile
burger.addEventListener('click', () => {
  burger.classList.toggle('open');
  navLinks.classList.toggle('open');
  document.body.style.overflow = navLinks.classList.contains('open') ? 'hidden' : '';
});

// Fermer le menu au clic sur un lien
navLinks.querySelectorAll('a').forEach(link => {
  link.addEventListener('click', () => {
    burger.classList.remove('open');
    navLinks.classList.remove('open');
    document.body.style.overflow = '';
  });
});

// Retour en haut
toTop.addEventListener('click', () => {
  window.scrollTo({ top: 0, behavior: 'smooth' });
});

// Lien actif selon la section visible
const sections = document.querySelectorAll('section[id]');
const menuLinks = navLinks.querySelectorAll('a:not(.nav-cta)');

const navObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const id = entry.target.id;
      menuLinks.forEach(l => {
        l.classList.toggle('active', l.getAttribute('href') === '#' + id);
      });
    }
  });
}, { rootMargin: '-45% 0px -50% 0px' });

sections.forEach(s => navObserver.observe(s));


/* ============================================================
   2. EFFET MACHINE À ÉCRIRE (Hero)
   ============================================================ */
const typedEl = document.getElementById('typed');

const words = [
  'Développeur Backend Laravel',
  'Développeur PHP',
  'Concepteur d\'API REST',
  'Développeur d\'applications web',
  'Développeur mobile Flutter'
];

let wIndex = 0, cIndex = 0, deleting = false;

function typeLoop() {
  const current = words[wIndex];

  if (!deleting) {
    typedEl.textContent = current.slice(0, ++cIndex);
    if (cIndex === current.length) {
      deleting = true;
      setTimeout(typeLoop, 1800);
      return;
    }
  } else {
    typedEl.textContent = current.slice(0, --cIndex);
    if (cIndex === 0) {
      deleting = false;
      wIndex = (wIndex + 1) % words.length;
    }
  }
  setTimeout(typeLoop, deleting ? 45 : 95);
}
typeLoop();


/* ============================================================
   3. APPARITION AU SCROLL + BARRES DE COMPÉTENCES + COMPTEURS
   ============================================================ */
const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('visible');
      revealObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

function observeReveals() {
  document.querySelectorAll('.reveal:not(.visible)').forEach(el => revealObserver.observe(el));
}
observeReveals();

// Barres de compétences
const skillObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const bar = entry.target;
      bar.style.width = bar.dataset.width + '%';
      skillObserver.unobserve(bar);
    }
  });
}, { threshold: 0.4 });

document.querySelectorAll('.skill-fill').forEach(bar => skillObserver.observe(bar));

// Compteurs animés
const counterObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (!entry.isIntersecting) return;
    const el = entry.target;
    const target = parseInt(el.dataset.count, 10);
    const duration = 1600;
    const start = performance.now();

    function update(now) {
      const progress = Math.min((now - start) / duration, 1);
      // easeOutCubic
      const eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.floor(eased * target) + (progress === 1 ? '+' : '');
      if (progress < 1) requestAnimationFrame(update);
    }
    requestAnimationFrame(update);
    counterObserver.unobserve(el);
  });
}, { threshold: 0.5 });

document.querySelectorAll('[data-count]').forEach(el => counterObserver.observe(el));


/* ============================================================
   4. FILTRES DES PROJETS
   ============================================================ */
const filterBtns = document.querySelectorAll('.filter-btn');
const projectCards = document.querySelectorAll('.project-card');

filterBtns.forEach(btn => {
  btn.addEventListener('click', () => {
    filterBtns.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    const filter = btn.dataset.filter;

    projectCards.forEach(card => {
      const cats = card.dataset.cat.split(' ');
      const match = filter === 'all' || cats.includes(filter);
      card.classList.toggle('hide', !match);

      // Relance l'animation d'apparition
      if (match) {
        card.style.animation = 'none';
        void card.offsetWidth;
        card.style.animation = '';
      }
    });
  });
});


/* ============================================================
   6. FORMULAIRE DE CONTACT
   ============================================================ */
const contactForm = document.getElementById('contactForm');
const formMsg = document.getElementById('formMsg');

contactForm.addEventListener('submit', (e) => {
  e.preventDefault();

  const nom = contactForm.nom.value.trim();
  const email = contactForm.email.value.trim();
  const message = contactForm.message.value.trim();
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  if (!nom || !email || !message) {
    formMsg.className = 'form-msg ok';
    formMsg.style.background = 'rgba(255,107,157,.12)';
    formMsg.style.borderColor = 'rgba(255,107,157,.35)';
    formMsg.style.color = '#ff6b9d';
    formMsg.textContent = '⚠️ Merci de remplir tous les champs obligatoires.';
    return;
  }

  if (!emailRegex.test(email)) {
    formMsg.className = 'form-msg ok';
    formMsg.style.background = 'rgba(255,107,157,.12)';
    formMsg.style.borderColor = 'rgba(255,107,157,.35)';
    formMsg.style.color = '#ff6b9d';
    formMsg.textContent = '⚠️ Veuillez saisir une adresse email valide.';
    return;
  }

  // Simulation d'envoi (à remplacer par un fetch vers votre backend / Formspree)
  formMsg.className = 'form-msg ok';
  formMsg.style.background = 'rgba(46,204,113,.12)';
  formMsg.style.borderColor = 'rgba(46,204,113,.35)';
  formMsg.style.color = '#2ecc71';
  formMsg.textContent = `✅ Merci ${nom} ! Votre message a bien été envoyé. Je vous réponds sous 24 h.`;

  contactForm.reset();

  setTimeout(() => {
    formMsg.className = 'form-msg';
    formMsg.textContent = '';
  }, 6000);
});


/* ============================================================
   7. ANNÉE DYNAMIQUE DANS LE FOOTER
   ============================================================ */
document.getElementById('year').textContent = new Date().getFullYear();
</script>

</body>
</html>