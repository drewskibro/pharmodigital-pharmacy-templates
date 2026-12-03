<?php
/**
 * Template Name: Pharmacy Appointment Landing
 * Template Post Type: page
 */

defined( 'ABSPATH' ) || exit;

$branches = array(
    'bowland-pharmacy-theme' => array(
        'pages'   => array( 935 ),
        'name'    => 'Bowland Pharmacy',
        'address' => '52 Bowland Road, Wythenshawe, Manchester M23 1JX',
        'phone'   => '0161 998 7114',
        'gphc'    => '1089163',
        'details' => 'https://inspections.pharmacyregulation.org/pharmacy/detail/bowland-pharmacy-1089163',
    ),
    'denton-pharmacy-theme' => array(
        'pages'   => array( 1044, 1045 ),
        'name'    => 'Denton Pharmacy',
        'address' => '14 Ashton Road, Denton, Manchester M34 3EX',
        'phone'   => '0161 336 2548',
        'gphc'    => '1033447',
        'details' => 'https://inspections.pharmacyregulation.org/pharmacy/detail/denton-pharmacy-1033447',
    ),
);

$branch = $branches[ get_template() ] ?? null;

if ( ! $branch || ! in_array( get_queried_object_id(), $branch['pages'], true ) ) {
    require get_template_directory() . '/page.php';
    return;
}

$phone_url = 'tel:' . str_replace( ' ', '', $branch['phone'] );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
    <style>
        .appointment-shell {
            width: min(100% - 2rem, 44rem);
            margin-inline: auto;
            line-height: 1.55;
        }
        .appointment-shell > header,
        .appointment-shell > footer {
            padding-block: 1.5rem;
        }
        .appointment-shell > main {
            padding-block: clamp(2rem, 8vw, 5rem);
            border-block: 1px solid #d1d5db;
        }
        .appointment-shell h1 {
            margin-bottom: 1rem;
            font-size: clamp(2rem, 6vw, 3rem);
            line-height: 1.15;
        }
        .appointment-shell p {
            margin-bottom: .8rem;
        }
        .appointment-shell a {
            text-decoration: underline;
            text-underline-offset: .16em;
        }
        .appointment-shell .wp-block-button__link {
            display: inline-block;
            min-height: 44px;
            margin-top: .5rem;
            padding: .75rem 1.25rem;
            border-radius: .375rem;
            background: #164e63;
            color: #fff;
        }
        .appointment-shell a:focus-visible {
            outline: 2px solid currentColor;
            outline-offset: 4px;
        }
        .appointment-shell .wp-block-button__link:focus-visible {
            outline-color: #164e63;
        }
        .appointment-legal {
            display: flex;
            flex-wrap: wrap;
            gap: .4rem 1rem;
        }
    </style>
</head>
<body <?php body_class( 'pharmacy-appointment-landing' ); ?>>
    <?php wp_body_open(); ?>
    <div class="appointment-shell">
        <header>
            <strong><?php echo esc_html( $branch['name'] ); ?></strong>
        </header>
        <main id="main-content">
            <?php while ( have_posts() ) : ?>
                <?php the_post(); ?>
                <?php the_title( '<h1>', '</h1>' ); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
        </main>
        <footer>
            <p>
                <?php echo esc_html( $branch['address'] ); ?><br>
                <a href="<?php echo esc_url( $phone_url ); ?>"><?php echo esc_html( $branch['phone'] ); ?></a>
            </p>
            <p>
                <a href="<?php echo esc_url( $branch['details'] ); ?>">
                    Pharmacy registration <?php echo esc_html( $branch['gphc'] ); ?>
                </a>
            </p>
            <nav class="appointment-legal" aria-label="Pharmacy policies">
                <a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>">Privacy Policy</a>
                <a href="<?php echo esc_url( home_url( '/terms-conditions/' ) ); ?>">Terms and Conditions</a>
                <a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>">Cookie Policy</a>
                <a href="#cookie-settings">Cookie settings</a>
            </nav>
        </footer>
    </div>
    <?php wp_footer(); ?>
</body>
</html>
