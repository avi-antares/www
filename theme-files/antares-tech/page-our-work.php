<?php
/**
 * Template Name: Our Work
 * Displays filterable project portfolio (All, Mobile, Web, WebRTC).
 */
get_header();

$our_work_page = get_page_by_path( 'our-work' );
$contact_url   = get_permalink( get_page_by_path( 'contact' ) ) ?: home_url( '/#contact' );
?>
<main>
    <section class="page-hero">
        <span class="breadcrumb">» Our Project</span>
        <h1>Our life's works</h1>
        <p>We put our hearts and souls into making every project we undertake the very best it can possibly be – and we don't stop until we get there.</p>
    </section>

    <div class="work-section">
        <div class="work-filters" id="webrtc_tab">
            <button class="filter-btn active" data-category="all">All</button>
            <button class="filter-btn" data-category="mobile" id="mobility_tab">Mobile</button>
            <button class="filter-btn" data-category="web" id="webapp_tab">Web</button>
            <button class="filter-btn" data-category="webrtc">Webrtc</button>
        </div>

        <div class="work-grid">
            <?php
            $projects = new WP_Query( [
                'post_type'      => 'project',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
                'post_status'    => 'publish',
            ] );

            if ( $projects->have_posts() ) :
                while ( $projects->have_posts() ) :
                    $projects->the_post();
                    $categories = get_the_terms( get_the_ID(), 'project_category' );
                    $cats       = is_array( $categories ) ? wp_list_pluck( $categories, 'slug' ) : [];
                    $cat        = ! empty( $cats ) ? $cats[0] : 'web';
                    ?>
                    <article class="work-card" data-category="<?php echo esc_attr( $cat ); ?>">
                        <h3><?php the_title(); ?></h3>
                        <p><?php echo esc_html( get_the_excerpt() ); ?></p>
                        <a href="<?php the_permalink(); ?>" class="link-arrow">View More →</a>
                    </article>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                // Fallback: static projects from original scraped content.
                $static_projects = [
                    [ 'Stethoscope Integration', 'webrtc', 'A Telehealth solution for a remote interactive session (audio/video) with Real-Time Stethoscope. The solution enables a patient\'s heartbeat or auscultations to be broadcast to remote physicians and consultants.' ],
                    [ 'Telehealth', 'webrtc', 'A massive Telehealth platform based on our in-house RTC framework. It has been designed for medical professionals to connect and consult with remote patients.' ],
                    [ 'PTZ Camera', 'webrtc', 'Native PTZ camera apps have been around for a long time. This WebRTC based solution allows PTZ cameras to be integrated into bespoke solutions for users to Web control remote cameras.' ],
                    [ 'Ultra-Low Latency', 'webrtc', 'A groundbreaking breakthrough in the field of audience participation at events, this platform turns participants\' phones into live microphones and plays audio out at the venue using WebRTC.' ],
                    [ 'Podcast', 'webrtc', 'The customer is a modern and visionary company that provides podcasters a flexible vehicle to deliver their content. Many of our strengths came together to deliver a platform that is low cost and offers high-quality local recording.' ],
                    [ 'Virtual Classroom', 'webrtc', 'We helped the customer build an online distributed microservices-based massive Virtual Classroom platform (using our WebRTC engine) that has enabled the business to run more than 10000+ online virtual classroom sessions in a day.' ],
                    [ 'Edtech', 'web', 'This offering is a flavor of our WebRTC framework customized for the online teaching vertical. The customer is an established and well-known brand. Our deliverable was to change the whole architecture by revamping the base technologies.' ],
                    [ 'Event Streaming', 'mobile', 'A live streaming solution on mobile devices to broadcast and record live sports events to audiences located remotely.' ],
                    [ 'WebRTC Starter Kit', 'web', 'An in-house RTC framework that has all the infrastructural development blocks for accelerated development of WebRTC based solutions.' ],
                    [ 'VOIP Integration', 'web', 'Plivo based integration to WebRTC based platform for allowing people to join video conferencing sessions from their mobile handset.' ],
                    [ 'Tutela', 'web', 'A completely custom-made test preparation experience for aspirants of competitive entrance exams such as SAT and ACT.' ],
                    [ 'Agritech Analytics', 'web', 'The customer is a US-based start-up in agricultural services. Our deliverable was a scalable cloud-based interactive and highly performant reporting solution.' ],
                    [ 'Data Visualisation', 'web', 'An interactive and highly performant Reporting solution that enables beautifully animated Visualizations. Enterprise-ready with SSOs and multi-tenancy.' ],
                    [ 'E-Commerce App', 'mobile', 'The client is an end-to-end distribution platform provider for retailers. We provided a full-featured e-Commerce app for both Android and iOS.' ],
                    [ 'Mobile Diagnostic App', 'mobile', 'We created a mobile and Web diagnostic application which can digitalize and automate the process of sample shipping and form submissions for veterinarians.' ],
                ];
                foreach ( $static_projects as $p ) :
                    ?>
                    <article class="work-card" data-category="<?php echo esc_attr( $p[1] ); ?>">
                        <h3><?php echo esc_html( $p[0] ); ?></h3>
                        <p><?php echo esc_html( $p[2] ); ?></p>
                        <a href="#" class="link-arrow">View More →</a>
                    </article>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </div>
</main>

<script>
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        this.classList.add('active');
        const cat = this.dataset.category;
        document.querySelectorAll('.work-card').forEach(card => {
            const show = cat === 'all' || card.dataset.category === cat;
            card.style.display = show ? 'block' : 'none';
        });
    });
});
</script>

<?php
get_footer();
