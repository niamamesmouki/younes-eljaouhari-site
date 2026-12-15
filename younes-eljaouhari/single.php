<?php
/**
 * Article.
 */
get_header();
$yej_lang = yej_lang();
while ( have_posts() ) :
	the_post();
	$yej_cats = get_the_category();
	?>
	<article <?php post_class( 'yej-article' ); ?>>
		<header class="yej-article__header">
			<div class="yej-container yej-container--narrow">
				<p class="yej-article__meta">
					<?php if ( $yej_cats ) : ?>
						<a class="yej-tag yej-tag--light" href="<?php echo esc_url( get_category_link( $yej_cats[0] ) ); ?>"><?php echo esc_html( $yej_cats[0]->name ); ?></a>
					<?php endif; ?>
					<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( yej_date( get_post(), $yej_lang ) ); ?></time>
					<?php if ( yej_opt( 'reading_time' ) ) : ?>
						<span><?php echo (int) yej_reading_time( get_post() ); ?> <?php echo esc_html( yej_t( 'min_read' ) ); ?></span>
					<?php endif; ?>
				</p>
				<h1 class="yej-article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="yej-article__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
				<p class="yej-article__author"><?php echo esc_html( yej_t( 'by' ) ); ?> <strong><?php echo esc_html( yej_opt( 'person_name' ) ); ?></strong></p>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="yej-article__cover"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?></figure>
		<?php endif; ?>
		<div class="yej-prose entry-content">
			<?php the_content(); ?>
		</div>
		<div class="yej-container yej-container--narrow">
			<?php
			$yej_tags = get_the_tags();
			if ( $yej_tags ) {
				echo '<p class="yej-article__tags">';
				foreach ( $yej_tags as $yej_t ) {
					echo '<a class="yej-tag" href="' . esc_url( get_tag_link( $yej_t ) ) . '">#' . esc_html( $yej_t->name ) . '</a> ';
				}
				echo '</p>';
			}
			yejt_share_links();
			?>
			<aside class="yej-author-box" aria-label="<?php echo esc_attr( yej_t( 'about_author' ) ); ?>">
				<?php
				$yej_portrait = (int) yej_opt( 'portrait_id' );
				if ( $yej_portrait ) {
					echo wp_get_attachment_image( $yej_portrait, 'thumbnail', false, array( 'class' => 'yej-author-box__photo', 'loading' => 'lazy' ) );
				}
				?>
				<div>
					<p class="yej-eyebrow"><?php echo esc_html( yej_t( 'about_author' ) ); ?></p>
					<p class="yej-author-box__name"><?php echo esc_html( yej_opt( 'person_name' ) ); ?></p>
					<p><?php echo esc_html( yej_opt( 'short_bio' ) ); ?></p>
					<a class="yej-link-arrow" href="<?php echo esc_url( yej_page_url( 'about' ) ); ?>"><?php echo esc_html( yej_t( 'author_link' ) ); ?></a>
				</div>
			</aside>
		</div>
	</article>
	<?php
	$yej_related = get_posts(
		array(
			'post_type'      => 'post',
			'posts_per_page' => 3,
			'post__not_in'   => array( get_the_ID() ),
			'category__in'   => wp_list_pluck( $yej_cats, 'term_id' ),
			'lang'           => $yej_lang,
		)
	);
	if ( count( $yej_related ) < 3 ) {
		$yej_related = array_merge(
			$yej_related,
			get_posts(
				array(
					'post_type'      => 'post',
					'posts_per_page' => 3 - count( $yej_related ),
					'post__not_in'   => array_merge( array( get_the_ID() ), wp_list_pluck( $yej_related, 'ID' ) ),
					'lang'           => $yej_lang,
				)
			)
		);
	}
	if ( $yej_related ) :
		?>
		<section class="yej-section yej-section--ivory">
			<div class="yej-container">
				<h2 class="yej-section__title"><?php echo esc_html( yej_t( 'related' ) ); ?></h2>
				<div class="yej-posts-grid">
					<?php
					foreach ( $yej_related as $yej_p ) {
						echo yej_post_card( $yej_p, $yej_lang ); // phpcs:ignore WordPress.Security.EscapeOutput
					}
					?>
				</div>
			</div>
		</section>
		<?php
	endif;
	yejt_cta_band( yej_t( 'article_cta_title' ), yej_t( 'article_cta_btn' ) );
endwhile;
get_footer();
