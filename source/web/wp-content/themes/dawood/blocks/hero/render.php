<?php
/**
 * Hero block template.
 *
 * Fields: dawood-data/acf-json/group_dawood_block_hero.json
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = (string) get_field( 'eyebrow' );
$heading   = (string) get_field( 'heading' );
$intro     = (string) get_field( 'intro' );
$photo     = get_field( 'photo' );
$primary   = get_field( 'primary_cta' );
$secondary = get_field( 'secondary_cta' );
$level     = get_field( 'heading_level' ) ?: 'h1';

if ( '' === $heading ) {
	if ( $is_preview ) {
		echo dawood_block_placeholder( __( 'Hero: add a heading in the block settings panel.', 'dawood' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return;
}

$level   = in_array( $level, [ 'h1', 'h2' ], true ) ? $level : 'h1';
// Animation (docs/animations.md): one timeline; heading lines slide up, the rest fades up, the photo wipes in.
$extra   = [
	'class'               => 'hero js-animate' . ( $photo ? ' has-media' : '' ),
	'data-animation-type' => 'group',
];
$buttons = dawood_button( $primary ) . dawood_button( $secondary, 'outline' );

if ( ! empty( $block['anchor'] ) ) {
	$extra['id'] = $block['anchor'];
}
?>
<section <?php echo get_block_wrapper_attributes( $extra ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<div class="inner">
	<div class="content">
		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow js-animate-item"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>

		<<?php echo esc_attr( $level ); ?> class="title js-animate-item" data-animation-tween="splitText"><?php echo esc_html( $heading ); ?></<?php echo esc_attr( $level ); ?>>

		<?php if ( $intro ) : ?>
			<p class="intro js-animate-item"><?php echo esc_html( $intro ); ?></p>
		<?php endif; ?>

		<?php if ( $buttons ) : ?>
			<div class="actions wp-block-buttons is-layout-flex js-animate-item">
				<?php echo $buttons; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in dawood_button(). ?>
			</div>
		<?php endif; ?>
	</div>

	<?php if ( ! empty( $photo['ID'] ) ) : ?>
		<figure class="media js-animate-item" data-animation-tween="clipReveal">
			<?php
			echo wp_get_attachment_image(
				$photo['ID'],
				'large',
				false,
				[
					'class'         => 'photo',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'sizes'         => '(min-width: 782px) 40vw, 100vw',
				]
			);
			?>
		</figure>
	<?php endif; ?>
	</div>
</section>
