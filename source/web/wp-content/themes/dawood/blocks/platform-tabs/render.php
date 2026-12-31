<?php
/**
 * Platform tabs: "All" plus one link per platform with projects. Each tab is a real
 * link to the platform archive (/work/platform/{slug}/), so filtering works without
 * JavaScript and every filter has its own URL; the current one gets aria-current.
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 */

defined( 'ABSPATH' ) || exit;

$terms = get_terms(
	[
		'taxonomy'   => 'platform',
		'hide_empty' => true,
	]
);

if ( is_wp_error( $terms ) || ! $terms ) {
	return;
}

// Display order of the tabs; platforms not listed here follow, by name.
$order = [ 'custom-wordpress', 'elementor-figma', 'shopify', 'web-apps', 'react-next-js', 'hubspot', 'webflow', 'squarespace' ];
usort(
	$terms,
	static function ( $a, $b ) use ( $order ) {
		$ia = array_search( $a->slug, $order, true );
		$ib = array_search( $b->slug, $order, true );
		$ia = false === $ia ? PHP_INT_MAX : $ia;
		$ib = false === $ib ? PHP_INT_MAX : $ib;
		return $ia <=> $ib ?: strcmp( $a->name, $b->name );
	}
);

$current = is_tax( 'platform' ) ? get_queried_object_id() : 0;
$total   = (int) wp_count_posts( 'project' )->publish;
$tabs    = [
	[
		'label'  => __( 'All', 'dawood' ),
		'url'    => get_post_type_archive_link( 'project' ),
		'count'  => $total,
		'active' => ! $current,
	],
];
foreach ( $terms as $term ) {
	$tabs[] = [
		'label'  => $term->name,
		'url'    => get_term_link( $term ),
		'count'  => (int) $term->count,
		'active' => $current === $term->term_id,
	];
}
?>
<nav <?php echo get_block_wrapper_attributes( [ 'class' => 'platform-tabs' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-label="<?php esc_attr_e( 'Filter projects by platform', 'dawood' ); ?>">
	<ul class="list">
		<?php foreach ( $tabs as $tab ) : ?>
			<li>
				<a class="tab" href="<?php echo esc_url( $tab['url'] ); ?>"<?php echo $tab['active'] ? ' aria-current="page"' : ''; ?>>
					<?php echo esc_html( $tab['label'] ); ?>
					<span class="count"><?php echo esc_html( (string) $tab['count'] ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>
