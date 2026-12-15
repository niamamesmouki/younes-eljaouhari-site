<?php
/**
 * Page standard (pages légales, contenus éditoriaux).
 */
get_header();
while ( have_posts() ) :
	the_post();
	yejt_page_header( get_the_title(), '', has_excerpt() ? get_the_excerpt() : '' );
	echo '<div class="yej-section yej-section--white"><div class="yej-prose entry-content">';
	the_content();
	echo '</div></div>';
endwhile;
get_footer();
