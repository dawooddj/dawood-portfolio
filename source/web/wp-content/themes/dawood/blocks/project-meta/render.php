<?php
/**
 * Project details: the "Project details" fields of the current project.
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 * @var array $context    Block context (postId).
 */

defined( 'ABSPATH' ) || exit;

$post_id = (int) ( $context['postId'] ?? get_the_ID() );

if ( 'project' !== get_post_type( $post_id ) ) {
	if ( $is_preview ) {
		echo dawood_block_placeholder( __( 'Project details: shows the fields of the project being viewed.', 'dawood' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return;
}

$rows      = array_filter(
	[
		__( 'Role', 'dawood' )     => (string) get_field( 'role', $post_id ),
		__( 'Client', 'dawood' )   => (string) get_field( 'client', $post_id ),
		__( 'Built at', 'dawood' ) => (string) get_field( 'company', $post_id ),
		__( 'Year', 'dawood' )     => (string) get_field( 'year', $post_id ),
	]
);
$stack     = array_filter( array_map( 'trim', explode( ',', (string) get_field( 'stack', $post_id ) ) ) );
$live      = (string) get_field( 'live_url', $post_id );
$challenge = (string) get_field( 'challenge', $post_id );
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => 'project-meta' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<dl class="facts">
		<?php foreach ( $rows as $term => $value ) : ?>
			<div class="fact">
				<dt><?php echo esc_html( $term ); ?></dt>
				<dd><?php echo esc_html( $value ); ?></dd>
			</div>
		<?php endforeach; ?>
		<?php if ( $stack ) : ?>
			<div class="fact is-stack">
				<dt><?php esc_html_e( 'Stack', 'dawood' ); ?></dt>
				<dd>
					<ul class="chips" role="list">
						<?php foreach ( $stack as $item ) : ?>
							<li><?php echo esc_html( $item ); ?></li>
						<?php endforeach; ?>
					</ul>
				</dd>
			</div>
		<?php endif; ?>
	</dl>

	<?php if ( $challenge ) : ?>
		<div class="challenge">
			<h2 class="label"><?php esc_html_e( 'Challenge & result', 'dawood' ); ?></h2>
			<p><?php echo wp_kses( $challenge, [ 'br' => [] ] ); ?></p>
		</div>
	<?php endif; ?>

	<?php if ( $live ) : ?>
		<div class="live wp-block-button">
			<a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $live ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Visit live site', 'dawood' ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'dawood' ); ?></span></a>
		</div>
	<?php endif; ?>
</div>
