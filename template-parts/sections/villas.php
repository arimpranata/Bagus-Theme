<?php
/**
 * Villas: swipeable chip tabs on top (jump links) + one card per villa,
 * each with its own swipe gallery (no nested horizontal scrollers),
 * collapsible amenity list and Read More / Book Now actions.
 *
 * @package Bagus
 */

$d = $args['data'];
?>
<section class="villas section section--tint" id="villas" aria-labelledby="villas-title">
	<div class="wrap">
		<?php bagus_heading( '', $d['title'], 'h2', 'villas-title', 'center' ); ?>

		<nav class="chip-rail" aria-label="<?php esc_attr_e( 'Villa types', 'bagus' ); ?>" data-scrollspy>
			<?php foreach ( $d['items'] as $i => $v ) : ?>
				<a class="chip" href="#villa-<?php echo (int) $i; ?>"><?php echo esc_html( $v['name'] ); ?></a>
			<?php endforeach; ?>
		</nav>

		<div class="villa-list">
			<?php foreach ( $d['items'] as $i => $v ) : ?>
				<article class="villa" id="villa-<?php echo (int) $i; ?>" aria-labelledby="villa-<?php echo (int) $i; ?>-name" data-reveal="up">
					<div class="villa__media">
						<?php
						$slides = array();
						foreach ( $v['images'] as $j => $img ) {
							$full     = bagus_image_attrs( $img[0], 'full' )['src'];
							$slides[] = '<figure class="media-slide"><a href="' . esc_url( $full ) . '" data-lightbox-item aria-label="' . esc_attr__( 'View larger image', 'bagus' ) . '">'
								. bagus_img( $img[0], $img[1], array( 'sizes' => '(min-width: 1024px) 58vw, 100vw' ) + ( $j ? array( 'fetchpriority' => 'low' ) : array() ), 'bagus-wide' )
								. '</a></figure>';
						}
						/* translators: %s: villa name */
						bagus_carousel( sprintf( __( '%s photos', 'bagus' ), $v['name'] ), $slides, array( 'variant' => 'media', 'lightbox' => true ) );
						?>
						<span class="villa__count" aria-hidden="true"><?php echo bagus_icon( 'expand' ); // phpcs:ignore ?><?php echo count( $v['images'] ); ?></span>
					</div>
					<div class="villa__body">
						<p class="villa__index" aria-hidden="true"><?php echo esc_html( str_pad( (string) ( $i + 1 ), 2, '0', STR_PAD_LEFT ) ); ?></p>
						<h3 class="villa__name" id="villa-<?php echo (int) $i; ?>-name"><?php echo esc_html( $v['name'] ); ?></h3>
						<details class="amenities" <?php echo 0 === $i ? 'open' : ''; ?>>
							<summary><?php esc_html_e( 'Villa features', 'bagus' ); ?><?php echo bagus_icon( 'chevron-down' ); // phpcs:ignore ?></summary>
							<ul class="amenities__list">
								<?php foreach ( $v['features'] as $f ) : ?>
									<li><?php echo bagus_icon( 'check' ); // phpcs:ignore ?><?php echo esc_html( $f ); ?></li>
								<?php endforeach; ?>
							</ul>
						</details>
						<div class="btn-row">
							<?php echo bagus_button( __( 'Read More', 'bagus' ), $v['url'], 'ghost' ); // phpcs:ignore ?>
							<?php echo bagus_button( __( 'Book Now', 'bagus' ), $v['book'], 'accent', 'calendar' ); // phpcs:ignore ?>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
