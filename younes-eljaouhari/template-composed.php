<?php
/**
 * Template Name: Page composée (sections pleine largeur)
 * Template Post Type: page, yej_offer
 *
 * La page est entièrement construite avec des blocs (sections, héros, cartes…).
 */
get_header();
while ( have_posts() ) :
	the_post();
	echo '<div class="yej-composed-content">';
	the_content();
	echo '</div>';
endwhile;
get_footer();
