<?php
/**
 * Contact form → n8n. After a Contact Form 7 message is accepted (not spam, not
 * invalid), its fields are posted as JSON to an n8n webhook, which saves the lead to
 * Google Sheets and sends the auto-reply (docs/n8n/).
 *
 * Off unless wp-config.php defines the webhook URL, so nothing changes on sites
 * without it:
 *   define( 'DAWOOD_LEADS_WEBHOOK', 'http://localhost:5678/webhook/…' );
 *
 * The email itself is still sent by Contact Form 7; this is an extra copy.
 *
 * @package Dawood\Data
 */

namespace Dawood\Data;

defined( 'ABSPATH' ) || exit;

/**
 * The webhook URL, or '' when lead forwarding is off.
 */
function leads_webhook(): string {
	$url = defined( 'DAWOOD_LEADS_WEBHOOK' ) ? (string) DAWOOD_LEADS_WEBHOOK : '';

	return (string) apply_filters( 'dawood_leads_webhook', $url );
}

add_action(
	'wpcf7_submit',
	static function ( $contact_form, array $result ): void {
		$url = leads_webhook();

		// mail_failed counts too: the lead is real even if the local mailer is not set up.
		if ( '' === $url || ! in_array( $result['status'] ?? '', [ 'mail_sent', 'mail_failed' ], true ) ) {
			return;
		}

		$submission = class_exists( 'WPCF7_Submission' ) ? \WPCF7_Submission::get_instance() : null;

		if ( ! $submission ) {
			return;
		}

		$data  = $submission->get_posted_data();
		$field = static fn ( string $key ): string => trim( is_array( $data[ $key ] ?? '' ) ? implode( ', ', $data[ $key ] ) : (string) ( $data[ $key ] ?? '' ) );

		$response = wp_remote_post(
			$url,
			[
				'timeout' => 4,
				'headers' => [ 'Content-Type' => 'application/json' ],
				'body'    => wp_json_encode(
					[
						'name'         => $field( 'your-name' ),
						'email'        => $field( 'your-email' ),
						'subject'      => $field( 'your-subject' ),
						'message'      => $field( 'your-message' ),
						'page'         => (string) $submission->get_meta( 'url' ),
						'form'         => $contact_form->title(),
						'mail_status'  => $result['status'],
						'submitted_at' => wp_date( 'c' ),
						'site'         => home_url( '/' ),
					]
				),
			]
		);

		if ( is_wp_error( $response ) || wp_remote_retrieve_response_code( $response ) >= 400 ) {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log
			error_log( '[dawood leads] webhook failed: ' . ( is_wp_error( $response ) ? $response->get_error_message() : wp_remote_retrieve_response_code( $response ) ) );
		}
	},
	10,
	2
);
