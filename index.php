<?php
require __DIR__ . '/koneksi.php';
$portfolioItems = $koneksi->query('SELECT id, foto, foto_data, foto_mime, kategori, deskripsi FROM konten ORDER BY id DESC')->fetchAll();
$gameCount = count(array_filter($portfolioItems, static fn (array $item): bool => $item['kategori'] === 'Game'));
$certificateCount = count(array_filter($portfolioItems, static fn (array $item): bool => $item['kategori'] === 'Certificate'));
$trainingCount = count(array_filter($portfolioItems, static fn (array $item): bool => $item['kategori'] === 'Training'));
$yearsExperience = max(0, (int) date('Y') - 2024);
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Asanagi Umi</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="preconnect" href="https://api.fontshare.com" crossorigin>

<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Geist:wght@400;500;600;700&display=swap">

<style>
*,*::before,*::after{
  box-sizing:border-box;
  margin:0;
  padding:0;
  -webkit-font-smoothing:antialiased;
  -moz-osx-font-smoothing:grayscale;
}

html{
  scroll-behavior:smooth;
  scroll-padding-top:110px;
}

html,body{
  width:100%;
  min-height:100vh;
  overflow-x:hidden;
  max-width:100%;
}

body{
  font-family:var(--gesso-font-body,system-ui),sans-serif;
  color:var(--gesso-fg,#0a0a0a);
  background:var(--gesso-canvas,#ffffff);
  line-height:1.4;
}

img,svg,video{
  display:block;
  max-width:100%;
}

button{
  font:inherit;
  color:inherit;
  background:none;
  border:none;
  cursor:pointer;
}

a{
  color:inherit;
  text-decoration:none;
}

h1,h2,h3{
  text-wrap:balance;
}

p,li,figcaption,blockquote{
  text-wrap:pretty;
}

:root{
  --gesso-canvas:#E2E6F0;
  --gesso-surface:#F0F2F8;
  --gesso-surface-elevated:#F8F9FD;
  --gesso-surface-recessed:#CDD5E7;
  --gesso-surface-blue:#3F4D80;
  --gesso-fg:#1B2340;
  --gesso-fg-muted:#4A5671;
  --gesso-divider:rgba(41,52,87,0.16);
  --gesso-accent:#3D5AFE;
  --gesso-accent-2:#7745F4;
  --gesso-accent-text:#3349A6;
  --gesso-on-accent:#FFFFFF;
  --gesso-primary:var(--gesso-accent);
  --gesso-secondary:var(--gesso-fg-muted);

  --gesso-font-display:"Source Serif 4",system-ui,-apple-system,sans-serif;
  --gesso-font-body:"Switzer",system-ui,-apple-system,sans-serif;

  --gesso-radius-sm:4px;
  --gesso-radius-md:8px;
  --gesso-radius-lg:12px;
  --gesso-radius-full:9999px;

  --gesso-shadow-sm:0 2px 8px rgba(30,42,78,0.08);
  --gesso-shadow-md:0 8px 24px rgba(30,42,78,0.12);
  --gesso-shadow-lg:0 14px 40px rgba(30,42,78,0.18);

  --gesso-on-image:#FFFFFF;
  --gesso-scrim:rgba(10,11,16,0.72);

  --gesso-duration-fast:160ms;
  --gesso-easing-default:cubic-bezier(.2,.7,.3,1);
}

*{
  min-width:0;
}

body{
  background:var(--gesso-canvas);
  color:var(--gesso-fg);
  font-family:var(--gesso-font-body);
  display:flex;
  flex-direction:column;
  gap:0;
}

h1,h2,h3,.display,.stat{
  font-family:var(--gesso-font-display);
  font-weight:600;
}

.wrap{
  max-width:1280px;
  margin-inline:auto;
  padding-inline:clamp(20px,5vw,64px);
  width:100%;
}

/* NAV */

.nav{
  position:fixed;
  top:16px;
  left:0;
  right:0;
  z-index:100;

  display:flex;
  align-items:center;
  justify-content:space-between;

  margin:0 clamp(20px,5vw,64px);
  padding:14px 20px;

  background:rgba(19,24,44,0.94);
  backdrop-filter:blur(18px) saturate(140%);
  -webkit-backdrop-filter:blur(18px) saturate(140%);

  border:1px solid rgba(255,255,255,0.14);
  border-radius:var(--gesso-radius-full);

  box-shadow:0 8px 30px rgba(23,31,60,0.22);

  transition:
    background var(--gesso-duration-fast) var(--gesso-easing-default),
    padding var(--gesso-duration-fast) var(--gesso-easing-default);
}

.nav.is-scrolled{
  background:rgba(19,24,44,0.98);
  padding-block:12px;
}

.nav-brand{
  display:flex;
  align-items:center;
  gap:12px;
  color:#fff;
  font-weight:600;
  font-size:15px;
  letter-spacing:0.02em;
}

.nav-brand .dot{
  width:8px;
  height:8px;
  border-radius:50%;
  background:var(--gesso-accent);
}

.nav-links{
  position:relative;
  display:flex;
  align-items:center;
  gap:clamp(16px,3vw,36px);
  flex-wrap:wrap;
}

.nav-links a{
  position:relative;
  font-size:14px;
  color:rgba(255,255,255,0.72);
  transition:color var(--gesso-duration-fast) var(--gesso-easing-default);
  padding:8px 2px;
}

.nav-links a.is-active{
  color:#fff;
}

.nav-links a:hover{
  color:#fff;
}

.nav-links a:focus-visible{
  outline:2px solid #fff;
  outline-offset:2px;
}

.nav-indicator{
  position:absolute;
  bottom:2px;
  height:2px;
  border-radius:var(--gesso-radius-full);
  background:var(--gesso-accent);

  left:0;
  width:0;
  opacity:0;

  transition:
    left 320ms var(--gesso-easing-default),
    width 320ms var(--gesso-easing-default),
    opacity 200ms var(--gesso-easing-default);

  pointer-events:none;
}

.nav-indicator.is-visible{
  opacity:1;
}

.nav-cta{
  display:inline-flex;
  align-items:center;
  gap:8px;

  background:var(--gesso-accent);
  color:var(--gesso-on-accent);

  padding:12px 24px;
  border-radius:var(--gesso-radius-full);

  font-size:14px;
  font-weight:600;

  transition:
    filter var(--gesso-duration-fast) var(--gesso-easing-default),
    transform 80ms var(--gesso-easing-default);
}

.nav-cta:hover{
  filter:brightness(0.92);
}

.nav-cta:active{
  transform:translateY(1px) scale(0.98);
}

.nav-cta:focus-visible{
  outline:2px solid #fff;
  outline-offset:2px;
}

/* HERO */

.hero{
  position:relative;
  height:min(88vh,760px);

  display:flex;
  flex-direction:column;
  justify-content:flex-end;

  padding:clamp(48px,8vw,96px) 0 clamp(64px,9vw,112px);

  margin-top:0;
  overflow:hidden;
}

/* VIDEO BACKGROUND */

.hero>video,
.hero>img{
  position:absolute;
  inset:0;

  width:100%;
  height:100%;

  object-fit:cover;

  z-index:0;
}

.hero::after{
  content:'';
  position:absolute;
  inset:0;
  pointer-events:none;
  z-index:1;

  background:
    linear-gradient(
      to top,
      var(--gesso-scrim) 0%,
      rgba(10,11,10,0.25) 45%,
      rgba(10,11,10,0.05) 70%
    );
}

.hero-content{
  position:relative;
  z-index:2;
  color:var(--gesso-on-image);

  display:flex;
  flex-direction:column;
  align-items:flex-end;
  text-align:right;
  margin-left:auto;
}

.hero-eyebrow{
  font-size:13px;
  letter-spacing:0.08em;
  text-transform:uppercase;
  color:#C3CCFF;
  font-weight:600;
  margin-bottom:16px;
}

.hero-title{
  font-size:clamp(30px,7vw,84px);
  line-height:clamp(34px,7.4vw,88px);
  font-weight:600;
  color:var(--gesso-on-image);
  max-width:14ch;
  overflow-wrap:break-word;
  margin-left:auto;
}

.hero-sub{
  font-size:clamp(16px,1.6vw,20px);
  color:rgba(255,255,255,0.82);
  max-width:44ch;
  margin-top:20px;
  margin-left:auto;
  font-family:var(--gesso-font-body);
}

.hero-actions{
  display:flex;
  gap:16px;
  margin-top:32px;
  flex-wrap:wrap;
  justify-content:flex-end;
}

.btn-primary{
  display:inline-flex;
  align-items:center;
  gap:8px;

  background:var(--gesso-accent);
  color:var(--gesso-on-accent);

  padding:16px 28px;
  border-radius:var(--gesso-radius-full);

  font-weight:600;
  font-size:15px;

  transition:
    filter var(--gesso-duration-fast) var(--gesso-easing-default),
    transform 80ms var(--gesso-easing-default);
}

.btn-primary:hover{
  filter:brightness(0.92);
}

.btn-primary:active{
  transform:translateY(1px) scale(0.98);
}

.btn-primary:focus-visible{
  outline:2px solid #fff;
  outline-offset:2px;
}

.btn-ghost{
  display:inline-flex;
  align-items:center;
  gap:8px;

  background:rgba(255,255,255,0.08);
  color:#fff;

  padding:16px 28px;
  border-radius:var(--gesso-radius-full);

  font-weight:600;
  font-size:15px;

  transition:
    background var(--gesso-duration-fast) var(--gesso-easing-default);
}

.btn-ghost:hover{
  background:rgba(255,255,255,0.14);
}

.btn-ghost:focus-visible{
  outline:2px solid #fff;
  outline-offset:2px;
}

/* CREDENTIAL RING */

.cred-ring-wrap{
  position:absolute;
  top:clamp(24px,4vw,56px);
  right:clamp(20px,5vw,64px);
  z-index:2;

  display:flex;
  align-items:center;
  gap:16px;
}

.cred-ring{
  width:96px;
  height:96px;
  --p:0.82;
}

.cred-ring circle{
  transform-origin:48px 48px;
}

.cred-ring .track{
  stroke:rgba(255,255,255,0.12);
}

.cred-ring .fill{
  stroke:var(--gesso-accent);
  stroke-dasharray:263.9;
  stroke-dashoffset:calc(263.9 * (1 - var(--p)));
}

.cred-ring .dot-g{
  transform:rotate(calc(var(--p) * 360deg));
  transform-origin:48px 48px;
}

.cred-ring text{
  font-family:var(--gesso-font-display);
  font-weight:600;
  fill:#fff;
}

.cred-ring-label{
  color:rgba(255,255,255,0.78);
  font-size:12px;
  line-height:1.4;
  max-width:14ch;
}

.cred-ring-label b{
  display:block;
  color:#fff;
  font-size:14px;
  font-weight:600;
}

/* SECTIONS */

section{
  padding:clamp(64px,9vw,112px) 0;
}

.section-head{
  margin-bottom:clamp(32px,5vw,56px);

  display:flex;
  align-items:flex-end;
  justify-content:space-between;

  gap:24px;
  flex-wrap:wrap;
}

.eyebrow-label{
  font-size:12px;
  letter-spacing:0.08em;
  text-transform:uppercase;
  color:var(--gesso-accent-text);
  font-weight:600;
  margin-bottom:12px;
}

.section-title{
  font-size:clamp(26px,3.4vw,42px);
  line-height:clamp(30px,3.6vw,46px);
  color:var(--gesso-fg);
  max-width:20ch;
  overflow-wrap:break-word;
}

.section-desc{
  color:var(--gesso-fg-muted);
  font-size:15px;
  max-width:52ch;
  margin-top:12px;
}

/* GALLERY */

.gallery-grid{
  display:grid;
  grid-template-columns:repeat(3,minmax(0,1fr));
  gap:clamp(16px,2.4vw,28px);
  align-items:stretch;
}

.gallery-card{
  background:var(--gesso-surface);
  border:1px solid rgba(41,52,87,0.12);
  border-radius:var(--gesso-radius-md);
  overflow:hidden;
  min-width:0;

  display:flex;
  flex-direction:column;

  transition:
    background var(--gesso-duration-fast) var(--gesso-easing-default),
    transform 320ms var(--gesso-easing-default),
    box-shadow 320ms var(--gesso-easing-default),
    opacity 600ms var(--gesso-easing-default);

  opacity:0;
  transform:translateY(28px);
}

.gallery-card.is-visible{
  opacity:1;
  transform:translateY(0);
}

.gallery-card:hover{
  background:var(--gesso-surface-elevated);
  transform:translateY(-6px);
  box-shadow:0 18px 36px rgba(30,42,78,0.18);
}

.gallery-card.is-hidden{
  display:none;
}

.gallery-card.is-feature{
  grid-column:span 2;
}

.gallery-media{
  width:100%;
  aspect-ratio:16/10;
  overflow:hidden;
  background:var(--gesso-surface-recessed);
}

.gallery-card.is-feature .gallery-media{
  aspect-ratio:1/1;
}

.gallery-media img{
  width:100%;
  height:100%;
  object-fit:contain;
  background:#f7f7f5;
  transition:transform 500ms var(--gesso-easing-default);
}

.gallery-body{
  min-height:154px;
  padding:18px 20px 20px;
  display:flex;
  flex-direction:column;
  gap:8px;
}

.gallery-file-placeholder{
  width:100%;
  height:100%;
  display:flex;
  align-items:center;
  justify-content:center;
  color:var(--gesso-fg-muted);
  font-size:18px;
  font-weight:700;
  text-transform:uppercase;
}

.gallery-card:hover .gallery-media img{
  transform:scale(1.06);
}

.gallery-card[data-preview-src]{
  cursor:pointer;
}

.gallery-preview-modal{
  position:fixed;
  inset:0;
  z-index:200;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:24px;
  background:rgba(0,0,0,0.82);
  opacity:0;
  visibility:hidden;
  transition:opacity 180ms ease, visibility 180ms ease;
}

.gallery-preview-modal.is-open{
  opacity:1;
  visibility:visible;
}

.gallery-preview-dialog{
  position:relative;
  display:grid;
  grid-template-columns:minmax(0,1.65fr) minmax(240px,0.85fr);
  align-items:center;
  gap:24px;
  width:min(1100px, 100%);
  max-height:calc(100vh - 48px);
  overflow:auto;
  background:var(--gesso-surface);
  box-shadow:var(--gesso-shadow-lg);
  border-radius:var(--gesso-radius-lg);
  padding:24px;
  transform:translateY(12px) scale(0.98);
  transition:transform 180ms ease;
}

.gallery-preview-modal.is-open .gallery-preview-dialog{
  transform:translateY(0) scale(1);
}

.gallery-preview-close{
  position:absolute;
  top:12px;
  right:12px;
  z-index:1;
  width:40px;
  height:40px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius:50%;
  background:rgba(0,0,0,0.68);
  color:var(--gesso-fg);
}

.gallery-preview-close:hover{background:rgba(0,0,0,0.9);}
.gallery-preview-close svg{width:20px;height:20px;}

.gallery-preview-image{
  width:100%;
  max-height:calc(100vh - 96px);
  object-fit:contain;
  border-radius:var(--gesso-radius-md);
  background:var(--gesso-surface-recessed);
}

.gallery-preview-copy{
  min-width:0;
  align-self:center;
  padding:40px 24px 24px 0;
  overflow-wrap:anywhere;
}
.gallery-preview-copy .gallery-tag{display:block;margin-bottom:8px;}
.gallery-preview-copy h2{
  font-family:var(--gesso-font-display);
  font-size:clamp(22px,3vw,32px);
  color:var(--gesso-fg);
  overflow-wrap:anywhere;
}
.gallery-preview-copy p{
  margin-top:8px;
  color:var(--gesso-fg-muted);
  white-space:pre-line;
  overflow-wrap:anywhere;
}

body.modal-open{overflow:hidden;}

@media (max-width:760px){
  .gallery-preview-dialog{
    grid-template-columns:minmax(0,1fr);
    gap:0;
    padding:16px;
  }

  .gallery-preview-image{
    max-height:55vh;
  }

  .gallery-preview-copy{
    padding:18px 4px 4px;
  }
}

.gallery-body{
  min-height:154px;
  padding:18px 20px 20px;
  display:flex;
  flex-direction:column;
  gap:8px;
}

.gallery-tag{
  font-size:11px;
  letter-spacing:0.06em;
  text-transform:uppercase;
  color:var(--gesso-accent-text);
  font-weight:600;
}

.gallery-name{
  font-family:var(--gesso-font-display);
  font-size:clamp(17px,1.5vw,21px);
  line-height:1.22;
  font-weight:600;
  color:var(--gesso-fg);
  overflow-wrap:anywhere;
  display:-webkit-box;
  -webkit-box-orient:vertical;
  -webkit-line-clamp:3;
  overflow:hidden;
}

.gallery-meta{
  font-size:13px;
  color:var(--gesso-fg-muted);
  line-height:1.5;
  display:-webkit-box;
  -webkit-box-orient:vertical;
  -webkit-line-clamp:3;
  overflow:hidden;
}

/* FILTER */

.filter-row{
  display:inline-flex;
  background:var(--gesso-surface-recessed);
  border-radius:var(--gesso-radius-full);
  padding:4px;
  gap:4px;
}

.filter-pill{
  padding:8px 20px;
  border-radius:var(--gesso-radius-full);

  font-size:13px;
  font-weight:600;

  color:var(--gesso-fg-muted);
  background:transparent;
  position:relative;

  transition:
    background var(--gesso-duration-fast) var(--gesso-easing-default),
    color var(--gesso-duration-fast) var(--gesso-easing-default);
}

.filter-pill:hover{
  color:var(--gesso-fg);
}

.filter-pill:focus-visible{
  outline:2px solid var(--gesso-fg);
  outline-offset:2px;
}

.filter-pill[aria-selected="true"]{
  background:var(--gesso-accent);
  color:var(--gesso-on-accent);
}

/* ABOUT */

.about-section{
  background:var(--gesso-surface-blue);
  border-radius:var(--gesso-radius-lg);
  border:1px solid var(--gesso-divider);
  box-shadow:var(--gesso-shadow-md);
}

.about-inner{
  padding:clamp(40px,6vw,72px) clamp(24px,5vw,64px);

  display:grid;
  grid-template-columns:
    repeat(auto-fit,minmax(min(100%,360px),1fr));

  gap:clamp(32px,5vw,56px);
  align-items:center;
}

.about-portrait{
  width:100%;
  aspect-ratio:1/1;
  border-radius:var(--gesso-radius-lg);
  overflow:hidden;
  opacity:0;
  transform:translateX(-24px);
  transition:
    opacity 700ms var(--gesso-easing-default),
    transform 700ms var(--gesso-easing-default);
}

.about-portrait.is-visible{
  opacity:1;
  transform:translateX(0);
}

.about-portrait img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.about-copy{
  opacity:0;
  transform:translateX(24px);
  transition:
    opacity 700ms var(--gesso-easing-default) 100ms,
    transform 700ms var(--gesso-easing-default) 100ms;
}

.about-copy.is-visible{
  opacity:1;
  transform:translateX(0);
}

.about-copy p{
  color:rgba(255,255,255,0.84);
  font-size:15px;
  line-height:1.7;
  margin-top:16px;
}

.about-copy p:first-of-type{
  margin-top:20px;
}

.about-section .eyebrow-label,
.about-section .stat-cell .stat-label{
  color:#D5DCFF;
}

.about-copy .section-title,
.about-section .stat-cell .stat-num{
  color:#fff;
}

.stat-row{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(100px,1fr));
  gap:20px;
  margin-top:28px;
}

.stat-cell .stat-num{
  font-family:var(--gesso-font-display);
  font-size:32px;
  font-weight:600;
  color:var(--gesso-fg);
}

.stat-cell .stat-label{
  font-size:12px;
  letter-spacing:0.05em;
  text-transform:uppercase;
  color:var(--gesso-accent-text);
  margin-top:4px;
}

/* CONTACT */

.contact-band{
  background:linear-gradient(135deg,var(--gesso-surface-blue),#51407E);
  border-radius:var(--gesso-radius-lg);
  border:1px solid var(--gesso-divider);

  text-align:center;

  padding:
    clamp(48px,7vw,88px)
    clamp(24px,5vw,56px);

  opacity:0;
  transform:translateY(28px);
  transition:
    opacity 700ms var(--gesso-easing-default),
    transform 700ms var(--gesso-easing-default);
}

.contact-band .btn-ghost{
  color:#fff;
  background:rgba(255,255,255,0.10);
  border:1px solid rgba(255,255,255,0.20);
}

.contact-band .btn-ghost:hover{
  background:rgba(255,255,255,0.16);
}

.contact-band.is-visible{
  opacity:1;
  transform:translateY(0);
}

.contact-title{
  font-size:clamp(26px,3.6vw,44px);
  line-height:clamp(30px,3.8vw,48px);
  max-width:20ch;
  margin-inline:auto;
  color:#fff;
}

.contact-desc{
  color:rgba(255,255,255,0.84);
  margin-top:16px;
  max-width:48ch;
  margin-inline:auto;
}

.contact-actions{
  display:flex;
  justify-content:center;
  gap:16px;
  margin-top:28px;
  flex-wrap:wrap;
}

/* FOOTER */

footer{
  padding:40px 0 56px;
}

.footer-row{
  display:flex;
  justify-content:space-between;
  align-items:center;

  gap:16px;
  flex-wrap:wrap;

  border-top:1px solid var(--gesso-divider);
  padding-top:24px;
}

.footer-row span{
  font-size:13px;
  color:var(--gesso-fg-muted);
}

.footer-links{
  display:flex;
  gap:20px;
  flex-wrap:wrap;
}

.footer-links a{
  font-size:13px;
  color:var(--gesso-fg-muted);

  transition:
    color var(--gesso-duration-fast) var(--gesso-easing-default);
}

.footer-links a:hover{
  color:var(--gesso-fg);
}

.footer-links a:focus-visible{
  outline:2px solid var(--gesso-fg);
  outline-offset:2px;
}

/* ANIMATION */

@keyframes gesso-reveal-rise{
  from{
    opacity:0;
    transform:translateY(14px);
  }

  to{
    opacity:1;
    transform:translateY(0);
  }
}

.gesso-moment-reveal{
  animation:
    gesso-reveal-rise
    600ms
    var(--gesso-easing-default)
    both;
}

@keyframes gesso-arc-draw{
  from{
    stroke-dashoffset:263.9;
  }

  to{
    stroke-dashoffset:calc(263.9 * (1 - var(--p)));
  }
}

.cred-ring .fill{
  animation:
    gesso-arc-draw
    1100ms
    var(--gesso-easing-default)
    200ms
    both;
}

@keyframes gesso-float{
  0%,100%{
    transform:translateY(0);
  }
  50%{
    transform:translateY(-8px);
  }
}

/* RESPONSIVE */

@media (prefers-reduced-motion:reduce){
  html{
    scroll-behavior:auto;
  }

  *,
  *::before,
  *::after{
    animation-duration:0.01ms !important;
    animation-iteration-count:1 !important;
    transition-duration:0.01ms !important;
  }

  .gallery-card,
  .about-portrait,
  .about-copy,
  .contact-band{
    opacity:1 !important;
    transform:none !important;
  }
}

@media (max-width:1024px){
  .gallery-grid{
    grid-template-columns:repeat(2,minmax(0,1fr));
  }
}

@media (max-width:900px){
  .gallery-card.is-feature{
    grid-column:span 1;
  }
}

@media (max-width:640px){

  .gallery-grid{
    grid-template-columns:1fr;
  }

  .filter-row{
    width:100%;
    overflow-x:auto;
    justify-content:flex-start;
  }

  .filter-pill{
    flex:0 0 auto;
  }

  section{
    padding:48px 0;
  }

  .hero{
    height:640px;
    margin-top:0;
  }

  .about-inner{
    padding:32px 20px;
  }

  .nav{
    top:12px;
    margin:0 16px;
    padding:12px 16px;
  }

  .nav-links{
    display:none;
  }

  .cred-ring-wrap{
    position:static;
    margin-top:28px;
  }

  .hero-content{
    align-items:flex-start;
    text-align:left;
    margin-left:0;
  }

  .hero-title,
  .hero-sub{
    margin-left:0;
  }

  .hero-actions{
    justify-content:flex-start;
  }
}

/* Portfolio refresh */
:root{
  --gesso-canvas:#091322;
  --gesso-surface:#121F34;
  --gesso-surface-elevated:#1A2942;
  --gesso-surface-recessed:#0D192B;
  --gesso-surface-blue:#172843;
  --gesso-fg:#F3F6FF;
  --gesso-fg-muted:#A6B4CC;
  --gesso-divider:rgba(180,204,245,0.16);
  --gesso-accent:#72D9E8;
  --gesso-accent-2:#9A8BEB;
  --gesso-accent-text:#8DDDE8;
  --gesso-on-accent:#091522;
  --gesso-scrim:rgba(5,13,28,0.76);
  --gesso-font-display:"Geist",system-ui,-apple-system,sans-serif;
  --gesso-font-body:"Geist",system-ui,-apple-system,sans-serif;
}

body{
  background:var(--gesso-canvas);
  color:var(--gesso-fg);
  font-family:var(--gesso-font-body);
}

.nav{
  margin-inline:24px;
  padding:16px 24px;
  background:rgba(8,19,36,0.94);
  border:1px solid rgba(255,255,255,0.12);
  border-radius:12px;
  box-shadow:0 8px 24px rgba(3,10,22,0.3);
}

.nav.is-scrolled{
  background:rgba(8,19,36,0.98);
  padding-block:16px;
}

.nav-brand .dot{
  background:var(--gesso-accent);
}

.nav-cta{
  background:var(--gesso-accent);
  color:var(--gesso-on-accent);
  border-radius:8px;
  padding:12px 16px;
}

.hero-content{
  align-items:flex-end;
  text-align:right;
  margin-inline:auto;
}

.hero-title{
  max-width:680px;
  margin-left:auto;
  font-size:60px;
  line-height:60px;
  background:linear-gradient(90deg,#FFFFFF 0%,#B8C9E8 100%);
  background-clip:text;
  -webkit-background-clip:text;
  -webkit-text-fill-color:transparent;
}

.hero-sub{
  max-width:680px;
  margin-left:auto;
  font-size:16px;
  line-height:24px;
}

.hero-actions{
  justify-content:flex-end;
}

.btn-primary{
  background:var(--gesso-accent);
  color:var(--gesso-on-accent);
  border-radius:8px;
  padding:12px 16px;
  font-size:16px;
}

.btn-ghost{
  border-radius:8px;
  padding:12px 16px;
}

section{
  padding-block:96px;
}

.section-head{
  margin-bottom:48px;
}

.eyebrow-label{
  color:var(--gesso-accent-text);
}

.section-title,
.contact-title{
  font-size:48px;
  line-height:48px;
  font-weight:600;
  color:var(--gesso-fg);
}

.section-desc{
  color:var(--gesso-fg-muted);
  font-size:16px;
  line-height:24px;
}

.gallery-grid{
  gap:24px;
}

.gallery-card{
  background:var(--gesso-surface);
  border:1px solid var(--gesso-divider);
  border-radius:8px;
  box-shadow:0 4px 16px rgba(3,10,22,0.2);
  transition:
    background 300ms cubic-bezier(0.22,1,0.36,1),
    transform 500ms cubic-bezier(0.22,1,0.36,1),
    box-shadow 300ms cubic-bezier(0.22,1,0.36,1),
    opacity 700ms cubic-bezier(0.22,1,0.36,1);
}

.gallery-card:hover{
  background:var(--gesso-surface);
  box-shadow:0 16px 32px rgba(3,10,22,0.34);
}

.gallery-body{
  min-height:160px;
  padding:24px;
}

.gallery-tag{
  width:fit-content;
  padding:4px 8px;
  border-radius:9999px;
  background:rgba(154,139,235,0.16);
  color:#C2B8FF;
}

.gallery-name{
  font-size:24px;
  line-height:32px;
}

.gallery-meta{
  color:var(--gesso-fg-muted);
  font-size:14px;
  line-height:20px;
}

.filter-row{
  border:1px solid var(--gesso-divider);
  border-radius:8px;
  background:#0D192B;
  padding:4px;
}

.filter-pill{
  border-radius:6px;
  padding:8px 16px;
  transition:
    background 300ms cubic-bezier(0.22,1,0.36,1),
    color 300ms cubic-bezier(0.22,1,0.36,1);
}

.filter-pill[aria-selected="true"]{
  background:var(--gesso-accent);
  color:var(--gesso-on-accent);
}

.about-section{
  background:#14243D;
  border:1px solid var(--gesso-divider);
  border-radius:16px;
  box-shadow:none;
}

.about-inner{
  padding:48px;
  gap:48px;
}

.about-section .eyebrow-label,
.about-section .stat-cell .stat-label{
  color:var(--gesso-accent);
}

.about-copy p{
  font-size:16px;
  line-height:24px;
  color:#D2DCF0;
}

.stat-row{
  gap:24px;
}

.stat-cell .stat-num{
  font-size:36px;
  line-height:40px;
}

.contact-band{
  background:#182943;
  border:1px solid var(--gesso-divider);
  border-radius:16px;
  box-shadow:none;
}

.contact-title{
  color:var(--gesso-fg);
  margin-inline:auto;
}

.contact-desc{
  color:var(--gesso-fg-muted);
  font-size:16px;
  line-height:24px;
}

.contact-band .btn-primary{
  background:var(--gesso-accent);
  color:var(--gesso-on-accent);
}

.contact-band .btn-ghost{
  background:rgba(154,139,235,0.14);
  color:#D5CEFF;
}

.contact-band .btn-ghost:hover{
  background:rgba(154,139,235,0.22);
}

.footer-row{
  border-top-color:var(--gesso-divider);
}

.footer-row span,
.footer-links a{
  color:var(--gesso-fg-muted);
}

.footer-links a:hover{
  color:var(--gesso-fg);
}

@media (max-width:640px){
  .nav{
    margin-inline:16px;
    padding:12px 16px;
  }

  .section-title,
  .contact-title{
    font-size:36px;
    line-height:40px;
  }

  .hero-title{
    font-size:48px;
    line-height:48px;
  }

  .about-inner{
    padding:32px 20px;
    gap:32px;
  }

  .stat-row{
    grid-template-columns:repeat(2,minmax(0,1fr));
  }
}
</style>
</head>
<body>

<!-- NAV -->
<nav class="nav" id="nav">

  <div
    class="wrap"
    style="display:flex;align-items:center;justify-content:space-between;padding-inline:0;max-width:none;"
  >

    <a href="#top" class="nav-brand">
      <span class="dot"></span>
      ju_nerp21
    </a>

    <div class="nav-links" id="navLinks">
      <a href="#about">About</a>
      <a href="#gallery">Certifications</a>
      <span class="nav-indicator" id="navIndicator"></span>
    </div>

    <a href="login.php" class="nav-cta">

      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
        stroke-linecap="round"
        stroke-linejoin="round"
        style="width:16px;height:16px"
      >
        <path d="M12 15V3m9 12v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
        <path d="m7 10 5 5 5-5"></path>
      </svg>

      Input CV

    </a>

  </div>

</nav>


<!-- HERO -->
<section class="hero">

  <!-- BACKGROUND VIDEO -->
  <video
    autoplay
    muted
    loop
    playsinline
    preload="auto"
    aria-label="Background video"
  >
    <source src="hiyuki.mp4" type="video/mp4">
    Browser Anda tidak mendukung video.
  </video>


  <!-- CREDENTIAL RING -->



  <!-- HERO CONTENT -->
  <div class="wrap hero-content">

    <h1 class="hero-title gesso-moment-reveal">
      Web developer, designer, and gamer
    </h1>

    <p class="hero-sub gesso-moment-reveal" style="animation-delay:80ms;">
      Browse my certificates, projects, and other work.
    </p>

    <div class="hero-actions gesso-moment-reveal" style="animation-delay:160ms;">

      <a href="#gallery" class="btn-primary">

        <svg
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
          style="width:16px;height:16px"
        >
          <path d="M6 11h4M8 9v4m7-1h.01M18 10h.01m-.69-5H6.68a4 4 0 0 0-3.978 3.59l-.017.152C2.604 9.416 2 14.456 2 16a3 3 0 0 0 3 3c1 0 1.5-.5 2-1l1.414-1.414A2 2 0 0 1 9.828 16h4.344a2 2 0 0 1 1.414.586L17 18c.5.5 1 1 2 1a3 3 0 0 0 3-3c0-1.545-.604-6.584-.685-7.258q-.01-.075-.017-.151A4 4 0 0 0 17.32 5"></path>
        </svg>

        View my work

      </a>

      <a href="#contact" class="btn-ghost">

        <svg
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
          style="width:16px;height:16px"
        >
          <path d="m22 7-8.991 5.727a2 2 0 0 1-2.009 0L2 7"></path>
          <rect
            width="20"
            height="16"
            x="2"
            y="4"
            rx="2"
          ></rect>
        </svg>

        Get in touch

      </a>

    </div>

  </div>

</section>

<!-- ABOUT -->
<section class="wrap" id="about">

  <div class="about-section">

    <div class="about-inner">

      <div class="about-portrait">

        <img
          src="asanagi.png"
          alt="Portrait of Asanagi Umi at desk"
        >

      </div>

      <div class="about-copy">

        <div class="eyebrow-label">
          About Me
        </div>

        <h2 class="section-title">
          Ershon Juan Pelamonia
        </h2>

        <p>
          Saya Ershon Juan Pelamonia, dikenal dengan nama Asanagi. Saya pengembang web dan desainer yang juga aktif bermain berbagai game, dari judul terbaru hingga game klasik.
        </p>

        <p>
          Saya mulai menempuh pendidikan SMK pada 2024 dan sejak itu terus belajar di bidang IT. Saya sudah bermain game selama 9 tahun. Fokus saya adalah membuat tampilan dan sistem web yang menarik, interaktif, serta nyaman digunakan.
        </p>

        <div class="stat-row">

          <div class="stat-cell">
            <div class="stat-num" data-count-to="<?= $yearsExperience ?>">0</div>
            <div class="stat-label">Years experience</div>
          </div>

          <div class="stat-cell">
            <div class="stat-num" data-count-to="<?= $gameCount ?>">0</div>
            <div class="stat-label">Games shipped</div>
          </div>

          <div class="stat-cell">
            <div class="stat-num" data-count-to="<?= $certificateCount ?>">0</div>
            <div class="stat-label">Certifications</div>
          </div>

          <div class="stat-cell">
            <div class="stat-num" data-count-to="<?= $trainingCount ?>">0</div>
            <div class="stat-label">Pelatihan</div>
          </div>

        </div>

      </div>

    </div>

  </div>

</section>

<!-- GALLERY -->
<section class="wrap" id="gallery">

  <div class="section-head">

    <div>

      <div class="eyebrow-label">
        Portfolio
      </div>

      <h2 class="section-title">
        Selected Work &amp; Credentials
      </h2>

      <p class="section-desc">
        Certificates, training, projects, and tools I've worked with.
      </p>

    </div>

    <div
      class="filter-row"
      role="tablist"
      aria-label="Filter portfolio"
      id="filterRow"
    >

      <button
        class="filter-pill"
        role="tab"
        aria-selected="false"
        data-filter="Certificate"
      >
        Certificates
      </button>

      <button
        class="filter-pill"
        role="tab"
        aria-selected="false"
        data-filter="Game"
      >
        Games
      </button>

      <button
        class="filter-pill"
        role="tab"
        aria-selected="false"
        data-filter="Training"
      >
        Pelatihan
      </button>

      <button
        class="filter-pill"
        role="tab"
        aria-selected="false"
        data-filter="Project"
      >
        Projects
      </button>

      <button
        class="filter-pill"
        role="tab"
        aria-selected="false"
        data-filter="Tools"
      >
        Tools
      </button>

    </div>

  </div>


  <div class="gallery-grid" id="galleryGrid">
    <?php foreach ($portfolioItems as $item): ?>
      <?php
      $descriptionParts = preg_split('/\R\R/', (string) $item['deskripsi'], 2);
      $itemTitle = trim((string) ($descriptionParts[0] ?? '')) ?: 'File upload';
      $itemMeta = trim((string) ($descriptionParts[1] ?? ''));
      $itemCategory = in_array($item['kategori'], ['Certificate', 'Game', 'Training', 'Project', 'Tools'], true) ? $item['kategori'] : 'Certificate';
      $itemPath = (string) $item['foto'];
      $itemExtension = strtolower(pathinfo($itemPath, PATHINFO_EXTENSION));
      $itemMime = (string) ($item['foto_mime'] ?? '');
      $itemIsImage = str_starts_with($itemMime, 'image/') || in_array($itemExtension, ['jpg', 'jpeg', 'png'], true);
      $itemSource = !empty($item['foto_data'])
        ? 'data:' . $itemMime . ';base64,' . base64_encode($item['foto_data'])
        : $itemPath;
      ?>
      <article
        class="gallery-card"
        data-category="<?= htmlspecialchars($itemCategory, ENT_QUOTES, 'UTF-8') ?>"
        data-preview-src="<?= htmlspecialchars($itemSource, ENT_QUOTES, 'UTF-8') ?>"
        data-preview-title="<?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>"
        data-preview-meta="<?= htmlspecialchars($itemMeta, ENT_QUOTES, 'UTF-8') ?>"
      >
        <div class="gallery-media">
          <?php if ($itemIsImage): ?>
            <img src="<?= htmlspecialchars($itemSource, ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?>">
          <?php else: ?>
            <div class="gallery-file-placeholder"><?= htmlspecialchars($itemExtension ?: 'file', ENT_QUOTES, 'UTF-8') ?></div>
          <?php endif; ?>
        </div>
        <div class="gallery-body">
          <span class="gallery-tag"><?= $itemCategory === 'Training' ? 'Pelatihan' : htmlspecialchars($itemCategory, ENT_QUOTES, 'UTF-8') ?></span>
          <h3 class="gallery-name"><?= htmlspecialchars($itemTitle, ENT_QUOTES, 'UTF-8') ?></h3>
          <?php if ($itemMeta !== ''): ?>
            <p class="gallery-meta"><?= nl2br(htmlspecialchars($itemMeta, ENT_QUOTES, 'UTF-8')) ?></p>
          <?php endif; ?>
        </div>
      </article>
    <?php endforeach; ?>

  </div>

</section>

<div class="gallery-preview-modal" id="galleryPreviewModal" aria-hidden="true">
  <div class="gallery-preview-dialog" role="dialog" aria-modal="true" aria-labelledby="galleryPreviewTitle">
    <button class="gallery-preview-close" id="galleryPreviewClose" type="button" aria-label="Close preview">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"></path></svg>
    </button>
    <img class="gallery-preview-image" id="galleryPreviewImage" alt="">
    <div class="gallery-preview-copy">
      <span class="gallery-tag" id="galleryPreviewCategory"></span>
      <h2 id="galleryPreviewTitle"></h2>
      <p id="galleryPreviewMeta"></p>
    </div>
  </div>
</div>


<!-- CONTACT -->
<section class="wrap" id="contact">

  <div class="contact-band">

    <h2 class="contact-title">
      Let's build something worth playing
    </h2>

    <p class="contact-desc">
      Open to gameplay programming roles, collaborations, and freelance work.
      Drop your CV or say hello.
    </p>

    <div class="contact-actions">

      <a href="login.php" class="btn-primary">Input CV</a>
      <a href="#" class="btn-ghost">Get in touch</a>

    </div>

  </div>

</section>

<script>
(function(){

  var nav = document.getElementById('nav');

  // Nav indicator: single yellow line that slides smoothly between links
  var navLinksWrap = document.getElementById('navLinks');
  var navIndicator = document.getElementById('navIndicator');
  var navLinks = navLinksWrap ? navLinksWrap.querySelectorAll('a') : [];
  var activeLink = null;

  function moveIndicatorTo(link){
    if(!navIndicator || !navLinksWrap || !link) return;
    var wrapRect = navLinksWrap.getBoundingClientRect();
    var linkRect = link.getBoundingClientRect();
    navIndicator.style.left = (linkRect.left - wrapRect.left) + 'px';
    navIndicator.style.width = linkRect.width + 'px';
    navIndicator.classList.add('is-visible');
  }

  function hideIndicatorOrReturnToActive(){
    if(activeLink){
      moveIndicatorTo(activeLink);
    } else if(navIndicator){
      navIndicator.classList.remove('is-visible');
    }
  }

  function setActive(link){
    if(!link) return;
    navLinks.forEach(function(l){ l.classList.remove('is-active'); });
    link.classList.add('is-active');
    activeLink = link;
    moveIndicatorTo(link);
  }

  navLinks.forEach(function(link){
    link.addEventListener('mouseenter', function(){
      moveIndicatorTo(link);
    });

    // Instant feedback on click, so the line doesn't lag or flicker
    // through other links while the page is still scrolling to target.
    link.addEventListener('click', function(){
      isClickScrolling = true;
      setActive(link);
      window.clearTimeout(clickScrollTimeout);
      clickScrollTimeout = window.setTimeout(function(){
        isClickScrolling = false;
      }, 700);
    });
  });

  if(navLinksWrap){
    navLinksWrap.addEventListener('mouseleave', hideIndicatorOrReturnToActive);
  }

  window.addEventListener('resize', function(){
    if(activeLink) moveIndicatorTo(activeLink);
  });

  // Scroll-spy: pick whichever section's top has most recently passed
  // just below the fixed header. Order-independent and avoids the
  // flicker IntersectionObserver gets when two sections briefly overlap.
  var sections = Array.prototype.slice.call(
    document.querySelectorAll('#about, #gallery, #contact')
  );

  var isClickScrolling = false;
  var clickScrollTimeout = null;
  var spyTicking = false;

  function updateActiveOnScroll(){
    spyTicking = false;
    if(isClickScrolling) return;

    var navHeight = nav ? nav.getBoundingClientRect().height : 0;
    var probeY = navHeight + 40;

    var current = sections[0];
    for(var i = 0; i < sections.length; i++){
      var rect = sections[i].getBoundingClientRect();
      if(rect.top <= probeY){
        current = sections[i];
      }
    }

    var link = document.querySelector('.nav-links a[href="#' + current.id + '"]');
    if(link && link !== activeLink){
      setActive(link);
    }
  }

  function onSpyScroll(){
    if(!spyTicking){
      spyTicking = true;
      window.requestAnimationFrame(updateActiveOnScroll);
    }
  }

  if(sections.length){
    window.addEventListener('scroll', onSpyScroll, { passive:true });
    updateActiveOnScroll();
  }

  // Sticky nav background on scroll
  function onScroll(){
    if(window.scrollY > 12){
      nav.classList.add('is-scrolled');
    } else {
      nav.classList.remove('is-scrolled');
    }
  }
  window.addEventListener('scroll', onScroll, { passive:true });
  onScroll();

  var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Scroll-triggered reveal for gallery cards, about block, contact band
  var revealTargets = document.querySelectorAll(
    '.gallery-card, .about-portrait, .about-copy, .contact-band'
  );

  if(prefersReducedMotion){
    revealTargets.forEach(function(el){ el.classList.add('is-visible'); });
  } else if('IntersectionObserver' in window){
    var revealObserver = new IntersectionObserver(function(entries){
      entries.forEach(function(entry, i){
        if(entry.isIntersecting){
          var el = entry.target;
          var delay = el.classList.contains('gallery-card')
            ? Array.prototype.indexOf.call(el.parentElement.children, el) * 140
            : 0;
          setTimeout(function(){ el.classList.add('is-visible'); }, delay);
          revealObserver.unobserve(el);
        }
      });
    }, { threshold:0.15, rootMargin:'0px 0px -40px 0px' });

    revealTargets.forEach(function(el){ revealObserver.observe(el); });
  } else {
    revealTargets.forEach(function(el){ el.classList.add('is-visible'); });
  }

  // Count-up animation for stats
  var statNums = document.querySelectorAll('.stat-num[data-count-to]');
  function animateCount(el){
    var target = parseInt(el.getAttribute('data-count-to'), 10) || 0;
    if(prefersReducedMotion){
      el.textContent = target;
      return;
    }
    var duration = 900;
    var start = null;
    function step(ts){
      if(start === null) start = ts;
      var progress = Math.min((ts - start) / duration, 1);
      var eased = 1 - Math.pow(1 - progress, 3);
      el.textContent = Math.round(eased * target);
      if(progress < 1){
        requestAnimationFrame(step);
      } else {
        el.textContent = target;
      }
    }
    requestAnimationFrame(step);
  }

  if('IntersectionObserver' in window){
    var statObserver = new IntersectionObserver(function(entries){
      entries.forEach(function(entry){
        if(entry.isIntersecting){
          animateCount(entry.target);
          statObserver.unobserve(entry.target);
        }
      });
    }, { threshold:0.6 });
    statNums.forEach(function(el){ statObserver.observe(el); });
  } else {
    statNums.forEach(animateCount);
  }

  // Filter pills with animated show/hide
  var filterRow = document.getElementById('filterRow');
  var galleryGrid = document.getElementById('galleryGrid');
  if(filterRow && galleryGrid){
    var pills = filterRow.querySelectorAll('.filter-pill');
    var cards = galleryGrid.querySelectorAll('.gallery-card');

    filterRow.addEventListener('click', function(e){
      var pill = e.target.closest('.filter-pill');
      if(!pill) return;

      pills.forEach(function(p){ p.setAttribute('aria-selected', p === pill ? 'true' : 'false'); });

      var filter = pill.getAttribute('data-filter');

      cards.forEach(function(card, i){
        var match = filter === 'all' || card.getAttribute('data-category') === filter;
        if(match){
          card.classList.remove('is-hidden');
          card.classList.remove('is-visible');
          void card.offsetWidth; // restart transition
          setTimeout(function(){ card.classList.add('is-visible'); }, i * 40);
        } else {
          card.classList.remove('is-visible');
          setTimeout(function(){ card.classList.add('is-hidden'); }, 320);
        }
      });
    });
  }

  var previewModal = document.getElementById('galleryPreviewModal');
  var previewClose = document.getElementById('galleryPreviewClose');
  var previewImage = document.getElementById('galleryPreviewImage');
  var previewCategory = document.getElementById('galleryPreviewCategory');
  var previewTitle = document.getElementById('galleryPreviewTitle');
  var previewMeta = document.getElementById('galleryPreviewMeta');

  function closeGalleryPreview(){
    previewModal.classList.remove('is-open');
    previewModal.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('modal-open');
  }

  if(previewModal && galleryGrid){
    galleryGrid.addEventListener('click', function(e){
      var card = e.target.closest('.gallery-card');
      if(!card || e.target.closest('a, button')) return;

      var image = card.querySelector('.gallery-media img');

      previewImage.src = card.getAttribute('data-preview-src') || (image ? image.src : '');
      previewImage.alt = card.getAttribute('data-preview-title') || (image ? image.alt : '');
      previewCategory.textContent = card.getAttribute('data-category') === 'Training'
        ? 'Pelatihan'
        : card.getAttribute('data-category') || '';
      previewTitle.textContent = card.getAttribute('data-preview-title') || '';
      previewMeta.textContent = card.getAttribute('data-preview-meta') || '';
      previewModal.classList.add('is-open');
      previewModal.setAttribute('aria-hidden', 'false');
      document.body.classList.add('modal-open');
      previewClose.focus();
    });

    previewClose.addEventListener('click', closeGalleryPreview);
    previewModal.addEventListener('click', function(e){
      if(e.target === previewModal) closeGalleryPreview();
    });
    document.addEventListener('keydown', function(e){
      if(e.key === 'Escape' && previewModal.classList.contains('is-open')) closeGalleryPreview();
    });
  }

})();
</script>

</body>
</html>