<?php
/**
 * Page 404.
 */
get_header();
?>
<section class="yej-404">
	<div class="yej-container">
		<p class="yej-eyebrow">404</p>
		<h1><?php echo esc_html( yej_t( 'not_found_title' ) ); ?><span class="yej-dot">.</span></h1>
		<p><?php echo esc_html( yej_t( 'not_found_text' ) ); ?></p>
		<p class="yej-btns">
			<a class="yej-btn yej-btn--lime" href="<?php echo esc_url( function_exists( 'pll_home_url' ) ? pll_home_url() : home_url( '/' ) ); ?>"><?php echo esc_html( yej_t( 'back_home' ) ); ?></a>
			<a class="yej-btn yej-btn--outline-light" href="<?php echo esc_url( yejt_cta_url() ); ?>"><?php echo esc_html( yej_opt( 'cta_label' ) ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
