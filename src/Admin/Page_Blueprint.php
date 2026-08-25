<?php
/**
 * Site Blueprint page.
 *
 * Step 2 of the pipeline: the user describes the site in plain words,
 * DeepSeek returns a strict JSON structure, which is saved as the
 * intermediate state. Nothing is created in WordPress yet.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Admin;

use Forma_Ai\Api\Deepseek_Client;
use Forma_Ai\Api\Prompt_Engine;
use Forma_Ai\Api\Response_Parser;

/**
 * Site Blueprint page.
 */
class Page_Blueprint {

	const MENU_SLUG      = 'forma-ai-blueprint';
	const NONCE_BLUEPRINT = 'forma_ai_blueprint';
	const OPTION_BLUEPRINT = 'forma_ai_blueprint';

	/**
	 * Register the submenu page.
	 */
	public function register_submenu(): void {
		add_submenu_page(
			Page_Settings::MENU_SLUG,
			'Site Blueprint',
			'Site Blueprint',
			Page_Settings::CAPABILITY,
			self::MENU_SLUG,
			array( $this, 'render_page' )
		);
	}

	/**
	 * Render the page. Handles the generate form submission.
	 */
	public function render_page(): void {

		if ( ! current_user_can( Page_Settings::CAPABILITY ) ) {
			wp_die( esc_html__( 'Insufficient permissions.', 'forma-ai' ) );
		}

		if ( isset( $_POST['forma_ai_generate'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Missing
			check_admin_referer( self::NONCE_BLUEPRINT );
			$this->handle_generate();
		}

		$state = get_option( self::OPTION_BLUEPRINT, array() );
		$idea  = ! empty( $state['idea'] ) ? (string) $state['idea'] : '';
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Forma AI — Site Blueprint', 'forma-ai' ); ?></h1>

			<div class="forma-ai-card">
				<h2><?php esc_html_e( 'What website do you want?', 'forma-ai' ); ?></h2>
				<p class="description">
					<?php esc_html_e( 'Describe the site in plain words. DeepSeek returns a strict JSON structure — nothing is created in WordPress yet.', 'forma-ai' ); ?>
				</p>

				<form method="post" action="">
					<?php wp_nonce_field( self::NONCE_BLUEPRINT ); ?>
					<textarea
						id="forma_ai_idea"
						name="forma_ai_idea"
						class="large-text"
						rows="4"
						placeholder="e.g. Lightweight Netflix for manga recap videos..."
					><?php echo esc_textarea( $idea ); ?></textarea>
					<?php submit_button( __( 'Generate', 'forma-ai' ), 'primary', 'forma_ai_generate' ); ?>
				</form>
			</div>

			<?php if ( ! empty( $state['blueprint'] ) ) : ?>
				<?php $this->render_preview( $state ); ?>
			<?php endif; ?>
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
			.forma-ai-stats {
				display: flex;
				flex-wrap: wrap;
				gap: 10px;
				margin: 12px 0;
			}
			.forma-ai-stat {
				background: #f6f7f7;
				border: 1px solid #dcdcde;
				border-radius: 4px;
				padding: 8px 14px;
			}
			.forma-ai-stat b {
				font-size: 18px;
				display: block;
			}
			.forma-ai-json {
				max-height: 300px;
				overflow: auto;
				background: #f6f7f7;
				border: 1px solid #dcdcde;
				border-radius: 4px;
				padding: 12px;
				white-space: pre-wrap;
				word-break: break-word;
			}
		</style>
		<?php
	}

	/**
	 * Run the blueprint generation and persist the result as state.
	 */
	private function handle_generate(): void {

		$idea = isset( $_POST['forma_ai_idea'] ) ? sanitize_textarea_field( wp_unslash( $_POST['forma_ai_idea'] ) ) : '';

		if ( '' === $idea ) {
			$this->render_notice( 'error', __( 'Describe the website first.', 'forma-ai' ) );
			return;
		}

		$prompts = ( new Prompt_Engine() )->blueprint( $idea );

		try {
			// thinking disabled: v4 models reason by default and burn the token
			// budget on hidden reasoning, which truncates the JSON mid-reply.
			$reply = Deepseek_Client::from_options()->send_chat( $prompts['user'], 0.0, 4096, $prompts['system'], 'disabled' );
		} catch ( \RuntimeException $e ) {
			$this->render_notice( 'error', $e->getMessage() );
			return;
		}

		$data = ( new Response_Parser() )->extract_json( $reply['content'] );
		if ( null === $data ) {
			$this->render_notice( 'error', sprintf( 'Could not parse JSON from the reply: %s', $reply['content'] ) );
			return;
		}

		// Validation is deferred until the format stabilizes (see Schema\Validator).

		update_option(
			self::OPTION_BLUEPRINT,
			array(
				'idea'         => $idea,
				'blueprint'    => $data,
				'model'        => (string) get_option( 'forma_ai_model', Deepseek_Client::DEFAULT_MODEL ),
				'generated_at' => time(),
			)
		);

		$this->render_notice( 'success', __( 'Blueprint generated and saved as state. Nothing was created in WordPress.', 'forma-ai' ) );
	}

	/**
	 * Render the saved blueprint preview.
	 *
	 * @param array<string, mixed> $state Saved state option.
	 */
	private function render_preview( array $state ): void {
		$bp = $state['blueprint'];

		$taxonomy_count = 0;
		foreach ( $bp['cpt'] ?? array() as $cpt ) {
			$taxonomy_count += is_array( $cpt ) ? count( $cpt['taxonomies'] ?? array() ) : 0;
		}

		$counts = array(
			__( 'Pages', 'forma-ai' )        => count( $bp['pages'] ?? array() ),
			__( 'Content types', 'forma-ai' ) => count( $bp['cpt'] ?? array() ),
			__( 'Taxonomies', 'forma-ai' )   => $taxonomy_count,
			__( 'Nav items', 'forma-ai' )    => count( $bp['navigation']['primary'] ?? array() ) + count( $bp['navigation']['footer'] ?? array() ),
			__( 'Features', 'forma-ai' )     => count( $bp['features'] ?? array() ),
		);
		?>
		<div class="forma-ai-card">
			<h2><?php esc_html_e( 'Blueprint', 'forma-ai' ); ?></h2>

			<p><strong><?php echo esc_html( $bp['site_title'] ?? '' ); ?></strong>
				<?php echo esc_html( $bp['tagline'] ?? '' ); ?></p>

			<div class="forma-ai-stats">
				<?php foreach ( $counts as $label => $count ) : ?>
					<div class="forma-ai-stat"><b><?php echo esc_html( (string) $count ); ?></b><?php echo esc_html( $label ); ?></div>
				<?php endforeach; ?>
			</div>

			<p class="description">
				<?php
				printf(
					/* translators: 1: idea text, 2: date */
					esc_html__( 'Idea: “%1$s” — generated %2$s.', 'forma-ai' ),
					esc_html( $state['idea'] ?? '' ),
					esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) ( $state['generated_at'] ?? 0 ) ) )
				);
				?>
			</p>

			<details>
				<summary><?php esc_html_e( 'Show JSON', 'forma-ai' ); ?></summary>
				<pre class="forma-ai-json"><?php echo esc_html( wp_json_encode( $bp, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE ) ); ?></pre>
			</details>
		</div>
		<?php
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
