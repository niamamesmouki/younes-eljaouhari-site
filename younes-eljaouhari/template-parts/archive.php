<?php
/**
 * Liste des articles (page Articles, catégories, recherche).
 */
$yej_lang  = yej_lang();
$yej_blog  = (int) get_option( 'page_for_posts' );
if ( $yej_blog && function_exists( 'pll_get_post' ) ) {
	$yej_blog = (int) pll_get_post( $yej_blog, $yej_lang );
}
$yej_title = $yej_blog ? get_the_title( $yej_blog ) : 'Articles';
$yej_intro = $yej_blog && has_excerpt( $yej_blog ) ? get_the_excerpt( $yej_blog ) : '';
$yej_eyebrow = '';
if ( is_category() || is_tag() ) {
	$yej_eyebrow = $yej_title;
	$yej_title   = single_term_title( '', false );
	$yej_intro   = wp_strip_all_tags( term_description() );
} elseif ( is_search() ) {
	$yej_eyebrow = yej_t( 'search' );
	$yej_title   = '« ' . get_search_query() . ' »';
}
yejt_page_header( $yej_title, $yej_eyebrow, $yej_intro );
?>
<section class="yej-section yej-section--ivory">
	<div class="yej-container">
		<?php
		$yej_cats = get_categories( array( 'hide_empty' => true ) );
		if ( $yej_cats && ! is_search() ) :
			?>
			<nav class="yej-pills" aria-label="Catégories">
				<a class="yej-pill<?php echo is_home() ? ' is-active' : ''; ?>" href="<?php echo esc_url( $yej_blog ? get_permalink( $yej_blog ) : home_url( '/' ) ); ?>"<?php echo is_home() ? ' aria-current="page"' : ''; ?>><?php echo esc_html( yej_t( 'all' ) ); ?></a>
				<?php foreach ( $yej_cats as $yej_c ) : ?>
					<a class="yej-pill<?php echo is_category( $yej_c->term_id ) ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $yej_c ) ); ?>"<?php echo is_category( $yej_c->term_id ) ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $yej_c->name ); ?></a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="yej-posts-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					echo yej_post_card( get_post(), $yej_lang ); // phpcs:ignore WordPress.Security.EscapeOutput
				endwhile;
				?>
			</div>
			<?php
			the_posts_pagination(
				array(
					'prev_text' => yej_t( 'prev' ),
					'next_text' => yej_t( 'next' ),
					'class'     => 'yej-pagination',
				)
			);
			?>
		<?php else : ?>
			<p class="yej-center"><?php echo esc_html( yej_t( 'no_posts' ) ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
yejt_cta_band( yej_t( 'article_cta_title' ), yej_t( 'article_cta_btn' ) );
