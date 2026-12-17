<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "config.php";

$pageTitle = 'About Us';
include "header.php";
?>
<style>
.about-wrap { max-width: 1000px; margin: 40px auto; padding: 0 20px 60px; }
.about-hero-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 40px; align-items: center; margin-bottom: 50px; }
.about-values { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 50px; }
.val-card { text-align: center; padding: 30px 20px; }
.val-icon { width: 50px; height: 50px; border-radius: 50%; background: var(--orange-l); color: var(--orange); display: flex; align-items: center; justify-content: center; margin: 0 auto 16px; }

/* Timeline design */
.tline { position: relative; max-width: 800px; margin: 40px auto; padding-left: 30px; border-left: 3px solid var(--border); }
.tline-item { position: relative; margin-bottom: 30px; }
.tline-dot { position: absolute; left: -38px; top: 4px; width: 14px; height: 14px; border-radius: 50%; background: var(--orange); border: 3px solid var(--bg); }
.tline-year { font-size: 18px; font-weight: 800; color: var(--orange); margin-bottom: 4px; }
.tline-content h4 { font-size: 15px; color: var(--navy); margin-bottom: 6px; }
.tline-content p { font-size: 13px; color: var(--text-soft); }

@media (max-width: 768px) { .about-hero-grid { grid-template-columns: 1fr; } .about-values { grid-template-columns: 1fr; } }

/* Logo box — always white to match logo.jpg background */
.about-logo-box {
    height: 280px;
    overflow: hidden;
    border-radius: var(--radius-lg);
    padding: 24px;
    background: #FFFFFF;
    border: 1.5px solid #E2E8F0;
    box-shadow: 0 4px 20px rgba(0,0,0,0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    transition: box-shadow 0.3s ease;
}
[data-theme="dark"] .about-logo-box {
    border-color: rgba(245,130,31,0.4);
    box-shadow: 0 4px 24px rgba(0,0,0,0.4), 0 0 0 1px rgba(245,130,31,0.18);
}
</style>

<div class="page-hero">
    <h1>Our Story</h1>
    <p>Bringing authentic Gujarati taste to kitchens worldwide since 1991</p>
</div>

<div class="about-wrap">
    <div class="about-hero-grid">
        <div>
            <h2 style="font-size: 26px;color:var(--navy);margin-bottom:18px;">Swad jo Dill mein rahe &mdash; Made in Anand</h2>
            <p style="margin-bottom:14px;color:var(--text-soft);">Founded in 1991 in Anand, the milk capital of India, Qwiksy began as a small family project to make healthy, easy-to-cook Gujarati morning snacks for busy college students and working parents.</p>
            <p style="color:var(--text-soft);">Our mission is simple: zero chemicals, zero preservatives, 100% vegetarian, and absolute loyalty to traditional taste. We blend high-grade pulses and spices in hygienic facilities so you get Nani's kitchen taste in just 10 minutes flat.</p>
        </div>
        <div class="about-logo-box">
            <img src="logo.jpg" alt="Qwiksy Logo" style="max-width: 100%; max-height: 100%; width: auto; height: auto; object-fit: contain; display: block;">
        </div>
    </div>

    <!-- Instagram Community Banner -->
    <div class="card-base" style="margin: 40px 0; padding: 28px 32px; background: linear-gradient(135deg, rgba(220, 39, 67, 0.08), rgba(204, 35, 102, 0.12), rgba(245, 130, 31, 0.08)); border: 1.5px solid rgba(220, 39, 67, 0.25); border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: space-between; gap: 20px; flex-wrap: wrap;">
        <div style="display:flex; align-items:center; gap:16px;">
            <div style="width:54px; height:54px; border-radius:14px; background:linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888); color:#fff; display:flex; align-items:center; justify-content:center; flex-shrink:0; box-shadow:0 6px 20px rgba(220, 39, 67, 0.35);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                </svg>
            </div>
            <div>
                <h3 style="font-size:18px; font-weight:800; color:var(--text); margin-bottom:3px;">Join Our Instagram Family</h3>
                <p style="font-size:13px; color:var(--text-soft);">Follow <strong style="color:#e1306c;">@Qwiksy_India</strong> for recipe reels, cooking tips, monsoon special offers &amp; customer stories!</p>
            </div>
        </div>
        <a href="https://instagram.com/Qwiksy_India" target="_blank" class="btn" style="background:linear-gradient(45deg, #f09433, #dc2743, #cc2366); color:#fff; font-weight:800; padding:10px 22px; border-radius:50px; text-decoration:none; display:inline-flex; align-items:center; gap:8px; box-shadow:0 4px 16px rgba(220,39,67,0.3); transition:transform 0.2s;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
            </svg>
            <span>Follow @Qwiksy_India</span>
        </a>
    </div>

    <!-- Core Values -->
    <div class="sec-title">
        <span class="sec-eyebrow">Our Values</span>
        <h2>What Drives Qwiksy</h2>
    </div>
    <div class="about-values">
        <div class="card-base val-card">
            <div class="val-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            </div>
            <h3>100% Pure &amp; Veg</h3>
            <p style="font-size:12.5px;color:var(--text-soft);margin-top:8px;">Zero chemical preservatives, zero artificial colours, strictly vegetarian formulations.</p>
        </div>
        <div class="card-base val-card">
            <div class="val-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <h3>Ready in 10 Min</h3>
            <p style="font-size:12.5px;color:var(--text-soft);margin-top:8px;">Skip sorting grains or fermenting batters. Just add water/yogurt and steam/fry.</p>
        </div>
        <div class="card-base val-card">
            <div class="val-icon">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <h3>Authentic Swad</h3>
            <p style="font-size:12.5px;color:var(--text-soft);margin-top:8px;">Tested and refined recipes matching the Kathiyawadi &amp; Charotar flavor traditions.</p>
        </div>
    </div>

    <!-- Timeline -->
    <div class="sec-title">
        <span class="sec-eyebrow">Milestones</span>
        <h2>Qwiksy Journey Timeline</h2>
    </div>
    <div class="tline">
        <div class="tline-item">
            <div class="tline-dot"></div>
            <div class="tline-year">1991</div>
            <div class="tline-content">
                <h4>Humble Beginnings</h4>
                <p>Started mixing flours in a home kitchen in Anand, supplying local dry grocery shops.</p>
            </div>
        </div>
        <div class="tline-item">
            <div class="tline-dot"></div>
            <div class="tline-year">2005</div>
            <div class="tline-content">
                <h4>Small Factory Setup</h4>
                <p>Inaugurated our GIDC facility with automatic cleaning &amp; packaging machinery.</p>
            </div>
        </div>
        <div class="tline-item">
            <div class="tline-dot"></div>
            <div class="tline-year">2018</div>
            <div class="tline-content">
                <h4>Gujarat-wide Network</h4>
                <p>Distributed to retail shelves across Vadodara, Ahmedabad, Surat, and Rajkot.</p>
            </div>
        </div>
        <div class="tline-item">
            <div class="tline-dot"></div>
            <div class="tline-year">2026</div>
            <div class="tline-content">
                <h4>Qwiksy Digital Launch</h4>
                <p>Complete tech rebuild bringing instant orders, customer dashboards, and digital recipe books.</p>
            </div>
        </div>
    </div>
</div>
<?php include "footer.php"; ?>
