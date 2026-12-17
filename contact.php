<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include_once "config.php";

$msg = '';
$msgType = '';

if (isset($_POST['send_message'])) {
    $name    = esc($conn, $_POST['name']);
    $email   = esc($conn, $_POST['email']);
    $subject = esc($conn, $_POST['subject']);
    $message = esc($conn, $_POST['message']);

    if (empty($name) || empty($email) || empty($message)) {
        $msg = "Please fill in all required fields."; $msgType = "error";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Please enter a valid email address."; $msgType = "error";
    } else {
        mysqli_query($conn, "INSERT INTO contact_messages (name, email, subject, message) VALUES ('$name', '$email', '$subject', '$message')");
        $msg = "Your message has been sent successfully! We'll reply within 24 hours.";
        $msgType = "success";
    }
}

$pageTitle = 'Contact Us';
include "header.php";
?>
<style>
/* Contact Page */

/* Hero */
.contact-hero {
    background: linear-gradient(135deg, #0D1117 0%, #122A4D 55%, #1E3D6B 100%);
    padding: 72px 24px 80px;
    text-align: center;
    position: relative;
    overflow: hidden;
}
.contact-hero::before {
    content: '';
    position: absolute;
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(245,130,31,0.13) 0%, transparent 65%);
    top: -180px; right: -100px; border-radius: 50%; pointer-events: none;
}
.contact-hero::after {
    content: '';
    position: absolute;
    width: 350px; height: 350px;
    background: radial-gradient(circle, rgba(245,130,31,0.07) 0%, transparent 65%);
    bottom: -80px; left: -60px; border-radius: 50%; pointer-events: none;
}
.contact-hero-inner { position: relative; z-index: 2; max-width: 600px; margin: 0 auto; }
.contact-eyebrow {
    display: inline-flex; align-items: center; gap: 8px;
    background: rgba(245,130,31,0.15); border: 1px solid rgba(245,130,31,0.3);
    color: #F5821F; font-size: 11px; font-weight: 800; letter-spacing: 1.6px;
    text-transform: uppercase; padding: 6px 18px; border-radius: 50px; margin-bottom: 20px;
}
.contact-eyebrow-dot {
    width: 6px; height: 6px; background: #F5821F; border-radius: 50%;
    animation: pulseDot 1.6s ease-in-out infinite;
}
@keyframes pulseDot {
    0%, 100% { opacity: 1; transform: scale(1); }
    50%       { opacity: 0.5; transform: scale(0.7); }
}
.contact-hero h1 {
    font-size: clamp(28px, 4.5vw, 46px); font-weight: 900; color: #fff;
    line-height: 1.18; margin-bottom: 14px;
}
.contact-hero h1 span { color: #F5821F; }
.contact-hero p { color: rgba(255,255,255,0.72); font-size: 15px; line-height: 1.7; margin: 0; }

/* Page wrap */
.contact-wrap { max-width: 1100px; margin: 0 auto; padding: 52px 24px 80px; }

/* Alert */
.ct-alert {
    padding: 16px 22px; border-radius: 12px; font-size: 14px; font-weight: 600;
    margin-bottom: 32px; display: flex; align-items: center; gap: 12px;
    animation: fadeSlideIn 0.4s ease;
}
@keyframes fadeSlideIn {
    from { opacity: 0; transform: translateY(-10px); }
    to   { opacity: 1; transform: translateY(0); }
}
.ct-alert-success { background: rgba(46,204,113,0.12); border: 1.5px solid rgba(46,204,113,0.4); color: #1a9e56; }
[data-theme="dark"] .ct-alert-success { color: #2ECC71; }
.ct-alert-error   { background: rgba(231,76,60,0.1);  border: 1.5px solid rgba(231,76,60,0.35);  color: #c0392b; }
[data-theme="dark"] .ct-alert-error   { color: #e74c3c; }

/* Main grid */
.contact-grid {
    display: grid;
    grid-template-columns: 1.4fr 1fr;
    gap: 32px;
    align-items: start;
}

/* Form card */
.ct-form-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 22px;
    box-shadow: 0 8px 32px rgba(0,0,0,0.07);
    overflow: hidden;
}
.ct-form-head {
    padding: 28px 32px 24px;
    background: linear-gradient(135deg, #122A4D 0%, #1E3D6B 100%);
    position: relative; overflow: hidden;
}
.ct-form-head::before {
    content: '';
    position: absolute; width: 220px; height: 220px; border-radius: 50%;
    background: radial-gradient(circle, rgba(245,130,31,0.18) 0%, transparent 70%);
    top: -80px; right: -60px; pointer-events: none;
}
.ct-form-head-eyebrow {
    font-size: 10.5px; font-weight: 800; color: #F5821F; text-transform: uppercase;
    letter-spacing: 1.4px; margin-bottom: 6px;
}
.ct-form-head h2 { font-size: 22px; font-weight: 900; color: #fff; margin-bottom: 6px; }
.ct-form-head p  { font-size: 13px; color: rgba(255,255,255,0.65); margin: 0; }
.ct-form-body { padding: 30px 32px 32px; }

/* Form fields */
.ct-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.ct-field { margin-bottom: 20px; }
.ct-label {
    display: block; font-size: 12.5px; font-weight: 700;
    color: var(--text-soft); margin-bottom: 7px; letter-spacing: 0.03em;
}
.ct-input {
    width: 100%; padding: 11px 16px;
    border: 1.5px solid var(--border);
    border-radius: 10px;
    background: var(--bg);
    color: var(--text);
    font-size: 14px;
    outline: none;
    transition: border-color 0.2s, box-shadow 0.2s;
    box-sizing: border-box;
}
.ct-input:focus {
    border-color: #F5821F;
    box-shadow: 0 0 0 3px rgba(245,130,31,0.12);
}
.ct-input::placeholder { color: var(--text-xs); }
textarea.ct-input { resize: vertical; min-height: 130px; }

/* Category select pills */
.ct-topic-row { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 20px; }
.ct-topic-pill {
    padding: 6px 16px; border-radius: 50px;
    border: 1.5px solid var(--border); background: var(--bg);
    color: var(--text-soft); font-size: 12px; font-weight: 600;
    cursor: pointer; transition: all 0.2s; user-select: none;
}
.ct-topic-pill:hover  { border-color: #F5821F; color: #F5821F; }
.ct-topic-pill.active { background: #F5821F; border-color: #F5821F; color: #fff; }

/* Submit button */
.ct-submit {
    width: 100%; padding: 14px; border-radius: 12px;
    background: linear-gradient(135deg, #D97706, #F5821F);
    color: #fff; font-size: 15px; font-weight: 800;
    border: none; cursor: pointer;
    box-shadow: 0 4px 18px rgba(245,130,31,0.38);
    transition: transform 0.2s, box-shadow 0.2s;
    display: flex; align-items: center; justify-content: center; gap: 10px;
}
.ct-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 26px rgba(245,130,31,0.5);
}

/* Right panel */
.ct-right { display: flex; flex-direction: column; gap: 20px; }

/* Info card */
.ct-info-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 20px;
    padding: 26px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.06);
}
.ct-info-title {
    font-size: 16px; font-weight: 900; color: var(--text);
    margin-bottom: 20px; display: flex; align-items: center; gap: 10px;
}
.ct-info-title-dot {
    width: 8px; height: 8px; border-radius: 50%;
    background: #F5821F;
}

/* Info items */
.ct-info-item {
    display: flex; align-items: flex-start; gap: 14px;
    padding: 14px 0;
    border-bottom: 1px dashed var(--border);
    transition: background 0.2s;
}
.ct-info-item:last-child { border-bottom: none; padding-bottom: 0; }
.ct-info-icon {
    width: 40px; height: 40px; border-radius: 12px;
    background: rgba(245,130,31,0.1); border: 1.5px solid rgba(245,130,31,0.2);
    color: #F5821F; display: flex; align-items: center; justify-content: center;
    flex-shrink: 0; transition: background 0.2s, transform 0.2s;
}
.ct-info-item:hover .ct-info-icon {
    background: rgba(245,130,31,0.2);
    transform: scale(1.06);
}
.ct-info-text h4 { font-size: 13px; font-weight: 800; color: var(--text); margin-bottom: 3px; }
.ct-info-text p  { font-size: 12.5px; color: var(--text-soft); line-height: 1.6; margin: 0; }
.ct-info-text a  { color: #F5821F; text-decoration: none; font-weight: 600; }
.ct-info-text a:hover { text-decoration: underline; }

/* Business hours card */
.ct-hours-card {
    background: linear-gradient(135deg, rgba(245,130,31,0.06) 0%, var(--card) 100%);
    border: 1.5px solid rgba(245,130,31,0.2);
    border-radius: 20px; padding: 22px;
}
.ct-hours-title {
    font-size: 14px; font-weight: 800; color: var(--text);
    margin-bottom: 14px; display: flex; align-items: center; gap: 8px;
}
.ct-hours-badge {
    background: rgba(46,204,113,0.15); border: 1px solid rgba(46,204,113,0.35);
    color: #2ECC71; font-size: 10px; font-weight: 800;
    padding: 2px 10px; border-radius: 50px; letter-spacing: 0.5px;
    text-transform: uppercase;
}
.ct-hour-row {
    display: flex; justify-content: space-between; align-items: center;
    padding: 7px 0; font-size: 12.5px;
    border-bottom: 1px solid var(--border);
}
.ct-hour-row:last-child { border-bottom: none; }
.ct-hour-day { font-weight: 700; color: var(--text); }
.ct-hour-time { color: var(--text-soft); font-weight: 500; }
.ct-hour-closed { color: #e74c3c; font-weight: 600; }

/* Social links card */
.ct-social-card {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 20px; padding: 22px;
}
.ct-social-title { font-size: 14px; font-weight: 800; color: var(--text); margin-bottom: 14px; }
.ct-social-row { display: flex; gap: 10px; flex-wrap: wrap; }
.ct-social-btn {
    display: inline-flex; align-items: center; gap: 7px;
    padding: 8px 16px; border-radius: 50px;
    font-size: 12px; font-weight: 700; text-decoration: none;
    border: 1.5px solid var(--border); color: var(--text-soft);
    transition: all 0.2s; background: var(--bg);
}
.ct-social-btn:hover { transform: translateY(-2px); }
.ct-social-btn.instagram:hover { background: rgba(228,64,95,0.1); border-color: #e4405f; color: #e4405f; }
.ct-social-btn.whatsapp:hover  { background: rgba(37,211,102,0.1); border-color: #25d366; color: #25d366; }
.ct-social-btn.youtube:hover   { background: rgba(255,0,0,0.08);    border-color: #FF0000; color: #FF0000; }

/* Floating trust badges */
.ct-trust-strip {
    display: grid; grid-template-columns: repeat(3, 1fr);
    gap: 14px; margin-top: 8px;
}
.ct-trust-item {
    background: var(--card);
    border: 1.5px solid var(--border);
    border-radius: 14px; padding: 16px 14px;
    text-align: center;
    transition: transform 0.25s, border-color 0.25s;
}
.ct-trust-item:hover { transform: translateY(-4px); border-color: rgba(245,130,31,0.4); }
.ct-trust-icon {
    width: 36px; height: 36px; border-radius: 10px;
    background: rgba(245,130,31,0.12); color: #F5821F;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 10px;
}
.ct-trust-num  { font-size: 20px; font-weight: 900; color: #F5821F; line-height: 1; }
.ct-trust-label { font-size: 11px; color: var(--text-soft); font-weight: 600; margin-top: 3px; }

/* Responsive */
@media (max-width: 880px) {
    .contact-grid { grid-template-columns: 1fr; }
    .ct-trust-strip { grid-template-columns: repeat(3, 1fr); }
}
@media (max-width: 560px) {
    .ct-row { grid-template-columns: 1fr; }
    .ct-form-head, .ct-form-body { padding-left: 20px; padding-right: 20px; }
    .ct-trust-strip { grid-template-columns: 1fr; }
}
</style>

<!-- Hero -->
<section class="contact-hero">
    <div class="contact-hero-inner">
        <div class="contact-eyebrow">
            <span class="contact-eyebrow-dot"></span>
            Get In Touch
        </div>
        <h1>We'd Love to <span>Hear</span> From You</h1>
        <p>Have a question, feedback, or bulk order enquiry? Drop us a message and our team will get back to you within 24 hours.</p>
    </div>
</section>

<div class="contact-wrap">

    <!-- Trust Strip -->
    <div class="ct-trust-strip" style="margin-bottom:36px;">
        <div class="ct-trust-item">
            <div class="ct-trust-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            </div>
            <div class="ct-trust-num">24 Hrs</div>
            <div class="ct-trust-label">Response Time</div>
        </div>
        <div class="ct-trust-item">
            <div class="ct-trust-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.87a16 16 0 0 0 6.22 6.22l.54-.54a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 17z"/></svg>
            </div>
            <div class="ct-trust-num">6 Days</div>
            <div class="ct-trust-label">Support / Week</div>
        </div>
        <div class="ct-trust-item">
            <div class="ct-trust-icon">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
            </div>
            <div class="ct-trust-num">100%</div>
            <div class="ct-trust-label">Query Resolved</div>
        </div>
    </div>

    <?php if ($msg): ?>
    <div class="ct-alert ct-alert-<?php echo ($msgType === 'success') ? 'success' : 'error'; ?>">
        <?php if ($msgType === 'success'): ?>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        <?php else: ?>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
        <?php endif; ?>
        <?php echo htmlspecialchars($msg); ?>
    </div>
    <?php endif; ?>

    <div class="contact-grid">

        <!-- Left: Form -->
        <div class="ct-form-card">
            <div class="ct-form-head">
                <div class="ct-form-head-eyebrow">Send a Message</div>
                <h2>How Can We Help?</h2>
                <p>Fill in the form and we will respond within one business day.</p>
            </div>
            <div class="ct-form-body">
                <!-- Topic Pills -->
                <div class="ct-field">
                    <div class="ct-label">Topic</div>
                    <div class="ct-topic-row" id="topicRow">
                        <div class="ct-topic-pill active" onclick="selectTopic(this, 'General Enquiry')">General Enquiry</div>
                        <div class="ct-topic-pill" onclick="selectTopic(this, 'Bulk Order')">Bulk Order</div>
                        <div class="ct-topic-pill" onclick="selectTopic(this, 'Feedback')">Feedback</div>
                        <div class="ct-topic-pill" onclick="selectTopic(this, 'Complaint')">Complaint</div>
                        <div class="ct-topic-pill" onclick="selectTopic(this, 'Partnership')">Partnership</div>
                    </div>
                    <input type="hidden" id="topicInput" value="General Enquiry">
                </div>

                <form method="POST" id="contactForm">
                    <input type="hidden" name="subject" id="subjectHidden" value="General Enquiry">
                    <div class="ct-row">
                        <div class="ct-field">
                            <label class="ct-label">Your Name <span style="color:#F5821F">*</span></label>
                            <input type="text" name="name" class="ct-input" placeholder="e.g. Priya Patel" required>
                        </div>
                        <div class="ct-field">
                            <label class="ct-label">Email Address <span style="color:#F5821F">*</span></label>
                            <input type="email" name="email" class="ct-input" placeholder="you@example.com" required>
                        </div>
                    </div>
                    <div class="ct-field">
                        <label class="ct-label">Phone Number <span style="color:var(--text-xs);">(Optional)</span></label>
                        <input type="tel" name="phone" class="ct-input" placeholder="+91 98XXX XXXXX">
                    </div>
                    <div class="ct-field">
                        <label class="ct-label">Your Message <span style="color:#F5821F">*</span></label>
                        <textarea name="message" class="ct-input" rows="5" placeholder="Tell us how we can help you..." required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="ct-submit">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        Send Message
                    </button>
                </form>
            </div>
        </div>

        <!-- Right: Info -->
        <div class="ct-right">

            <!-- Contact Info -->
            <div class="ct-info-card">
                <div class="ct-info-title">
                    <span class="ct-info-title-dot"></span>
                    Contact Information
                </div>
                <div class="ct-info-item">
                    <div class="ct-info-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <div class="ct-info-text">
                        <h4>Headquarters</h4>
                        <p>Qwiksy, Anand, Gujarat &mdash; 388001</p>
                    </div>
                </div>
                <div class="ct-info-item">
                    <div class="ct-info-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.38 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.87a16 16 0 0 0 6.22 6.22l.54-.54a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 21.73 17z"/></svg>
                    </div>
                    <div class="ct-info-text">
                        <h4>Phone / WhatsApp</h4>
                        <p><a href="tel:+919824337899">+91 98243 37899</a></p>
                        <p style="margin-top:2px;">Mon &ndash; Sat &nbsp;&bull;&nbsp; 9 AM &ndash; 6 PM</p>
                    </div>
                </div>
                <div class="ct-info-item">
                    <div class="ct-info-icon">
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </div>
                    <div class="ct-info-text">
                        <h4>Email</h4>
                        <p><a href="mailto:hello@qwiksy.in">hello@qwiksy.in</a></p>
                        <p style="margin-top:2px;"><a href="mailto:sales@qwiksy.in">sales@qwiksy.in</a></p>
                    </div>
                </div>
            </div>

            <!-- Business Hours -->
            <div class="ct-hours-card">
                <div class="ct-hours-title">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="#F5821F" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    Business Hours
                    <span class="ct-hours-badge">Open Now</span>
                </div>
                <div class="ct-hour-row"><span class="ct-hour-day">Monday &ndash; Friday</span><span class="ct-hour-time">9:00 AM &ndash; 6:00 PM</span></div>
                <div class="ct-hour-row"><span class="ct-hour-day">Saturday</span><span class="ct-hour-time">9:00 AM &ndash; 2:00 PM</span></div>
                <div class="ct-hour-row"><span class="ct-hour-day">Sunday</span><span class="ct-hour-closed">Closed</span></div>
            </div>

            <!-- Social Links -->
            <div class="ct-social-card">
                <div class="ct-social-title">Follow Qwiksy</div>
                <div class="ct-social-row">
                    <a href="https://instagram.com/Qwiksy_India" target="_blank" class="ct-social-btn instagram">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>
                        Instagram
                    </a>
                    <a href="https://wa.me/919824337899" target="_blank" class="ct-social-btn whatsapp">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                        WhatsApp
                    </a>
                    <a href="#" class="ct-social-btn youtube">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 0 0-1.95-1.96C18.88 4 12 4 12 4s-6.88 0-8.59.46A2.78 2.78 0 0 0 1.46 6.42 29 29 0 0 0 1 12a29 29 0 0 0 .46 5.58A2.78 2.78 0 0 0 3.41 19.6C5.12 20 12 20 12 20s6.88 0 8.59-.46a2.78 2.78 0 0 0 1.95-1.95A29 29 0 0 0 23 12a29 29 0 0 0-.46-5.58z"/><polygon points="9.75 15.02 15.5 12 9.75 8.98 9.75 15.02"/></svg>
                        YouTube
                    </a>
                </div>
            </div>

        </div><!-- /ct-right -->
    </div><!-- /contact-grid -->
</div>

<script>
function selectTopic(el, val) {
    var pills = document.querySelectorAll('.ct-topic-pill');
    for (var i = 0; i < pills.length; i++) { pills[i].classList.remove('active'); }
    el.classList.add('active');
    document.getElementById('subjectHidden').value = val;
}
</script>

<?php include "footer.php"; ?>
