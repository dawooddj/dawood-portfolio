<?php
/**
 * Project results: the "Results" rows of the current project as big number stickers,
 * e.g. "38 → 94 Mobile PageSpeed". Prints nothing when the project has no results.
 *
 * @package Dawood
 *
 * @var array $block      Block settings and attributes.
 * @var bool  $is_preview True while rendering in the editor.
 * @var array $context    Block context (postId).
 */

defined( 'ABSPATH' ) || exit;

$post_id = (int) ( $context['postId'] ?? get_the_ID() );
$results = 'project' === get_post_type( $post_id ) ? (array) get_field( 'results', $post_id ) : [];
$results = array_filter( $results, static fn ( $row ): bool => is_array( $row ) && '' !== trim( (string) ( $row['after'] ?? '' ) ) );

if ( ! $results ) {
	if ( $is_preview ) {
		echo dawood_block_placeholder( __( 'Project results: add rows under "Results" in the project details to show them here.', 'dawood' ) ); // phpcs:ignore WordPress.Security.EscapeOutput
	}
	return;
}
?>
<section <?php echo get_block_wrapper_attributes( [ 'class' => 'project-results' ] ); // phpcs:ignore WordPress.Security.EscapeOutput ?> aria-labelledby="project-results-title">
	<p class="is-style-eyebrow"><?php esc_html_e( 'Case study', 'dawood' ); ?></p>
	<h2 id="project-results-title"><?php esc_html_e( 'Results', 'dawood' ); ?></h2>
	<ul class="list js-animate anim-batch anim-children" role="list">
		<?php foreach ( $results as $row ) : ?>
			<?php $before = trim( (string) ( $row['before'] ?? '' ) ); ?>
			<li class="result<?php echo $before ? ' has-before' : ''; ?>">
				<p class="value">
					<?php if ( $before ) : ?>
						<span class="before"><span class="screen-reader-text"><?php esc_html_e( 'from', 'dawood' ); ?> </span><?php echo esc_html( $before ); ?></span>
						<span class="arrow" aria-hidden="true">→</span>
						<span class="screen-reader-text"><?php esc_html_e( 'to', 'dawood' ); ?> </span>
					<?php endif; ?>
					<span class="after"><?php echo esc_html( (string) $row['after'] ); ?></span>
				</p>
				<p class="label"><?php echo esc_html( (string) ( $row['label'] ?? '' ) ); ?></p>
			</li>
		<?php endforeach; ?>
	</ul>
</section>
