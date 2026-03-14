<?php
/**
 * Template Name: About
 * Company intro, leadership, careers, testimonials.
 */
get_header();

$careers_url = 'https://careers.smartrecruiters.com/AntaresTech1';
?>
<main>
    <section class="page-hero">
        <span class="breadcrumb">» About</span>
        <h1>WHO WE ARE</h1>
        <p>Antares Tech is a lean and seasoned outfit of software designers crafting high value engineering solutions through technological solutions. We are traditionalists. We believe that strong fundamentals and a no-shortcut approach are the best way to move forward.</p>
    </section>

    <section class="leadership">
        <h2>Leadership</h2>
        <div class="leadership-grid">
            <?php
            $leaders = new WP_Query( [
                'post_type'      => 'leadership',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ] );
            if ( $leaders->have_posts() ) :
                while ( $leaders->have_posts() ) :
                    $leaders->the_post();
                    $role = get_post_meta( get_the_ID(), '_antares_leader_role', true ) ?: '';
                    ?>
                    <div class="leader-card">
                        <h3><?php the_title(); ?></h3>
                        <p class="role"><?php echo esc_html( $role ); ?></p>
                    </div>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                ?>
                <div class="leader-card">
                    <h3>Avinash Bhatia</h3>
                    <p class="role">CEO</p>
                </div>
                <div class="leader-card">
                    <h3>Pradeepta Sharma</h3>
                    <p class="role">Co-Founder and CPO</p>
                </div>
                <div class="leader-card">
                    <h3>Sanjit Das</h3>
                    <p class="role">Co-Founder: Business & Strategy</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="careers">
        <h2>Careers</h2>
        <p>From top to bottom, Antares is made up of curious and talented individuals who show up to do work they love. It's more than a career and an experience people put their whole selves into to get more out of. A prospective recruit undergoes grueling multi-round interviews where we assess the candidate from multiple angles including analytical skills, problem-solving, creative skills, and communication.</p>

        <div class="culture-grid">
            <?php
            $culture_items = [
                [ 'CULTURE OF INVOLVEMENT', 'We are a passionate engineering team and natural collaborators who don\'t confine our skills to the boundaries of a project. Every employee is given the freedom and encouraged to step up and contribute in ways that make the whole company better.' ],
                [ 'LIFE BEYOND WORK', 'Our people are the lifeline of our company and we strive to keep them happy, healthy, and passionate about their work. We believe in giving them the maximum flexibility and benefits to make the most of their lives outside of work.' ],
                [ 'SMALL IS BEAUTIFUL', 'Being a small company allows us to choose and pursue unique and challenging projects that create meaningful impact. This impact reverberates beyond our projects to the industry, individuals, and the world at large.' ],
                [ 'CONTINUOUS LEARNING', 'Our relationship with our people constitutes as lifelong mentors and mentees. We take pride in our craftsmanship and continuously stretch ourselves and push others to get the best out of us.' ],
            ];
            foreach ( $culture_items as $c ) :
                ?>
                <article class="culture-card">
                    <h3><?php echo esc_html( $c[0] ); ?></h3>
                    <p><?php echo esc_html( $c[1] ); ?></p>
                    <a href="<?php echo esc_url( $careers_url ); ?>" class="link-arrow" target="_blank" rel="noopener">View More →</a>
                </article>
                <?php
            endforeach;
            ?>
        </div>
    </section>

    <section class="testimonials">
        <h2>Employees Testimonies</h2>
        <div class="testimonial-grid">
            <?php
            $testimonials = new WP_Query( [
                'post_type'      => 'testimonial',
                'posts_per_page' => -1,
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ] );
            if ( $testimonials->have_posts() ) :
                while ( $testimonials->have_posts() ) :
                    $testimonials->the_post();
                    $author = get_the_title(); // Testimonial title = author name
                    ?>
                    <blockquote class="testimonial">
                        <p><?php echo wp_kses_post( get_the_content() ); ?></p>
                        <cite>— <?php echo esc_html( $author ); ?></cite>
                    </blockquote>
                    <?php
                endwhile;
                wp_reset_postdata();
            else :
                $static_testimonials = [
                    [ 'Working at Antares Tech indulges you in work that challenges you constantly! It has been a wonderful experience working at Antares! I\'ve been given every opportunity to learn and grow as a developer with an encouraging team backing me up.', 'Charutha B' ],
                    [ 'Working at Antares Tech indulges you in work that challenges you constantly! A great place to learn with ample learning scope. Flexible timing and a great working culture make Antares a favored destination.', 'Priyanku Sarmah' ],
                    [ 'Working at Antares Tech indulges you in work that challenges you constantly! A good place to learn and grow vertically as well as horizontally. Great work culture with unlimited freedom to unleash your creativity.', 'Kuldeep Bisht' ],
                    [ 'When I switched jobs and joined the company I immediately felt welcomed. I have enjoyed the trust being placed in me to get my work done without micromanagement. I look forward to the impact I/we can provide to our current and future clients.', 'Sourabh Joshi' ],
                ];
                foreach ( $static_testimonials as $t ) :
                    ?>
                    <blockquote class="testimonial">
                        <p><?php echo esc_html( $t[0] ); ?></p>
                        <cite>— <?php echo esc_html( $t[1] ); ?></cite>
                    </blockquote>
                    <?php
                endforeach;
            endif;
            ?>
        </div>
    </section>

    <section class="join-cta">
        <h2>Why Join Us?</h2>
        <p>From top to bottom, Antares is made up of curious and talented individuals who show up to do work they love.</p>
        <a href="<?php echo esc_url( $careers_url ); ?>" class="btn-primary" target="_blank" rel="noopener">Our Current Openings 👈</a>
    </section>
</main>

<?php
get_footer();
