<?php
/**
 * Front page template.
 *
 * @package PixelPeaks_Base
 */

get_header();

$hero_title = sanitize_text_field( get_theme_mod( 'pixelpeaks_hero_title', '' ) );

if ( empty( $hero_title ) ) {
	$hero_title = get_bloginfo( 'name' );
}
?>

<main id="primary" class="site-main">
	<section class="hero">
		<div class="container hero__inner">
			<h1 class="hero__title"><?php echo esc_html( $hero_title ); ?></h1>
			<a class="button button--primary hero__cta" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php esc_html_e( 'Start jouw project', 'pixelpeaks-base' ); ?>
			</a>
		</div>
	</section>
</main>

<?php
get_footer();
