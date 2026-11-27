<?php
/**
 * Title: Agency landing page
 * Slug: haohaomandarin/landing
 * Categories: featured
 * Description: An editable landing page with services, packages, project examples and a quote form.
 * Inserter: yes
 *
 * @package HaoHaoMandarin
 */

defined( 'ABSPATH' ) || exit;
$asset_url = static function ( $filename ) {
	return esc_url( set_url_scheme( get_theme_file_uri( 'assets/' . $filename ), wp_parse_url( home_url(), PHP_URL_SCHEME ) ) );
};
?>
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-hero","align":"full","tagName":"section","style":{"background":{"backgroundImage":{"url":"<?php echo $asset_url( 'hero-grid.webp' ); ?>"},"backgroundPosition":"center center","backgroundSize":"cover"}}} -->
<section class="wp-block-group alignfull hh-hero">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-hero-inner","align":"wide"} -->
<div class="wp-block-group alignwide hh-hero-inner">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-hero-copy"} -->
<div class="wp-block-group hh-hero-copy">
<!-- wp:paragraph {"className":"hh-kicker"} -->
<p class="hh-kicker">Digital business partner</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":1} -->
<h1 class="wp-block-heading">WE <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">BUILD,</mark> <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-cyan-color">SHIP</mark> AND GROW YOUR DIGITAL BUSINESS</h1>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>From a first idea to a live product, we design, develop and launch websites, stores and web applications.</p>
<!-- /wp:paragraph -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Bring your product idea to market</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Build on a maintainable foundation</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Improve with real user feedback</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#pricing">Explore packages</a></div>
<!-- /wp:button -->
<!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#quote">Talk to us</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-quote","anchor":"quote"} -->
<div id="quote" class="wp-block-group hh-quote">
<!-- wp:paragraph {"className":"hh-kicker"} -->
<p class="hh-kicker">Start a project</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Get Your Free Quote</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Tell us what you have in mind and we’ll follow up about scope and timing.</p>
<!-- /wp:paragraph -->
<!-- wp:shortcode -->
[haohaomandarin_quote]
<!-- /wp:shortcode -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","anchor":"services","tagName":"section"} -->
<section id="services" class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">End-to-end <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">builds</mark>, not just design files</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hh-intro","align":"center"} -->
<p class="has-text-align-center hh-intro">From strategy and design to development, deployment and support.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-six"} -->
<div class="wp-block-group hh-grid hh-grid-six">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◇</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Web Development</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Responsive marketing sites and content platforms.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◫</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">E-commerce</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Online stores, catalogs and checkout flows.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▣</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Web Applications</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Custom dashboards, integrations and workflows.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">✦</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">UI/UX Design</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Prototypes, interface design and design systems.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">↗</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Launch & SEO</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Deployment and on-page search foundations.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◎</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Support</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Maintenance and improvements after launch.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","anchor":"process","tagName":"section"} -->
<section id="process" class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">From first message to <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">live site</mark></h2>
<!-- /wp:heading -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-five"} -->
<div class="wp-block-group hh-grid hh-grid-five">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◎</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Discovery</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We discuss your goals, audience and requirements.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▤</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Scope & Plan</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We agree on deliverables, priorities and timing.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">✦</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Design</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We map the experience and review the visual direction.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">⌘</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Build & Test</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We implement the site and test the main user journeys.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">↗</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Launch</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We deploy the site and walk you through handover.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","tagName":"section"} -->
<section class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-panel"} -->
<div class="wp-block-group hh-panel">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Built for businesses that need <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">results</mark></h2>
<!-- /wp:heading -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-six"} -->
<div class="wp-block-group hh-grid hh-grid-six">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◈</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Commerce</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Product catalogs and checkout.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▥</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Professional Services</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Service pages and lead enquiries.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">♡</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Health & Wellness</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Service information and booking journeys.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▤</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Education</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Course catalogs and enrolment journeys.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◇</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Hospitality</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Property pages and booking enquiries.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">⌘</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Operations</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Internal portals and workflows.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","anchor":"pricing","tagName":"section"} -->
<section id="pricing" class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:paragraph {"className":"hh-kicker"} -->
<p class="hh-kicker">Packages</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Pick a package, or tell us <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">what you need</mark></h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Choose a starting point. We confirm scope and pricing after reviewing your brief.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-two"} -->
<div class="wp-block-group hh-grid hh-grid-two">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card hh-price"} -->
<div class="wp-block-group hh-card hh-price">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◇</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Website Launch</h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Responsive website</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Editable WordPress pages</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Launch and handover</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#quote">Ask about Website Launch</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card hh-price"} -->
<div class="wp-block-group hh-card hh-price">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">↗</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Custom Build</h3>
<!-- /wp:heading -->
<!-- wp:list -->
<ul class="wp-block-list">
<!-- wp:list-item -->
<li>Custom workflows and integrations</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Testing and deployment</li>
<!-- /wp:list-item -->
<!-- wp:list-item -->
<li>Handover documentation</li>
<!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#quote">Ask about Custom Build</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section hh-portfolio","align":"full","anchor":"portfolio","tagName":"section"} -->
<section id="portfolio" class="wp-block-group alignfull hh-section hh-portfolio">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">Explore <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">example projects</mark></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hh-intro","align":"center"} -->
<p class="has-text-align-center hh-intro">Concepts that illustrate what each type of build can include.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-three"} -->
<div class="wp-block-group hh-grid hh-grid-three">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $asset_url( 'portfolio-analytics.webp' ); ?>" alt="Illustration of a blue analytics dashboard"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Analytics Dashboard</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Charts and reporting for operational teams.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $asset_url( 'portfolio-store.webp' ); ?>" alt="Illustration of a modern online store"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Online Storefront</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Product discovery, cart and checkout.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo $asset_url( 'portfolio-workflow.webp' ); ?>" alt="Illustration of a digital workflow interface"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Workflow Portal</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A shared interface for tracking work and approvals.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","anchor":"security","tagName":"section"} -->
<section id="security" class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:heading {"textAlign":"center"} -->
<h2 class="wp-block-heading has-text-align-center">How we plan for <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">data and payments</mark></h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"className":"hh-intro","align":"center"} -->
<p class="has-text-align-center hh-intro">Security and handover requirements are scoped for each project.</p>
<!-- /wp:paragraph -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-six"} -->
<div class="wp-block-group hh-grid hh-grid-six">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◇</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">HTTPS</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Encrypted traffic for public pages.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▥</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Backups</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>A backup plan matched to your hosting.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▣</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Payment Providers</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Established payment integrations where needed.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▤</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Access Controls</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Permissions aligned to editor and administrator roles.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◎</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Privacy</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Collect the data needed for each workflow.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">↗</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Monitoring</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Agree on uptime monitoring and support during handover.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"constrained"},"className":"hh-section","align":"full","anchor":"about","tagName":"section"} -->
<section id="about" class="wp-block-group alignfull hh-section">
<!-- wp:group {"layout":{"type":"default"},"align":"wide"} -->
<div class="wp-block-group alignwide">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-about-inner"} -->
<div class="wp-block-group hh-about-inner">
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group">
<!-- wp:paragraph {"className":"hh-kicker"} -->
<p class="hh-kicker">Our approach</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Build for <mark style="background-color:rgba(0, 0, 0, 0)" class="has-inline-color has-accent-color">real traffic</mark> and everyday updates</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>We consider accessibility, search and editing from the start, then test the workflows visitors and site editors use.</p>
<!-- /wp:paragraph -->
<!-- wp:buttons -->
<div class="wp-block-buttons">
<!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#quote">Discuss your project</a></div>
<!-- /wp:button -->
</div>
<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-grid hh-grid-two"} -->
<div class="wp-block-group hh-grid hh-grid-two">
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">↗</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Search</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Clear structure and metadata.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◈</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Responsive</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Layouts across screen sizes.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">▤</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Editable</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Page content managed in WordPress.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
<!-- wp:group {"layout":{"type":"default"},"className":"hh-card"} -->
<div class="wp-block-group hh-card">
<!-- wp:paragraph {"className":"hh-symbol"} -->
<p class="hh-symbol">◎</p>
<!-- /wp:paragraph -->
<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Handover</h3>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Practical guidance for site editors.</p>
<!-- /wp:paragraph -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</div>
<!-- /wp:group -->
</section>
<!-- /wp:group -->
