<?php
if ( has_custom_logo() ) :
	$logo = get_custom_logo();
	$logo = str_replace( 'custom-logo-link', 'brand custom-logo-link', $logo );
	echo wp_kses_post( $logo );
else :
	?>
	<a aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<span aria-hidden="true" class="mark"></span>
		<span>
			<strong>ADRA</strong>
			<small>FASHION</small>
		</span>
	</a>
<?php endif; ?>
