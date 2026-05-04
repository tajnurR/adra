<?php
$concern = isset( $args['concern'] ) ? $args['concern'] : array();
?>
<article class="concern-card reveal">
	<img alt="<?php echo esc_attr( $concern['title'] ); ?>" loading="lazy" src="<?php echo esc_url( $concern['image'] ); ?>">
	<div class="concern-body">
		<h3><?php echo esc_html( $concern['title'] ); ?></h3>
		<p><?php echo esc_html( $concern['description'] ); ?></p>
		<?php if ( ! empty( $concern['meta'] ) ) : ?>
			<ul class="meta">
				<?php foreach ( $concern['meta'] as $meta ) : ?>
					<li><b><?php echo esc_html( $meta['label'] ); ?>:</b> <?php echo nl2br( esc_html( $meta['value'] ) ); ?></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	</div>
</article>
