<?php $pageTitle = "Home"; include "header.php"; ?>

<style>
/* HOME PAGE */

/* Hero */
.hero-section {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 50%, #1E3D6B 100%);
    min-height: 92vh;
    display: flex;
    align-items: center;
    position: relative;
    overflow: hidden;
    padding: 60px 24px;
}
.hero-section::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(245,130,31,0.12) 0%, transparent 70%);
    top: -100px; right: -100px;
    border-radius: 50%;
    pointer-events: none;
}
.hero-section::after {
    content: '';
    position: absolute;
    width: 400px; height: 400px;
    background: radial-gradient(circle, rgba(245,130,31,0.07) 0%, transparent 70%);
    bottom: -100px; left: -60px;
    border-radius: 50%;
    pointer-events: none;
}
/* decorative grid dots */
.hero-dots {
    position: absolute;
    inset: 0;
    background-image:
        radial-gradient(circle, rgba(245,130,31,0.15) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    opacity: 0.4;
}
.hero-inner {
    max-width: 1220px;
    margin: 0 auto;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
    position: relative;
    z-index: 2;
    width: 100%;
}
/* left col */
.hero-left { }
.hero-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(245,130,31,0.15);
    border: 1.5px solid rgba(245,130,31,0.35);
    color: #F5821F;
    font-size: 12px;
    font-weight: 700;
    letter-spacing: 1.4px;
    text-transform: uppercase;
    padding: 6px 16px;
    border-radius: 50px;
    margin-bottom: 22px;
}
.hero-eyebrow-dot {
    width: 7px; height: 7px;
    background: #F5821F;
    border-radius: 50%;
    animation: pulseDot 1.6s ease-in-out infinite;
}
@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.5; transform: scale(0.7); }
}
.hero-h1 {
    font-size: clamp(30px, 4.5vw, 56px);
    font-weight: 900;
    color: #fff;
    line-height: 1.15;
    margin-bottom: 20px;
    letter-spacing: -0.5px;
}
.hero-h1 span { color: #F5821F; }
.hero-p {
    font-size: 16px;
    color: rgba(255,255,255,0.72);
    line-height: 1.75;
    margin-bottom: 34px;
    max-width: 440px;
}
.hero-ctas {
    display: flex;
    gap: 14px;
    flex-wrap: wrap;
}
.hero-ctas .btn-outline {
    border-color: rgba(255,255,255,0.4);
    color: #fff;
}
.hero-ctas .btn-outline:hover {
    background: rgba(255,255,255,0.12);
    color: #fff;
    border-color: rgba(255,255,255,0.7);
}
/* right col - circular image */
.hero-right {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.hero-img-frame {
    position: relative;
    width: 360px;
    height: 360px;
}
/* outer spinning ring */
.hero-ring-outer {
    position: absolute;
    inset: -16px;
    border-radius: 50%;
    border: 2.5px dashed rgba(245,130,31,0.5);
    animation: spinRing 18s linear infinite;
}
/* secondary ring */
.hero-ring-mid {
    position: absolute;
    inset: -4px;
    border-radius: 50%;
    border: 2px solid rgba(245,130,31,0.2);
}
/* inner glow ring */
.hero-ring-inner {
    position: absolute;
    inset: 8px;
    border-radius: 50%;
    border: 3px solid rgba(245,130,31,0.6);
    box-shadow: 0 0 30px rgba(245,130,31,0.25), inset 0 0 30px rgba(245,130,31,0.1);
}
@keyframes spinRing {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
.hero-img-circle {
    width: 100%; height: 100%;
    border-radius: 50%;
    overflow: hidden;
    background: linear-gradient(135deg, #1C2533, #243047);
    border: 4px solid rgba(245,130,31,0.3);
    box-shadow: 0 20px 60px rgba(0,0,0,0.5), 0 0 0 1px rgba(245,130,31,0.15);
}
.hero-img-circle img {
    width: 100%; height: 100%;
    object-fit: cover;
    border-radius: 50%;
    transition: transform 0.6s ease;
}
.hero-img-frame:hover .hero-img-circle img {
    transform: scale(1.05);
}
/* Since 1991 tag */
.since-tag {
    position: absolute;
    bottom: 16px;
    right: -8px;
    background: #F5821F;
    color: #fff;
    font-size: 12px;
    font-weight: 800;
    padding: 7px 18px;
    border-radius: 50px;
    box-shadow: 0 4px 16px rgba(245,130,31,0.5);
    white-space: nowrap;
    letter-spacing: 0.5px;
}
/* floating badge top-left */
.veg-badge {
    position: absolute;
    top: 18px;
    left: -10px;
    background: #1a7a3a;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
    padding: 6px 14px;
    border-radius: 50px;
    box-shadow: 0 4px 12px rgba(26,122,58,0.5);
    letter-spacing: 0.5px;
}
/* hero trust strip */
.hero-trust {
    display: flex;
    gap: 24px;
    margin-top: 36px;
    flex-wrap: wrap;
}
.hero-trust-item {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 13px;
    color: rgba(255,255,255,0.6);
    font-weight: 600;
}
.trust-icon {
    width: 20px; height: 20px;
    background: rgba(245,130,31,0.2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.trust-check {
    width: 9px; height: 9px;
    background: #F5821F;
    clip-path: polygon(14% 44%, 0 65%, 50% 100%, 100% 16%, 80% 0%, 43% 62%);
}

/* Stats Bar */
.stats-bar-wrap {
    max-width: 1100px;
    margin: -36px auto 0;
    padding: 0 24px;
    position: relative;
    z-index: 10;
}
.stats-bar {
    background: linear-gradient(135deg, #122A4D, #1E3D6B);
    border-radius: 18px;
    box-shadow: 0 16px 48px rgba(0,0,0,0.3), 0 0 0 1px rgba(245,130,31,0.2);
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    overflow: hidden;
}
.stat-item {
    padding: 28px 24px;
    text-align: center;
    border-right: 1px solid rgba(255,255,255,0.08);
    transition: background 0.25s;
}
.stat-item:last-child { border-right: none; }
.stat-item:hover { background: rgba(245,130,31,0.08); }
.stat-num {
    font-size: 38px;
    font-weight: 900;
    color: #F5821F;
    line-height: 1;
    margin-bottom: 4px;
    letter-spacing: -1px;
}
.stat-label {
    font-size: 12px;
    font-weight: 600;
    color: rgba(255,255,255,0.6);
    text-transform: uppercase;
    letter-spacing: 0.8px;
}
.stat-divider {
    width: 28px; height: 2px;
    background: rgba(245,130,31,0.4);
    margin: 6px auto;
    border-radius: 2px;
}

/* Categories */
.cat-grid {
    display: grid;
    grid-template-columns: repeat(5, 1fr);
    gap: 20px;
}
.cat-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    padding: 30px 20px 24px;
    text-align: center;
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.25s;
    text-decoration: none;
    color: inherit;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: var(--shadow);
}
.cat-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-md);
    border-color: var(--orange);
}
.cat-icon-wrap {
    width: 68px; height: 68px;
    background: var(--orange-l);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 14px;
    transition: background 0.3s;
    flex-shrink: 0;
}
.cat-card:hover .cat-icon-wrap { background: var(--orange); }

/* CSS SUN icon */
.css-sun {
    width: 28px; height: 28px;
    position: relative;
}
.css-sun::before {
    content: '';
    position: absolute;
    width: 12px; height: 12px;
    background: var(--orange);
    border-radius: 50%;
    top: 50%; left: 50%;
    transform: translate(-50%, -50%);
    transition: background 0.3s;
}
.css-sun::after {
    content: '';
    position: absolute;
    inset: 0;
    box-shadow:
        0 -11px 0 2px var(--orange),
        0  11px 0 2px var(--orange),
        -11px 0 0 2px var(--orange),
         11px 0 0 2px var(--orange),
        -8px -8px 0 2px var(--orange),
         8px -8px 0 2px var(--orange),
        -8px  8px 0 2px var(--orange),
         8px  8px 0 2px var(--orange);
    border-radius: 50%;
    transition: box-shadow 0.3s;
}
.cat-card:hover .css-sun::before,
.cat-card:hover .css-sun::after { background: #fff; }
.cat-card:hover .css-sun::after {
    box-shadow:
        0 -11px 0 2px #fff,
        0  11px 0 2px #fff,
        -11px 0 0 2px #fff,
         11px 0 0 2px #fff,
        -8px -8px 0 2px #fff,
         8px -8px 0 2px #fff,
        -8px  8px 0 2px #fff,
         8px  8px 0 2px #fff;
}

/* CSS HOUSE icon */
.css-house {
    width: 26px; height: 26px;
    position: relative;
}
.css-house-roof {
    position: absolute;
    top: 0; left: 50%;
    transform: translateX(-50%);
    width: 0; height: 0;
    border-left: 15px solid transparent;
    border-right: 15px solid transparent;
    border-bottom: 12px solid var(--orange);
    transition: border-color 0.3s;
}
.css-house-body {
    position: absolute;
    bottom: 0; left: 50%;
    transform: translateX(-50%);
    width: 22px; height: 15px;
    background: var(--orange);
    border-radius: 0 0 2px 2px;
    transition: background 0.3s;
}
.css-house-door {
    position: absolute;
    bottom: 0; left: 50%;
    transform: translateX(-50%);
    width: 6px; height: 8px;
    background: var(--orange-l);
    border-radius: 3px 3px 0 0;
    transition: background 0.3s;
}
.cat-card:hover .css-house-roof { border-bottom-color: #fff; }
.cat-card:hover .css-house-body { background: #fff; }
.cat-card:hover .css-house-door { background: var(--orange); }

/* CSS STEAM (3 wavy lines) */
.css-steam {
    display: flex;
    gap: 4px;
    align-items: flex-end;
    height: 28px;
}
.steam-line {
    width: 5px; height: 24px;
    border-radius: 3px;
    background: var(--orange);
    clip-path: path('M2.5,24 C0,20 5,16 2.5,12 C0,8 5,4 2.5,0 L5,0 C2.5,4 7.5,8 5,12 C2.5,16 7.5,20 5,24 Z');
    transition: background 0.3s;
}
.steam-line:nth-child(2) { height: 20px; }
.steam-line:nth-child(3) { height: 24px; }
.cat-card:hover .steam-line { background: #fff; }

/* CSS FLAME icon */
.css-flame {
    width: 22px; height: 28px;
    position: relative;
    background: var(--orange);
    border-radius: 50% 50% 30% 30% / 60% 60% 30% 30%;
    transition: background 0.3s;
}
.css-flame::before {
    content: '';
    position: absolute;
    width: 12px; height: 16px;
    background: #FFB066;
    border-radius: 50% 50% 30% 30% / 60% 60% 30% 30%;
    bottom: 4px; left: 50%;
    transform: translateX(-50%);
    transition: background 0.3s;
}
.cat-card:hover .css-flame { background: #fff; }
.cat-card:hover .css-flame::before { background: rgba(255,255,255,0.5); }

/* CSS LIGHTBULB icon */
.css-bulb {
    width: 22px; height: 28px;
    position: relative;
    display: flex;
    flex-direction: column;
    align-items: center;
}
.css-bulb-head {
    width: 22px; height: 22px;
    background: var(--orange);
    border-radius: 50% 50% 30% 30%;
    transition: background 0.3s;
}
.css-bulb-base {
    width: 14px; height: 6px;
    background: var(--orange);
    border-radius: 0 0 4px 4px;
    margin-top: 1px;
    transition: background 0.3s;
}
.css-bulb-shine {
    position: absolute;
    top: 4px; left: 5px;
    width: 5px; height: 7px;
    background: rgba(255,255,255,0.5);
    border-radius: 50%;
    transform: rotate(-20deg);
    transition: opacity 0.3s;
}
.cat-card:hover .css-bulb-head,
.cat-card:hover .css-bulb-base { background: #fff; }
.cat-card:hover .css-bulb-shine { opacity: 0.8; }

.cat-card h3 {
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 6px;
    line-height: 1.3;
}
.cat-card p {
    font-size: 12px;
    color: var(--text-soft);
    line-height: 1.5;
}
.cat-arrow {
    margin-top: 14px;
    width: 28px; height: 28px;
    background: var(--border-2);
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    transition: background 0.25s;
    flex-shrink: 0;
}
.cat-card:hover .cat-arrow { background: var(--orange); }
.cat-arrow-svg { color: var(--text-soft); transition: color 0.25s; }
.cat-card:hover .cat-arrow-svg { color: #fff; }

/* Featured Products */
.products-strip-section {
    background: var(--bg-alt);
    padding: 70px 0;
}
.products-scroller-wrap {
    max-width: 1220px;
    margin: 0 auto;
    padding: 0 24px;
}
.products-scroller {
    display: flex;
    gap: 20px;
    overflow-x: auto;
    padding: 8px 4px 20px;
    scroll-snap-type: x mandatory;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    scrollbar-color: var(--orange) var(--border-2);
}
.products-scroller::-webkit-scrollbar { height: 5px; }
.products-scroller::-webkit-scrollbar-track { background: var(--border-2); border-radius: 3px; }
.products-scroller::-webkit-scrollbar-thumb { background: var(--orange); border-radius: 3px; }
.prod-card {
    flex-shrink: 0;
    width: 240px;
    scroll-snap-align: start;
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    display: flex;
    flex-direction: column;
}
.prod-card:hover {
    transform: translateY(-6px);
    box-shadow: var(--shadow-md);
}
.prod-card-img {
    height: 175px;
    overflow: hidden;
    background: var(--cream-2);
    position: relative;
}
.prod-card-img img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform 0.4s ease;
}
.prod-card:hover .prod-card-img img { transform: scale(1.07); }
.prod-card-body {
    padding: 16px;
    display: flex;
    flex-direction: column;
    flex: 1;
}
.prod-card-cat {
    font-size: 10.5px;
    font-weight: 700;
    color: var(--orange-d);
    text-transform: uppercase;
    letter-spacing: 0.7px;
    margin-bottom: 5px;
}
.prod-card h3 {
    font-size: 15px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 8px;
    line-height: 1.3;
}
.prod-card-stars {
    display: flex;
    gap: 2px;
    margin-bottom: 10px;
}
.prod-card-price {
    font-size: 18px;
    font-weight: 800;
    color: var(--orange);
    margin-bottom: 12px;
    margin-top: auto;
}
.prod-card-price span {
    font-size: 12px;
    color: var(--text-soft);
    font-weight: 500;
    margin-left: 2px;
}
.prod-card-actions {
    display: flex;
    gap: 8px;
}
.btn-atc {
    flex: 1;
    background: var(--orange);
    color: #fff;
    border: none;
    border-radius: var(--radius-sm);
    padding: 9px 12px;
    font-size: 12.5px;
    font-weight: 700;
    cursor: pointer;
    transition: background 0.2s, transform 0.15s;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}
.btn-atc:hover { background: var(--orange-d); transform: translateY(1px); }

/* Why Qwiksy */
.why-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 24px;
}
.why-card {
    position: relative;
    overflow: hidden;
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: var(--radius-lg);
    padding: 30px 24px 26px;
    box-shadow: var(--shadow);
    transition: all 0.35s cubic-bezier(0.165, 0.84, 0.44, 1);
    display: flex;
    flex-direction: column;
    gap: 10px;
}
.why-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--orange), var(--orange-d));
    opacity: 0.6;
    transition: opacity 0.3s ease, height 0.3s ease;
}
.why-card:hover::before {
    opacity: 1;
    height: 6px;
}
.why-card:hover {
    transform: translateY(-8px) scale(1.015);
    box-shadow: 0 20px 40px rgba(0,0,0,0.18), 0 0 24px rgba(245, 130, 31, 0.18);
    border-color: var(--orange);
}
.why-card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 4px;
}
.why-num {
    font-size: 30px;
    font-weight: 900;
    color: var(--orange);
    opacity: 0.28;
    line-height: 1;
    letter-spacing: -1.5px;
    font-family: monospace;
}
.why-badge {
    font-size: 10.5px;
    font-weight: 800;
    color: var(--orange-d);
    background: var(--orange-l);
    border: 1px solid rgba(245, 130, 31, 0.25);
    padding: 3px 10px;
    border-radius: 50px;
    text-transform: uppercase;
    letter-spacing: 0.6px;
}
.why-icon-wrap {
    width: 52px; height: 52px;
    background: var(--orange-l);
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 6px;
    border: 1px solid rgba(245, 130, 31, 0.2);
    transition: transform 0.3s ease, background 0.3s ease;
}
.why-card:hover .why-icon-wrap {
    transform: scale(1.08) rotate(3deg);
    background: var(--orange);
}
.why-card:hover .why-icon-wrap svg {
    stroke: #fff !important;
}
.why-card h3 {
    font-size: 17.5px;
    font-weight: 800;
    color: var(--text);
    line-height: 1.3;
}
.why-card p {
    font-size: 13.5px;
    color: var(--text-soft);
    line-height: 1.65;
}

/* Recipe Teaser */
.recipe-banner {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 60%, #1E3D6B 100%);
    padding: 80px 24px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.recipe-banner::before {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(245,130,31,0.1), transparent 70%);
    top: -200px; right: -100px;
    pointer-events: none;
}
.recipe-banner::after {
    content: '';
    position: absolute;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(245,130,31,0.08), transparent 70%);
    bottom: -100px; left: -60px;
    pointer-events: none;
}
.recipe-banner-inner {
    position: relative;
    z-index: 2;
    max-width: 700px;
    margin: 0 auto;
}
.recipe-banner h2 {
    font-size: 36px;
    font-weight: 900;
    color: #fff;
    margin-bottom: 14px;
    letter-spacing: -0.5px;
}
.recipe-banner h2 span { color: #F5821F; }
.recipe-banner p {
    font-size: 16px;
    color: rgba(255,255,255,0.65);
    line-height: 1.7;
    margin-bottom: 34px;
}
/* Recipe decorative icon */
.recipe-deco-icon {
    width: 70px; height: 70px;
    background: rgba(245,130,31,0.15);
    border-radius: 50%;
    margin: 0 auto 24px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(245,130,31,0.3);
}
.css-book {
    width: 30px; height: 26px;
    background: #F5821F;
    border-radius: 2px 4px 4px 2px;
    position: relative;
}
.css-book::before {
    content: '';
    position: absolute;
    width: 3px; height: 100%;
    background: rgba(255,255,255,0.4);
    left: 4px; top: 0;
    border-radius: 1px;
}
.css-book::after {
    content: '';
    position: absolute;
    width: 16px; height: 3px;
    background: rgba(255,255,255,0.5);
    top: 7px; left: 10px;
    border-radius: 2px;
    box-shadow: 0 5px 0 rgba(255,255,255,0.5), 0 10px 0 rgba(255,255,255,0.5);
}

/* CTA */
.final-cta {
    background: var(--cream-2);
    padding: 70px 24px;
    text-align: center;
    border-top: 3px solid var(--border);
}
.final-cta h2 {
    font-size: 32px;
    font-weight: 900;
    color: var(--text);
    margin-bottom: 10px;
}
.final-cta p {
    font-size: 15px;
    color: var(--text-soft);
    margin-bottom: 28px;
}

/* Responsive */
@media (max-width: 1100px) {
    .cat-grid { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 900px) {
    .hero-inner { grid-template-columns: 1fr; gap: 40px; text-align: center; }
    .hero-p { margin-left: auto; margin-right: auto; }
    .hero-ctas { justify-content: center; }
    .hero-trust { justify-content: center; }
    .hero-right { order: -1; }
    .hero-img-frame { width: 260px; height: 260px; }
    .stats-bar { grid-template-columns: repeat(2, 1fr); }
    .why-grid { grid-template-columns: repeat(2, 1fr); }
    .cat-grid { grid-template-columns: repeat(2, 1fr); }
}
@media (max-width: 600px) {
    .stats-bar { grid-template-columns: 1fr 1fr; }
    .stats-bar-wrap { margin-top: -20px; }
    .why-grid { grid-template-columns: 1fr; }
    .cat-grid { grid-template-columns: repeat(2, 1fr); }
    .hero-h1 { font-size: 28px; }
    .recipe-banner h2 { font-size: 26px; }
}
</style>

<!-- Hero -->
<section class="hero-section">
    <div class="hero-dots"></div>
    <div class="hero-inner">

        <!-- Left: Text -->
        <div class="hero-left">
            <div class="hero-eyebrow">
                <span class="hero-eyebrow-dot"></span>
                Authentic Gujarati Flavor &bull; Since 1991
            </div>
            <h1 class="hero-h1" style="text-wrap: balance;">
                Ghar Jaisa Swad,<br>
                <span class="gradient-text" style="background: linear-gradient(135deg, #F5821F 0%, #FFB066 50%, #FFA852 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Qwiksy</span> Speed &amp; Taste
            </h1>
            <p class="hero-p" style="text-wrap: pretty;">
                Authentic Gujarati premixes crafted with 30+ years of tradition.
                From <span class="hero-p-highlight" style="background: rgba(245,130,31,0.15); border: 1px solid rgba(245,130,31,0.3); color: #FFB066; padding: 2px 8px; border-radius: 6px; font-weight: 700;">Thepla</span> to <span class="hero-p-highlight" style="background: rgba(245,130,31,0.15); border: 1px solid rgba(245,130,31,0.3); color: #FFB066; padding: 2px 8px; border-radius: 6px; font-weight: 700;">Dhokla &amp; Gota</span> — 100% vegetarian, zero preservatives, ready in just 10 minutes!
            </p>
            <div class="hero-ctas">
                <a href="product.php" class="btn btn-primary btn-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
                    Shop Premixes
                </a>
                <a href="recipes.php" class="btn btn-outline btn-lg">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
                    Explore Recipes
                </a>
            </div>
            <div class="hero-trust">
                <div class="hero-trust-item">
                    <div class="trust-icon"><div class="trust-check"></div></div>
                    Zero Preservatives
                </div>
                <div class="hero-trust-item">
                    <div class="trust-icon"><div class="trust-check"></div></div>
                    100% Vegetarian
                </div>
                <div class="hero-trust-item">
                    <div class="trust-icon"><div class="trust-check"></div></div>
                    Ready in 10 Min
                </div>
            </div>
        </div>

        <!-- Right: Circular Image -->
        <div class="hero-right">
            <div class="hero-img-frame">
                <div class="hero-ring-outer"></div>
                <div class="hero-ring-mid"></div>
                <div class="hero-ring-inner"></div>
                <div class="hero-img-circle">
                    <img src="logo.jpg" alt="Qwiksy Premixes">
                </div>
                <div class="since-tag">Since 1991</div>
                <div class="veg-badge">100% Veg</div>
            </div>
        </div>

    </div>
</section>

<!-- Stats Bar -->
<div class="stats-bar-wrap">
    <div class="stats-bar">
        <div class="stat-item">
            <div class="stat-num">1991</div>
            <div class="stat-divider"></div>
            <div class="stat-label">Trusted Since</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">20+</div>
            <div class="stat-divider"></div>
            <div class="stat-label">Premix Varieties</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">100%</div>
            <div class="stat-divider"></div>
            <div class="stat-label">Vegetarian</div>
        </div>
        <div class="stat-item">
            <div class="stat-num">10<small style="font-size:20px;font-weight:700"> min</small></div>
            <div class="stat-divider"></div>
            <div class="stat-label">Ready Time</div>
        </div>
    </div>
</div>

<!-- Categories -->
<section style="padding-top: 80px;">
    <div class="section-wrap">
        <div class="sec-title">
            <span class="sec-eyebrow">Browse By Category</span>
            <h2>Find Your Perfect Premix</h2>
            <p>Explore our hand-curated collections — from morning Thepla to evening Bhajiya.</p>
        </div>
        <div class="cat-grid">

            <!-- Breakfast Collection -->
            <a href="product.php?cat=Breakfast+Collection" class="cat-card">
                <div class="cat-icon-wrap">
                    <div class="css-sun"></div>
                </div>
                <h3>Breakfast Collection</h3>
                <p>Start your day the Gujarati way — Thepla, Handvo &amp; more.</p>
                <div class="cat-arrow">
                    <svg class="cat-arrow-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <!-- Traditional Gujarati -->
            <a href="product.php?cat=Traditional+Gujarati" class="cat-card">
                <div class="cat-icon-wrap">
                    <div class="css-house">
                        <div class="css-house-roof"></div>
                        <div class="css-house-body"></div>
                        <div class="css-house-door"></div>
                    </div>
                </div>
                <h3>Traditional Gujarati</h3>
                <p>Authentic recipes passed down through generations.</p>
                <div class="cat-arrow">
                    <svg class="cat-arrow-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <!-- Steam and Serve -->
            <a href="product.php?cat=Steam+and+Serve" class="cat-card">
                <div class="cat-icon-wrap">
                    <div class="css-steam">
                        <div class="steam-line"></div>
                        <div class="steam-line"></div>
                        <div class="steam-line"></div>
                    </div>
                </div>
                <h3>Steam &amp; Serve</h3>
                <p>Soft, fluffy Dhokla and Khaman ready in minutes.</p>
                <div class="cat-arrow">
                    <svg class="cat-arrow-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <!-- Fry and Enjoy -->
            <a href="product.php?cat=Fry+and+Enjoy" class="cat-card">
                <div class="cat-icon-wrap">
                    <div class="css-flame"></div>
                </div>
                <h3>Fry &amp; Enjoy</h3>
                <p>Crispy Gota, Vada &amp; Bhajiya for every occasion.</p>
                <div class="cat-arrow">
                    <svg class="cat-arrow-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </div>
            </a>

            <!-- Qwiksy Innovations -->
            <a href="product.php?cat=Qwiksy+Innovations" class="cat-card">
                <div class="cat-icon-wrap">
                    <div class="css-bulb">
                        <div class="css-bulb-head"></div>
                        <div class="css-bulb-base"></div>
                        <div class="css-bulb-shine"></div>
                    </div>
                </div>
                <h3>Qwiksy Innovations</h3>
                <p>Exciting new launches — stay tuned for something special!</p>
                <div class="cat-arrow">
                    <svg class="cat-arrow-svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M5 12h14"/><path d="M12 5l7 7-7 7"/></svg>
                </div>
            </a>

        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="products-strip-section">
    <div class="products-scroller-wrap">
        <div class="sec-title">
            <span class="sec-eyebrow">Top Picks</span>
            <h2>Our Most-Loved Premixes</h2>
            <p>Scroll to explore — fresh out of our Gujarati kitchen.</p>
        </div>
        <div class="products-scroller" id="featuredScroller">
            <?php
            $pq = mysqli_query($conn, "SELECT * FROM products WHERE status='Available' ORDER BY id LIMIT 6");
            if ($pq && mysqli_num_rows($pq) > 0):
                while($p = mysqli_fetch_assoc($pq)):
                    $img = 'logo.jpg';
                    if (!empty($p['image'])) {
                        $img = (strpos($p['image'], '/') !== false) ? $p['image'] : 'uploads/' . $p['image'];
                    }
                    $stars = rand(4, 5);
            ?>
            <div class="prod-card">
                <div class="prod-card-img" style="position:relative;">
                    <button class="heart-btn" id="heart_<?php echo $p['id']; ?>"
                            onclick="event.stopPropagation(); toggleWishlist(<?php echo (int)$p['id']; ?>, '<?php echo addslashes($p['name']); ?>', <?php echo (float)$p['price']; ?>, '<?php echo addslashes($img); ?>')"
                            title="Save to Wishlist" type="button">
                        <svg id="heartSvg_<?php echo $p['id']; ?>" viewBox="0 0 24 24" fill="none" stroke="#8892A4" stroke-width="2">
                            <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/>
                        </svg>
                    </button>
                    <img src="<?php echo htmlspecialchars($img); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" onerror="this.src='logo.jpg'">
                </div>
                <div class="prod-card-body">
                    <div class="prod-card-cat"><?php echo htmlspecialchars($p['category']); ?></div>
                    <h3><?php echo htmlspecialchars($p['name']); ?></h3>
                    <div class="prod-card-stars">
                        <?php for($s=1; $s<=5; $s++): ?>
                        <div class="star<?php echo $s <= $stars ? '' : ' empty'; ?>"></div>
                        <?php endfor; ?>
                    </div>
                    <div class="prod-card-price">
                        &#8377;<?php echo number_format($p['price'], 2); ?>
                        <span>/pack</span>
                    </div>
                    <div class="prod-card-actions">
                        <button class="btn-atc" onclick="addToCartHome(<?php echo $p['id']; ?>, <?php echo htmlspecialchars(json_encode($p['name']), ENT_QUOTES); ?>, <?php echo $p['price']; ?>, <?php echo htmlspecialchars(json_encode($img), ENT_QUOTES); ?>)">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39A2 2 0 009.6 16h9.72a2 2 0 001.99-1.61L23 6H6"/></svg>
                            Add to Cart
                        </button>
                    </div>
                </div>
            </div>
            <?php endwhile; else: ?>
            <div class="empty-state" style="width:100%">
                <p>No products yet — check back soon!</p>
            </div>
            <?php endif; ?>
        </div>
        <div style="text-align:center; margin-top: 28px;">
            <a href="product.php" class="btn btn-outline">View All Products &rarr;</a>
        </div>
    </div>
</section>

<!-- Why Qwiksy -->
<section>
    <div class="section-wrap">
        <div class="sec-title">
            <span class="sec-eyebrow">Why Choose Us</span>
            <h2>The Qwiksy Promise</h2>
            <p>Six reasons why thousands of families trust us for their daily cooking.</p>
        </div>
        <div class="why-grid">

            <!-- 01 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">01</div>
                    <span class="why-badge">30+ Yrs Heritage</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                </div>
                <h3>Trusted Since 1991</h3>
                <p>Over 30 years of crafting authentic Kathiyawadi &amp; Gujarati premixes with traditional taste and consistency.</p>
            </div>

            <!-- 02 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">02</div>
                    <span class="why-badge">100% Pure &amp; Veg</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3>Zero Preservatives</h3>
                <p>No chemical preservatives, no artificial colors or additives. Pure high-grade pulses and spices only.</p>
            </div>

            <!-- 03 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">03</div>
                    <span class="why-badge">Ready in 10 Min</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </div>
                <h3>Ready in Minutes</h3>
                <p>From pack to plate in 10 minutes flat. Skip grain sorting and batter fermentation completely.</p>
            </div>

            <!-- 04 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">04</div>
                    <span class="why-badge">FSSAI Certified</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Hygienic Processing</h3>
                <p>Processed in our certified Anand facility with automated cleaning, grinding, and moisture-proof sealing.</p>
            </div>

            <!-- 05 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">05</div>
                    <span class="why-badge">20+ Varieties</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 00-2-2h-4a2 2 0 00-2 2v16"/></svg>
                </div>
                <h3>Wide Variety</h3>
                <p>From morning Thepla and Khaman to evening Gota &amp; Handvo — authentic taste for every mealtime.</p>
            </div>

            <!-- 06 -->
            <div class="why-card">
                <div class="why-card-top">
                    <div class="why-num">06</div>
                    <span class="why-badge">Fast Delivery</span>
                </div>
                <div class="why-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--orange)" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                </div>
                <h3>Easy Online Order</h3>
                <p>Order directly online with instant order tracking, saved addresses, and secure payment options.</p>
            </div>

        </div>
    </div>
</section>

<!-- Combo Offer -->
<style>
/* Combo */
.combo-section {
    padding: 72px 24px;
    background: linear-gradient(135deg, #FFF8EF 0%, #FFF0DA 50%, #FFF8EF 100%);
    position: relative;
    overflow: hidden;
}
[data-theme="dark"] .combo-section {
    background: linear-gradient(135deg, #0D1117 0%, #181f2c 50%, #0D1117 100%);
}
.combo-section::before {
    content: '';
    position: absolute;
    width: 500px; height: 500px;
    background: radial-gradient(circle, rgba(245,130,31,0.08) 0%, transparent 65%);
    top: -150px; right: -100px;
    border-radius: 50%;
    pointer-events: none;
}
.combo-section::after {
    content: '';
    position: absolute;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(245,130,31,0.06) 0%, transparent 65%);
    bottom: -100px; left: -60px;
    border-radius: 50%;
    pointer-events: none;
}
.combo-inner {
    max-width: 1160px;
    margin: 0 auto;
    position: relative;
    z-index: 2;
}

/* Main card */
.combo-card {
    background: #fff;
    border: 2px solid #F5C98A;
    border-radius: 22px;
    box-shadow: 0 8px 40px rgba(180,100,20,0.14);
    overflow: hidden;
    position: relative;
}
[data-theme="dark"] .combo-card {
    background: #1C2533;
    border-color: #3D2E12;
    box-shadow: 0 8px 40px rgba(0,0,0,0.4);
}

/* Most Popular Combo ribbon */
.combo-ribbon {
    position: absolute;
    top: 22px; right: -1px;
    background: linear-gradient(90deg, #D97706, #F5821F);
    color: #fff;
    font-size: 11.5px; font-weight: 800;
    letter-spacing: 0.07em;
    padding: 6px 20px 6px 16px;
    border-radius: 4px 0 0 4px;
    z-index: 10;
    box-shadow: -2px 2px 8px rgba(217,119,6,0.35);
}
.combo-ribbon::before {
    content: '';
    position: absolute;
    right: 0; bottom: -7px;
    border-width: 7px 7px 0 0;
    border-style: solid;
    border-color: #B45309 transparent transparent transparent;
}

/* Card header area */
.combo-header {
    background: linear-gradient(135deg, #122A4D 0%, #1E3D6B 55%, #122A4D 100%);
    padding: 32px 36px 28px;
    position: relative;
    overflow: hidden;
}
.combo-header::before {
    content: '';
    position: absolute;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(245,130,31,0.12) 0%, transparent 60%);
    top: -60px; right: -40px;
    border-radius: 50%;
}

.combo-badge-row {
    display: flex; gap: 10px; flex-wrap: wrap;
    align-items: center; margin-bottom: 16px;
}
.combo-badge {
    background: var(--orange);
    color: #fff;
    font-size: 10.5px; font-weight: 800;
    letter-spacing: 0.1em; text-transform: uppercase;
    padding: 4px 14px; border-radius: 50px;
}
.combo-badge.golden {
    background: linear-gradient(90deg, #D97706, #F59E0B);
}
.combo-badge.dark-badge {
    background: rgba(255,255,255,0.15);
    border: 1px solid rgba(255,255,255,0.25);
}

.combo-title {
    font-size: 30px; font-weight: 900;
    color: #fff; margin-bottom: 8px;
    letter-spacing: -0.5px; line-height: 1.15;
    position: relative; z-index: 2;
}
.combo-title span { color: #F5821F; }
.combo-subtitle {
    font-size: 14.5px; color: rgba(255,255,255,0.65);
    line-height: 1.6; position: relative; z-index: 2;
    max-width: 480px;
}

/* Pricing */
.combo-pricing-row {
    display: flex; align-items: center; gap: 18px;
    margin-top: 20px; position: relative; z-index: 2;
    flex-wrap: wrap;
}
.combo-price-now {
    font-size: 40px; font-weight: 900; color: #fff; line-height: 1;
}
.combo-price-now sub {
    font-size: 22px; font-weight: 700; vertical-align: top; margin-top: 4px;
}
.combo-price-was {
    font-size: 18px; color: rgba(255,255,255,0.45);
    text-decoration: line-through; font-weight: 500;
}
.combo-savings-badge {
    background: rgba(34,197,94,0.2);
    border: 1.5px solid rgba(34,197,94,0.5);
    color: #2ECC71;
    font-size: 12.5px; font-weight: 800;
    padding: 4px 14px; border-radius: 50px;
}

/* Countdown */
.combo-countdown {
    display: flex; align-items: center; gap: 10px;
    margin-top: 20px; position: relative; z-index: 2;
}
.countdown-label {
    font-size: 12px; font-weight: 600; color: rgba(255,255,255,0.55);
    text-transform: uppercase; letter-spacing: 0.08em;
}
.countdown-timer {
    display: flex; gap: 6px; align-items: center;
}
.cdown-unit {
    background: rgba(255,255,255,0.1);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 7px; padding: 5px 10px;
    text-align: center; min-width: 44px;
}
.cdown-num {
    display: block; font-size: 18px; font-weight: 900; color: #fff; line-height: 1;
}
.cdown-lbl {
    display: block; font-size: 9px; color: rgba(255,255,255,0.45);
    font-weight: 600; letter-spacing: 0.06em; margin-top: 2px;
}
.cdown-sep {
    font-size: 18px; font-weight: 800; color: var(--orange); margin-top: -4px;
}

/* Products grid in card */
.combo-products {
    padding: 32px 36px;
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
}
.combo-prod-card {
    background: #FFF8EF;
    border: 1.5px solid #FFE0C0;
    border-radius: 14px;
    overflow: hidden;
    transition: transform 0.3s ease, box-shadow 0.3s ease, border-color 0.25s;
    position: relative;
    cursor: default;
}
[data-theme="dark"] .combo-prod-card {
    background: #243047;
    border-color: #3D4F6B;
}
.combo-prod-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 28px rgba(245,130,31,0.18);
    border-color: #F5821F;
}
.combo-prod-img {
    width: 100%; height: 160px; object-fit: cover; display: block;
    transition: transform 0.4s ease;
}
.combo-prod-card:hover .combo-prod-img { transform: scale(1.07); }
.combo-prod-img-wrap { overflow: hidden; position: relative; }

.combo-prod-num {
    position: absolute; top: 8px; left: 8px;
    width: 26px; height: 26px; border-radius: 50%;
    background: linear-gradient(135deg, #D97706, #F5821F);
    color: #fff; font-size: 11px; font-weight: 800;
    display: flex; align-items: center; justify-content: center;
    z-index: 2; box-shadow: 0 2px 8px rgba(245,130,31,0.4);
}
.combo-prod-body { padding: 14px 16px 16px; }
.combo-prod-name {
    font-size: 14.5px; font-weight: 800; color: #122A4D; margin-bottom: 4px; line-height: 1.25;
}
[data-theme="dark"] .combo-prod-name { color: #E8ECF0; }
.combo-prod-desc { font-size: 11.5px; color: #5B6472; line-height: 1.5; margin-bottom: 9px; }
[data-theme="dark"] .combo-prod-desc { color: #8892A4; }
.combo-prod-price-row { display: flex; align-items: center; gap: 8px; }
.combo-prod-price {
    font-size: 15px; font-weight: 800; color: #F5821F;
}
.combo-prod-price-was {
    font-size: 12px; color: #999; text-decoration: line-through;
}

/* CTA footer of combo card */
.combo-footer {
    padding: 20px 36px 32px;
    border-top: 1.5px solid #FFE0C0;
    background: linear-gradient(90deg, #FFFDF9 0%, #FFF8EF 100%);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
}
[data-theme="dark"] .combo-footer {
    border-color: #2D3748;
    background: linear-gradient(90deg, #1a2235 0%, #1C2533 100%);
}

.combo-footer-text { flex: 1; }
.combo-footer-text h4 { font-size: 16px; font-weight: 800; color: #122A4D; margin-bottom: 3px; }
[data-theme="dark"] .combo-footer-text h4 { color: #E8ECF0; }
.combo-footer-text p  { font-size: 12.5px; color: #5B6472; }
[data-theme="dark"] .combo-footer-text p { color: #8892A4; }

.combo-buy-btn {
    display: inline-flex; align-items: center; gap: 10px;
    padding: 14px 32px; border-radius: 50px;
    background: linear-gradient(135deg, #D97706, #F5821F);
    color: #fff; font-size: 15px; font-weight: 800;
    cursor: pointer; border: none;
    box-shadow: 0 4px 20px rgba(245,130,31,0.4);
    transition: transform 0.25s ease, box-shadow 0.25s ease, opacity 0.2s;
    white-space: nowrap;
}
.combo-buy-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 28px rgba(245,130,31,0.5);
}
.combo-buy-btn:active { transform: translateY(0); }

.combo-guarantees {
    display: flex; gap: 18px; flex-wrap: wrap;
    font-size: 11.5px; color: #5B6472;
    align-items: center;
}
[data-theme="dark"] .combo-guarantees { color: #8892A4; }
.combo-guar-item { display: flex; align-items: center; gap: 5px; }
.guar-tick {
    width: 14px; height: 14px; border-radius: 50%;
    background: rgba(34,197,94,0.15); border: 1.5px solid rgba(34,197,94,0.5);
    display: flex; align-items: center; justify-content: center; flex-shrink: 0;
}
.guar-tick::after {
    content: '';
    width: 5px; height: 3px;
    border-left: 1.5px solid #22c55e;
    border-bottom: 1.5px solid #22c55e;
    transform: rotate(-45deg) translate(0.5px, -0.5px);
    display: block;
}

/* Responsive */
@media (max-width: 900px) {
    .combo-products { grid-template-columns: 1fr; gap: 14px; }
    .combo-header { padding: 24px 20px 20px; }
    .combo-products { padding: 20px; }
    .combo-footer { padding: 18px 20px 24px; flex-direction: column; align-items: flex-start; }
    .combo-title { font-size: 23px; }
    .combo-price-now { font-size: 32px; }
    .combo-ribbon { display: none; }
}
@media (min-width: 600px) and (max-width: 900px) {
    .combo-products { grid-template-columns: repeat(3, 1fr); }
}
</style>

<section class="combo-section">
<div class="combo-inner">

    <div class="sec-title" style="margin-bottom:36px;">
        <span style="display:inline-block; background:var(--orange-l); color:var(--orange); font-size:11.5px; font-weight:800; letter-spacing:0.12em; text-transform:uppercase; padding:4px 14px; border-radius:50px; border:1px solid var(--border);">Limited Time Deal</span>
        <h2 style="font-size:30px; font-weight:900; color:var(--text); margin:10px 0 8px; line-height:1.2;">Special Combo <span style="color:var(--orange);">Offer</span></h2>
        <p style="color:var(--text-soft); font-size:15px;">Our three best sellers — bundled together for your best breakfast spread.</p>
    </div>

    <div class="combo-card">

        <!-- Most Popular Ribbon -->
        <div class="combo-ribbon">Most Popular Combo</div>

        <!-- Header -->
        <div class="combo-header">
            <div class="combo-badge-row">
                <span class="combo-badge golden">Limited Time Offer</span>
                <span class="combo-badge dark-badge">Save &#8377;106</span>
                <span class="combo-badge dark-badge">Best Seller Bundle</span>
            </div>
            <div class="combo-title">Qwiksy Breakfast <span>Trio</span></div>
            <div class="combo-subtitle">
                Thepla Premix + Khichu Premix + Gota Premix — our top 3 best sellers,
                combined in one value pack. Serve all three and feed the whole family in under 30 minutes.
            </div>

            <!-- Pricing -->
            <div class="combo-pricing-row">
                <div class="combo-price-now">
                    <sub>&#8377;</sub>199
                </div>
                <div>
                    <div class="combo-price-was">&#8377;305 combined</div>
                    <div style="color:rgba(255,255,255,0.45); font-size:11.5px; margin-top:2px;">You save &#8377;106</div>
                </div>
                <div class="combo-savings-badge">Save 35%</div>
            </div>

            <!-- Countdown Timer -->
            <div class="combo-countdown">
                <div class="countdown-label">Offer Ends In</div>
                <div class="countdown-timer">
                    <div class="cdown-unit"><span class="cdown-num" id="cdH">00</span><span class="cdown-lbl">HRS</span></div>
                    <div class="cdown-sep">:</div>
                    <div class="cdown-unit"><span class="cdown-num" id="cdM">00</span><span class="cdown-lbl">MIN</span></div>
                    <div class="cdown-sep">:</div>
                    <div class="cdown-unit"><span class="cdown-num" id="cdS">00</span><span class="cdown-lbl">SEC</span></div>
                </div>
            </div>
        </div>

        <!-- Product Cards -->
        <div class="combo-products">

            <div class="combo-prod-card">
                <div class="combo-prod-img-wrap">
                    <img src="thepla.jpg" alt="Thepla Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                    <div class="combo-prod-num">01</div>
                </div>
                <div class="combo-prod-body">
                    <div class="combo-prod-name">Thepla Premix</div>
                    <div class="combo-prod-desc">Soft, spiced Theplas ready in minutes. Just add water and roll.</div>
                    <div class="combo-prod-price-row">
                        <span class="combo-prod-price">&#8377;110</span>
                        <span class="combo-prod-price-was">&#8377;130</span>
                    </div>
                </div>
            </div>

            <div class="combo-prod-card">
                <div class="combo-prod-img-wrap">
                    <img src="logo.jpg" alt="Khichu Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                    <div class="combo-prod-num">02</div>
                </div>
                <div class="combo-prod-body">
                    <div class="combo-prod-name">Khichu Premix</div>
                    <div class="combo-prod-desc">Comforting steamed Khichu with butter — home-style taste in minutes.</div>
                    <div class="combo-prod-price-row">
                        <span class="combo-prod-price">&#8377;90</span>
                        <span class="combo-prod-price-was">&#8377;105</span>
                    </div>
                </div>
            </div>

            <div class="combo-prod-card">
                <div class="combo-prod-img-wrap">
                    <img src="logo.jpg" alt="Gota Premix" class="combo-prod-img" onerror="this.src='logo.jpg'">
                    <div class="combo-prod-num">03</div>
                </div>
                <div class="combo-prod-body">
                    <div class="combo-prod-name">Gota Premix</div>
                    <div class="combo-prod-desc">Crispy monsoon-special Gota — perfect companion for chai time.</div>
                    <div class="combo-prod-price-row">
                        <span class="combo-prod-price">&#8377;100</span>
                        <span class="combo-prod-price-was">&#8377;120</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- CTA Footer -->
        <div class="combo-footer">
            <div class="combo-footer-text">
                <h4>Complete Breakfast Bundle</h4>
                <p>3 packs added to your cart together — no fuss, just flavour.</p>
            </div>
            <div style="display:flex; flex-direction:column; gap:10px; align-items:flex-end;">
                <div style="display:flex; gap:10px; flex-wrap:wrap; justify-content:flex-end;">
                    <button class="combo-buy-btn" onclick="addComboToCartOnly()" style="background:var(--card); color:var(--text); border:2px solid var(--orange); box-shadow:none;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39A2 2 0 009.6 16h9.72a2 2 0 001.99-1.61L23 6H6"/>
                        </svg>
                        Add Combo to Cart
                    </button>
                    <button class="combo-buy-btn" onclick="addComboToCart()">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                            <polyline points="9 18 15 12 9 6"/>
                        </svg>
                        Buy Combo — &#8377;199
                    </button>
                </div>
                <div class="combo-guarantees">
                    <div class="combo-guar-item"><div class="guar-tick"></div> Save &#8377;106</div>
                    <div class="combo-guar-item"><div class="guar-tick"></div> 100% Veg</div>
                    <div class="combo-guar-item"><div class="guar-tick"></div> Zero Preservatives</div>
                </div>
            </div>
        </div>

    </div>
</div>
</section>

<script>
/* Combo Countdown */
(function(){
    var key = 'qwiksy_combo_end';
    var end = parseInt(localStorage.getItem(key) || '0');
    var now = Math.floor(Date.now() / 1000);
    /* If no timer or expired, set new 23h 59m timer */
    if (!end || end < now) {
        end = now + (23 * 3600) + (59 * 60) + 59;
        localStorage.setItem(key, end.toString());
    }
    function tick(){
        var left = end - Math.floor(Date.now() / 1000);
        if (left < 0) { left = 0; }
        var h = Math.floor(left / 3600);
        var m = Math.floor((left % 3600) / 60);
        var s = left % 60;
        function pad(n){ return n < 10 ? '0' + n : '' + n; }
        var hEl = document.getElementById('cdH');
        var mEl = document.getElementById('cdM');
        var sEl = document.getElementById('cdS');
        if(hEl) hEl.textContent = pad(h);
        if(mEl) mEl.textContent = pad(m);
        if(sEl) sEl.textContent = pad(s);
        if(left > 0){ setTimeout(tick, 1000); }
        else {
            /* Reset timer for next day */
            var newEnd = Math.floor(Date.now()/1000) + (23*3600) + (59*60) + 59;
            localStorage.setItem(key, newEnd.toString());
            setTimeout(tick, 1000);
        }
    }
    tick();
})();

/* Add Combo to Cart Only */
function addComboToCartOnly(){
    var comboItem = {
        id: 999,
        name: 'Special Combo Offer (Thepla + Khichu + Gota Premix)',
        price: 199,
        image: 'logo.jpg',
        qty: 1
    };
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var found = false;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == comboItem.id) {
            cart[i].qty = (cart[i].qty || 1) + 1;
            found = true;
            break;
        }
    }
    if (!found) {
        cart.push(comboItem);
    }
    localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') { updateCartBadge(); }
    if (typeof showFloatingCartBar === 'function') {
        showFloatingCartBar(comboItem.name, comboItem.image, comboItem.price);
    }
}

/* Add Combo to Cart */
function addComboToCart(){
    if (window._isNavigating) return;
    window._isNavigating = true;

    var comboItem = {
        id: 999,
        name: 'Special Combo Offer (Thepla + Khichu + Gota Premix)',
        price: 199,
        image: 'logo.jpg',
        qty: 1
    };
    var cart = JSON.parse(localStorage.getItem('qwiksy_cart') || '[]');
    var found = false;
    for (var i = 0; i < cart.length; i++) {
        if (cart[i].id == comboItem.id) {
            cart[i].qty = (cart[i].qty || 1) + 1;
            found = true;
            break;
        }
    }
    if (!found) {
        cart.push(comboItem);
    }
    localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
    if (typeof updateCartBadge === 'function') { updateCartBadge(); }

    <?php if (!$isLogin): ?>
    window.location.href = 'login.php?redirect=Adderes.php';
    <?php else: ?>
    window.location.href = 'Adderes.php';
    <?php endif; ?>
}
</script>

<!-- Recipe Teaser -->
<section class="recipe-banner">
    <div class="recipe-banner-inner">
        <div class="recipe-deco-icon">
            <div class="css-book"></div>
        </div>
        <h2>Cook Something <span>Delicious</span> Today</h2>
        <p>
            Unlock the full flavour of our premixes with hand-curated recipe guides.
            Step-by-step instructions for every Qwiksy product — even kitchen beginners can nail it!
        </p>
        <a href="recipes.php" class="btn btn-primary btn-lg" style="background:#F5821F; border-color:#F5821F;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M2 3h6a4 4 0 014 4v14a3 3 0 00-3-3H2z"/><path d="M22 3h-6a4 4 0 00-4 4v14a3 3 0 013-3h7z"/></svg>
            Browse All Recipes
        </a>
    </div>
</section>

<!-- CTA -->
<section class="final-cta">
    <div style="max-width:560px; margin:0 auto;">
        <span class="sec-eyebrow">Get Started</span>
        <h2 style="margin-top:12px;">Ready to Cook?</h2>
        <p>Pick your favourite premix and bring authentic Gujarati flavours to your kitchen today.</p>
        <a href="product.php" class="btn btn-primary btn-lg">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 01-8 0"/></svg>
            Shop All Premixes
        </a>
    </div>
</section>

<script>
function addToCartHome(id, name, price, image) {
    if (typeof addToCart === 'function') {
        addToCart(id, name, price, image);
    } else {
        var cart = [];
        try { cart = JSON.parse(localStorage.getItem('qwiksy_cart')) || []; } catch(e) { cart = []; }
        var found = false;
        for (var i = 0; i < cart.length; i++) {
            if (cart[i].id == id) { cart[i].qty++; found = true; break; }
        }
        if (!found) {
            cart.push({ id: id, name: name, price: price, image: image, qty: 1 });
        }
        localStorage.setItem('qwiksy_cart', JSON.stringify(cart));
        if (typeof updateCartBadge === 'function') updateCartBadge();
        if (typeof showFloatingCartBar === 'function') showFloatingCartBar(name, image, price);
    }
}
</script>

<?php include "footer.php"; ?>
