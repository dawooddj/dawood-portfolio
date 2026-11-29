<?php
/**
 * Experience timeline: the `experience` posts, newest first.
 *
 * Fields: dawood-data/acf-json/group_dawood_block_experience.json (block options)
 *         dawood-data/acf-json/group_dawood_experience.json       (each role)
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 */

defined( 'ABSPATH' ) || exit;

$limit   = (int) get_field( 'limit' );
$details = (bool) get_field( 'show_details' );

$roles = get_posts(
	[
		'post_type'      => 'experience',
		'posts_per_page' => $limit > 0 ? $limit : 50,
		'meta_key'       => 'start_date', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'        => [ 'meta_value' => 'DESC', 'menu_order' => 'ASC' ],
		'no_found_rows'  => true,
	]
);

if ( ! $roles ) {
	if ( $is_preview ) {
		echo dawood_block_placeholder( __( 'Experience timeline: add roles under Experience in the dashboard.', 'dawood' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return;
}

$modes = [
	'remote' => __( 'Remote', 'dawood' ),
	'hybrid' => __( 'Hybrid', 'dawood' ),
	'onsite' => __( 'On-site', 'dawood' ),
];
$attrs = [ 'class' => 'experience js-animate anim-batch anim-children' . ( $details ? ' has-details' : '' ) ];
if ( ! empty( $block['anchor'] ) ) {
	$attrs['id'] = $block['anchor'];
}
?>
<ol <?php echo get_block_wrapper_attributes( $attrs ); // phpcs:ignore WordPress.Security.EscapeOutput ?> role="list">
	<?php
	foreach ( $roles as $role ) :
		$id      = $role->ID;
		$company = (string) get_field( 'company', $id );
		$url     = (string) get_field( 'company_url', $id );
		$current = (bool) get_field( 'current', $id );
		$start   = dawood_month( (string) get_field( 'start_date', $id ) );
		$end     = $current ? __( 'Present', 'dawood' ) : dawood_month( (string) get_field( 'end_date', $id ) );
		$mode    = get_field( 'work_mode', $id ); // select field: returns [value, label]
		$mode    = $modes[ is_array( $mode ) ? ( $mode['value'] ?? '' ) : (string) $mode ] ?? '';
		$type    = get_field( 'employment_type', $id ); // select field: returns [value, label]
		$type    = is_array( $type ) ? (string) ( $type['label'] ?? '' ) : '';
		$where   = implode( ' · ', array_filter( [ (string) get_field( 'location', $id ), $type, $mode ] ) );
		?>
		<li class="role<?php echo $current ? ' is-current' : ''; ?>">
			<p class="dates">
				<span><?php echo esc_html( trim( $start . ' – ' . $end, ' –' ) ); ?></span>
				<?php if ( $current ) : ?>
					<span class="now"><?php esc_html_e( 'Now', 'dawood' ); ?></span>
				<?php endif; ?>
			</p>
			<div class="body">
				<h3 class="title"><?php echo esc_html( get_the_title( $role ) ); ?></h3>
				<p class="company">
					<?php if ( $url ) : ?>
						<a href="<?php echo esc_url( $url ); ?>" rel="noopener" target="_blank"><?php echo esc_html( $company ); ?><span class="screen-reader-text"> <?php esc_html_e( '(opens in a new tab)', 'dawood' ); ?></span></a>
					<?php else : ?>
						<span><?php echo esc_html( $company ); ?></span>
					<?php endif; ?>
					<?php if ( $where ) : ?>
						<span class="where"><?php echo esc_html( $where ); ?></span>
					<?php endif; ?>
				</p>
				<?php if ( $details && '' !== trim( $role->post_content ) ) : ?>
					<div class="details"><?php echo wp_kses_post( do_blocks( $role->post_content ) ); ?></div>
				<?php endif; ?>
			</div>
		</li>
	<?php endforeach; ?>
</ol>
