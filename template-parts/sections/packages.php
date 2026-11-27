<?php
/**
 * Experiences packages: alternating photo/text rows on desktop (the original
 * layout, refreshed), swipeable cards on phones.
 *
 * @package Bagus
 */

$d = $args['data'];
?>
<section class="packages section" id="packages" aria-labelledby="packages-title">
	<span class="botanical botanical--right" aria-hidden="true"></span>
	<div class="wrap">
		<?php bagus_heading( '', $d['title'], 'h2', 'packages-title', 'center' ); ?>
		<?php
		$slides = array();
		foreach ( $d['items'] as $i => $p ) {
			$slides[] = '<article class="pkg" aria-labelledby="pkg-' . (int) $i . '">'
				. '<a class="pkg__media" href="' . esc_url( $p['url'] ) . '" tabindex="-1" aria-hidden="true">' . bagus_img( $p['image'], '', array( 'sizes' => '(min-width: 1024px) 45vw, 86vw', 'class' => 'pkg__img' ), 'bagus-wide' ) . '</a>'
				. '<div class="pkg__body">'
				. '<h3 class="pkg__name" id="pkg-' . (int) $i . '">' . esc_html( $p['name'] ) . '</h3>'
				. '<p class="pkg__text">' . esc_html( $p['text'] ) . '</p>'
				. bagus_button( __( 'Learn More', 'bagus' ), $p['url'], 'primary', '', array( 'aria-label' => __( 'Learn More', 'bagus' ) . ': ' . $p['name'] ) )
				. '</div></article>';
		}
		bagus_carousel( $d['title'], $slides, array( 'variant' => 'rows' ) );
		?>
	</div>
</section>
