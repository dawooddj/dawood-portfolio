<?php
/**
 * Logo block: the inline SVG wordmark (assets/brand/logo.svg), linked to the home page.
 *
 * @package Dawood
 *
 * @var bool $is_preview True while rendering in the editor.
 */

defined( 'ABSPATH' ) || exit;

// The SVG's <title> is for standalone use. Here the link's label names it instead.
$svg = (string) preg_replace( '#<title>.*?</title>#s', '', dawood_svg( 'brand/logo.svg' ) );
$svg = str_replace( '<svg ', '<svg aria-hidden="true" focusable="false" ', $svg );
$cur = ( is_front_page() && empty( $is_preview ) ) ? ' aria-current="page"' : '';
?>
<div <?php echo get_block_wrapper_attributes( [ 'class' => 'logo' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>>
	<a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home" aria-label="<?php esc_attr_e( 'dawooddev, home page', 'dawood' ); ?>"<?php echo $cur; // phpcs:ignore WordPress.Security.EscapeOutput ?>>
		<?php echo $svg; // phpcs:ignore WordPress.Security.EscapeOutput -- the theme's own file. ?>
	</a>
</div>
