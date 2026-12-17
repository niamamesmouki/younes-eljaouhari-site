<?php
/**
 * Pied de page.
 */
$yej_lang = yej_lang();
?>
</main>
<footer class="yej-footer">
	<div class="yej-container yej-footer__grid">
		<div class="yej-footer__brand">
			<?php yejt_brand(); ?>
			<p class="yej-footer__text"><?php echo esc_html( yej_opt( 'footer_text' ) ); ?></p>
			<p class="yej-footer__sig">« <?php echo esc_html( yej_opt( 'signature2' ) ); ?> »</p>
			<?php
			if ( function_exists( 'yej_block_social_links' ) ) {
				echo yej_block_social_links( array() ); // phpcs:ignore WordPress.Security.EscapeOutput
			}
			?>
		</div>
		<nav class="yej-footer__col" aria-label="<?php echo esc_attr( yej_t( 'navigation' ) ); ?>">
			<p class="yej-footer__title"><?php echo esc_html( yej_t( 'navigation' ) ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => has_nav_menu( 'footer' ) ? 'footer' : 'primary',
					'container'      => false,
					'menu_class'     => 'yej-footer__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</nav>
		<nav class="yej-footer__col" aria-label="<?php echo esc_attr( yej_t( 'legal' ) ); ?>">
			<p class="yej-footer__title"><?php echo esc_html( yej_t( 'legal' ) ); ?></p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'container'      => false,
					'menu_class'     => 'yej-footer__list',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
			<button type="button" class="yej-footer__cookies" data-yej-cookies-open><?php echo esc_html( yej_t( 'cookies_manage' ) ); ?></button>
		</nav>
	</div>
	<div class="yej-footer__bottom">
		<div class="yej-container">
			<p><?php echo esc_html( yej_opt( 'copyright' ) ); ?> <?php echo esc_html( yej_t( 'made_with' ) ); ?> <a href="https://scorepersona.com/about" target="_blank" rel="noopener">PERSONA</a></p>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
