<?php
/**
 * Template Name: Book Appointment
 * @package Bowland_Pharmacy
 */

$travel_route = at_travel_selected_route( $_GET['via'] ?? '' );
// Keep the original Bowland yellow fever placements and their December attribution.
if ( in_array( $_GET['yf_from'] ?? '', BOWLAND_YELLOW_FEVER_BOOKING_PLACEMENTS, true ) ) {
    $travel_route = 'v1';
}
$acuity_url = at_travel_calendar_url( $travel_route );
$acuity_title = $travel_route ? at_travel_appointments()[ $travel_route ][0] . ' at Bowland Pharmacy' : 'Schedule Appointment';

get_header();
?>

<!-- ============================================
     HERO SECTION — Pattern B (Dark/Gradient)
     ============================================ -->
<section class="book-hero-section">
  <div class="book-hero-gradient"></div>
  <div class="book-hero-dots"></div>
  <div class="book-hero-glow-1"></div>
  <div class="book-hero-glow-2"></div>

  <div class="section-container">
    <div class="book-hero-grid">

      <!-- Left: Content -->
      <div class="book-hero-content">
        <div class="section-badge">
          <svg class="section-badge-icon" width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"><path d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
          <span class="section-badge-text"><?php echo esc_html(bp_field('book_hero_badge', 'ONLINE BOOKING AVAILABLE')); ?></span>
        </div>

        <h1 class="book-hero-title">
          <?php echo wp_kses_post(bp_field('book_hero_title', 'Book Your <br /><span class="gradient-text">Appointment</span>')); ?>
        </h1>

        <p class="book-hero-description">
          <?php echo esc_html(bp_field('book_hero_description', 'Choose your service below and find a time that suits you with our expert Bowland team. Same-day appointments often available.')); ?>
        </p>

        <div class="book-hero-actions">
          <button onclick="scrollToBooking()" class="cta-button primary-cta">
            <?php echo esc_html(bp_field('book_hero_cta_text', 'Book Now')); ?>
            <i class="fas fa-arrow-right"></i>
          </button>
          <a href="tel:<?php echo esc_attr(bp_phone_link()); ?>" class="cta-button secondary-cta">
            <i class="fas fa-phone"></i>
            <?php echo esc_html(bp_phone()); ?>
          </a>
        </div>

        <!-- Trust Pills -->
        <div class="book-hero-trust-row">
          <?php if (have_rows('book_hero_trust_pills')) : while (have_rows('book_hero_trust_pills')) : the_row(); ?>
            <div class="book-hero-trust-pill">
              <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
              <span><?php echo esc_html(get_sub_field('text')); ?></span>
            </div>
          <?php endwhile; else : ?>
            <div class="book-hero-trust-pill"><i class="fas fa-check-circle"></i><span>Face-to-face Care</span></div>
            <div class="book-hero-trust-pill"><i class="fas fa-shield-halved"></i><span>GPhC Registered</span></div>
            <div class="book-hero-trust-pill"><i class="fas fa-calendar-check"></i><span>Instant Confirmation</span></div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right: Rotated Image Card with Floating Testimonial -->
      <div class="book-hero-visual">
        <div class="book-hero-image-card">
          <div class="book-hero-image-inner">
            <?php
            $hero_image_id = bp_field('book_hero_image');
            if ( ! $hero_image_id ) {
                $hero_image_id = bp_option('pharmacist_photo');
            }
            $hero_image_url = $hero_image_id ? wp_get_attachment_image_url($hero_image_id, 'large') : '';
            ?>
            <?php if ($hero_image_url) : ?>
              <img src="<?php echo esc_url($hero_image_url); ?>" alt="<?php echo esc_attr(bp_pharmacy_name()); ?> Pharmacist" class="book-hero-image" />
            <?php endif; ?>
            <div class="book-hero-overlay"></div>
          </div>

          
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ============================================
     BOOKING SECTION (Acuity) — top of page, first thing patient sees
     ============================================ -->
<section class="book-amelia-section" id="booking-widget">
  <div class="book-amelia-blob-1"></div>
  <div class="book-amelia-blob-2"></div>

  <div class="section-container">
    <div class="book-amelia-header">
      <h2 class="book-amelia-title"><?php echo esc_html(bp_field('book_amelia_title', 'Select Your Appointment Time')); ?></h2>
      <p class="book-amelia-description"><?php echo esc_html(bp_field('book_amelia_description', 'Choose a convenient time with our Bowland healthcare team')); ?></p>
      <?php if ( '' === $travel_route ) : ?>
        <p class="book-amelia-description"><strong>Cholera and dengue vaccinations are enquiries only.</strong> Please do not select either vaccination in the calendar, even if it appears. <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact the pharmacy</a> for advice.</p>
      <?php endif; ?>
    </div>

    <div class="book-amelia-container">
      <div class="booking-calendar-wrapper">
        <iframe
          src="<?php echo esc_url( $acuity_url ); ?>"
          title="<?php echo esc_attr( $acuity_title ); ?>"
          width="100%"
          frameborder="0">
        </iframe>
        <p class="booking-terms-line">NHS services are free, apart from any NHS prescription charge for medicines you take away, unless you are exempt. For private services, you pay after your appointment. Nothing is paid in advance. To cancel or move your appointment, use the link in your confirmation email, call <a href="tel:<?php echo esc_attr( bp_phone_link() ); ?>"><?php echo esc_html( bp_phone() ); ?></a> or email <a href="mailto:<?php echo esc_attr( bp_option( 'pharmacy_email', 'info@bowlandpharmacy.co.uk' ) ); ?>"><?php echo esc_html( bp_option( 'pharmacy_email', 'info@bowlandpharmacy.co.uk' ) ); ?></a>. If the link does not work, please call us. There is no charge for cancelling or moving. Booking pages and emails may show the name MNC Travel Clinic, our travel clinic, also run by AT Health Ltd. Read our <a href="<?php echo esc_url( home_url( '/terms-conditions/#appointments' ) ); ?>">booking terms</a>, <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">privacy policy</a> and <a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>">cookie policy</a>.</p>
      </div>
    </div>

    <div class="book-amelia-footer">
      <p>Can't find a suitable time? Call us on <a href="tel:<?php echo esc_attr(bp_phone_link()); ?>"><?php echo esc_html(bp_phone()); ?></a></p>
    </div>
  </div>
</section>

<!-- ============================================
     STATS BAR
     ============================================ -->
<section class="book-stats-section">
  <div class="book-stats-shimmer"></div>
  <div class="section-container">
    <div class="book-stats-grid">
      <?php if (have_rows('book_stats')) : while (have_rows('book_stats')) : the_row(); ?>
        <div class="book-stat-item">
          <div class="book-stat-icon"><i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i></div>
          <div class="book-stat-content">
            <span class="book-stat-number"><?php echo esc_html(get_sub_field('number')); ?></span>
            <span class="book-stat-label"><?php echo esc_html(get_sub_field('label')); ?></span>
          </div>
        </div>
      <?php endwhile; else : ?>
        <div class="book-stat-item"><div class="book-stat-icon"><i class="fas fa-clock"></i></div><div class="book-stat-content"><span class="book-stat-number">15+</span><span class="book-stat-label">Years Experience</span></div></div>
        <div class="book-stat-item"><div class="book-stat-icon"><i class="fas fa-users"></i></div><div class="book-stat-content"><span class="book-stat-number">1,000+</span><span class="book-stat-label">Patients Helped</span></div></div>
        <?php if ( bp_option( 'google_rating' ) ) : ?><div class="book-stat-item"><div class="book-stat-icon"><i class="fas fa-star"></i></div><div class="book-stat-content"><span class="book-stat-number"><?php echo esc_html( bp_option( 'google_rating' ) ); ?></span><span class="book-stat-label">Google Rating</span></div></div><?php endif; ?>
        <div class="book-stat-item"><div class="book-stat-icon"><i class="fas fa-certificate"></i></div><div class="book-stat-content"><span class="book-stat-number">GPhC</span><span class="book-stat-label">Registered</span></div></div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================
     PRIORITY SERVICES SECTION
     ============================================ -->
<section class="book-services-section">
  <div class="section-container">
    <div class="book-services-header">
      <div class="section-badge">
        <span class="section-badge-text"><?php echo esc_html(bp_field('book_services_badge', 'MOST POPULAR')); ?></span>
      </div>
      <h2 class="book-services-title"><?php echo esc_html(bp_field('book_services_title', 'Featured Services')); ?></h2>
    </div>

    <div class="book-services-grid">
      <?php
      $ear_advice = ' Read about <a href="' . esc_url( home_url( '/health-hub/blocked-ears-ear-wax-advice/' ) ) . '" style="color: #1e5383; text-decoration: underline; text-underline-offset: 3px; font-weight: 600;">blocked ear symptoms</a>.';
      if (have_rows('book_priority_services')) : while (have_rows('book_priority_services')) : the_row();
        $service_title = get_sub_field('title');
        $badge_text    = get_sub_field('badge_text');
        $icon_color    = get_sub_field('icon_color');
        $icon_class    = $icon_color ? ' ' . $icon_color : '';
        $button_link   = get_sub_field('button_link');
        $button_url    = is_array($button_link) && ! empty($button_link['url']) ? $button_link['url'] : '';
        $button_target = is_array($button_link) && ! empty($button_link['target']) ? $button_link['target'] : '';
        $button_label  = is_array($button_link) && ! empty($button_link['title']) ? $button_link['title'] : 'Book Consultation';
      ?>
        <div class="book-service-card<?php echo $badge_text ? ' featured' : ''; ?>">
          <?php if ($badge_text) : ?>
            <div class="book-service-badge"><?php echo esc_html($badge_text); ?></div>
          <?php endif; ?>
          <div class="book-service-icon-wrap<?php echo esc_attr($icon_class); ?>">
            <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
          </div>
          <h3 class="book-service-title"><?php echo esc_html($service_title); ?></h3>
          <p class="book-service-desc"><?php
            echo esc_html(get_sub_field('description'));
            if ( 'Ear Clinic' === trim( (string) $service_title ) ) {
                echo $ear_advice;
            }
          ?></p>
          <?php if ($button_url) : ?>
          <a href="<?php echo esc_url($button_url); ?>" class="cta-button primary-cta book-service-btn"<?php echo $button_target ? ' target="' . esc_attr($button_target) . '" rel="noopener"' : ''; ?>>
            <?php echo esc_html($button_label); ?>
            <i class="fas fa-arrow-right"></i>
          </a>
          <?php else : ?>
          <button onclick="scrollToBooking()" class="cta-button primary-cta book-service-btn">
            <?php echo esc_html($button_label); ?>
            <i class="fas fa-arrow-right"></i>
          </button>
          <?php endif; ?>
        </div>
      <?php endwhile; else : ?>
        <!-- Weight Loss -->
        <div class="book-service-card featured">
          <div class="book-service-badge">Most Popular</div>
          <div class="book-service-icon-wrap">
            <i class="fas fa-weight-scale"></i>
          </div>
          <h3 class="book-service-title">Medical Weight Loss</h3>
          <p class="book-service-desc">Pharmacist-led weight management with monthly in-store reviews. Treatment options are discussed at your consultation.</p>
          <button onclick="scrollToBooking()" class="cta-button primary-cta book-service-btn">Book Consultation <i class="fas fa-arrow-right"></i></button>
        </div>
        <!-- Travel Health -->
        <div class="book-service-card">
          <div class="book-service-icon-wrap teal">
            <i class="fas fa-plane-departure"></i>
          </div>
          <h3 class="book-service-title">Travel Vaccinations</h3>
          <p class="book-service-desc">Designated Yellow Fever Vaccination Centre. Hepatitis, Typhoid, Rabies, and destination-specific advice.</p>
          <button onclick="scrollToBooking()" class="cta-button primary-cta book-service-btn">Book Consultation <i class="fas fa-arrow-right"></i></button>
        </div>
        <!-- Ear Wax Removal -->
        <div class="book-service-card">
          <div class="book-service-icon-wrap purple">
            <i class="fas fa-ear-listen"></i>
          </div>
          <h3 class="book-service-title">Ear Wax Removal</h3>
          <p class="book-service-desc">Professional microsuction ear cleaning by experienced healthcare professionals.<?php echo $ear_advice; ?></p>
          <button onclick="scrollToBooking()" class="cta-button primary-cta book-service-btn">Book Consultation <i class="fas fa-arrow-right"></i></button>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================
     ADDITIONAL SERVICES SECTION
     ============================================ -->
<section class="book-services-additional-section">
  <div class="section-container">
    <div class="book-services-header">
      <div class="section-badge">
        <span class="section-badge-text"><?php echo esc_html(bp_field('book_additional_badge', 'ESSENTIAL HEALTHCARE')); ?></span>
      </div>
      <h2 class="book-services-title"><?php echo esc_html(bp_field('book_additional_title', 'Everyday Health Services')); ?></h2>
    </div>

    <div class="book-services-additional-grid">
      <?php if (have_rows('book_additional_services')) : while (have_rows('book_additional_services')) : the_row(); ?>
        <div class="book-service-card">
          <div class="book-service-header-row">
            <div class="book-service-icon-small">
              <i class="<?php echo esc_attr(get_sub_field('icon')); ?>"></i>
            </div>
          </div>
          <h3 class="book-service-title"><?php echo esc_html(get_sub_field('title')); ?></h3>
          <p class="book-service-desc"><?php echo esc_html(get_sub_field('description')); ?></p>
          <button onclick="scrollToBooking()" class="cta-button secondary-cta book-service-btn-small">
            <?php echo esc_html(get_sub_field('button_text') ?: 'Book Service'); ?>
          </button>
        </div>
      <?php endwhile; else : ?>
        <div class="book-service-card">
          <div class="book-service-header-row"><div class="book-service-icon-small"><i class="fas fa-syringe"></i></div></div>
          <h3 class="book-service-title">Flu Vaccination</h3>
          <p class="book-service-desc">Essential seasonal flu protection for you and your family. Available for both private and NHS patients.</p>
          <button onclick="scrollToBooking()" class="cta-button secondary-cta book-service-btn-small">Book Flu Jab</button>
        </div>
        <div class="book-service-card">
          <div class="book-service-header-row"><div class="book-service-icon-small"><i class="fas fa-shield-virus"></i></div></div>
          <h3 class="book-service-title">COVID Booster</h3>
          <p class="book-service-desc">Private COVID-19 booster vaccinations for ongoing protection. No NHS eligibility required.</p>
          <button onclick="scrollToBooking()" class="cta-button secondary-cta book-service-btn-small">Book Booster</button>
        </div>
        <div class="book-service-card">
          <div class="book-service-header-row"><div class="book-service-icon-small"><i class="fas fa-notes-medical"></i></div></div>
          <h3 class="book-service-title">Private Services</h3>
          <p class="book-service-desc">Chickenpox, shingles, Hepatitis B, B12 injections, and general health consultations. Read about <a href="/whooping-cough-vaccination/" style="text-decoration: underline;">whooping cough vaccination</a>.</p>
          <button onclick="scrollToBooking()" class="cta-button secondary-cta book-service-btn-small">Book Service</button>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================
     TESTIMONIALS SECTION
     ============================================ -->
<section class="book-testimonials-section">
  <div class="section-container">
    <div class="book-testimonials-header">
      <h2 class="book-testimonials-title"><?php echo esc_html(bp_field('book_testimonials_title', 'What Our Patients Say')); ?></h2>
      <div class="book-testimonials-divider"></div>
    </div>

    <div class="book-testimonials-grid">
      <?php
      function book_initials_avatar( $name ) {
        $words    = explode( ' ', trim( $name ) );
        $initials = strtoupper( substr( $words[0], 0, 1 ) );
        if ( isset( $words[1] ) ) $initials .= strtoupper( substr( $words[1], 0, 1 ) );
        return '<div class="book-testimonial-avatar-initials">' . esc_html( $initials ) . '</div>';
      }
      ?>
      <?php if (have_rows('book_testimonials')) : while (have_rows('book_testimonials')) : the_row();
        $name = get_sub_field('name');
      ?>
        <div class="book-testimonial-card">
          <div class="star-row">
            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
          </div>
          <p class="book-testimonial-quote">"<?php echo esc_html(get_sub_field('quote')); ?>"</p>
          <div class="book-testimonial-author">
            <?php echo book_initials_avatar( $name ); ?>
            <div class="book-testimonial-info">
              <span class="book-testimonial-name"><?php echo esc_html( $name ); ?></span>
              <span class="book-testimonial-service"><?php echo esc_html(get_sub_field('service')); ?></span>
            </div>
          </div>
        </div>
      <?php endwhile; else : ?>
        <div class="book-testimonial-card">
          <div class="star-row"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <p class="book-testimonial-quote">"Very efficient service. I phoned the evening before in a panic thinking we were too late for our holiday vaccinations. We got an appointment for the following day... Excellent advice given. Would highly recommend."</p>
          <div class="book-testimonial-author">
            <?php echo book_initials_avatar( 'Kathryn H.' ); ?>
            <div class="book-testimonial-info"><span class="book-testimonial-name">Kathryn H.</span><span class="book-testimonial-service">Travel Health Patient</span></div>
          </div>
        </div>
        <div class="book-testimonial-card">
          <div class="star-row"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <p class="book-testimonial-quote">"I travel 40 miles every month to see the team for my weight loss consultations – they're that good. Would never go anywhere else. The support has been incredible."</p>
          <div class="book-testimonial-author">
            <?php echo book_initials_avatar( 'Sarah M.' ); ?>
            <div class="book-testimonial-info"><span class="book-testimonial-name">Sarah M.</span><span class="book-testimonial-service">Weight Loss Patient</span></div>
          </div>
        </div>
        <div class="book-testimonial-card">
          <div class="star-row"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
          <p class="book-testimonial-quote">"The staff were just amazing... professional, courteous and helpful... If I could give them more than five stars I would... they truly take customer service to a whole new level."</p>
          <div class="book-testimonial-author">
            <?php echo book_initials_avatar( 'Tom W.' ); ?>
            <div class="book-testimonial-info"><span class="book-testimonial-name">Tom W.</span><span class="book-testimonial-service">Pharmacy Patient</span></div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ============================================
     FAQ SECTION
     ============================================ -->
<section class="book-faq-section">
  <div class="section-container">
    <div class="book-faq-header">
      <div class="section-badge">
        <span class="section-badge-text"><?php echo esc_html(bp_field('book_faq_badge', 'EVERYTHING YOU NEED TO KNOW')); ?></span>
      </div>
      <h2 class="book-faq-title"><?php echo esc_html(bp_field('book_faq_title', 'Common Questions')); ?></h2>
      <p class="book-faq-description"><?php echo esc_html(bp_field('book_faq_description', 'Clear answers about our services, location, and team to help you book with confidence.')); ?></p>
    </div>

    <div class="book-faq-list">
      <?php if (have_rows('book_faqs')) : $faq_num = 0; while (have_rows('book_faqs')) : the_row(); $faq_num++; ?>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)">
            <div class="book-faq-left">
              <span class="book-faq-number"><?php echo esc_html(str_pad($faq_num, 2, '0', STR_PAD_LEFT)); ?></span>
              <span class="book-faq-question"><?php echo esc_html(get_sub_field('question')); ?></span>
            </div>
            <div class="book-faq-icon"><i class="fas fa-plus"></i></div>
          </button>
          <div class="book-faq-answer">
            <p><?php echo esc_html(get_sub_field('answer')); ?></p>
          </div>
        </div>
      <?php endwhile; else : ?>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">01</span><span class="book-faq-question">Is there free parking at your Wythenshawe clinic?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p>Yes, absolutely. We have free parking available directly outside our clinic. Our location is easily accessible from all parts of Wythenshawe and Manchester, making your visit stress-free and convenient.</p></div>
        </div>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">02</span><span class="book-faq-question">How quickly can I start the weight loss programme?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p>Face-to-face appointments are often available the same day, and our prescriber will tell you whether treatment is suitable.</p></div>
        </div>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">03</span><span class="book-faq-question">Who will I be seeing for my consultation?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p><?php echo esc_html( sprintf( 'You will see %s or one of our expert clinical team members — a GPhC Registered Pharmacist with years of experience serving our community. You\'ll see the same friendly face for your follow-ups, ensuring continuity of care.', bp_option( 'superintendent_pharmacist', 'our lead pharmacist' ) ) ); ?></p></div>
        </div>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">04</span><span class="book-faq-question">Do I need to book travel vaccinations in advance?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p>Ideally, yes. The NHS advises getting travel health advice at least 4 to 6 weeks before you go. Some vaccines need more than one dose, so booking early helps. If you travel sooner, we can still help, so please book or call us. We hold most vaccines in stock, including yellow fever.</p></div>
        </div>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">05</span><span class="book-faq-question">Why do so many Bowland patients choose you?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p>We combine clinical expertise with genuine warmth. Plus, we're a local independent pharmacy in Wythenshawe, and we truly care about your health outcomes. Our patients appreciate the personal care you can't get from large chains.</p></div>
        </div>
        <div class="book-faq-item">
          <button class="book-faq-btn" onclick="toggleFAQ(this)"><div class="book-faq-left"><span class="book-faq-number">06</span><span class="book-faq-question">Do I need a referral from my GP?</span></div><div class="book-faq-icon"><i class="fas fa-plus"></i></div></button>
          <div class="book-faq-answer"><p>You can book a pharmacy appointment directly. For a Curaleaf referral, the pharmacist discusses your options with you. Curaleaf carries out the specialist assessment.</p></div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</section>


<?php
get_footer();
