<?php
$product = isset( $args['product'] ) ? $args['product'] : array();
$meta_one = isset( $product['meta_one'] ) ? $product['meta_one'] : '';
$meta_two = isset( $product['meta_two'] ) ? $product['meta_two'] : '';
?>
<article class="product-card reveal" data-cat="<?php echo esc_attr( $product['parent'] ); ?>">
	<div class="product-img">
		<img alt="<?php echo esc_attr( $product['title'] ); ?>" loading="lazy" src="<?php echo esc_url( $product['image'] ); ?>">
		<span class="label"><?php echo esc_html( $product['category'] ); ?></span>
	</div>
	<div class="product-body">
		<h3><?php echo esc_html( $product['title'] ); ?></h3>
		<p><?php echo esc_html( $product['description'] ); ?></p>
		<?php if ( $meta_one || $meta_two ) : ?>
			<div class="product-meta">
				<?php if ( $meta_one ) : ?>
					<span><?php echo esc_html( $meta_one ); ?></span>
				<?php endif; ?>
				<?php if ( $meta_two ) : ?>
					<span><?php echo esc_html( $meta_two ); ?></span>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</article>
