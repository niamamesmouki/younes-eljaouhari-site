<?php
/**
 * En-tête du site.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="yej-skip" href="#main"><?php echo esc_html( yej_t( 'skip' ) ); ?></a>
<header class="yej-header" data-yej-header>
	<div class="yej-header__inner">
		<?php yejt_brand(); ?>
		<button class="yej-burger" type="button" aria-expanded="false" aria-controls="yej-menu" data-yej-burger>
			<span class="yej-burger__lines" aria-hidden="true"><span></span><span></span></span>
			<span class="yej-burger__label"><?php echo esc_html( yej_t( 'menu' ) ); ?></span>
		</button>
		<div class="yej-menu" id="yej-menu" data-yej-menu>
			<nav class="yej-nav" aria-label="<?php echo esc_attr( yej_t( 'navigation' ) ); ?>">
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'yej-nav__list',
						'depth'          => 2,
						'fallback_cb'    => 'yejt_fallback_menu',
					)
				);
				?>
			</nav>
			<div class="yej-header__tools">
				<?php echo yej_language_switcher(); // phpcs:ignore WordPress.Security.EscapeOutput ?>
				<a class="yej-btn yej-btn--lime yej-btn--sm yej-header__cta" href="<?php echo esc_url( yejt_cta_url() ); ?>"><?php echo esc_html( yej_opt( 'cta_label' ) ); ?></a>
			</div>
		</div>
	</div>
</header>
<main id="main" class="yej-main" tabindex="-1">
