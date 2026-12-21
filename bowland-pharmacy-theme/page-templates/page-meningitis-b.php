<?php
/**
 * Template Name: Meningitis B Vaccination
 * @package Bowland_Pharmacy
 *
 * Private vaccination service page. Structure: hero (H1 w/ location + badge + CTA),
 * what is / understanding, stats, who it's for, pricing, what to expect, FAQ,
 * embedded Acuity booking calendar, final CTA.
 */

get_header();

$prefix = 'meningitis-b';
$vaccine_name = bp_field('vaccine_name', 'Meningitis B');
?>

<!-- ============================================
     HERO SECTION — Pattern A Light
     ============================================ -->
<section class="meningitis-b-hero-section">
  <div class="meningitis-b-hero-bg"></div>
  <div class="meningitis-b-hero-dots"></div>
  <div class="meningitis-b-hero-glow-1"></div>
  <div class="meningitis-b-hero-glow-2"></div>
  <div class="section-container">
    <div class="meningitis-b-hero-grid">

      <div class="meningitis-b-hero-content">
        <div class="section-badge">
          <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_hero_label', 'NHS &amp; PRIVATE VACCINATION')); ?></span>
        </div>

        <h1 class="meningitis-b-hero-title">
          <span class="gradient-text"><?php echo esc_html(bp_field('vaccine_hero_title_highlight', 'Meningitis B Vaccination')); ?></span>
          <?php echo esc_html(bp_field('vaccine_hero_title_rest', 'in Wythenshawe, Manchester')); ?>
        </h1>

        <p class="meningitis-b-hero-description">
          <?php echo esc_html(bp_field('vaccine_hero_description', 'Help protect against meningitis B in Wythenshawe, Manchester. Some young people and new students can have the vaccine free on the NHS. Check the criteria below before booking. If you are at increased risk, you can book a paid private MenB vaccination with Bowland Pharmacy.')); ?>
        </p>

        <div class="meningitis-b-hero-actions">
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">
            <?php echo esc_html(bp_field('vaccine_cta_text', 'Book Meningitis B Vaccination')); ?>
            <i class="fas fa-arrow-right"></i>
          </a>
          <a href="tel:<?php echo esc_attr(bp_field('vaccine_phone', '01619987114')); ?>" class="cta-button secondary-cta">
            <i class="fas fa-phone"></i>
            <?php echo esc_html(bp_field('vaccine_phone_display', 'Call 0161 998 7114')); ?>
          </a>
        </div>

        <div class="meningitis-b-hero-trust">
          <div class="meningitis-b-hero-trust-item"><i class="fas fa-baby"></i><span>Free on NHS if Eligible</span></div>
          <div class="meningitis-b-hero-trust-item"><i class="fas fa-syringe"></i><span>MenB Vaccine</span></div>
          <div class="meningitis-b-hero-trust-item"><i class="fas fa-user-doctor"></i><span>No GP Referral Needed</span></div>
        </div>
      </div>

      <div class="meningitis-b-hero-visual">
        <div class="meningitis-b-hero-float-badge">
          <span class="meningitis-b-hero-float-number"><?php echo esc_html(bp_field('vaccine_float_number', '2+')); ?></span>
          <span class="meningitis-b-hero-float-label"><?php echo esc_html(bp_field('vaccine_float_label', 'doses, depending on age')); ?></span>
        </div>
        <div class="meningitis-b-trust-card">
          <div class="meningitis-b-trust-card-glow"></div>
          <div class="meningitis-b-trust-card-inner">
            <div class="meningitis-b-trust-card-header">
              <div class="meningitis-b-trust-card-icon"><i class="fas fa-shield-virus"></i></div>
              <span class="meningitis-b-trust-card-label"><?php echo esc_html(bp_field('vaccine_price_name', 'MenB Vaccine')); ?></span>
            </div>
            <div class="meningitis-b-trust-card-prices">
              <div class="meningitis-b-trust-price-col">
                <span class="meningitis-b-trust-price-tag meningitis-b-trust-price-tag--nhs"><?php echo esc_html(bp_field('vaccine_hero_nhs_tag', 'NHS')); ?></span>
                <span class="meningitis-b-trust-card-amount"><?php echo esc_html(bp_field('vaccine_hero_nhs_amount', 'Free')); ?></span>
                <span class="meningitis-b-trust-card-sub"><?php echo esc_html(bp_field('vaccine_hero_nhs_unit', 'if eligible')); ?></span>
              </div>
              <div class="meningitis-b-trust-price-sep"></div>
              <div class="meningitis-b-trust-price-col">
                <span class="meningitis-b-trust-price-tag"><?php echo esc_html(bp_field('vaccine_hero_private_tag', 'Private')); ?></span>
                <span class="meningitis-b-trust-card-amount"><?php echo esc_html(bp_field('vaccine_price_amount', '£125')); ?></span>
                <span class="meningitis-b-trust-card-sub"><?php echo esc_html(bp_field('vaccine_price_unit', 'per dose')); ?></span>
              </div>
            </div>
            <div class="meningitis-b-trust-card-divider"></div>
            <ul class="meningitis-b-trust-card-list">
              <li><i class="fas fa-check"></i> <span>Free on the NHS here for eligible young people: first dose by 12 February 2027</span></li>
              <li><i class="fas fa-check"></i> <span>Private option from 12 months, for people at increased risk</span></li>
              <li><i class="fas fa-check"></i> <span>Suitability check &amp; advice included</span></li>
            </ul>
            <a href="#pathways" class="meningitis-b-trust-card-eligibility">
              <i class="fas fa-circle-info"></i>
              <span><?php echo esc_html(bp_field('vaccine_hero_eligibility_link', 'Check if you qualify for free NHS vaccination')); ?></span>
            </a>
            <div class="meningitis-b-trust-card-footer">
              <i class="fas fa-shield-halved"></i>
              <span>GPhC Registered Pharmacy</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================
     NHS vs PRIVATE PATHWAYS
     Sits directly after the hero so anyone entitled to the free NHS
     vaccination sees that before reaching a private booking CTA.
     ============================================ -->
<?php
$nhs_booking_url = bp_field( 'vaccine_nhs_booking_url', 'https://www.nhs.uk/nhs-services/vaccination-and-booking-services/book-a-menb-vaccination-appointment/' );
?>
<section class="meningitis-b-pathways-section" id="pathways">
  <div class="section-container">
    <div class="meningitis-b-pathways-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html( bp_field( 'vaccine_pathways_badge', 'NHS OR PRIVATE' ) ); ?></span>
      </div>
      <h2 class="meningitis-b-pathways-title"><?php echo esc_html( bp_field( 'vaccine_pathways_title', 'Two ways to get the MenB vaccine' ) ); ?></h2>
      <p class="meningitis-b-pathways-desc"><?php echo esc_html( bp_field( 'vaccine_pathways_desc', 'Check whether you qualify for the free NHS vaccination before booking privately' ) ); ?></p>
    </div>

    <div class="meningitis-b-pathways-grid">

      <!-- NHS pathway -->
      <div class="meningitis-b-pathway-card meningitis-b-pathway-card--nhs">
        <span class="meningitis-b-pathway-badge meningitis-b-pathway-badge--nhs"><?php echo esc_html( bp_field( 'vaccine_nhs_badge', 'NHS — FREE' ) ); ?></span>
        <h3 class="meningitis-b-pathway-title"><?php echo esc_html( bp_field( 'vaccine_nhs_title', 'Free NHS MenB vaccination' ) ); ?></h3>
        <p class="meningitis-b-pathway-lead"><?php echo esc_html( bp_field( 'vaccine_nhs_offer', 'Free on the NHS until 31 March 2027 if you were born 1 Sep 2007 to 31 Aug 2008, or born on or after 21 July 2001 and starting university, or moving into further education college accommodation, for the first time in autumn 2026 (bring proof of your place). First dose by 12 February 2027, at participating pharmacies, including ours. For a first dose on or after 1 January 2027, please call us before you come.' ) ); ?></p>

        <p class="meningitis-b-pathway-fineprint"><?php echo esc_html( bp_field( 'vaccine_nhs_fineprint', 'International students and students from Scotland, Wales, Northern Ireland, the Channel Islands and the Isle of Man are included. You may need evidence of your university or college offer.' ) ); ?></p>

        <div class="meningitis-b-pathway-callout">
          <?php echo wp_kses_post( bp_field( 'vaccine_nhs_callout', '<strong>Already vaccinated?</strong> You are not eligible under this offer if you completed a qualifying MenB vaccination course within the last 5 years. If your course was 5 or more years ago, you may still be eligible. The vaccinator will confirm how many doses you need.' ) ); ?>
        </div>

        <a href="<?php echo esc_url( $nhs_booking_url ); ?>" class="meningitis-b-pathway-btn meningitis-b-pathway-btn--nhs" target="_blank" rel="noopener noreferrer">
          <?php echo esc_html( bp_field( 'vaccine_nhs_btn_text', 'Book through the NHS website' ) ); ?>
          <i class="fas fa-arrow-up-right-from-square"></i>
        </a>

        <p class="meningitis-b-pathway-warning"><?php echo esc_html( bp_field( 'vaccine_nhs_warning', 'Book NHS MenB appointments through the NHS website, by calling 119, or at a pharmacy walk-in site. Please do not use our private booking calendar for an NHS appointment.' ) ); ?></p>
      </div>

      <!-- Private pathway -->
      <div class="meningitis-b-pathway-card meningitis-b-pathway-card--private">
        <span class="meningitis-b-pathway-badge meningitis-b-pathway-badge--private"><?php echo esc_html( bp_field( 'vaccine_private_badge', 'PRIVATE' ) ); ?></span>
        <h3 class="meningitis-b-pathway-title"><?php echo esc_html( bp_field( 'vaccine_private_title', 'Private MenB vaccination' ) ); ?></h3>

        <div class="meningitis-b-pathway-price">
          <span class="meningitis-b-pathway-price-amount"><?php echo esc_html( bp_field( 'vaccine_price_amount', '£125' ) ); ?></span>
          <span class="meningitis-b-pathway-price-unit"><?php echo esc_html( bp_field( 'vaccine_price_unit', 'per dose' ) ); ?></span>
        </div>

        <p class="meningitis-b-pathway-lead"><?php echo wp_kses_post( bp_field( 'vaccine_private_lead', 'Our private service is for people aged 12 months to 65 years at increased risk, such as students, people living in shared accommodation and people in regular contact with high-risk groups. Our pharmacist will check it\'s suitable for you. A child who missed NHS doses may be able to have it privately if our pharmacist confirms they are at increased risk. Children under 2 who missed NHS doses can catch up free at their GP surgery. Choose this route if you are not eligible for the free NHS offer or prefer a private appointment.' ) ); ?></p>

        <ul class="meningitis-b-pathway-list meningitis-b-pathway-list--check">
          <li><?php echo esc_html( bp_field( 'vaccine_private_point_1', 'From 12 months, for people at increased risk' ) ); ?></li>
          <li><?php echo esc_html( bp_field( 'vaccine_private_point_3', 'Vaccine, administration and a suitability check included' ) ); ?></li>
        </ul>

        <p class="meningitis-b-pathway-fineprint"><?php echo esc_html( bp_field( 'vaccine_private_fineprint', 'The number of doses needed depends on age and the vaccine used, so our pharmacist will confirm the right schedule for you or your child.' ) ); ?></p>

        <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="meningitis-b-pathway-btn meningitis-b-pathway-btn--private">
          <?php echo esc_html( bp_field( 'vaccine_private_btn_text', 'Book privately with us' ) ); ?>
          <i class="fas fa-arrow-right"></i>
        </a>
      </div>

    </div>
  </div>
</section>

<!-- Understanding Section -->
<section class="meningitis-b-protect-section">
  <div class="section-container">
    <div class="meningitis-b-protect-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_protect_badge', 'WHY VACCINATE')); ?></span>
      </div>
      <h2 class="meningitis-b-protect-title"><?php echo esc_html(bp_field('vaccine_protect_title', 'The Meningitis B Vaccine')); ?></h2>
      <p class="meningitis-b-protect-desc"><?php echo esc_html(bp_field('vaccine_protect_desc', 'Helps protect against a rare but very serious infection')); ?></p>
    </div>

    <div class="meningitis-b-protect-grid">
      <div class="meningitis-b-protect-image-wrapper">
        <div class="meningitis-b-protect-image-card">
          <?php
          $protect_image_id = bp_field('vaccine_protect_image');
          $protect_image_url = $protect_image_id ? wp_get_attachment_image_url($protect_image_id, 'large') : 'https://images.unsplash.com/photo-1631941618536-2979d565b726?w=900&h=1000&fit=crop';
          if ($protect_image_url) : ?>
            <img src="<?php echo esc_url($protect_image_url); ?>" alt="<?php echo esc_attr(bp_field('vaccine_protect_image_alt', 'Pharmacist giving a meningitis B vaccination in Wythenshawe')); ?>" class="meningitis-b-protect-image" />
          <?php endif; ?>
          <div class="meningitis-b-protect-name-tag">
            <span class="name"><?php echo esc_html(bp_field('vaccine_protect_nametag_name', 'Bowland Pharmacy')); ?></span>
            <span class="role"><?php echo esc_html(bp_field('vaccine_protect_nametag_role', 'Private Vaccination Clinic')); ?></span>
          </div>
        </div>
      </div>

      <div class="meningitis-b-protect-content">
        <div class="meningitis-b-protect-badge-box">
          <i class="fas fa-shield-virus"></i>
          <span><?php echo esc_html(bp_field('vaccine_protect_highlight', 'It can act fast: know the signs')); ?></span>
        </div>

        <h3 class="meningitis-b-protect-subtitle"><?php echo esc_html(bp_field('vaccine_protect_subtitle', 'MenB vaccine: helps protect against MenB')); ?></h3>
        <p class="meningitis-b-protect-text"><?php echo esc_html(bp_field('vaccine_protect_text', 'Meningitis B is a bacterial infection that can cause meningitis and blood poisoning (septicaemia). It can get worse very quickly and can become life-threatening within 24 hours, and survivors can be left with lasting effects. The MenB vaccine helps protect against meningococcal group B bacteria.')); ?></p>

        <ul class="meningitis-b-protect-features">
          <li class="meningitis-b-protect-feature">
            <div class="icon"><i class="fas fa-baby"></i></div>
            <div class="text"><strong>Babies and Young Children</strong><p>Babies under 1 are at highest risk, and the NHS offers the MenB vaccine to babies as part of the routine childhood schedule. Children under 2 who missed NHS doses can catch up free at their GP surgery. From 12 months, we can give it privately to children at increased risk, after our pharmacist checks it's suitable.</p></div>
          </li>
          <li class="meningitis-b-protect-feature">
            <div class="icon"><i class="fas fa-user-graduate"></i></div>
            <div class="text"><strong>Teens &amp; Students Too</strong><p>There's a smaller second peak in older teenagers, and living in university halls is also a risk factor.</p></div>
          </li>
          <li class="meningitis-b-protect-feature">
            <div class="icon"><i class="fas fa-syringe"></i></div>
            <div class="text"><strong>At least 2 doses</strong><p>The course is at least 2 doses. How many doses, and how far apart, depends on your age and the vaccine used. Babies follow the NHS schedule. Our pharmacist will confirm your schedule.</p></div>
          </li>
        </ul>

        <div class="meningitis-b-protect-actions">
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">Book Appointment</a>
          <a href="tel:<?php echo esc_attr(bp_field('vaccine_phone', '01619987114')); ?>" class="cta-button secondary-cta">Call 0161 998 7114</a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<section class="meningitis-b-stats-section">
  <div class="section-container">
    <div class="meningitis-b-stats-bar">
      <div class="meningitis-b-stat-item"><div class="icon"><i class="fas fa-baby"></i></div><div class="content"><span class="number">12 months+</span><span class="label">At Increased Risk</span></div></div>
      <div class="meningitis-b-stat-divider"></div>
      <div class="meningitis-b-stat-item"><div class="icon"><i class="fas fa-bolt"></i></div><div class="content"><span class="number">No GP Referral</span><span class="label">Needed</span></div></div>
      <div class="meningitis-b-stat-divider"></div>
      <div class="meningitis-b-stat-item"><div class="icon"><i class="fas fa-calendar-check"></i></div><div class="content"><span class="number">Book</span><span class="label">Online</span></div></div>
    </div>
  </div>
</section>

<!-- About Section -->
<section class="meningitis-b-about-section">
  <div class="section-container">
    <div class="meningitis-b-about-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_about_badge', 'KNOW THE FACTS')); ?></span>
      </div>
      <h2 class="meningitis-b-about-title"><?php echo esc_html(bp_field('vaccine_about_title', 'What is Meningitis B?')); ?></h2>
      <p class="meningitis-b-about-desc"><?php echo esc_html(bp_field('vaccine_about_desc', 'A serious infection that can move quickly')); ?></p>
    </div>

    <div class="meningitis-b-about-content-grid">
      <div class="meningitis-b-about-image-wrapper">
        <div class="meningitis-b-about-image-card">
          <?php
          $about_image_id = bp_field('vaccine_about_image');
          $about_image_url = $about_image_id ? wp_get_attachment_image_url($about_image_id, 'large') : 'https://images.unsplash.com/photo-1617331140180-e8262094733a?w=900&h=900&fit=crop';
          if ($about_image_url) : ?>
            <img src="<?php echo esc_url($about_image_url); ?>" alt="<?php echo esc_attr(bp_field('vaccine_about_image_alt', 'Baby — meningitis B is most common in young children')); ?>" />
          <?php endif; ?>
        </div>
      </div>

      <div class="meningitis-b-about-cards-grid">
        <div class="meningitis-b-info-card"><div class="icon"><i class="fas fa-bacterium"></i></div><h3>Bacterial Infection</h3><p>Meningitis B is caused by meningococcal group B bacteria, which can inflame the lining of the brain and cause blood poisoning.</p></div>
        <div class="meningitis-b-info-card"><div class="icon"><i class="fas fa-bolt"></i></div><h3>Develops Quickly</h3><p>Symptoms can start suddenly and get worse very quickly. Early treatment is vital.</p></div>
        <div class="meningitis-b-info-card"><div class="icon"><i class="fas fa-baby"></i></div><h3>Who is most at risk</h3><p>Most common in babies under 1, with a smaller second peak in older teenagers and first-year students.</p></div>
        <div class="meningitis-b-info-card"><div class="icon"><i class="fas fa-triangle-exclamation"></i></div><h3>Serious Outcomes</h3><p>It can be life-threatening, and some survivors are left with hearing loss, scarring or other long-term effects.</p></div>
      </div>
    </div>

    <div class="meningitis-b-about-callout">
      <div class="badge"><?php echo esc_html(bp_field('vaccine_callout_badge', 'KNOW THE SIGNS')); ?></div>
      <h3><?php echo esc_html(bp_field('vaccine_callout_title', 'A Rash That Doesn\'t Fade')); ?></h3>
      <p><?php echo esc_html(bp_field('vaccine_callout_text', 'Warning signs include fever, a severe headache, a stiff neck, dislike of bright light and a rash that does not fade when pressed with a glass. In babies, look for a high-pitched cry, floppiness or refusing feeds. If you suspect meningitis, call 999 or go to A&E immediately. Do not wait for a rash.')); ?></p>
    </div>
  </div>
</section>

<!-- Who Is It For -->
<section class="meningitis-b-needs-section">
  <div class="section-container">
    <div class="meningitis-b-needs-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_needs_badge', 'WHO IS IT FOR')); ?></span>
      </div>
      <h2 class="meningitis-b-needs-title"><?php echo esc_html(bp_field('vaccine_needs_title', 'Should you get vaccinated?')); ?></h2>
      <p class="meningitis-b-needs-desc"><?php echo esc_html(bp_field('vaccine_needs_desc', 'Who may choose it: two age groups are at higher risk')); ?></p>
    </div>

    <div class="meningitis-b-needs-grid">

      <div class="nhs-card nhs-card-green">
        <div class="nhs-card-topbar"></div>
        <div class="nhs-card-content">
          <div class="nhs-card-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
          </div>
          <span class="nhs-card-badge">Highest risk</span>
          <h3 class="nhs-card-title">Babies</h3>
          <p class="nhs-card-desc">Babies get MenB free on the NHS. If your child missed a dose, their GP can give it free up to age 2.</p>
          <ul class="nhs-card-list">
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Routine NHS vaccines for babies</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Young children</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Missed a dose? Free from your GP up to age 2</span></li>
          </ul>
        </div>
      </div>

      <div class="nhs-card nhs-card-orange">
        <div class="nhs-card-topbar"></div>
        <div class="nhs-card-content">
          <div class="nhs-card-icon">
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          </div>
          <span class="nhs-card-badge">Also at risk</span>
          <h3 class="nhs-card-title">Teens, Students &amp; Adults at Increased Risk</h3>
          <p class="nhs-card-desc">Older teenagers have a smaller second peak of risk, and living in university halls is also a risk factor. Worth considering if you are going to university, live in shared accommodation or are in regular contact with high-risk groups.</p>
          <ul class="nhs-card-list">
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Sixth formers going to university or into halls</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>University students</span></li>
            <li><svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><polyline points="20 6 9 17 4 12"></polyline></svg><span>Adults in shared accommodation or in regular contact with high-risk groups</span></li>
          </ul>
          <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="nhs-card-btn">Book Now</a>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- Pricing Section -->
<section class="meningitis-b-pricing-section" id="pricing">
  <div class="section-container">
    <div class="meningitis-b-pricing-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_pricing_badge', 'TRANSPARENT PRICING')); ?></span>
      </div>
      <h2 class="meningitis-b-pricing-title"><?php echo esc_html(bp_field('vaccine_pricing_title', 'Meningitis B Vaccination Pricing')); ?></h2>
      <p class="meningitis-b-pricing-desc"><?php echo esc_html(bp_field('vaccine_pricing_desc', 'Private price per dose. If you meet the NHS criteria, the vaccination is free.')); ?></p>
    </div>

    <div class="meningitis-b-pricing-grid">
      <div class="meningitis-b-pricing-card featured">
        <div class="meningitis-b-pricing-ribbon">MenB</div>
        <h3 class="meningitis-b-pricing-name"><?php echo esc_html(bp_field('vaccine_price_name', 'MenB Vaccine')); ?></h3>
        <div class="meningitis-b-pricing-amount">
          <span class="price"><?php echo esc_html(bp_field('vaccine_price_amount', '£125')); ?></span>
          <span class="per"><?php echo esc_html(bp_field('vaccine_price_unit', 'per dose')); ?></span>
        </div>
        <ul class="meningitis-b-pricing-includes">
          <li><i class="fas fa-check"></i> MenB vaccine</li>
          <li><i class="fas fa-check"></i> Administration by our pharmacist</li>
          <li><i class="fas fa-check"></i> Suitability check &amp; advice</li>
          <li><i class="fas fa-check"></i> From 12 months, for people at increased risk</li>
        </ul>
        <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta">Book Now</a>
      </div>
    </div>

    <p class="meningitis-b-pricing-note"><?php echo wp_kses_post(bp_field('vaccine_price_note', 'This is our private price per dose. Eligible students and teenagers can get the MenB vaccination free on the NHS. See <a href="#pathways">the NHS criteria above</a>. The course is at least 2 doses. A child who has had no MenB doses before and starts the course aged 12 to 23 months needs 3 doses in all, at &pound;125 per dose: 2 doses at least 2 months apart, then a booster 12 to 23 months after the second dose. If your child has already had some NHS doses, our pharmacist will confirm how many they need. The free NHS catch-up at a GP surgery for a child aged 12 to 23 months is 1 or 2 doses, depending on which NHS doses they have already had. From age 2, the course is at least 2 doses. How many you need depends on age and the vaccine used, so our pharmacist will confirm the right schedule for you or your child.')); ?></p>
  </div>
</section>

<!-- What To Expect -->
<section class="meningitis-b-details-section">
  <div class="section-container">
    <div class="meningitis-b-details-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_details_badge', 'WHAT TO EXPECT')); ?></span>
      </div>
      <h2 class="meningitis-b-details-title"><?php echo esc_html(bp_field('vaccine_details_title', 'What to expect at your appointment')); ?></h2>
      <p class="meningitis-b-details-desc"><?php echo esc_html(bp_field('vaccine_details_desc', 'A simple, friendly visit to our Wythenshawe clinic')); ?></p>
    </div>

    <div class="meningitis-b-details-grid">
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-clipboard-check"></i></div><h3>Quick Check</h3><p>We confirm suitability and the right schedule for your age before we start.</p></div>
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-syringe"></i></div><h3>The Injection</h3><p>We give the injection in the thigh or upper arm, depending on age.</p></div>
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-calendar-days"></i></div><h3>Follow-Up Doses</h3><p>We'll book your next dose at the right interval for your vaccine.</p></div>
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-temperature-half"></i></div><h3>Fever in Young Children</h3><p>A short-lived fever is common in young children after the MenB vaccine. We'll explain how to manage it.</p></div>
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-baby"></i></div><h3>From 12 Months</h3><p>From 12 months, for people at increased risk. Babies have it on the NHS.</p></div>
      <div class="meningitis-b-detail-card"><div class="icon"><i class="fas fa-sterling-sign"></i></div><h3>Private Service</h3><p>For people at increased risk who are not eligible on the NHS. No referral needed.</p></div>
    </div>
  </div>
</section>

<!-- FAQ Section -->
<section class="meningitis-b-faq-section">
  <div class="section-container">
    <div class="meningitis-b-faq-header">
      <div class="section-badge">
        <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
        <span class="section-badge-text"><?php echo esc_html(bp_field('vaccine_faq_badge', 'MENINGITIS B FAQs')); ?></span>
      </div>
      <h2 class="meningitis-b-faq-title"><?php echo esc_html(bp_field('vaccine_faq_title', 'Common Questions')); ?></h2>
    </div>

    <div class="meningitis-b-faq-list">
      <div class="meningitis-b-faq-item"><button class="meningitis-b-faq-btn" onclick="toggleFAQ(this)"><span class="num">01</span><span class="text">How many doses are needed?</span><i class="fas fa-plus icon"></i></button><div class="meningitis-b-faq-content"><p>The course is at least 2 doses. A child who has had no MenB doses before and starts the course aged 12 to 23 months needs 3 doses in all, at £125 per dose: 2 doses at least 2 months apart, then a booster 12 to 23 months after the second dose. If your child has already had some NHS doses, our pharmacist will confirm how many they need. The free NHS catch-up at a GP surgery for a child aged 12 to 23 months is 1 or 2 doses, depending on which NHS doses they have already had. From age 2, the course is at least 2 doses. How many doses, and how far apart, depends on your age and the vaccine used, so our pharmacist will confirm what's right for you at your appointment.</p></div></div>
      <div class="meningitis-b-faq-item"><button class="meningitis-b-faq-btn" onclick="toggleFAQ(this)"><span class="num">02</span><span class="text">From what age can it be given?</span><i class="fas fa-plus icon"></i></button><div class="meningitis-b-faq-content"><p>We can give it privately from 12 months of age to people at increased risk, such as students and people living in shared accommodation. A child who missed NHS doses may be able to have it privately if our pharmacist confirms they are at increased risk. Children under 2 who missed NHS doses can catch up free at their GP surgery. The upper age limit is 65 and depends on the vaccine used. We cannot give the private vaccine during pregnancy. If you have a health condition that raises your risk, ask your GP first, as you may be able to have it on the NHS. For our private service, anyone under 16 needs consent from a parent or legal guardian.</p></div></div>
      <div class="meningitis-b-faq-item"><button class="meningitis-b-faq-btn" onclick="toggleFAQ(this)"><span class="num">03</span><span class="text">Is this the same as the MenACWY vaccine?</span><i class="fas fa-plus icon"></i></button><div class="meningitis-b-faq-content"><p>No. The MenB vaccine helps protect against meningococcal group B. The <a class="bp-text-link" href="<?php echo esc_url( home_url( '/meningitis-acwy-vaccination/' ) ); ?>">MenACWY vaccine</a> helps protect against four other groups (A, C, W and Y). Having both helps protect against more meningococcal groups. Teenagers are offered MenACWY free on the NHS at school. Anyone who missed it can still have it free from their GP up to their 25th birthday.</p></div></div>
      <div class="meningitis-b-faq-item"><button class="meningitis-b-faq-btn" onclick="toggleFAQ(this)"><span class="num">04</span><span class="text">Are there any side effects?</span><i class="fas fa-plus icon"></i></button><div class="meningitis-b-faq-content"><p>Usually mild — a sore leg or arm, and a short-lived fever which is common in young children. Serious reactions are very rare.</p></div></div>
      <div class="meningitis-b-faq-item"><button class="meningitis-b-faq-btn" onclick="toggleFAQ(this)"><span class="num">05</span><span class="text">What are the warning signs of meningitis?</span><i class="fas fa-plus icon"></i></button><div class="meningitis-b-faq-content"><p>Fever, severe headache, stiff neck, dislike of bright light, and a rash that doesn't fade under a glass. In babies, a high-pitched cry, floppiness or refusing feeds. If you suspect meningitis, call 999 or go to A&amp;E immediately. Do not wait for a rash.</p></div></div>
    </div>
  </div>
</section>

<!-- ============================================
     BOOKING SECTION — Acuity embed
     ============================================
     Acuity account: owner=29286426 (shared PharmoDigital/MNC account)
     This page:      appointmentType=47536578  (Meningitis B Vaccination)
     Location:       calendarID=8436365       (Bowland Pharmacy) — Bowland uses 8436365
     Override per-page via the ACF field 'vaccine_acuity_url'. -->
<?php
$acuity_url = bp_field( 'vaccine_acuity_url', 'https://app.acuityscheduling.com/schedule.php?owner=29286426&appointmentType=47536578&calendarID=8436365&ref=embedded_csp' );
?>
<section class="meningitis-b-booking-section" id="booking-widget">
  <div class="meningitis-b-booking-blob-1"></div>
  <div class="meningitis-b-booking-blob-2"></div>
  <div class="section-container">
    <div class="meningitis-b-booking-header">
      <h2 class="meningitis-b-booking-title"><?php echo esc_html(bp_field('vaccine_booking_title', 'Book Your Meningitis B Vaccination')); ?></h2>
      <p class="meningitis-b-booking-desc"><?php echo esc_html(bp_field('vaccine_booking_desc', 'Choose a time that suits you at our Wythenshawe clinic')); ?></p>
    </div>

    <div class="meningitis-b-booking-embed">
      <?php if ( $acuity_url ) : ?>
        <iframe src="<?php echo esc_url( $acuity_url ); ?>" title="Book your Meningitis B vaccination appointment in Wythenshawe" width="100%" height="800" frameborder="0" allow="payment"></iframe>
        <script src="https://embed.acuityscheduling.com/js/embed.js" type="text/javascript"></script>
      <?php else : ?>
        <div class="meningitis-b-booking-placeholder">
          <i class="fas fa-calendar-day"></i>
          <p>Online booking coming soon — call us to book your appointment on <a href="tel:01619987114">0161 998 7114</a>.</p>
        </div>
      <?php endif; ?>
    </div>

    <div class="meningitis-b-booking-footer">
      <p>Can't find a suitable time? Call us on <a href="tel:<?php echo esc_attr(bp_field('vaccine_phone', '01619987114')); ?>"><?php echo esc_html(bp_field('vaccine_phone_display', '0161 998 7114')); ?></a></p>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="meningitis-b-cta-section">
  <div class="meningitis-b-cta-bg"></div>
  <div class="section-container">
    <div class="meningitis-b-cta-content">
      <div class="meningitis-b-cta-badges">
        <span class="badge">Book Online</span>
        <span class="badge">No Referral Needed</span>
      </div>

      <h2 class="meningitis-b-cta-title"><?php echo esc_html(bp_field('vaccine_cta_title', 'Help protect against meningitis B')); ?></h2>
      <p class="meningitis-b-cta-desc"><?php echo esc_html(bp_field('vaccine_cta_desc', 'If you are at increased risk, book a paid private MenB vaccination with Bowland Pharmacy. Our pharmacist will check it\'s suitable for you.')); ?></p>

      <div class="meningitis-b-cta-actions">
        <a href="#booking-widget" onclick="scrollToBooking(); return false;" class="cta-button primary-cta white-btn">Book Vaccination</a>
        <a href="tel:<?php echo esc_attr(bp_field('vaccine_phone', '01619987114')); ?>" class="cta-button secondary-cta outline-btn"><?php echo esc_html(bp_field('vaccine_phone_display', 'Call 0161 998 7114')); ?></a>
      </div>
    </div>
  </div>
</section>

<?php
get_footer();
