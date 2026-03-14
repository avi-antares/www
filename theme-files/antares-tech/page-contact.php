<?php
/**
 * Template Name: Contact
 * Address, hours, contact form options.
 */
get_header();
?>
<main>
    <section class="page-hero">
        <span class="breadcrumb">» Contact</span>
        <h1>Get In Touch</h1>
        <p>Reach out for technology consultation, general queries, or to report an issue.</p>
    </section>

    <section id="contact" class="contact contact-page">
        <h2>Get In touch</h2>
        <div class="contact-info">
            <p><strong>Address:</strong> Terracode Systems Private Limited, IS-304, Fourth Floor, Tower No. IS3, UTC Softech, Plot No. 35, Block – B, Sector 132, Noida, India – 201305</p>
            <p><strong>Hours:</strong> Monday - Friday: 10 AM - 7 PM</p>
            <p><strong>Choose option:</strong> Technology Consultation | General Query | Report an Issue</p>
        </div>
        <?php if ( shortcode_exists( 'contact-form-7' ) || shortcode_exists( 'wpforms' ) ) : ?>
            <div class="contact-form-wrap">
                <?php
                // Use Contact Form 7 or WPForms if available.
                if ( shortcode_exists( 'contact-form-7' ) ) {
                    echo do_shortcode( '[contact-form-7 id="1" title="Contact form 1"]' );
                } elseif ( shortcode_exists( 'wpforms' ) ) {
                    echo do_shortcode( '[wpforms id="1"]' );
                }
                ?>
            </div>
        <?php else : ?>
            <p class="contact-form-placeholder">To add a contact form, install Contact Form 7 or WPForms and create a form with options: Technology Consultation, General Query, Report an Issue.</p>
            <p><a href="mailto:info@antares-tech.com" class="btn-primary">Email us</a></p>
        <?php endif; ?>
    </section>
</main>

<?php
get_footer();
