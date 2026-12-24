<?php
/**
 * Settings > Business Details.
 *
 * @package SlateyCore
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'admin_menu',
	function () {
		add_options_page(
			__( 'Business Details', 'slatey-core' ),
			__( 'Business Details', 'slatey-core' ),
			'manage_options',
			'slatey-core',
			'slatey_core_render_page'
		);
	}
);

add_filter(
	'plugin_action_links_slatey-core/slatey-core.php',
	function ( $links ) {
		array_unshift(
			$links,
			sprintf( '<a href="%s">%s</a>', esc_url( admin_url( 'options-general.php?page=slatey-core' ) ), esc_html__( 'Settings', 'slatey-core' ) )
		);
		return $links;
	}
);

/**
 * Prints the settings page.
 *
 * @return void
 */
function slatey_core_render_page() {
	$saved = wp_parse_args( (array) get_option( SLATEY_CORE_OPTION, array() ), array( 'schema' => true ) );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Business Details', 'slatey-core' ); ?></h1>
		<p><?php esc_html_e( 'The footer and Contact page use these details. Anything left empty is not shown.', 'slatey-core' ); ?></p>
		<form action="options.php" method="post">
			<?php settings_fields( 'slatey_core' ); ?>
			<table class="form-table" role="presentation">
				<?php foreach ( slatey_core_fields() as $key => $field ) : ?>
					<?php
					$id    = 'slatey-core-' . $key;
					$name  = SLATEY_CORE_OPTION . '[' . $key . ']';
					$value = isset( $saved[ $key ] ) ? $saved[ $key ] : '';
					$type  = isset( $field['type'] ) ? $field['type'] : 'text';
					$help  = isset( $field['help'] ) ? $field['help'] : '';
					?>
					<tr>
						<th scope="row"><label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label></th>
						<td>
							<?php if ( 'textarea' === $type ) : ?>
								<textarea class="regular-text" rows="3" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" aria-describedby="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_textarea( $value ); ?></textarea>
							<?php else : ?>
								<input class="regular-text" type="<?php echo esc_attr( $type ); ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>"<?php echo $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : ''; ?>>
							<?php endif; ?>
							<?php if ( $help ) : ?>
								<p class="description" id="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_html( $help ); ?></p>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				<tr>
					<th scope="row"><?php esc_html_e( 'Structured data', 'slatey-core' ); ?></th>
					<td>
						<label>
							<input type="checkbox" name="<?php echo esc_attr( SLATEY_CORE_OPTION ); ?>[schema]" value="1" <?php checked( ! empty( $saved['schema'] ) ); ?>>
							<?php esc_html_e( 'Describe the business to search engines on the home page', 'slatey-core' ); ?>
						</label>
						<p class="description"><?php esc_html_e( 'Turn this off if an SEO plugin already does it.', 'slatey-core' ); ?></p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}
