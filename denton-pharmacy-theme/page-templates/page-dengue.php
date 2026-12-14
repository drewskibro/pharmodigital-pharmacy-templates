<?php
/**
 * Template Name: Dengue Fever Vaccination
 * @package Denton_Pharmacy
 *
 * Private vaccination service page. Structure: hero (H1 w/ location + badge + CTA),
 * what is / understanding, stats, who it's for, pricing, what to expect, FAQ,
 * embedded Acuity booking calendar, final CTA.
 */

get_header();

$prefix = 'dengue';
$vaccine_name = dp_field('vaccine_name', 'Dengue Fever');
?>

<!-- ============================================
     HERO SECTION — Pattern A Light
     Badge, title (location in H1), description, 2 CTAs, trust pills, pricing card
     ============================================ -->
<section class="dengue-hero-section">
  <div class="dengue-hero-bg"></div>
  <div class="dengue-hero-dots"></div>
  <div class="dengue-hero-glow-1"></div>
  <div class="dengue-hero-glow-2"></div>
  <div class="section-container">
    <div class="dengue-hero-grid">

      <!-- Left: Content -->
      <div class="dengue-hero-content">
        <div class="section-badge">
          <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_hero_label', 'TRAVEL VACCINATION SERVICE')); ?></span>
        </div>

        <h1 class="dengue-hero-title">
          <span class="gradient-text"><?php echo esc_html(dp_field('vaccine_hero_title_highlight', 'Dengue Fever Vaccination')); ?></span>
          <?php echo esc_html(dp_field('vaccine_hero_title_rest', 'in Denton, Manchester')); ?>
        </h1>

        <p class="dengue-hero-description">
          <?php echo esc_html(dp_field('vaccine_hero_description', "Dengue vaccination may be considered for people aged 4 and over who have had dengue before. Our pharmacist checks your history and travel plans first.")); ?>
        </p>

        <div class="dengue-hero-actions">
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">
            <?php echo esc_html(dp_field('vaccine_cta_text', 'Book Dengue Vaccination')); ?>
            <i class="fas fa-arrow-right"></i>
          </a>
          <a href="tel:<?php echo esc_attr(dp_field('vaccine_phone', '01613362548')); ?>" class="cta-button secondary-cta">
            <i class="fas fa-phone"></i>
            <?php echo esc_html(dp_field('vaccine_phone_display', 'Call 0161 336 2548')); ?>
          </a>
        </div>

        <div class="dengue-hero-trust">
          <div class="dengue-hero-trust-item"><i class="fas fa-syringe"></i><span>2 Dose Course</span></div>
          <div class="dengue-hero-trust-item"><i class="fas fa-user-doctor"></i><span>No GP Referral Needed</span></div>
        </div>
      </div>

      <!-- Right: Pricing trust card + floating badge -->
      <div class="dengue-hero-visual">
        <div class="dengue-trust-card">
          <div class="dengue-trust-card-glow"></div>
          <div class="dengue-trust-card-inner">
            <div class="dengue-trust-card-header">
              <div class="dengue-trust-card-icon"><i class="fas fa-syringe"></i></div>
              <span class="dengue-trust-card-label">Dengue Vaccination Appointment</span>
            </div>
            <div class="dengue-trust-card-divider"></div>
            <ul class="dengue-trust-card-list">
              <li><i class="fas fa-check"></i> <span>From age 4, if you have had dengue before</span></li>
              <li><i class="fas fa-check"></i> <span>Our pharmacist checks suitability first</span></li>
              <li><i class="fas fa-check"></i> <span>Same-day appointments</span></li>
            </ul>
            <div class="dengue-trust-card-footer">
              <i class="fas fa-shield-halved"></i>
              <span>GPhC Registered Pharmacy</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Understanding Section -->
<section class="dengue-protect-section">
  <div class="section-container">
    <div class="dengue-protect-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_protect_badge', 'ABOUT THE SERVICE')); ?></span>
      </div>
      <h2 class="dengue-protect-title"><?php echo esc_html(dp_field('vaccine_protect_title', 'Dengue Fever Vaccination')); ?></h2>
      <p class="dengue-protect-desc"><?php echo esc_html(dp_field('vaccine_protect_desc', 'Dengue vaccination may be considered for people aged 4 and over who have had dengue before.')); ?></p>
    </div>

    <div class="dengue-protect-grid">
      <div class="dengue-protect-image-wrapper">
        <div class="dengue-protect-image-card">
          <?php
          $protect_image_id = dp_field('vaccine_protect_image');
          $protect_image_url = $protect_image_id ? wp_get_attachment_image_url($protect_image_id, 'large') : 'https://images.unsplash.com/photo-1691935443689-6f1133a29ce5?w=900&h=1000&fit=crop';
          if ($protect_image_url) : ?>
            <img src="<?php echo esc_url($protect_image_url); ?>" alt="<?php echo esc_attr(dp_field('vaccine_protect_image_alt', 'Dengue vaccination is given as an injection')); ?>" class="dengue-protect-image" />
          <?php endif; ?>
        </div>
      </div>

      <div class="dengue-protect-content">
        <h3 class="dengue-protect-subtitle"><?php echo esc_html(dp_field('vaccine_protect_subtitle', 'A 2 Dose Course, 3 Months Apart')); ?></h3>
        <p class="dengue-protect-text"><?php echo esc_html(dp_field('vaccine_protect_text', "Dengue fever is a viral infection spread by mosquitoes in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific Islands. The dengue vaccine is a live attenuated vaccine, given as 2 doses, 3 months apart. To have both doses before you travel, book your first dose at least 3 months before you go. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.")); ?></p>

        <ul class="dengue-protect-features">
          <?php if (have_rows('vaccine_protect_features')) : while (have_rows('vaccine_protect_features')) : the_row(); ?>
            <li class="dengue-protect-feature">
              <div class="icon"><i class="<?php echo esc_attr( dp_fa_class( get_sub_field('icon') ) ); ?>"></i></div>
              <div class="text">
                <strong><?php echo esc_html(get_sub_field('title')); ?></strong>
                <p><?php echo esc_html(get_sub_field('description')); ?></p>
              </div>
            </li>
          <?php endwhile; else : ?>
            <li class="dengue-protect-feature">
              <div class="icon"><i class="fas fa-syringe"></i></div>
              <div class="text"><strong>Given as 2 Doses</strong><p>The second dose is given 3 months after the first.</p></div>
            </li>
            <li class="dengue-protect-feature">
              <div class="icon"><i class="fas fa-clock"></i></div>
              <div class="text"><strong>Start Early</strong><p>The 2 doses are 3 months apart, so book early.</p></div>
            </li>
            <li class="dengue-protect-feature">
              <div class="icon"><i class="fas fa-earth-asia"></i></div>
              <div class="text"><strong>Where Dengue Is Found</strong><p>Dengue is found in places such as Thailand, Indonesia, Vietnam, Brazil and the Caribbean.</p></div>
            </li>
          <?php endif; ?>
        </ul>

        <div class="dengue-protect-actions">
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">Book Appointment</a>
          <a href="tel:<?php echo esc_attr(dp_field('vaccine_phone', '01613362548')); ?>" class="cta-button secondary-cta">Call 0161 336 2548</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<section class="dengue-stats-section">
  <div class="section-container">
    <div class="dengue-stats-bar">
      <?php if (have_rows('vaccine_stats')) : $stat_i = 0; while (have_rows('vaccine_stats')) : the_row(); $stat_i++; ?>
        <?php if ($stat_i > 1) : ?><div class="dengue-stat-divider"></div><?php endif; ?>
        <div class="dengue-stat-item">
          <div class="icon"><i class="<?php echo esc_attr( dp_fa_class( get_sub_field('icon') ) ); ?>"></i></div>
          <div class="content">
            <span class="number"><?php echo esc_html(get_sub_field('number')); ?></span>
            <span class="label"><?php echo esc_html(get_sub_field('label')); ?></span>
          </div>
        </div>
      <?php endwhile; else : ?>
        <div class="dengue-stat-item"><div class="icon"><i class="fas fa-syringe"></i></div><div class="content"><span class="number">2 Doses</span><span class="label">3 Months Apart</span></div></div>
        <div class="dengue-stat-divider"></div>
        <div class="dengue-stat-item"><div class="icon"><i class="fas fa-child-reaching"></i></div><div class="content"><span class="number">Age 4+</span><span class="label">With Previous Dengue</span></div></div>
        <div class="dengue-stat-divider"></div>
        <div class="dengue-stat-item"><div class="icon"><i class="fas fa-calendar-check"></i></div><div class="content"><span class="number">Same Day</span><span class="label">Appointments</span></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- About Section -->
<section class="dengue-about-section">
  <div class="section-container">
    <div class="dengue-about-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_about_badge', 'KNOW THE FACTS')); ?></span>
      </div>
      <h2 class="dengue-about-title"><?php echo esc_html(dp_field('vaccine_about_title', 'What is Dengue Fever?')); ?></h2>
      <p class="dengue-about-desc"><?php echo esc_html(dp_field('vaccine_about_desc', 'A mosquito-borne infection common across many tropical travel destinations')); ?></p>
    </div>

    <div class="dengue-about-content-grid">
      <div class="dengue-about-image-wrapper">
        <div class="dengue-about-image-card">
          <?php
          $about_image_id = dp_field('vaccine_about_image');
          $about_image_url = $about_image_id ? wp_get_attachment_image_url($about_image_id, 'large') : 'https://images.unsplash.com/photo-1707943768467-84fe5c76a40c?w=900&h=900&fit=crop';
          if ($about_image_url) : ?>
            <img src="<?php echo esc_url($about_image_url); ?>" alt="<?php echo esc_attr(dp_field('vaccine_about_image_alt', 'A mosquito on skin. Dengue spreads through mosquito bites.')); ?>" />
          <?php endif; ?>
        </div>
      </div>

      <div class="dengue-about-cards-grid">
        <?php if (have_rows('vaccine_about_cards')) : while (have_rows('vaccine_about_cards')) : the_row(); ?>
          <div class="dengue-info-card">
            <div class="icon"><i class="<?php echo esc_attr( dp_fa_class( get_sub_field('icon') ) ); ?>"></i></div>
            <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
            <p><?php echo esc_html(get_sub_field('description')); ?></p>
          </div>
        <?php endwhile; else : ?>
          <div class="dengue-info-card"><div class="icon"><i class="fas fa-mosquito"></i></div><h3>Mosquito-Borne Virus</h3><p>Spread by daytime-biting Aedes mosquitoes, common in tropical and subtropical regions.</p></div>
          <div class="dengue-info-card"><div class="icon"><i class="fas fa-temperature-high"></i></div><h3>Flu-Like Symptoms</h3><p>High fever, severe headache, muscle and joint pain, and a rash are typical.</p></div>
          <div class="dengue-info-card"><div class="icon"><i class="fas fa-earth-asia"></i></div><h3>Found Widely</h3><p>Common across many parts of Asia, Africa, the Caribbean, Central and South America and the Pacific.</p></div>
          <div class="dengue-info-card"><div class="icon"><i class="fas fa-shield-virus"></i></div><h3>Avoid Mosquito Bites</h3><p>The vaccine does not protect everyone, so you still need to avoid mosquito bites.</p></div>
        <?php endif; ?>
      </div>
    </div>

    <div class="dengue-about-callout">
      <div class="badge"><?php echo esc_html(dp_field('vaccine_callout_badge', 'GOOD TO KNOW')); ?></div>
      <h3><?php echo esc_html(dp_field('vaccine_callout_title', 'Higher-Risk Groups')); ?></h3>
      <p><?php echo esc_html(dp_field('vaccine_callout_text', "Severe dengue is rare in travellers, but dengue can be more serious for children, older travellers and anyone who has had dengue before. Avoiding mosquito bites matters for everyone travelling to an area with dengue.")); ?></p>
    </div>
  </div>
</section>

<!-- Who Is It For -->
<section class="dengue-needs-section">
  <div class="section-container">
    <div class="dengue-needs-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_needs_badge', 'WHO IS IT FOR')); ?></span>
      </div>
      <h2 class="dengue-needs-title"><?php echo esc_html(dp_field('vaccine_needs_title', 'Who can have this vaccine?')); ?></h2>
      <p class="dengue-needs-desc"><?php echo esc_html(dp_field('vaccine_needs_desc', 'Our pharmacist checks this with you before any dose')); ?></p>
    </div>

    <div class="dengue-needs-grid">

      <!-- Recommended (green) -->
      <div class="nhs-card nhs-card-green">
        <div class="nhs-card-topbar"></div>
        <div class="nhs-card-content">
          <div class="nhs-card-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          </div>
          <span class="nhs-card-badge">May Be Suitable For</span>
          <h3 class="nhs-card-title">For people aged 4 and over who have had dengue before</h3>
          <p class="nhs-card-desc">You may be able to have it if you have had dengue before and our pharmacist can confirm it, and you are travelling to an area where dengue is found or are exposed to it through your work. Our pharmacist checks this before any dose.</p>
          <ul class="nhs-card-list">
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Had dengue before, and our pharmacist can confirm it</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Aged 4 and over (under 16s need a parent or guardian's consent)</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Travelling to an area with dengue, or exposed through work</span></li>
          </ul>
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="nhs-card-btn">Book Now</a>
        </div>
      </div>

      <!-- Especially useful (orange) -->
      <div class="nhs-card nhs-card-orange">
        <div class="nhs-card-topbar"></div>
        <div class="nhs-card-content">
          <div class="nhs-card-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          </div>
          <span class="nhs-card-badge">Not Suitable For</span>
          <h3 class="nhs-card-title">When We Cannot Give It</h3>
          <p class="nhs-card-desc">We cannot give the dengue vaccine to:</p>
          <ul class="nhs-card-list">
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg><span>Anyone who has not had dengue before, or whose past dengue our pharmacist cannot confirm</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg><span>Children under 4</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg><span>Anyone who is pregnant or breastfeeding</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg><span>Anyone with a weakened immune system, because of an illness or a treatment</span></li>
          </ul>
          <p class="nhs-card-desc">If you had dengue in the last 12 months and it was confirmed by a test, we wait until a full year has passed since that infection. There are other medical reasons we may not be able to give it, such as some allergies or a fever on the day. Our pharmacist checks these with you.</p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Pricing Section -->
<section class="dengue-pricing-section" id="pricing">
  <div class="section-container">
    <div class="dengue-pricing-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_pricing_badge', 'TRANSPARENT PRICING')); ?></span>
      </div>
      <h2 class="dengue-pricing-title"><?php echo esc_html(dp_field('vaccine_pricing_title', 'Dengue Fever Vaccination Pricing')); ?></h2>
      <p class="dengue-pricing-desc"><?php echo esc_html(dp_field('vaccine_pricing_desc', 'Dengue vaccination costs £100 per dose. The course is 2 doses, 3 months apart. We can only give it to people aged 4 and over who have had dengue before. Our pharmacist must be able to confirm this, and must check that the vaccine is suitable for you.')); ?></p>
    </div>

    <div class="dengue-pricing-grid">
      <div class="dengue-pricing-card featured">
        <div class="dengue-pricing-ribbon">Per Dose</div>
        <h3 class="dengue-pricing-name"><?php echo esc_html(dp_field('vaccine_price_name', 'Dengue Vaccination')); ?></h3>
        <?php if (dp_field('vaccine_price_amount', '£100')) : ?>
        <div class="dengue-pricing-amount">
          <span class="price"><?php echo esc_html(dp_field('vaccine_price_amount', '£100')); ?></span>
          <span class="per"><?php echo esc_html(dp_field('vaccine_price_unit', 'per dose, 2 doses needed')); ?></span>
        </div>
        <?php endif; ?>
        <ul class="dengue-pricing-includes">
          <li><i class="fas fa-check"></i> Administration by our pharmacist</li>
          <li><i class="fas fa-check"></i> Travel risk assessment &amp; advice</li>
          <li><i class="fas fa-check"></i> Second dose due 3 months after the first</li>
          <li><i class="fas fa-check"></i> From age 4, if you have had dengue before</li>
        </ul>
        <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">Book Appointment</a>
      </div>
    </div>

    <p class="dengue-pricing-note"><?php echo esc_html(dp_field('vaccine_price_note', 'We cannot give it if you are pregnant, breastfeeding or have a weakened immune system. If you are planning a pregnancy, the advice is to delay vaccination, so please talk to our pharmacist first. Please avoid becoming pregnant for at least 1 month after each dose.')); ?></p>
  </div>
</section>

<!-- What To Expect -->
<section class="dengue-details-section">
  <div class="section-container">
    <div class="dengue-details-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_details_badge', 'WHAT TO EXPECT')); ?></span>
      </div>
      <h2 class="dengue-details-title"><?php echo esc_html(dp_field('vaccine_details_title', 'What to expect at your appointment')); ?></h2>
      <p class="dengue-details-desc"><?php echo esc_html(dp_field('vaccine_details_desc', 'A simple, friendly visit to our Denton clinic')); ?></p>
    </div>

    <div class="dengue-details-grid">
      <?php if (have_rows('vaccine_details')) : while (have_rows('vaccine_details')) : the_row(); ?>
        <div class="dengue-detail-card">
          <div class="icon"><i class="<?php echo esc_attr( dp_fa_class( get_sub_field('icon') ) ); ?>"></i></div>
          <h3><?php echo esc_html(get_sub_field('title')); ?></h3>
          <p><?php echo esc_html(get_sub_field('description')); ?></p>
        </div>
      <?php endwhile; else : ?>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-clipboard-check"></i></div><h3>Travel Risk Check</h3><p>We ask about your dengue history and travel plans to check whether the vaccine is suitable for you.</p></div>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-syringe"></i></div><h3>First Dose</h3><p>Given as an injection in the upper arm.</p></div>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-calendar-days"></i></div><h3>Second Dose</h3><p>Your second dose is due 3 months after the first.</p></div>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-notes-medical"></i></div><h3>Possible Side Effects</h3><p>The most common are pain or redness where the injection was given, headache, muscle aches, tiredness and fever. These are usually mild to moderate and last 1 to 3 days.</p></div>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-child-reaching"></i></div><h3>Suitable from Age 4</h3><p>Given to children aged 4 and over and adults, if they have had dengue before and our pharmacist confirms the vaccine is suitable. Under 16s need a parent or guardian's consent. If you are over 60, our pharmacist will talk this through with you first, as there is no information yet on how the vaccine works in people over 60.</p></div>
        <div class="dengue-detail-card"><div class="icon"><i class="fas fa-sterling-sign"></i></div><h3>Private Service</h3><p>Dengue vaccination is not on the NHS list of free travel vaccinations, so for travel we offer it privately. You do not need a GP referral.</p></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="dengue-faq-section">
  <div class="section-container">
    <div class="dengue-faq-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(dp_field('vaccine_faq_badge', 'DENGUE FEVER FAQs')); ?></span>
      </div>
      <h2 class="dengue-faq-title"><?php echo esc_html(dp_field('vaccine_faq_title', 'Common Questions')); ?></h2>
    </div>

    <div class="dengue-faq-list">
      <?php if (have_rows('vaccine_faqs')) : $faq_num = 0; while (have_rows('vaccine_faqs')) : the_row(); $faq_num++; ?>
        <div class="dengue-faq-item">
          <button class="dengue-faq-btn" onclick="toggleFAQ(this)">
            <span class="num"><?php echo esc_html(str_pad($faq_num, 2, '0', STR_PAD_LEFT)); ?></span>
            <span class="text"><?php echo esc_html(get_sub_field('question')); ?></span>
            <i class="fas fa-plus icon"></i>
          </button>
          <div class="dengue-faq-content">
            <p><?php echo esc_html(get_sub_field('answer')); ?></p>
          </div>
        </div>
      <?php endwhile; else : ?>
        <div class="dengue-faq-item"><button class="dengue-faq-btn" onclick="toggleFAQ(this)"><span class="num">01</span><span class="text">How many doses does the dengue vaccine need?</span><i class="fas fa-plus icon"></i></button><div class="dengue-faq-content"><p>2 doses, given 3 months apart.</p></div></div>
        <div class="dengue-faq-item"><button class="dengue-faq-btn" onclick="toggleFAQ(this)"><span class="num">02</span><span class="text">How soon before travel should I start the course?</span><i class="fas fa-plus icon"></i></button><div class="dengue-faq-content"><p>To have both doses before you travel, book your first dose at least 3 months before you go. If your trip is sooner, you may not be able to have both doses before you leave. Our pharmacist can talk this through with you.</p></div></div>
        <div class="dengue-faq-item"><button class="dengue-faq-btn" onclick="toggleFAQ(this)"><span class="num">03</span><span class="text">Can I have the dengue vaccine?</span><i class="fas fa-plus icon"></i></button><div class="dengue-faq-content"><p>We can only give it if you are aged 4 or over and have had dengue before, and our pharmacist can confirm it. Dengue is found in many tropical and subtropical areas, including Asia, Africa, the Caribbean, Central and South America and the Pacific. Tell us your travel plans and our pharmacist will check whether the vaccine is suitable for you.</p></div></div>
        <div class="dengue-faq-item"><button class="dengue-faq-btn" onclick="toggleFAQ(this)"><span class="num">04</span><span class="text">Will I need a booster?</span><i class="fas fa-plus icon"></i></button><div class="dengue-faq-content"><p>It is not yet known whether a booster dose will be needed. Our pharmacist can talk this through with you at your appointment.</p></div></div>
        <div class="dengue-faq-item"><button class="dengue-faq-btn" onclick="toggleFAQ(this)"><span class="num">05</span><span class="text">Are there any side effects?</span><i class="fas fa-plus icon"></i></button><div class="dengue-faq-content"><p>Common side effects include soreness, redness or swelling at the injection site, and sometimes a mild fever, headache, tiredness or muscle aches for 1 to 3 days. If side effects are severe or do not settle, contact your GP or NHS 111.</p></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================
     BOOKING SECTION — Acuity embed
     ============================================
     Acuity account: owner=29286426 (shared PharmoDigital/MNC account)
     This page:      appointmentType=57489648  (Dengue Fever Vaccination)
     Location:       calendarID=10903457       (Denton Pharmacy)
                     Bowland uses calendarID=8436365
     To change service/location, edit the appointmentType / calendarID in the
     default URL below, or override per-page via the ACF field 'vaccine_acuity_url'. -->
<?php
$acuity_url = dp_field( 'vaccine_acuity_url', 'https://app.acuityscheduling.com/schedule.php?owner=29286426&appointmentType=57489648&calendarID=10903457&ref=embedded_csp' );
?>
<section class="dengue-booking-section" id="booking-widget">
  <div class="dengue-booking-blob-1"></div>
  <div class="dengue-booking-blob-2"></div>
  <div class="section-container">
    <div class="dengue-booking-header">
      <h2 class="dengue-booking-title"><?php echo esc_html(dp_field('vaccine_booking_title', 'Book Your Dengue Fever Vaccination')); ?></h2>
      <p class="dengue-booking-desc"><?php echo esc_html(dp_field('vaccine_booking_desc', 'Choose a time that suits you at our Denton clinic')); ?></p>
    </div>

    <div class="dengue-booking-embed">
      <?php if ( $acuity_url ) : ?>
        <iframe src="<?php echo esc_url( $acuity_url ); ?>" title="Book your Dengue Fever vaccination appointment in Denton" width="100%" height="800" frameborder="0" allow="payment"></iframe>
        <script src="https://embed.acuityscheduling.com/js/embed.js" type="text/javascript"></script>
      <?php else : ?>
        <div class="dengue-booking-placeholder">
          <i class="fas fa-calendar-day"></i>
          <p>Online booking coming soon — call us to book your appointment on <a href="tel:01613362548">0161 336 2548</a>.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="dengue-booking-footer">
      <p>Can't find a suitable time? Call us on <a href="tel:<?php echo esc_attr(dp_field('vaccine_phone', '01613362548')); ?>"><?php echo esc_html(dp_field('vaccine_phone_display', '0161 336 2548')); ?></a></p>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="dengue-cta-section">
  <div class="dengue-cta-bg"></div>
  <div class="section-container">
    <div class="dengue-cta-content">
      <div class="dengue-cta-badges">
        <?php if (have_rows('vaccine_cta_badges')) : while (have_rows('vaccine_cta_badges')) : the_row(); ?>
          <span class="badge"><?php echo esc_html(get_sub_field('text')); ?></span>
        <?php endwhile; else : ?>
          <span class="badge">Same Day Appointments</span>
          <span class="badge">No Referral Needed</span>
        <?php endif; ?>
      </div>

      <h2 class="dengue-cta-title"><?php echo esc_html(dp_field('vaccine_cta_title', 'Had Dengue Before and Travelling Again?')); ?></h2>
      <p class="dengue-cta-desc"><?php echo esc_html(dp_field('vaccine_cta_desc', 'Book a dengue vaccination appointment with our team in Denton. Our pharmacist checks whether it is suitable for you first.')); ?></p>

      <div class="dengue-cta-actions">
        <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta white-btn">Book Vaccination</a>
        <a href="tel:<?php echo esc_attr(dp_field('vaccine_phone', '01613362548')); ?>" class="cta-button secondary-cta outline-btn"><?php echo esc_html(dp_field('vaccine_phone_display', 'Call 0161 336 2548')); ?></a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
