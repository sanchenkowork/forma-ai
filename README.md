# Forma AI

WordPress plugin that turns a plain-language site idea into a structured, validated JSON **Site Blueprint** (pages, custom post types, taxonomies, custom meta fields, sample posts, and navigation menus) using the **DeepSeek API**.

Built with modern namespaced PHP (`8.0+`), WordPress coding standards, versioned JSON schemas, and zero page-builder lock-in.

## Key Features

- **Site Blueprint Generator (`Page_Blueprint`)** — Describe a website in plain words; Forma AI returns a strict JSON blueprint saved as intermediate state before modifying WordPress.
- **Single-Source Versioned Schemas (`Schemas` & `Validator`)** — The same blueprint schema definition drives both the DeepSeek prompt and the validator (`BLUEPRINT_VERSION = 13`).
- **Thin DeepSeek API Client (`Deepseek_Client`)** — Clean OpenAI-compatible HTTP transport (`https://api.deepseek.com/chat/completions`, default `deepseek-v4-pro`) separated from prompt and parsing logic.
- **Centralized Prompt Engine (`Prompt_Engine`)** — All system/user prompt templates live in one place.
- **Settings & Connection Check (`Page_Settings`)** — Server-rendered admin screen for configuring API key, model selection, and testing connectivity.

## Architecture (`src/`)

```text
src/
├── Admin/
│   ├── Page_Settings.php     # DeepSeek API key, model, and connection test
│   └── Page_Blueprint.php    # Plain-text idea -> validated JSON blueprint
├── Api/
│   ├── Deepseek_Client.php   # Thin HTTP client for DeepSeek chat completions
│   ├── Prompt_Engine.php     # Centralized prompt factory
│   └── Response_Parser.php   # Structured response extraction
├── Schema/
│   ├── Schemas.php           # Versioned blueprint schema (single source of truth)
│   └── Validator.php         # Strict schema validation
├── Cli/
│   └── Setup.php             # WP-CLI setup helpers
├── Forma_Ai.php              # Plugin bootstrap & hook registration
└── Loader.php                # Centralized WordPress hook loader
```

## Requirements

- WordPress `6.9+`
- PHP `8.0+`
- DeepSeek API key

## Status

Active development — built on top of a Composer/PHPStan/PHPCS WordPress plugin foundation.
