<?php $flash = getFlash(); ?>

<!-- Page Banner -->
<section class="page-banner" style="background-image: url('https://fifaholidays.com/wp-content/uploads/2024/03/WhatsApp-Image-2024-03-05-at-8.55.59-PM.webp');">
    <div class="container">
        <h1>Contact Us</h1>
        <div class="breadcrumb">
            <a href="<?= BASE_URL ?>">Home</a>
            <span>/</span>
            <span>Contact</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <!-- Contact Info Cards -->
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:20px;margin-bottom:50px;">
            <div class="contact-info-card">
                <i class="fas fa-map-marker-alt"></i>
                <div>
                    <h4>Our Office</h4>
                    <p><?= clean(CONTACT_ADDRESS) ?></p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-phone"></i>
                <div>
                    <h4>Call Us</h4>
                    <p><a href="tel:<?= CONTACT_PHONE ?>"><?= CONTACT_PHONE ?></a></p>
                    <p><a href="tel:<?= CONTACT_PHONE_2 ?>"><?= CONTACT_PHONE_2 ?></a></p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fas fa-envelope"></i>
                <div>
                    <h4>Email Us</h4>
                    <p><a href="mailto:<?= CONTACT_EMAIL ?>"><?= CONTACT_EMAIL ?></a></p>
                    <p><a href="mailto:<?= CONTACT_EMAIL_2 ?>"><?= CONTACT_EMAIL_2 ?></a></p>
                </div>
            </div>
            <div class="contact-info-card">
                <i class="fab fa-whatsapp"></i>
                <div>
                    <h4>WhatsApp</h4>
                    <p><a href="https://wa.me/<?= WHATSAPP_NUMBER ?>" target="_blank">Chat with us</a></p>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <div class="contact-grid">
            <div>
                <h2 style="font-family:var(--font-heading);margin-bottom:20px;">Send Us a Message</h2>

                <?php if ($flash): ?>
                <div class="alert alert-<?= $flash['type'] === 'success' ? 'success' : 'error' ?>">
                    <?= clean($flash['message']) ?>
                </div>
                <?php endif; ?>

                <form method="POST" action="?page=contact">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Your Name *</label>
                            <input type="text" id="name" name="name" class="form-control" placeholder="Full name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="your@email.com">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="tel" id="phone" name="phone" class="form-control" placeholder="+91-XXXXXXXXXX">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" class="form-control" placeholder="What is this about?">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="message">Message *</label>
                        <textarea id="message" name="message" class="form-control" placeholder="Your message..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> Send Message
                    </button>
                </form>
            </div>

            <!-- Map placeholder -->
            <div>
                <h2 style="font-family:var(--font-heading);margin-bottom:20px;">Find Us</h2>
                <div style="background:var(--bg-card);border-radius:var(--radius);height:400px;border:1px solid var(--border-color);display:flex;align-items:center;justify-content:center;overflow:hidden;">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d212645.36690577!2d74.70513569762408!3d34.08356629813508!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x38e1092499ffa89d%3A0x6567a6b4cb581fcc!2sSrinagar%2C+Jammu+and+Kashmir!5e0!3m2!1sen!2sin!4v1"
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>
