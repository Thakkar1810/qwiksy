<footer class="site-footer">
    <div class="footer-wave">
        <svg viewBox="0 0 1200 50" preserveAspectRatio="none"><path d="M0,25 C200,55 400,0 600,25 C800,50 1000,5 1200,25 L1200,50 L0,50 Z" class="footer-wave-path"/></svg>
    </div>
    <div class="footer-inner">
        <div class="footer-brand">
            <div class="footer-logo-ring">
                <img src="logo.jpg" alt="Qwiksy">
            </div>
            <div>
                <h3>Qwiksy</h3>
                <p>Swad jo Dill mein rahe</p>
                <p class="footer-since">Est. 1991 &mdash; Anand, Gujarat</p>
                <div class="footer-badges">
                    <span class="f-badge">100% Veg</span>
                    <span class="f-badge">Zero Preservatives</span>
                    <span class="f-badge">Since 1991</span>
                </div>
            </div>
        </div>

        <div class="footer-col">
            <h4>Quick Links</h4>
            <a href="index.php">Home</a>
            <a href="product.php">Products</a>
            <a href="recipes.php">Recipe Ideas</a>
            <a href="reviews.php">Customer Reviews</a>
            <a href="about.php">About Us</a>
            <a href="contact.php">Contact</a>
        </div>

        <div class="footer-col">
            <h4>Our Collections</h4>
            <a href="product.php?cat=Breakfast+Collection">Breakfast Collection</a>
            <a href="product.php?cat=Traditional+Gujarati">Traditional Gujarati</a>
            <a href="product.php?cat=Steam+and+Serve">Steam and Serve</a>
            <a href="product.php?cat=Fry+and+Enjoy">Fry and Enjoy</a>
            <a href="product.php?cat=Qwiksy+Innovations">Qwiksy Innovations</a>
        </div>

        <div class="footer-col">
            <h4>Contact Us</h4>
            <div class="contact-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Anand,Gujarat 388001</span>
            </div>
            <div class="contact-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.87a16 16 0 0 0 6.22 6.22l.54-.54a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 17z"/></svg>
                <span>+91 9824337899</span>
            </div>
            <div class="contact-item">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                <span>hello@qwiksy.in</span>
            </div>
            <div class="contact-item">
                <a href="https://instagram.com/Qwiksy_India" target="_blank" class="footer-ig-link">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#E1306C" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line></svg>
                    <span>@Qwiksy_India</span>
                </a>
            </div>
        </div>
    </div>

    <div class="footer-bottom">
        <p>&copy; <?php echo date('Y'); ?> Qwiksy. All rights reserved.
        &nbsp;&bull;&nbsp; Swad jo Dill mein rahe &nbsp;&bull;&nbsp; Follow us on Instagram <a href="https://instagram.com/Qwiksy_India" target="_blank" style="color:#FF6B9B;text-decoration:none;font-weight:700;">@Qwiksy_India</a></p>
    </div>
</footer>

<style>
/* Footer */
:root {
    --footer-bg: #122A4D;
    --footer-text: #F1F5F9;
    --footer-heading: #FF9D42;
    --footer-sub: #FFB066;
    --footer-muted: #CBD5E1;
    --footer-border: rgba(255,255,255,0.15);
}
[data-theme="dark"] {
    --footer-bg: #070B12;
    --footer-text: #F1F5F9;
    --footer-heading: #F5821F;
    --footer-sub: #FF9D42;
    --footer-muted: #94A3B8;
    --footer-border: rgba(255,255,255,0.1);
}

.footer-wave { line-height: 0; margin-top: auto; }
.footer-wave svg { width: 100%; height: 38px; display: block; }
.footer-wave-path { fill: var(--footer-bg); transition: fill 0.3s ease; }

.site-footer {
    background: var(--footer-bg);
    color: var(--footer-text);
    margin-top: 0;
    transition: background 0.3s ease, color 0.3s ease;
}
.footer-inner {
    max-width: 1220px;
    margin: auto;
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.6fr;
    gap: 40px;
    padding: 14px 24px 36px;
}
.footer-brand { display: flex; align-items: flex-start; gap: 14px; }
.footer-logo-ring {
    width: 60px; height: 60px;
    border-radius: 50%;
    border: 2.5px dashed #F5821F;
    padding: 3px;
    display: flex; align-items: center; justify-content: center;
    flex-shrink: 0;
}
.footer-logo-ring img {
    width: 100%; height: 100%;
    border-radius: 50%; object-fit: cover;
}
.footer-brand h3 { font-size: 20px; font-weight: 900; color: #FFFFFF; margin-bottom: 4px; }
.footer-brand p  { font-size: 13px; color: var(--footer-sub); font-weight: 600; margin-bottom: 3px; }
.footer-since    { font-size: 11.5px !important; color: var(--footer-muted) !important; font-weight: 500; }
.footer-badges   { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 10px; }
.f-badge {
    background: rgba(245,130,31,0.18);
    color: #FFB066;
    border: 1px solid rgba(245,130,31,0.35);
    padding: 3px 11px; border-radius: 50px;
    font-size: 10.5px; font-weight: 700;
}

.footer-col h4 {
    font-size: 12px; text-transform: uppercase;
    letter-spacing: 1.2px; color: var(--footer-heading);
    font-weight: 800;
    margin-bottom: 14px; padding-bottom: 8px;
    border-bottom: 1.5px dashed var(--footer-border);
}
.footer-col a {
    display: flex; align-items: center; gap: 7px;
    color: var(--footer-text); font-size: 13.5px; font-weight: 500;
    margin-bottom: 10px; line-height: 1.55;
    text-decoration: none;
    transition: color 0.2s ease, transform 0.2s ease;
}
.footer-col a:hover {
    color: #F5821F !important;
    transform: translateX(4px);
}
.footer-col .contact-item {
    display: flex; align-items: flex-start; gap: 8px;
    color: var(--footer-text); font-size: 13.5px;
    margin-bottom: 10px; line-height: 1.55;
}
.contact-item span { color: var(--footer-text); font-size: 13px; font-weight: 500; }
.footer-col a svg, .footer-col .contact-item svg {
    color: #F5821F; flex-shrink: 0; margin-top: 2px;
}
.footer-ig-link {
    color: #FF6B9B !important;
    text-decoration: none;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: transform 0.2s ease;
}
.footer-ig-link:hover {
    transform: translateX(4px);
    color: #F5821F !important;
}

.footer-bottom {
    border-top: 1px solid var(--footer-border);
    text-align: center;
    padding: 18px 24px;
    font-size: 12.5px;
    color: var(--footer-muted);
    font-weight: 500;
}

@media (max-width: 900px) {
    .footer-inner { grid-template-columns: 1fr 1fr; }
}
@media (max-width: 600px) {
    .footer-inner { grid-template-columns: 1fr; }
    .footer-brand { flex-direction: column; }
}
</style>

</body>
</html>
