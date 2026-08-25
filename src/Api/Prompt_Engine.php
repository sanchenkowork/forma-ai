<?php
/**
 * Prompt factory.
 *
 * Builds system and user prompts for each pipeline step. All prompt
 * wording lives here, nowhere else.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Api;

use Forma_Ai\Schema\Schemas;

/**
 * Prompt factory.
 */
class Prompt_Engine {

	/**
	 * Build the prompt pair for the site blueprint step.
	 *
	 * @param string $idea The user's site idea in plain words.
	 *
	 * @return array{system: string, user: string}
	 */
	public function blueprint( string $idea ): array {
		return array(
			'system' => '▎ Ты архитектор и создатель сайтов. По описанию пользователя придумай структуру сайта — какие страницы, типы контента, таксономии и фичи ему нужны — и верни JSON-скелет, только JSON без пояснений.',
			'user'   => sprintf(
				"Идея: %s\n\nЗаполни все плейсхолдеры реальными значениями, учти у тебя нет ограничения на количесвто полей, схема лишь обьясняет струтуру ответа"
				. "custom_meta_fields — произвольные поля, которых нет в WordPress по умолчанию и которые нужны контенту этого типа — перечисли все поля, которые требует этот контент."
				. "posts — конкретные записи (single posts) этого типа cpt."
				. "Чтобы в мненю указать submenu используй \":\" а затем перечесляй dropdown пункты через запятую"
				. "Верни JSON по этой схеме:\n%s",
				$idea,
				wp_json_encode( ( new Schemas() )->blueprint_template(), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE )
			),
		);
	}
}