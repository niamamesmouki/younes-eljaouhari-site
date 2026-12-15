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
		<div class="yej-footer__col">
			<p class="yej-footer__title"><?php echo esc_html( yej_t( 'contact_details' ) ); ?></p>
			<?php
			if ( function_exists( 'yej_block_contact_info' ) ) {
				$yej_email = yej_opt( 'email' );
				$yej_phone = yej_opt( 'phone' );
				echo '<ul class="yej-footer__list">';
				if ( $yej_email ) {
					echo '<li><a href="mailto:' . esc_attr( antispambot( $yej_email ) ) . '">' . esc_html( antispambot( $yej_email ) ) . '</a></li>';
				}
				if ( $yej_phone ) {
					echo '<li><a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $yej_phone ) ) . '">' . esc_html( $yej_phone ) . '</a></li>';
				}
				echo '<li>' . esc_html( yej_opt( 'location' ) ) . '</li>';
				echo '</ul>';
			}
			?>
			<a class="yej-btn yej-btn--outline-light yej-btn--sm" href="<?php echo esc_url( yejt_cta_url() ); ?>"><?php echo esc_html( yej_opt( 'cta_label' ) ); ?></a>
		</div>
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
