<?php
/**
 * Front Page – matches www.antares-tech.com live design
 * Template Name: Front Page
 */
get_header();

$our_work_url = get_permalink( get_page_by_path( 'our-work' ) ) ?: home_url( '/our-work/' );
$about_url    = get_permalink( get_page_by_path( 'about' ) ) ?: home_url( '/about/' );
$live_uploads = 'https://antares-tech.com/wp-content/uploads/2021/07';
$live_images  = 'https://antares-tech.com/wp-content/themes/antares-tech/images';
?>

<section class="banner-sec">
	<div class="discover-scroll">
		<span>scroll to discover</span>
		<a href="#scroll-d"><img src="<?php echo esc_url( $live_images . '/semi-crcl.png' ); ?>" alt=""/></a>
	</div>

	<div class="ban-sld-outr">
		<div class="banner_pic">
			<img src="<?php echo esc_url( $live_uploads . '/banner-min.jpg' ); ?>" alt=""/>
		</div>
		<div class="banner_outr">
			<div class="container-fluid">
				<div class="banner_txt text-left">
					<h1>In The <span>Heart</span><br/> Of Things</h1>
				</div>
			</div>
		</div>
		<div class="our_expertse">
			<h2><span>Our</span> Expertise</h2>
			<div class="our_exper_inner">
				<div class="real-time swiper-container">
					<div class="swiper-wrapper">
						<div class="swiper-slide">
							<div class="our-inner">
								<h3>Real-Time Communication</h3>
								<div>
									<a href="javascript:void(0);"><img src="<?php echo esc_url( $live_uploads . '/real-time-pic-min.png' ); ?>" alt=""/></a>
									<a href="<?php echo esc_url( $our_work_url . '#webrtc_tab' ); ?>" class="real-time-crcl"><img src="<?php echo esc_url( $live_images . '/wht-arrow.png' ); ?>" alt=""/> Learn More</a>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="our-inner">
								<h3>Gaming</h3>
								<div>
									<a href="javascript:void(0);"><img src="<?php echo esc_url( $live_uploads . '/gaming-min.png' ); ?>" alt=""/></a>
									<a href="<?php echo esc_url( $our_work_url . '#mobility_tab' ); ?>" class="real-time-crcl"><img src="<?php echo esc_url( $live_images . '/wht-arrow.png' ); ?>" alt=""/> Learn More</a>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="our-inner">
								<h3>Web and Mobile</h3>
								<div>
									<a href="javascript:void(0);"><img src="<?php echo esc_url( $live_uploads . '/web-mobile-min.png' ); ?>" alt=""/></a>
									<a href="<?php echo esc_url( $our_work_url . '#webapp_tab' ); ?>" class="real-time-crcl"><img src="<?php echo esc_url( $live_images . '/wht-arrow.png' ); ?>" alt=""/> Learn More</a>
								</div>
							</div>
						</div>
						<div class="swiper-slide">
							<div class="our-inner">
								<h3>Data Visualization</h3>
								<div>
									<a href="javascript:void(0);"><img src="<?php echo esc_url( $live_uploads . '/data-min.png' ); ?>" alt=""/></a>
									<a href="<?php echo esc_url( $our_work_url . '#webapp_tab' ); ?>" class="real-time-crcl"><img src="<?php echo esc_url( $live_images . '/wht-arrow.png' ); ?>" alt=""/> Learn More</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="about-sec" id="scroll-d">
	<div class="container-fluid">
		<div class="what-make-outr">
			<div class="row align-items-center">
				<div class="col-md-7">
					<div class="abt-img"><img src="<?php echo esc_url( $live_uploads . '/what-make-pic-min.png' ); ?>" alt=""/></div>
				</div>
				<div class="col-md-5">
					<div class="abt-outr">
						<div class="cmn_hdr">
							<h2><span>What Makes</span> us Different</h2>
						</div>
						<div class="abt-cntnt mar-btm">
							<p>We create unique and innovative software solutions for our customers along with high-quality support services and a personal approach to any case. Our core expertise lies in building massively scalable WebRTC products and high traffic Web and Mobility applications.</p>
						</div>
						<a href="<?php echo esc_url( $about_url ); ?>" class="btn btn-primary cmn_btn"><img src="<?php echo esc_url( $live_images . '/wht-arrow.png' ); ?>" alt=""/> learn more</a>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="craft_sec">
		<div class="container-fluid">
			<div class="comn-hdr-outr">
				<div class="cmn_hdr wht text-left">
					<h2><span>Some Of</span> Our Crafts</h2>
					<p>We provide innovative solutions to expand business</p>
				</div>
			</div>

			<div class="teamslider-outr">
				<div class="video_slider_arrow">
					<div class="prev_innr"><div class="swiper-button-prev2"><i class="fa fa-chevron-left" aria-hidden="true"></i></div></div>
					<div class="prev_innr1"><div class="swiper-button-next2"><i class="fa fa-chevron-right" aria-hidden="true"></i></div></div>
				</div>
				<div class="team_slider swiper-container">
					<div class="swiper-wrapper">
						<?php
						$crafts = [
							[ 'Ultra Low Latency', $live_uploads . '/craft-pic1-min.png', 'A breakthrough in the field of audience engagement, this platform turns participants\' phones into a live mic and plays audio out at the venue via custom, optimized WebRTC. The customer is a leading global player in the A/V space. With our collective expertise in WebRTC core and audio streaming, we were able to achieve sub-100 ms mouth-to-ear latency — down from 500 to 600 ms with unoptimized WebRTC.' ],
							[ 'Analytics Platform', $live_uploads . '/craft-pic2-min.png', 'The customer is a leading financial and wealth management company. Their trading apps had fallen victim to their popularity and had become sluggish with increasing usage. Our solution brought down the heaviest of drills to seconds by designing an ETL process. We provided a performant analytics dashboard.' ],
							[ 'Data Visualisation and Reporting', $live_uploads . '/craft-pic3-min.png', 'Among our earliest clients, this US-based agri-consulting startup was weathering the drawbacks of their early offering. Our deliverable was an entire custom suite, that included a scalable cloud-based interactive and highly performant reporting solution.' ],
							[ 'Live Presentation Platform', $live_uploads . '/craft-pic4-min.png', 'This offering is a flavor of our WebRTC framework customized for the online teaching vertical. The customer is an established and well-known Ed-tech outfit. We overhauled the tech base completely.' ],
							[ 'Podcasts', $live_uploads . '/podcast-min.png', 'A different avatar of our RTC framework for a progressive startup that provides podcasters a flexible vehicle to deliver their content. Many of our strengths came together to deliver a platform that is low cost and offers high quality local recording.' ],
							[ 'Logistics made easy', $live_uploads . '/logistic-min.png', 'For this US-based supplier of sustainable and environment-friendly services in the agriculture chemicals field, we created a logistics system ground up. The solution has streamlined its operations by an order of magnitude.' ],
							[ 'Mobile diagnostic application', $live_uploads . '/Mobile-Diogonistic-min.png', 'The customer is a prominent European pharmaceutical company. The requirement and deliverable were to create a mobile diagnostic application for field personnel to create, submit and print submission forms.' ],
							[ 'e-Commerce application', $live_uploads . '/ecommerce-min.png', 'The client is an end-to-end distribution platform provider for retailers. We created a glitch-free iOS and Android mobile app with deal updates, real-time tracking, payment gateway, etc.' ],
						];
						foreach ( $crafts as $c ) :
							?>
							<div class="swiper-slide">
								<div class="exclusive_outr">
									<div class="product_pic">
										<img src="<?php echo esc_url( $c[1] ); ?>" alt=""/>
										<a href="javascript:void(0);" class="learn_mr"><?php echo esc_html( $c[0] ); ?></a>
										<div class="craft-txt">
											<p><?php echo esc_html( $c[2] ); ?></p>
										</div>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="product-develop-sec">
	<div class="container-fluid">
		<div class="cmn_hdr text-center">
			<h2><span>Product Development </span>Services</h2>
		</div>
		<div class="main-tb-outr">
			<div class="left-side-cont">
				<div class="faq_tb_rslt">
					<div class="faq_tb_imm"><img src="<?php echo esc_url( $live_uploads . '/web-application-pic-min.jpg' ); ?>" alt=""/></div>
				</div>
			</div>
			<div class="right-side-cont tabs-module vertical">
				<a href="<?php echo esc_url( $our_work_url . '#webrtc_tab' ); ?>" class="tab-inner" data-tab="webrtc">
					<div class="tab-trigger with-icon">
						<div class="icon"><img src="<?php echo esc_url( $live_uploads . '/tab-icn1-min.png' ); ?>" alt=""/></div>
					</div>
					<div class="t-txt">
						<h4 class="wbrtc">01. WebRTC</h4>
					</div>
				</a>
				<a href="<?php echo esc_url( $our_work_url . '#webapp_tab' ); ?>" class="tab-inner" data-tab="web">
					<div class="tab-trigger with-icon">
						<div class="icon"><img src="<?php echo esc_url( $live_uploads . '/tab-icn2-min.png' ); ?>" alt=""/></div>
					</div>
					<div class="t-txt">
						<h4 class="wbrtc">02. Web Application</h4>
					</div>
				</a>
				<a href="<?php echo esc_url( $our_work_url . '#mobility_tab' ); ?>" class="tab-inner" data-tab="mobile">
					<div class="tab-trigger with-icon">
						<div class="icon"><img src="<?php echo esc_url( $live_uploads . '/tab-icn3-min.png' ); ?>" alt=""/></div>
					</div>
					<div class="t-txt">
						<h4 class="wbrtc">03. Mobility Services</h4>
					</div>
				</a>
			</div>
		</div>
	</div>
</section>

<section class="our-allies-sec">
	<div class="container-fluid">
		<div class="cmn_hdr text-center">
			<h2><span>Our Clients</span> & Partners</h2>
		</div>
	</div>
</section>

<section class="get_in_sec" id="get_in">
	<div class="container-fluid">
		<div class="cmn_hdr text-center">
			<h2><span>Get In</span> touch</h2>
		</div>
		<div class="contact-info">
			<p><strong>Address:</strong> Terracode Systems Private Limited, IS-304, Fourth Floor, Tower No. IS3, UTC Softech, Plot No. 35, Block – B, Sector 132, Noida, India – 201305</p>
			<p><strong>Hours:</strong> Monday - Friday: 10 AM - 7 PM</p>
			<p><strong>Choose option:</strong> Technology Consultation | General Query | Report an Issue</p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
