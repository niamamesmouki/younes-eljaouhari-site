<?php
/**
 * Landing page d'une ressource (lead magnet).
 */
get_header();
while ( have_posts() ) :
	the_post();
	$yej_id       = get_the_ID();
	$yej_lang     = yej_lang( $yej_id );
	$yej_badge    = get_post_meta( $yej_id, '_yej_badge', true );
	$yej_subtitle = get_post_meta( $yej_id, '_yej_subtitle', true );
	$yej_benefits = yej_meta_lines( $yej_id, '_yej_benefits' );
	$yej_btitle   = get_post_meta( $yej_id, '_yej_benefits_title', true );
	$yej_author   = get_post_meta( $yej_id, '_yej_author_text', true );
	$yej_audience = get_post_meta( $yej_id, '_yej_audience', true );
	$yej_button   = get_post_meta( $yej_id, '_yej_form_button', true );
	?>
	<section class="yej-hero yej-hero--resource">
		<div class="yej-container yej-hero__grid">
			<div class="yej-hero__text">
				<p class="yej-badge-pill"><?php echo esc_html( $yej_badge ? $yej_badge : yej_t( 'free_guide' ) ); ?></p>
				<h1 class="yej-hero__title yej-hero__title--md"><?php the_title(); ?></h1>
				<?php if ( $yej_subtitle ) : ?>
					<p class="yej-hero__lead"><?php echo esc_html( $yej_subtitle ); ?></p>
				<?php endif; ?>
				<?php if ( has_excerpt() ) : ?>
					<p class="yej-hero__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<?php if ( $yej_audience ) : ?>
					<p class="yej-hero__audience"><span><?php echo esc_html( yej_t( 'audience' ) ); ?></span> <?php echo esc_html( $yej_audience ); ?></p>
				<?php endif; ?>
				<p class="yej-btns"><a class="yej-btn yej-btn--lime" href="#yej-form"><?php echo esc_html( $yej_button ? $yej_button : yej_t( 'get_guide' ) ); ?></a></p>
			</div>
			<div class="yej-hero__visual">
				<div class="yej-cover yej-cover--3d"><?php echo yej_resource_cover( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</div>
	</section>

	<?php if ( $yej_benefits ) : ?>
		<section class="yej-section yej-section--ivory">
			<div class="yej-container">
				<p class="yej-eyebrow"><?php echo esc_html( yej_t( 'free_guide' ) ); ?></p>
				<h2 class="yej-section__title"><?php echo esc_html( $yej_btitle ? $yej_btitle : yej_t( 'you_will_discover' ) ); ?></h2>
				<ol class="yej-benefits">
					<?php foreach ( $yej_benefits as $yej_i => $yej_b ) : ?>
						<li class="yej-reveal"><span class="yej-benefits__n"><?php echo esc_html( sprintf( '%02d', $yej_i + 1 ) ); ?></span><p><?php echo esc_html( $yej_b ); ?></p></li>
					<?php endforeach; ?>
				</ol>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<?php if ( false !== strpos( get_the_content(), 'yej-sec' ) ) : ?>
			<div class="yej-composed-content"><?php the_content(); ?></div>
		<?php else : ?>
			<div class="yej-section yej-section--white"><div class="yej-prose entry-content"><?php the_content(); ?></div></div>
		<?php endif; ?>
	<?php endif; ?>

	<section class="yej-section yej-section--white">
		<div class="yej-container yej-lm">
			<div class="yej-lm__author">
				<p class="yej-eyebrow"><?php echo esc_html( yej_t( 'author' ) ); ?></p>
				<?php
				$yej_portrait = (int) get_post_meta( $yej_id, '_yej_author_photo', true );
				if ( ! $yej_portrait || ! wp_attachment_is_image( $yej_portrait ) ) {
					$yej_portrait = (int) yej_opt( 'portrait_id' );
				}
				if ( $yej_portrait ) {
					echo wp_get_attachment_image( $yej_portrait, 'yej-portrait', false, array( 'class' => 'yej-lm__photo', 'loading' => 'lazy', 'alt' => yej_opt( 'person_name' ) ) );
				}
				?>
				<p class="yej-lm__name"><?php echo esc_html( yej_opt( 'person_name' ) ); ?></p>
				<p class="yej-lm__role"><?php echo esc_html( yej_opt( 'job_title' ) ); ?></p>
				<p><?php echo esc_html( $yej_author ? $yej_author : yej_opt( 'short_bio' ) ); ?></p>
				<a class="yej-link-arrow" href="<?php echo esc_url( yej_page_url( 'about' ) ); ?>"><?php echo esc_html( yej_t( 'author_link' ) ); ?></a>
			</div>
			<div class="yej-lm__form">
				<?php echo yej_render_lead_form( $yej_id ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
			</div>
		</div>
	</section>
	<?php
endwhile;
get_footer();
