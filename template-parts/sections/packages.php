<?php
/**
 * Experiences packages: swipeable image cards with peek (mobile) /
 * 3-up carousel (desktop). Long texts are clamped with "Read more".
 *
 * @package Bagus
 */

$d = $args['data'];
?>
<section class="packages section section--dark" id="packages" aria-labelledby="packages-title">
	<div class="wrap">
		<?php bagus_heading( '', $d['title'], 'h2', 'packages-title' ); ?>
		<?php
		$slides = array();
		foreach ( $d['items'] as $i => $p ) {
			$slides[] = '<article class="pkg" aria-labelledby="pkg-' . (int) $i . '">'
				. '<div class="pkg__media">' . bagus_img( $p['image'], '', array( 'sizes' => '(min-width: 1024px) 30vw, 82vw', 'class' => 'pkg__img' ), 'bagus-card' ) . '</div>'
				. '<div class="pkg__body">'
				. '<h3 class="pkg__name" id="pkg-' . (int) $i . '">' . esc_html( $p['name'] ) . '</h3>'
				. '<p class="pkg__text">' . esc_html( $p['text'] ) . '</p>'
				. bagus_button( __( 'Learn More', 'bagus' ), $p['url'], 'link', '', array( 'aria-label' => __( 'Learn More', 'bagus' ) . ': ' . $p['name'] ) )
				. '</div></article>';
		}
		bagus_carousel( $d['title'], $slides, array( 'variant' => 'cards' ) );
		?>
	</div>
</section>
