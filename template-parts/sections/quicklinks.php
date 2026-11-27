<?php
/**
 * Quick links: 6 icon tiles. Grid on desktop, swipeable chip rail on mobile.
 *
 * @package Bagus
 */

$d = $args['data'];
?>
<nav class="quicklinks" aria-label="<?php esc_attr_e( 'Explore', 'bagus' ); ?>">
	<ul class="quicklinks__rail wrap" data-reveal-stagger>
		<?php foreach ( $d as $i => $q ) : ?>
			<li data-reveal="up">
				<a class="qlink" href="<?php echo esc_url( $q['url'] ); ?>">
					<span class="qlink__icon"><?php echo bagus_icon( $q['icon'] ); // phpcs:ignore ?></span>
					<span class="qlink__label"><?php echo esc_html( $q['label'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
