<?php
$slide = isset( $args['slide'] ) ? $args['slide'] : array();
$active = ! empty( $args['active'] );
?>
<article class="slide<?php if ( $active ) : ?> active<?php endif; ?>" style="--img:url(<?php echo esc_url( $slide['image'] ); ?>)">
	<div class="container hero-content">
		<?php if ( ! empty( $slide['kicker'] ) ) : ?>
			<span class="kicker"><?php echo esc_html( $slide['kicker'] ); ?></span>
		<?php endif; ?>
		<h1><?php echo esc_html( $slide['title'] ); ?></h1>
		<?php if ( ! empty( $slide['text'] ) ) : ?>
			<p class="lead"><?php echo esc_html( $slide['text'] ); ?></p>
		<?php endif; ?>
		<div class="hero-actions">
			<?php if ( ! empty( $slide['button_text'] ) ) : ?>
				<a class="btn" href="<?php echo esc_url( $slide['button_url'] ); ?>"><?php echo esc_html( $slide['button_text'] ); ?></a>
			<?php endif; ?>
			<?php if ( ! empty( $slide['secondary_text'] ) ) : ?>
				<a class="btn outline" href="<?php echo esc_url( $slide['secondary_url'] ); ?>"><?php echo esc_html( $slide['secondary_text'] ); ?></a>
			<?php endif; ?>
			<?php if ( ! empty( $slide['note'] ) ) : ?>
				<span class="note"><?php echo esc_html( $slide['note'] ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</article>
