<?php
/**
 * Blueprint validator.
 *
 * Structural validation of DeepSeek replies against the blueprint schema.
 * Deterministic: only types, uniqueness and required keys are checked.
 *
 * Navigation references use the grammar type_key[:type_key]..., where
 * type is page|cpt|taxonomy|term. Each reference is resolved against the
 * declared structure: cpt_recaps:taxonomy_genre requires a cpt with key
 * "recaps" containing a taxonomy with key "genre".
 *
 * @package    Forma_Ai
 */

namespace Forma_Ai\Schema;

/**
 * Blueprint validator.
 */
class Validator {

	/**
	 * Maximum nesting depth for term trees.
	 */
	const MAX_TREE_DEPTH = 5;

	/**
	 * Validate a decoded blueprint array.
	 *
	 * @param array<string, mixed> $data Decoded JSON reply.
	 *
	 * @return array{valid: bool, errors: string[]}
	 */
	public function validate_blueprint( array $data ): array {
		$errors = array();

		// All six top-level keys are required.
		$required = array( 'site_title', 'tagline', 'pages', 'cpt', 'navigation', 'features' );
		foreach ( $required as $key ) {
			if ( ! array_key_exists( $key, $data ) ) {
				$errors[] = sprintf( 'Missing required key "%s".', $key );
			}
		}

		if ( isset( $data['site_title'] ) && ( ! is_string( $data['site_title'] ) || '' === $data['site_title'] ) ) {
			$errors[] = 'site_title must be a non-empty string.';
		}

		if ( isset( $data['tagline'] ) && ! is_string( $data['tagline'] ) ) {
			$errors[] = 'tagline must be a string.';
		}

		// Pages: list of {key, name} with unique keys.
		$page_keys = array();
		if ( isset( $data['pages'] ) ) {
			if ( ! is_array( $data['pages'] ) ) {
				$errors[] = 'pages must be an array.';
			} else {
				foreach ( $data['pages'] as $index => $page ) {
					$key = $this->validate_key_name( $page, sprintf( 'pages[%d]', $index ), $errors );
					if ( null !== $key ) {
						if ( isset( $page_keys[ $key ] ) ) {
							$errors[] = sprintf( 'pages: key "%s" is duplicated.', $key );
						}
						$page_keys[ $key ] = true;
					}
				}
			}
		}

		// CPT: list of {key, name, taxonomies} with unique keys.
		if ( isset( $data['cpt'] ) ) {
			if ( ! is_array( $data['cpt'] ) ) {
				$errors[] = 'cpt must be an array.';
			} else {
				$cpt_keys = array();
				foreach ( $data['cpt'] as $index => $cpt ) {
					$path = sprintf( 'cpt[%d]', $index );
					$key  = $this->validate_key_name( $cpt, $path, $errors );
					if ( null !== $key ) {
						if ( isset( $cpt_keys[ $key ] ) ) {
							$errors[] = sprintf( 'cpt: key "%s" is duplicated.', $key );
						}
						$cpt_keys[ $key ] = true;
					}

					if ( ! is_array( $cpt ) ) {
						continue;
					}

					if ( ! isset( $cpt['taxonomies'] ) || ! is_array( $cpt['taxonomies'] ) ) {
						$errors[] = sprintf( '%s.taxonomies must be an array.', $path );
						continue;
					}

					$tax_keys = array();
					foreach ( $cpt['taxonomies'] as $tax_index => $taxonomy ) {
						$tax_path = sprintf( '%s.taxonomies[%d]', $path, $tax_index );
						$tax_key  = $this->validate_key_name( $taxonomy, $tax_path, $errors );
						if ( null !== $tax_key ) {
							if ( isset( $tax_keys[ $tax_key ] ) ) {
								$errors[] = sprintf( '%s: taxonomy key "%s" is duplicated.', $path, $tax_key );
							}
							$tax_keys[ $tax_key ] = true;
						}

						if ( ! is_array( $taxonomy ) ) {
							continue;
						}

						if ( ! isset( $taxonomy['terms'] ) || ! is_array( $taxonomy['terms'] ) ) {
							$errors[] = sprintf( '%s.terms must be an array.', $tax_path );
							continue;
						}

						$seen_terms = array();
						$this->validate_term_tree( $taxonomy['terms'], $tax_path . '.terms', $errors, 0, $seen_terms );
					}
				}
			}
		}

		// Navigation: object with primary and footer menus of references.
		if ( isset( $data['navigation'] ) ) {
			if ( ! is_array( $data['navigation'] ) ) {
				$errors[] = 'navigation must be an object.';
			} else {
				foreach ( array( 'primary', 'footer' ) as $menu ) {
					if ( ! isset( $data['navigation'][ $menu ] ) || ! is_array( $data['navigation'][ $menu ] ) ) {
						$errors[] = sprintf( 'navigation.%s must be an array.', $menu );
						continue;
					}

					foreach ( $data['navigation'][ $menu ] as $index => $ref ) {
						$this->validate_reference( $ref, $data, sprintf( 'navigation.%s[%d]', $menu, $index ), $errors );
					}

					// Every non-empty menu level must have at least 2 siblings.
					$this->validate_menu_level( $data['navigation'][ $menu ], sprintf( 'navigation.%s', $menu ), $errors );
				}
			}
		}

		// Features: list of strings.
		if ( isset( $data['features'] ) ) {
			if ( ! is_array( $data['features'] ) ) {
				$errors[] = 'features must be an array.';
			} else {
				foreach ( $data['features'] as $index => $feature ) {
					if ( ! is_string( $feature ) || '' === $feature ) {
						$errors[] = sprintf( 'features[%d] must be a non-empty string.', $index );
					}
				}
			}
		}

		return array(
			'valid'  => empty( $errors ),
			'errors' => $errors,
		);
	}

	/**
	 * Validate a {key, name} pair and return its key.
	 *
	 * @param mixed    $item   Candidate item.
	 * @param string   $path   Error path prefix.
	 * @param string[] $errors Error list, appended in place.
	 *
	 * @return string|null Item key, or null when invalid.
	 */
	private function validate_key_name( $item, string $path, array &$errors ): ?string {
		if ( ! is_array( $item ) ) {
			$errors[] = sprintf( '%s must be an object.', $path );
			return null;
		}

		$key = $item['key'] ?? null;
		if ( ! is_string( $key ) || ! $this->is_slug( $key ) ) {
			$errors[] = sprintf( '%s.key must be a lowercase slug like "home".', $path );
			return null;
		}

		if ( empty( $item['name'] ) || ! is_string( $item['name'] ) ) {
			$errors[] = sprintf( '%s.name must be a non-empty string.', $path );
		}

		return $key;
	}

	/**
	 * Validate a term tree: {key, name, children?: [...]} with unique keys
	 * across the whole taxonomy, up to a depth limit.
	 *
	 * @param mixed    $terms     Term list.
	 * @param string   $path      Error path prefix.
	 * @param string[] $errors    Error list, appended in place.
	 * @param int      $depth     Current nesting depth.
	 * @param string[] $seen_keys Already seen term keys, appended in place.
	 */
	private function validate_term_tree( $terms, string $path, array &$errors, int $depth, array &$seen_keys ): void {
		if ( ! is_array( $terms ) ) {
			$errors[] = sprintf( '%s must be an array.', $path );
			return;
		}

		foreach ( $terms as $index => $term ) {
			$term_path = sprintf( '%s[%d]', $path, $index );
			$key       = $this->validate_key_name( $term, $term_path, $errors );

			if ( null !== $key ) {
				if ( isset( $seen_keys[ $key ] ) ) {
					$errors[] = sprintf( '%s: term key "%s" is duplicated in this taxonomy.', $term_path, $key );
				}
				$seen_keys[ $key ] = true;
			}

			if ( ! is_array( $term ) || ! isset( $term['children'] ) ) {
				continue;
			}

			if ( ! is_array( $term['children'] ) ) {
				$errors[] = sprintf( '%s.children must be an array.', $term_path );
				continue;
			}

			if ( $depth >= self::MAX_TREE_DEPTH ) {
				$errors[] = sprintf( '%s.children nesting is deeper than %d levels.', $term_path, self::MAX_TREE_DEPTH );
				continue;
			}

			$this->validate_term_tree( $term['children'], $term_path . '.children', $errors, $depth + 1, $seen_keys );
		}
	}

	/**
	 * Validate a navigation reference against the declared structure.
	 *
	 * Grammar: type_key[:type_key]... where type is page|cpt|taxonomy|term.
	 * Resolution rules: page → root only; cpt → taxonomy → term → term(children).
	 *
	 * @param mixed    $ref    Reference string.
	 * @param array<string, mixed> $data Blueprint data.
	 * @param string   $path   Error path prefix.
	 * @param string[] $errors Error list, appended in place.
	 */
	private function validate_reference( $ref, array $data, string $path, array &$errors ): void {
		if ( ! is_string( $ref ) || '' === $ref ) {
			$errors[] = sprintf( '%s must be a string like "cpt_recaps:taxonomy_genre".', $path );
			return;
		}

		$segments = explode( ':', $ref );
		$current  = '';
		$context  = array();

		foreach ( $segments as $index => $segment ) {
			if ( ! preg_match( '/^(page|cpt|taxonomy|term)_([a-z0-9][a-z0-9-]*)$/', $segment, $match ) ) {
				$errors[] = sprintf( '%s: "%s" is not a valid reference segment. Use type_key, e.g. "cpt_recaps:taxonomy_genre".', $path, $segment );
				return;
			}

			$type = $match[1];
			$key  = $match[2];

			if ( 0 === $index ) {
				if ( 'page' === $type ) {
					if ( ! $this->find_by_key( $data['pages'] ?? array(), $key ) ) {
						$errors[] = sprintf( '%s: page "%s" not found in pages.', $path, $key );
						return;
					}
					$current = 'page';
					continue;
				}

				if ( 'cpt' === $type ) {
					$cpt = $this->find_by_key( $data['cpt'] ?? array(), $key );
					if ( ! $cpt ) {
						$errors[] = sprintf( '%s: cpt "%s" not found in cpt.', $path, $key );
						return;
					}
					$current = 'cpt';
					$context = $cpt;
					continue;
				}

				$errors[] = sprintf( '%s: navigation root must be page_* or cpt_*, got "%s".', $path, $segment );
				return;
			}

			// Child segments.
			if ( 'cpt' === $current ) {
				if ( 'taxonomy' !== $type ) {
					$errors[] = sprintf( '%s: a child of a cpt must be taxonomy_*, got "%s".', $path, $segment );
					return;
				}
				$taxonomy = $this->find_by_key( $context['taxonomies'] ?? array(), $key );
				if ( ! $taxonomy ) {
					$errors[] = sprintf( '%s: taxonomy "%s" not found in cpt "%s".', $path, $key, $context['key'] );
					return;
				}
				$current = 'taxonomy';
				$context = $taxonomy;
				continue;
			}

			if ( 'taxonomy' === $current ) {
				if ( 'term' !== $type ) {
					$errors[] = sprintf( '%s: a child of a taxonomy must be term_*, got "%s".', $path, $segment );
					return;
				}
				$term = $this->find_term_by_key( $context['terms'] ?? array(), $key );
				if ( ! $term ) {
					$errors[] = sprintf( '%s: term "%s" not found in taxonomy "%s".', $path, $key, $context['key'] );
					return;
				}
				$current = 'term';
				$context = $term;
				continue;
			}

			if ( 'term' === $current ) {
				if ( 'term' !== $type ) {
					$errors[] = sprintf( '%s: a child of a term must be term_*, got "%s".', $path, $segment );
					return;
				}
				$child = $this->find_term_by_key( $context['children'] ?? array(), $key );
				if ( ! $child ) {
					$errors[] = sprintf( '%s: child term "%s" not found in term "%s".', $path, $key, $context['key'] );
					return;
				}
				$current = 'term';
				$context = $child;
				continue;
			}

			// 'page' cannot have children.
			$errors[] = sprintf( '%s: page "%s" cannot have children in the menu.', $path, $segment );
			return;
		}
	}

	/**
	 * Enforce the "at least 2 siblings per non-empty menu level" rule.
	 *
	 * Direct children are detected by the ":" prefix: "cpt_recaps" has
	 * direct children among refs starting with "cpt_recaps:" that contain
	 * no further ":". Each level is checked recursively.
	 *
	 * @param array<int, mixed> $level  Menu items of one level.
	 * @param string            $path   Error path prefix.
	 * @param string[]          $errors Error list, appended in place.
	 * @param int               $depth  Current nesting depth.
	 */
	private function validate_menu_level( array $level, string $path, array &$errors, int $depth = 0 ): void {
		if ( $depth > self::MAX_TREE_DEPTH ) {
			return;
		}

		if ( 1 === count( $level ) ) {
			$errors[] = sprintf( '%s must have at least 2 items, got 1.', $path );
		}

		foreach ( $level as $ref ) {
			if ( ! is_string( $ref ) ) {
				continue;
			}

			// Collect direct children of this item: refs prefixed "ref:" with no further ":".
			$children = array();
			foreach ( $level as $other ) {
				if ( is_string( $other ) && str_starts_with( $other, $ref . ':' ) ) {
					$rest = substr( $other, strlen( $ref ) + 1 );
					if ( ! str_contains( $rest, ':' ) ) {
						$children[] = $other;
					}
				}
			}

			if ( ! empty( $children ) ) {
				$this->validate_menu_level(
					$children,
					sprintf( '%s: children of "%s"', $path, $ref ),
					$errors,
					$depth + 1
				);
			}
		}
	}

	/**
	 * Find an item by its key in a list.
	 *
	 * @param array<int, array<string, mixed>> $list List of {key, ...} items.
	 * @param string                           $key Item key.
	 *
	 * @return array<string, mixed>|null
	 */
	private function find_by_key( array $list, string $key ): ?array {
		foreach ( $list as $item ) {
			if ( is_array( $item ) && ( $item['key'] ?? null ) === $key ) {
				return $item;
			}
		}
		return null;
	}

	/**
	 * Find a term by its key in a term tree (recursive).
	 *
	 * @param array<int, array<string, mixed>> $terms Term list.
	 * @param string                           $key   Term key.
	 *
	 * @return array<string, mixed>|null
	 */
	private function find_term_by_key( array $terms, string $key ): ?array {
		foreach ( $terms as $term ) {
			if ( ! is_array( $term ) ) {
				continue;
			}
			if ( ( $term['key'] ?? null ) === $key ) {
				return $term;
			}
			if ( isset( $term['children'] ) && is_array( $term['children'] ) ) {
				$found = $this->find_term_by_key( $term['children'], $key );
				if ( $found ) {
					return $found;
				}
			}
		}
		return null;
	}

	/**
	 * Whether a string is a lowercase slug.
	 *
	 * @param string $slug Candidate slug.
	 */
	private function is_slug( string $slug ): bool {
		return (bool) preg_match( '/^[a-z0-9][a-z0-9-]*$/', $slug );
	}
}
