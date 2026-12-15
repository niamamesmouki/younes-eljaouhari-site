<?php
/**
 * Page détaillée d'une offre.
 */
get_header();
$yej_lang = yej_lang();
while ( have_posts() ) :
	the_post();
	$yej_id     = get_the_ID();
	$yej_cta    = yej_offer_cta( get_post(), $yej_lang );
	$yej_kicker = get_post_meta( $yej_id, '_yej_kicker', true );
	$yej_icon   = get_post_meta( $yej_id, '_yej_icon', true );
	$yej_info   = array(
		'audience'    => get_post_meta( $yej_id, '_yej_audience', true ),
		'objective'   => get_post_meta( $yej_id, '_yej_objective', true ),
		'format'      => get_post_meta( $yej_id, '_yej_format', true ),
		'deliverable' => get_post_meta( $yej_id, '_yej_deliverable', true ),
	);
	$yej_comp   = yej_meta_lines( $yej_id, '_yej_components' );
	?>
	<section class="yej-hero yej-hero--offer">
		<div class="yej-container yej-hero__grid">
			<div class="yej-hero__text">
				<p class="yej-eyebrow"><a href="<?php echo esc_url( yej_page_url( 'expertise' ) ); ?>"><?php echo esc_html( get_the_title( yej_page_id( 'expertise' ) ) ); ?></a><?php echo $yej_kicker ? ' · ' . esc_html( $yej_kicker ) : ''; ?></p>
				<h1 class="yej-hero__title yej-hero__title--md"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="yej-hero__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p class="yej-btns"><a class="yej-btn yej-btn--lime" href="<?php echo esc_url( $yej_cta['url'] ); ?>"><?php echo esc_html( $yej_cta['label'] ); ?></a></p>
			</div>
			<div class="yej-hero__visual">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="yej-hero__image"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></div>
				<?php else : ?>
					<div class="yej-hero__emblem"><?php echo yej_icon( $yej_icon ? $yej_icon : 'spark', 'yej-icon yej-icon--xl' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="yej-section yej-section--ivory">
		<div class="yej-container yej-offer-detail">
			<div class="yej-offer-detail__facts">
				<?php foreach ( $yej_info as $yej_k => $yej_v ) : ?>
					<?php if ( $yej_v ) : ?>
						<div class="yej-fact">
							<p class="yej-eyebrow"><?php echo esc_html( yej_t( $yej_k ) ); ?></p>
							<p><?php echo esc_html( $yej_v ); ?></p>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<?php if ( $yej_comp ) : ?>
				<div class="yej-offer-detail__components">
					<h2 class="yej-section__title yej-section__title--sm"><?php echo esc_html( yej_t( 'components' ) ); ?></h2>
					<ol class="yej-steps-list">
						<?php foreach ( $yej_comp as $yej_i => $yej_c ) : ?>
							<li><span class="yej-steps-list__n"><?php echo esc_html( sprintf( '%02d', $yej_i + 1 ) ); ?></span><span><?php echo esc_html( $yej_c ); ?></span></li>
						<?php endforeach; ?>
					</ol>
				</div>
			<?php endif; ?>
		</div>
	</section>

	<?php if ( trim( get_the_content() ) ) : ?>
		<div class="yej-composed-content yej-offer-content"><?php the_content(); ?></div>
	<?php endif; ?>

	<?php
	$yej_others = yej_block_offers( array( 'count' => 3, 'kind' => 'all' ) );
	if ( $yej_others ) :
		?>
		<section class="yej-section yej-section--white">
			<div class="yej-container">
				<h2 class="yej-section__title"><?php echo esc_html( yej_t( 'other_offers' ) ); ?></h2>
				<div class="yej-block yej-block--offers"><?php echo $yej_others; // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
			</div>
		</section>
	<?php endif; ?>
	<?php
	yejt_cta_band( 'en' === $yej_lang ? 'Let’s talk about your project.' : 'Parlons de votre projet.', $yej_cta['label'], $yej_cta['url'] );
endwhile;
get_footer();
