<?php
require __DIR__ . '/config/data.php';
require __DIR__ . '/includes/icons.php';

$active            = 'contact';
$page_title        = 'Get in Touch — Book a Free Consultation';
$page_description  = 'Talk to MBSoft about your custom software, POS, HR, inventory, or website project. Book a free consultation and get a response within one business day.';
$page_path         = '/contact.php';

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
    <div class="container">
        <div class="breadcrumb"><a href="/index.php">Home</a> / <span>Get in Touch</span></div>
        <p class="eyebrow">Get in Touch</p>
        <h1>Let&rsquo;s Build Something That Moves Your Business Forward</h1>
        <p class="lead">Tell us about your project and we&rsquo;ll respond within one business day with next steps &mdash; no pressure, no obligation.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="contact-grid">
            <div>
                <p class="eyebrow">Company Information</p>
                <h2>Reach Us Directly</h2>

                <div class="info-list">
                    <div class="info-item">
                        <div class="icon-tile"><?= mb_icon('phone') ?></div>
                        <div>
                            <h4>Phone</h4>
                            <p><a href="tel:<?= htmlspecialchars($SITE['phone_href']) ?>"><?= htmlspecialchars($SITE['phone']) ?></a></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-tile"><?= mb_icon('email') ?></div>
                        <div>
                            <h4>Email</h4>
                            <p><a href="mailto:<?= htmlspecialchars($SITE['email']) ?>"><?= htmlspecialchars($SITE['email']) ?></a></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-tile"><?= mb_icon('location') ?></div>
                        <div>
                            <h4>Office</h4>
                            <p><?= htmlspecialchars($SITE['address']) ?></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="icon-tile"><?= mb_icon('clock') ?></div>
                        <div>
                            <h4>Business Hours</h4>
                            <p><?= htmlspecialchars($SITE['hours']) ?></p>
                        </div>
                    </div>
                </div>

                <div class="map-frame">
                    <iframe
                        src="https://www.google.com/maps?q=Philippines&output=embed"
                        title="MBSoft location map"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>

            <div class="card form-card">
                <h2>Request a Free Consultation</h2>
                <p style="margin-top:8px;">Fields marked <span class="text-gold">*</span> are required.</p>

                <form id="contact-form" novalidate style="margin-top:28px;">
                    <div id="form-status" class="form-status" role="status" aria-live="polite"></div>

                    <!-- Honeypot (hidden from real users) -->
                    <div style="position:absolute; left:-9999px; width:1px; height:1px; overflow:hidden;" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div class="form-row cols-2">
                        <div class="field">
                            <label for="name">Full Name <span class="req">*</span></label>
                            <input type="text" id="name" name="name" placeholder="Juan Dela Cruz" required minlength="2" maxlength="120">
                            <span class="field-error">Please enter your full name.</span>
                        </div>
                        <div class="field">
                            <label for="company">Company</label>
                            <input type="text" id="company" name="company" placeholder="Your Company Inc." maxlength="150">
                        </div>
                    </div>

                    <div class="form-row cols-2">
                        <div class="field">
                            <label for="email">Email Address <span class="req">*</span></label>
                            <input type="email" id="email" name="email" placeholder="you@company.com" required maxlength="150">
                            <span class="field-error">Please enter a valid email address.</span>
                        </div>
                        <div class="field">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone" placeholder="+63 9XX XXX XXXX" maxlength="20">
                            <span class="field-error">Please enter a valid phone number.</span>
                        </div>
                    </div>

                    <div class="form-row cols-2">
                        <div class="field">
                            <label for="industry">Industry <span class="req">*</span></label>
                            <select id="industry" name="industry" required>
                                <option value="">Select your industry</option>
                                <?php foreach ($CONTACT_OPTIONS['industry'] as $opt): ?>
                                <option value="<?= htmlspecialchars($opt) ?>"><?= htmlspecialchars($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error">Please select your industry.</span>
                        </div>
                        <div class="field">
                            <label for="project_type">Project Type <span class="req">*</span></label>
                            <select id="project_type" name="project_type" required>
                                <option value="">Select a project type</option>
                                <?php foreach ($CONTACT_OPTIONS['project_type'] as $opt): ?>
                                <option value="<?= htmlspecialchars($opt) ?>"><?= htmlspecialchars($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <span class="field-error">Please select a project type.</span>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="field">
                            <label for="budget">Estimated Budget</label>
                            <select id="budget" name="budget">
                                <option value="">Select a budget range</option>
                                <?php foreach ($CONTACT_OPTIONS['budget'] as $opt): ?>
                                <option value="<?= htmlspecialchars($opt) ?>"><?= htmlspecialchars($opt) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="field">
                            <label for="message">Project Description <span class="req">*</span></label>
                            <textarea id="message" name="message" rows="5" placeholder="Tell us what you're trying to build or the problem you're solving…" required minlength="10" maxlength="4000"></textarea>
                            <span class="field-error">Please tell us a little more about your project.</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block">Send Message</button>
                    <p class="form-note">By submitting, you agree to be contacted about your inquiry. We never share your information with third parties. See our <a href="/privacy-policy.php" class="text-gold">Privacy Policy</a>.</p>
                </form>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
