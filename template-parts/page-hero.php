<?php
/**
 * Inner-page hero: featured image (LCP) + H1 + breadcrumbs,
 * or a compact title band when there is no featured image.
 *
 * Args: title, subtitle (optional), image_id (optional).
 *
 * @package Bagus
 */

$title    = $args['title'] ?? get_the_title();
$subtitle = $args['subtitle'] ?? '';
$image_id = $args['image_id'] ?? ( is_singular() ? get_post_thumbnail_id() : 0 );
?>
<header class="page-hero<?php echo $image_id ? ' page-hero--image' : ''; ?>">
	<?php if ( $image_id ) : ?>
		<div class="page-hero__media" data-parallax="0.15">
			<?php echo bagus_img( (int) $image_id, '', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'sizes' => '100vw' ), 'full' ); // phpcs:ignore ?>
		</div>
		<div class="hero__veil" aria-hidden="true"></div>
	<?php endif; ?>
	<div class="page-hero__content wrap">
		<?php bagus_breadcrumbs(); ?>
		<h1 class="page-hero__title" data-split><?php echo wp_kses_post( $title ); ?></h1>
		<?php if ( $subtitle ) : ?>
			<p class="page-hero__sub" data-reveal="up"><?php echo wp_kses_post( $subtitle ); ?></p>
		<?php endif; ?>
	</div>
</header>
