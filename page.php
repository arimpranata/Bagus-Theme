<?php
/**
 * Page template.
 *
 * @package Bagus
 */

get_header();

while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, array( 'subtitle' => has_excerpt() ? get_the_excerpt() : '' ) );
	?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'page-flow' ); ?>>
		<div class="wrap wrap--content prose entry-content">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<nav class="page-links">', 'after' => '</nav>' ) );
			?>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="wrap wrap--content">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
