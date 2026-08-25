<?php
/**
 * DeepSeek API client.
 *
 * Thin HTTP transport for the DeepSeek chat completions API (OpenAI-compatible).
 * No prompt logic, no JSON processing — just request/response and error mapping.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Api;

/**
 * DeepSeek API client.
 */
class Deepseek_Client {

	const API_URL = 'https://api.deepseek.com/chat/completions';

	const DEFAULT_MODEL = 'deepseek-v4-pro';

	/**
	 * API key.
	 *
	 * @var string
	 */
	private string $api_key;

	/**
	 * Model name.
	 *
	 * @var string
	 */
	private string $model;

	/**
	 * Request timeout in seconds.
	 *
	 * @var int
	 */
	private int $timeout;

	/**
	 * Constructor.
	 *
	 * @param string $api_key DeepSeek API key.
	 * @param string $model   Model name.
	 * @param int    $timeout Request timeout in seconds.
	 */
	public function __construct( string $api_key, string $model = self::DEFAULT_MODEL, int $timeout = 60 ) {
		$this->api_key = $api_key;
		$this->model   = $model;
		$this->timeout = $timeout;
	}

	/**
	 * Build a client from plugin options.
	 *
	 * @return self
	 */
	public static function from_options(): self {
		return new self(
			(string) get_option( 'forma_ai_api_key', '' ),
			(string) get_option( 'forma_ai_model', self::DEFAULT_MODEL )
		);
	}

	/**
	 * Send a chat request and return the assistant's reply.
	 *
	 * Follows the documented DeepSeek API shape: system + user messages,
	 * optional thinking mode and reasoning effort.
	 *
	 * @param string $prompt           User message.
	 * @param float  $temperature      Sampling temperature. 0 = deterministic output.
	 * @param int    $max_tokens       Max tokens in the reply.
	 * @param string $system_prompt    Optional system message (role: system).
	 * @param string $thinking_mode    Thinking mode: 'auto' (model default, param omitted),
	 *                                 'enabled' or 'disabled'.
	 * @param string $reasoning_effort Reasoning effort: low, medium or high (used with 'enabled').
	 *
	 * @return array{content: string, usage: array<string, int>} Reply content and token usage.
	 *
	 * @throws \RuntimeException On transport or API errors.
	 */
	public function send_chat( string $prompt, float $temperature = 0.0, int $max_tokens = 512, string $system_prompt = '', string $thinking_mode = 'auto', string $reasoning_effort = 'medium' ): array {

		if ( '' === $this->api_key ) {
			throw new \RuntimeException( 'DeepSeek API key is not set. Save it on the Forma AI settings page first.' );
		}

		$messages = array();
		if ( '' !== $system_prompt ) {
			$messages[] = array(
				'role'    => 'system',
				'content' => $system_prompt,
			);
		}
		$messages[] = array(
			'role'    => 'user',
			'content' => $prompt,
		);

		$payload = array(
			'model'       => $this->model,
			'messages'    => $messages,
			'temperature' => $temperature,
			'max_tokens'  => $max_tokens,
		);

		if ( 'enabled' === $thinking_mode || 'disabled' === $thinking_mode ) {
			$payload['thinking'] = array( 'type' => $thinking_mode );
			if ( 'enabled' === $thinking_mode ) {
				$payload['reasoning_effort'] = $reasoning_effort;
			}
		}

		$response = wp_remote_post(
			self::API_URL,
			array(
				'timeout' => $this->timeout,
				'headers' => array(
					'Content-Type'  => 'application/json',
					'Authorization' => 'Bearer ' . $this->api_key,
				),
				'body'    => wp_json_encode( $payload ),
			)
		);

		if ( is_wp_error( $response ) ) {
			throw new \RuntimeException( $response->get_error_message() );
		}

		$status = (int) wp_remote_retrieve_response_code( $response );
		$body   = json_decode( (string) wp_remote_retrieve_body( $response ), true );

		// Map DeepSeek error payloads (HTTP errors) to exceptions.
		if ( $status < 200 || $status >= 300 ) {
			$message = is_array( $body ) && isset( $body['error']['message'] )
				? (string) $body['error']['message']
				: sprintf( 'DeepSeek API returned HTTP %d.', $status );

			throw new \RuntimeException( $message );
		}

		if ( ! is_array( $body ) || ! isset( $body['choices'][0]['message']['content'] ) ) {
			throw new \RuntimeException( 'DeepSeek API returned an unexpected response shape.' );
		}

		return array(
			'content' => (string) $body['choices'][0]['message']['content'],
			'usage'   => isset( $body['usage'] ) && is_array( $body['usage'] )
				? array_map( 'intval', $body['usage'] ) // @phpstan-ignore argument.type
				: array(),
		);
	}
}
