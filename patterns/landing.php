<?php
/**
 * Title: Agency landing page
 * Slug: haohaomandarin/landing
 * Categories: featured
 * Description: Editable agency landing page based on the supplied design.
 */
defined( 'ABSPATH' ) || exit;
?>
<!-- wp:group {"className":"ref-home","layout":{"type":"default"}} -->
<div class="wp-block-group ref-home">
<!-- wp:group {"className":"ref-hero","layout":{"type":"default"}} -->
<div class="wp-block-group ref-hero">
<!-- wp:group {"className":"ref-pitch","layout":{"type":"default"},"style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( get_theme_file_uri( 'assets/reference/hero-horizon.webp' ) ); ?>"},"backgroundSize":"cover","backgroundPosition":"center"}}} -->
<div class="wp-block-group ref-pitch">
<!-- wp:paragraph {"className":"ref-kicker"} -->
<p class="ref-kicker">Digital business partner</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">WE <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">BUILD,</mark> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-cyan-color">SHIP</mark> AND GROW YOUR DIGITAL BUSINESS</h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>End-to-end digital solutions, product engineering and growth support to help you build, ship and scale faster. We turn ideas into reliable, scalable products with a strong focus on performance, quality and long-term business impact.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Turn ideas into digital products, faster and smarter</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Build, ship and scale with a reliable tech partner</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Grow your business with data-driven results</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#pricing">Get a package now</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( haohaomandarin_page_url( 'contact' ) ); ?>">Talk to us instead</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-quote","layout":{"type":"default"},"anchor":"quote"} -->
<div id="quote" class="wp-block-group ref-quote">
<!-- wp:paragraph {"className":"ref-kicker"} -->
<p class="ref-kicker">Start a project</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Get Your Free Quote</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-quote-intro"} -->
<p class="ref-quote-intro">Tell us about your project and get a quick, no-obligation quote.</p>
<!-- /wp:paragraph -->
<!-- wp:haohaomandarin/quote /-->
<!-- wp:paragraph {"className":"ref-quote-note"} -->
<p class="ref-quote-note">We’ll get back to you shortly with a custom quote.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-services","layout":{"type":"default"},"anchor":"services"} -->
<div id="services" class="wp-block-group ref-services">
<!-- wp:heading -->
<h2 class="wp-block-heading">End-to-end <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">builds</mark>, not just design files</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>From strategy and design to development, deployment and growth — we cover the entire product journey.</p>
<!-- /wp:paragraph -->
<!-- wp:haohaomandarin/services /-->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-process","layout":{"type":"default"}} -->
<div class="wp-block-group ref-process">
<!-- wp:heading -->
<h2 class="wp-block-heading">From first message to <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">live site</mark></h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"ref-steps","layout":{"type":"default"}} -->
<div class="wp-block-group ref-steps">
<!-- wp:group {"className":"ref-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/step-1.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Discovery</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We learn about your goals, users and requirements.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/step-2.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Solution &amp; Plan</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We outline the right approach, scope and timeline for your project.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/step-3.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Design</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We create user-focused, modern and scalable designs for your product.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/step-4.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Build &amp; Release</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We develop, test and launch a reliable solution that meets your goals.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/step-5.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Launch &amp; Grow</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We help you go live smoothly and support your growth over time.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-industries","layout":{"type":"default"}} -->
<div class="wp-block-group ref-industries">
<!-- wp:heading -->
<h2 class="wp-block-heading">Built for businesses that need <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">results,</mark> not just a website</h2>
<!-- /wp:heading -->
<!-- wp:group {"className":"ref-icons","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icons">
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-1.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">E-commerce</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Product catalogs and checkout flows.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-2.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Finance &amp; Banking</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Customer portals and finance dashboards.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-3.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Healthcare &amp; Wellness</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Appointment and patient intake tools.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-4.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Education &amp; Learning</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Course sites and learning platforms.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-5.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Travel &amp; Hospitality</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Booking and guest enquiry tools.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/industry-6.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Industry &amp; Operations</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Internal workflows and reporting.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-pricing","layout":{"type":"default"},"anchor":"pricing"} -->
<div id="pricing" class="wp-block-group ref-pricing">
<!-- wp:group {"className":"ref-pricing-head","layout":{"type":"default"}} -->
<div class="wp-block-group ref-pricing-head">
<!-- wp:group {"className":"ref-pricing-copy","layout":{"type":"default"}} -->
<div class="wp-block-group ref-pricing-copy">
<!-- wp:paragraph {"className":"ref-kicker"} -->
<p class="ref-kicker">A package</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Pick a package, or tell us <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">what you need</mark></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Choose from our ready-to-go packages or share your specific requirements and we’ll recommend the best fit.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-recommend","layout":{"type":"default"}} -->
<div class="wp-block-group ref-recommend">
<!-- wp:paragraph -->
<p>Not sure which package is right for you?</p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p><a href="<?php echo esc_url( haohaomandarin_page_url( 'contact' ) ); ?>">Get a quick recommendation →</a></p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-packages","layout":{"type":"default"}} -->
<div class="wp-block-group ref-packages">
<!-- wp:group {"className":"ref-package","layout":{"type":"default"}} -->
<div class="wp-block-group ref-package">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/package-1.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"ref-package-details","layout":{"type":"default"}} -->
<div class="wp-block-group ref-package-details">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">$899</mark> <small>/ project</small></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Core website setup</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Modern, responsive design</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Essential features</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( haohaomandarin_page_url( 'contact' ) ); ?>#quote">View this package →</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-package","layout":{"type":"default"}} -->
<div class="wp-block-group ref-package">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/package-2.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"ref-package-details","layout":{"type":"default"}} -->
<div class="wp-block-group ref-package-details">
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading"><mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">$1,999</mark> <small>/ project</small></h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Full web application solution</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Advanced features &amp; integrations</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Testing, deployment &amp; handover</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( haohaomandarin_page_url( 'contact' ) ); ?>#quote">View this package →</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-projects","layout":{"type":"default"},"anchor":"portfolio"} -->
<div id="portfolio" class="wp-block-group ref-projects">
<!-- wp:heading -->
<h2 class="wp-block-heading">Some of the <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">digital products</mark> we’ve built and helped grow</h2>
<!-- /wp:heading -->
<?php echo haohaomandarin_portfolio_grid(); ?>
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-security","layout":{"type":"default"}} -->
<div class="wp-block-group ref-security">
<!-- wp:group {"className":"ref-security-head","layout":{"type":"default"}} -->
<div class="wp-block-group ref-security-head">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/shield.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:group {"className":"ref-security-copy","layout":{"type":"default"}} -->
<div class="wp-block-group ref-security-copy">
<!-- wp:heading -->
<h2 class="wp-block-heading">Your <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">data</mark> and <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">payment</mark> are handled properly</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We follow best practices for data security, privacy and payment processing to keep your business protected.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icons","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icons">
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-1.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">SSL Encryption</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Encrypted connections for visitors.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-2.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Data Backup</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Backups to support site recovery.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-3.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Secure Payments</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Checkout through trusted providers.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-4.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">NDA Available</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Confidentiality agreements on request.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-5.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Safe &amp; Reliable</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Reliable hosting and release practices.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-icon-card","layout":{"type":"default"}} -->
<div class="wp-block-group ref-icon-card">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/security-6.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Uptime Monitoring</h3>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"ref-card-description"} -->
<p class="ref-card-description">Alerts when your site is unavailable.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-proof","layout":{"type":"default"}} -->
<div class="wp-block-group ref-proof">
<!-- wp:group {"className":"ref-proof-copy","layout":{"type":"default"}} -->
<div class="wp-block-group ref-proof-copy">
<!-- wp:paragraph {"className":"ref-kicker"} -->
<p class="ref-kicker">A proven approach</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Sites we’ve built consistently <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">rank,</mark> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-cyan-color">convert,</mark> and hold up under <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">real traffic</mark></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We build with performance, SEO and real users in mind — creating fast, reliable and scalable products that get results.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>SEO-ready foundations</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Fast and reliable builds</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Scalable for long-term growth</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-metrics","layout":{"type":"default"}} -->
<div class="wp-block-group ref-metrics">
<!-- wp:group {"className":"ref-metric","layout":{"type":"default"}} -->
<div class="wp-block-group ref-metric">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/metric-1.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">#1</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Top search visibility</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-metric","layout":{"type":"default"}} -->
<div class="wp-block-group ref-metric">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/metric-2.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">41</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Countries reached</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-metric","layout":{"type":"default"}} -->
<div class="wp-block-group ref-metric">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/metric-3.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">+156%</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Average traffic growth</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"className":"ref-metric","layout":{"type":"default"}} -->
<div class="wp-block-group ref-metric">
<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/reference/metric-4.webp' ) ); ?>" alt=""/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">12</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Industries served</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
