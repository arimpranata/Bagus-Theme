<?php
/**
 * Shared "feature" layout: Ken Burns slideshow + overlapping text card.
 * Used by Group Retreat, Organic Farm and Wedding & Event.
 *
 * Args: data (kicker,title,text,link,images), id, flip (bool), tone (light|dark).
 *
 * @package Bagus
 */

$d    = $args['data'];
$id   = $args['id'];
$flip = ! empty( $args['flip'] );
?>
<section class="feature section<?php echo $flip ? ' feature--flip' : ''; ?>" id="<?php echo esc_attr( $id ); ?>" aria-labelledby="<?php echo esc_attr( $id ); ?>-title">
	<div class="wrap feature__grid">
		<div class="feature__media" data-reveal="mask">
			<div class="kenburns" data-slideshow="4000">
				<?php foreach ( $d['images'] as $i => $src ) : ?>
					<?php echo bagus_img( $src, 0 === $i ? $d['title'] : '', array( 'class' => 'kenburns__img' . ( 0 === $i ? ' is-active' : '' ), 'sizes' => '(min-width: 1024px) 60vw, 100vw' ) + ( $i ? array( 'fetchpriority' => 'low' ) : array() ), 'bagus-wide' ); // phpcs:ignore ?>
				<?php endforeach; ?>
			</div>
			<?php if ( count( $d['images'] ) > 1 ) : ?>
				<button type="button" class="icon-btn kenburns__toggle" data-slideshow-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Pause slideshow', 'bagus' ); ?>" data-pause-label="<?php esc_attr_e( 'Pause slideshow', 'bagus' ); ?>" data-play-label="<?php esc_attr_e( 'Play slideshow', 'bagus' ); ?>"><?php echo bagus_icon( 'pause' ); // phpcs:ignore ?></button>
			<?php endif; ?>
		</div>
		<div class="feature__card" data-reveal="up">
			<?php bagus_heading( $d['kicker'] ?? '', $d['title'], 'h2', $id . '-title' ); ?>
			<p><?php echo esc_html( $d['text'] ); ?></p>
			<?php if ( ! empty( $d['link'] ) ) : ?>
				<?php echo bagus_button( $d['link']['label'], $d['link']['url'], 'primary', '', array( 'aria-label' => $d['link']['label'] . ': ' . $d['title'] ) ); // phpcs:ignore ?>
			<?php endif; ?>
		</div>
	</div>
</section>
