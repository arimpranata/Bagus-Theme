<?php
/**
 * Hero: full-bleed image (LCP, eager + fetchpriority=high), single H1,
 * contact actions and the motto marquee.
 *
 * @package Bagus
 */

$d     = $args['data'];
$image = $d['image_id'] ?? ( $d['image'] ?? '' );
?>
<section class="hero" aria-labelledby="hero-title" data-hero>
	<div class="hero__media" data-parallax="0.18">
		<?php
		echo bagus_img( // phpcs:ignore
			$image,
			$d['image_alt'] ?? '',
			array(
				'class'         => 'hero__img',
				'loading'       => 'eager',
				'fetchpriority' => 'high',
				'sizes'         => '100vw',
				'width'         => $d['image_w'] ?? '',
				'height'        => $d['image_h'] ?? '',
			),
			'full'
		);
		?>
	</div>
	<div class="hero__veil" aria-hidden="true"></div>

	<div class="hero__content wrap">
		<h1 class="hero__title" id="hero-title">
			<span class="hero__name" data-split="chars"><?php echo esc_html( $d['title'] ); ?></span>
			<?php if ( ! empty( $d['subtitle'] ) ) : ?>
				<span class="hero__sub" data-reveal="up" style="--d:.35s"><?php echo esc_html( $d['subtitle'] ); ?></span>
			<?php endif; ?>
		</h1>
		<?php if ( ! empty( $d['location'] ) ) : ?>
			<p class="hero__loc" data-reveal="up" style="--d:.5s"><?php echo bagus_icon( 'pin' ); // phpcs:ignore ?><?php echo esc_html( $d['location'] ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $d['actions'] ) ) : ?>
			<ul class="hero__actions" data-reveal-stagger style="--d:.6s">
				<?php foreach ( $d['actions'] as $a ) : ?>
					<li data-reveal="up"><a class="chip chip--glass"<?php echo bagus_link_attrs( $a['url'] ); // phpcs:ignore ?>><?php echo bagus_icon( $a['icon'] ); // phpcs:ignore ?><span><?php echo esc_html( $a['label'] ); ?></span></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>

	<a class="hero__scroll" href="#after-hero" aria-label="<?php esc_attr_e( 'Scroll to content', 'bagus' ); ?>"><span></span></a>

	<?php if ( ! empty( $d['motto'] ) ) : ?>
		<div class="marquee" aria-hidden="true">
			<div class="marquee__track">
				<?php for ( $i = 0; $i < 6; $i++ ) : ?>
					<span><?php echo esc_html( $d['motto'] ); ?></span><span class="marquee__dot">✦</span>
				<?php endfor; ?>
			</div>
		</div>
		<p class="sr-only"><?php echo esc_html( $d['motto'] ); ?></p>
	<?php endif; ?>
</section>
<div id="after-hero"></div>
