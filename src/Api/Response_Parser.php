<?php
/**
 * DeepSeek response parser.
 *
 * Extracts strict JSON from model replies: strips markdown fences and
 * surrounding noise. The model is told to reply with JSON only, but we
 * never trust that.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Api;

/**
 * Response parser.
 */
class Response_Parser {

	/**
	 * Extract the first JSON object from a model reply.
	 *
	 * @param string $content Raw model reply.
	 *
	 * @return array<string, mixed>|null Decoded JSON, or null if none found.
	 */
	public function extract_json( string $content ): ?array {

		$content = trim( $content );

		// Strip ```json ... ``` fences if the model wrapped the reply.
		if ( str_starts_with( $content, '```' ) ) {
			$content = preg_replace( '/^```(?:json)?\s*/i', '', $content );
			$content = preg_replace( '/\s*```$/', '', $content ?? '' );
		}

		$start = strpos( $content, '{' );
		$end   = strrpos( $content, '}' );

		if ( false === $start || false === $end || $end <= $start ) {
			return null;
		}

		$json = substr( $content, $start, $end - $start + 1 );
		$data = json_decode( $json, true );

		return is_array( $data ) ? $data : null;
	}
}
