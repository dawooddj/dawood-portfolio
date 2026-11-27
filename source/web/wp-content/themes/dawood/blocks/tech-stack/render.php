<?php
/**
 * Tech stack block: technology logos, each with a visible label.
 *
 * Fields: dawood-data/acf-json/group_dawood_block_tech_stack.json
 * Icons:  assets/icons/tech (npm run assets)
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 */

defined( 'ABSPATH' ) || exit;

$icons    = dawood_tech_icons();
$selected = array_values( array_intersect( (array) get_field( 'items' ), array_keys( $icons ) ) );
$variant  = in_array( get_field( 'variant' ), [ 'grid', 'chips' ], true ) ? get_field( 'variant' ) : 'grid';
$label    = (string) get_field( 'label' );

if ( ! $selected ) {
	if ( $is_preview ) {
		echo dawood_block_placeholder( __( 'Tech stack: pick technologies in the block settings panel.', 'dawood' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return;
}

$attrs = [ 'class' => 'tech-stack is-' . $variant ];
if ( ! empty( $block['anchor'] ) ) {
	$attrs['id'] = $block['anchor'];
}
?>
<div <?php echo get_block_wrapper_attributes( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<ul class="list" role="list"<?php echo $label ? ' aria-label="' . esc_attr( $label ) . '"' : ''; ?>>
		<?php foreach ( $selected as $slug ) : ?>
			<li class="item">
				<?php // An <img>, not inline SVG: some logos are 10–20 KB of path data, and files are cached across pages. ?>
				<img class="icon" src="<?php echo esc_url( get_theme_file_uri( "assets/icons/tech/{$slug}.svg" ) ); ?>" alt="" width="24" height="24" loading="lazy" decoding="async">
				<span class="name"><?php echo esc_html( $icons[ $slug ] ); ?></span>
			</li>
		<?php endforeach; ?>
	</ul>
</div>
