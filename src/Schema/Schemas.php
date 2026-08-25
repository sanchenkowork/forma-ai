<?php
/**
 * Versioned JSON schemas for the Forma AI pipeline.
 *
 * Schemas are the single source of truth: the same definition is used
 * in the DeepSeek prompt and in the validator.
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Schema;

/**
 * Schema definitions.
 */
class Schemas {

	/**
	 * Blueprint schema version.
	 */
	const BLUEPRINT_VERSION = 13;

	/**
	 * Blueprint template with placeholder values.
	 *
	 * Embedded into the DeepSeek prompt as a structural example.
	 *
	 * Flat, key-based format. Keys carry their type prefix so navigation
	 * references resolve directly against the data keys:
	 * "page_home", "cpt_recaps", "cpt_recaps:taxonomy_genre".
	 * ":" marks nesting / ownership in menus.
	 *
	 * @return array<string, mixed>
	 */
	public function blueprint_template(): array {
		return array(
			'site_title' => 'название_сайта',
			'tagline'    => 'слоган_сайта',
			'pages'      => array(
				'страница_1',
				'страница_2',
				'страница_n',
			),
			'cpt'        => array(
				'cpt_1' => array(
					'posts'              => array( 'Заголовок_поста_1', 'Заголовок_поста_n' ),
					'taxonomies'         => array(
						'таксономия_1' => array( 'пункт', '...' ),
						'таксономия_n' => array( 'пункт', '...' ),
					),
					'tags'               => array( 'тег', '...' ),
					'custom_meta_fields' => array( 'поле', '...' ),
				),
				'cpt_n' => array(
					'posts'              => array( 'Заголовок_поста_1', 'Заголовок_поста_n' ),
					'taxonomies'         => array(
						'таксономия_1' => array( 'пункт', '...' ),
						'таксономия_n' => array( 'пункт', '...' ),
					),
					'tags'               => array( 'тег', '...' ),
					'custom_meta_fields' => array( 'поле', '...' ),
				),
			),
			'navigation' => array(
				'primary' => array(
					'пункт_меню',
					'пункт_меню:подпункт_1,подпункт_n',
					'пункт_меню_n',
				),
				'footer'  => array(
					'пункт_меню',
					'пункт_меню',
					'пункт_меню_n',
				),
			),
			'features'   => array(
				'фича', '...'
			),
		);
	}
}
