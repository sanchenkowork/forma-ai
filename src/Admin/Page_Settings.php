<?php
/**
 * Forma AI settings page.
 *
 * Server-rendered admin page: DeepSeek API key, model and connection test.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Admin;

use Forma_Ai\Api\Deepseek_Client;

/**
 * Settings page: DeepSeek API key, model and connection test.
 */
class Page_Settings {

	const MENU_SLUG  = 'forma-ai';
	const CAPABILITY = 'manage_options';

	const NONCE_SAVE = 'forma_ai_settings_save';
	const NONCE_TEST = 'forma_ai_settings_test';

	const OPTION_API_KEY    = 'forma_ai_api_key';
	const OPTION_MODEL      = 'forma_ai_model';
	const OPTION_CONNECTION = 'forma_ai_connection';

	/**
	 * Register the admin menu.
	 */
	public function register_menu(): void {
		add_menu_page(
			'Forma AI',
			'Forma AI',
			self::CAPABILITY,
			self::MENU_SLUG,
			array( $this, 'render_page' ),
			'dashicons-superhero',
			58
		);
	}

	/**
	 * Render the settings page. Handles save and test form submissions.
	 */
	public function render_page(): void {

		if ( ! current_user_can( self::CAPABILITY ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'forma-ai' ) );
		}

		// Save settings.
		if ( isset( $_POST['forma_ai_save'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			check_admin_referer( self::NONCE_SAVE );
			$saved = $this->handle_save();
			$this->render_notice( $saved['type'], $saved['message'] );
		}

		// Run connection test.
		if ( isset( $_POST['forma_ai_test'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			check_admin_referer( self::NONCE_TEST );
			$this->run_connection_test();
		}

		$api_key    = (string) get_option( self::OPTION_API_KEY, '' );
		$model      = (string) get_option( self::OPTION_MODEL, Deepseek_Client::DEFAULT_MODEL );
		$connection = get_option( self::OPTION_CONNECTION, array() );
		?>
		<div class="wrap">
			<h1>Forma AI — Connection</h1>

			<div class="forma-ai-card">
				<h2><?php esc_html_e( 'DeepSeek API', 'forma-ai' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'The API key is used to reach the DeepSeek API from WordPress.', 'forma-ai' ); ?>
				</p>

				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_SAVE ); ?>
					<table class="form-table" role="presentation">
						<tr>
							<th scope="row">
								<label for="forma_ai_api_key"><?php esc_html_e( 'DeepSeek API Key', 'forma-ai' ); ?></label>
							</th>
							<td>
								<input
									type="password"
									id="forma_ai_api_key"
									name="forma_ai_api_key"
									class="regular-text"
									autocomplete="off"
									value=""
									placeholder="<?php echo $api_key ? esc_attr( 'sk-… (saved — enter a new key to replace)' ) : esc_attr( 'sk-…' ); ?>"
								/>
								<p class="description">
									<?php echo $api_key
										? esc_html__( 'A key is currently saved.', 'forma-ai' )
										: esc_html__( 'No key saved yet.', 'forma-ai' ); ?>
								</p>
							</td>
						</tr>
						<tr>
							<th scope="row">
								<label for="forma_ai_model"><?php esc_html_e( 'Model', 'forma-ai' ); ?></label>
							</th>
							<td>
								<input
									type="text"
									id="forma_ai_model"
									name="forma_ai_model"
									class="regular-text"
									value="<?php echo esc_attr( $model ); ?>"
								/>
								<p class="description">
									<?php esc_html_e( 'e.g. deepseek-v4-pro, deepseek-v4-flash or deepseek-chat.', 'forma-ai' ); ?>
								</p>
							</td>
						</tr>
					</table>
					<?php submit_button( __( 'Save', 'forma-ai' ), 'primary', 'forma_ai_save' ); ?>
				</form>
			</div>

			<div class="forma-ai-card">
				<h2><?php esc_html_e( 'Connection', 'forma-ai' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Sends the test request to DeepSeek and expects a valid JSON reply.', 'forma-ai' ); ?>
				</p>

				<div class="forma-ai-status <?php echo ! empty( $connection['ok'] ) ? 'is-ok' : 'is-error'; ?>">
					<?php
					if ( empty( $connection ) ) {
						echo esc_html__( 'Not tested yet.', 'forma-ai' );
					} elseif ( ! empty( $connection['ok'] ) ) {
						echo esc_html__( '✓ Connected — WordPress → DeepSeek API: valid JSON received.', 'forma-ai' );
					} else {
						echo esc_html__( '✗ Connection failed.', 'forma-ai' );
					}
					?>
				</div>

				<?php if ( ! empty( $connection['message'] ) ) : ?>
					<p><code><?php echo esc_html( $connection['message'] ); ?></code></p>
				<?php endif; ?>

				<?php if ( ! empty( $connection['checked_at'] ) ) : ?>
					<p class="description">
						<?php
						printf(
							/* translators: %s: date and time */
							esc_html__( 'Last check: %s', 'forma-ai' ),
							esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $connection['checked_at'] ) )
						);
						?>
					</p>
				<?php endif; ?>

				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_TEST ); ?>
					<?php submit_button( __( 'Test connection', 'forma-ai' ), 'secondary', 'forma_ai_test' ); ?>
				</form>
			</div>
		</div>
		<style>
			.forma-ai-card {
				background: #fff;
				border: 1px solid #c3c4c7;
				border-radius: 4px;
				padding: 16px 20px;
				margin: 16px 0;
				max-width: 720px;
			}
			.forma-ai-card h2 {
				margin-top: 0;
			}
			.forma-ai-status {
				display: inline-block;
				padding: 6px 12px;
				border-radius: 4px;
				font-weight: 600;
			}
			.forma-ai-status.is-ok {
				background: #edfaef;
				color: #1a7f37;
				border: 1px solid #a8d5b5;
			}
			.forma-ai-status.is-error {
				background: #fcf0f1;
				color: #b32d2e;
				border: 1px solid #e3b5b6;
			}
		</style>
		<?php
	}

	/**
	 * Save the API key and model options.
	 *
	 * @return array{type: 'success'|'error', message: string}
	 */
	private function handle_save(): array {

		$api_key = isset( $_POST['forma_ai_api_key'] ) ? sanitize_text_field( wp_unslash( $_POST['forma_ai_api_key'] ) ) : '';
		$model   = isset( $_POST['forma_ai_model'] ) ? sanitize_text_field( wp_unslash( $_POST['forma_ai_model'] ) ) : Deepseek_Client::DEFAULT_MODEL;

		// Model names look like "deepseek-chat" / "deepseek-reasoner".
		if ( '' !== $model && ! preg_match( '/^[a-z0-9][a-z0-9_.-]*$/i', $model ) ) {
			return array(
				'type'    => 'error',
				'message' => __( 'Invalid model name. Use letters, digits, dots and dashes.', 'forma-ai' ),
			);
		}

		// Only replace the key when a new one was entered.
		if ( '' !== $api_key ) {
			update_option( self::OPTION_API_KEY, $api_key );
		}
		update_option( self::OPTION_MODEL, $model );

		return array(
			'type'    => 'success',
			'message' => __( 'Settings saved.', 'forma-ai' ),
		);
	}

	/**
	 * Send the test request to DeepSeek and persist the result.
	 *
	 * The test prompt is intentionally literal — the step is done when we
	 * receive valid JSON back.
	 */
	private function run_connection_test(): void {

		$result = array(
			'ok'         => false,
			'message'    => '',
			'checked_at' => time(),
		);

		try {
			$reply = Deepseek_Client::from_options()->send_chat( 'Reply with JSON {"status":"ok"}', 0.0, 64 );

			$decoded = json_decode( $reply['content'], true );
			if ( is_array( $decoded ) && isset( $decoded['status'] ) && 'ok' === $decoded['status'] ) {
				$result['ok']      = true;
				$result['message'] = sprintf( 'Reply with JSON {"status":"ok"} → %s', $reply['content'] );
			} else {
				$result['message'] = sprintf( 'Unexpected reply: %s', $reply['content'] );
			}
		} catch ( \RuntimeException $e ) {
			$result['message'] = $e->getMessage();
		}

		update_option( self::OPTION_CONNECTION, $result );
	}

	/**
	 * Render a WordPress-style admin notice.
	 *
	 * @param string $type    'success' or 'error'.
	 * @param string $message Notice text.
	 */
	private function render_notice( string $type, string $message ): void {
		printf(
			'<div class="notice notice-%1$s is-dismissible"><p>%2$s</p></div>',
			esc_attr( $type ),
			esc_html( $message )
		);
	}
}
