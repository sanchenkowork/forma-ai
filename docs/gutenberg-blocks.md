# Gutenberg: core-блоки, разметка и параметры

> Документ для проектирования JSON-формата и PHP-компилятора Forma AI.
> Источник данных: реальный реестр блоков WordPress 7.1 (`WP_Block_Type_Registry`),
> примеры разметки — сериализованный формат `serialize_blocks()`.

Всего core-блоков в WordPress 7.1: **116**.

## 1. Формат разметки Gutenberg (serialized)

Каждый блок в `post_content` / `wp_template` — это HTML-комментарий с JSON-атрибутами и обычный HTML-контент:

```
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Текст</p>
<!-- /wp:paragraph -->
```

Правила:
- **Открывающий комментарий**: `<!-- wp:имя_блока {JSON-атрибуты} -->`; закрывающий — `<!-- /wp:имя_блока -->`
- **Void-блоки** (без контента) — самозакрывающиеся: `<!-- wp:spacer {"height":"64px"} /-->`
- **Вложенность** — блоки внутри блоков: комментарии + HTML вкладываются друг в друга
- **Атрибуты** — JSON в открывающем комментарии; классы-модификаторы попадают в HTML (`has-text-align-center`, `has-accent-background-color`, `wp-block-…`)
- `serialize_blocks( array $blocks )` / `parse_blocks()` — официальный API сериализации/парсинга в PHP
- **Секций как таковых в Gutenberg нет**: роль секции играют `core/group` (с `tagName: section`), `core/cover` (фоновая секция), `core/columns` (сетка)

## 2. Общие атрибуты (поддерживаются почти всеми блоками)

| Атрибут | Назначение |
|---|---|
| `align` | Выравнивание/ширина: left, center, right, wide, full |
| `className` | Дополнительные CSS-классы (например 'is-style-…') |
| `style` | Инлайн-стили: {color:{background,text}, spacing:{padding,margin}} |
| `backgroundColor` | Слаг цвета фона из палитры темы (theme.json) |
| `textColor` | Слаг цвета текста из палитры темы |
| `gradient` | Слаг градиента из палитры темы |
| `fontSize` | Слаг размера шрифта (theme.json) |
| `fontFamily` | Слаг семейства шрифта (theme.json) |
| `borderColor` | Слаг цвета границы |
| `anchor` | HTML-якорь (id) блока |
| `lock` | Блокировка редактирования |
| `metadata` | Служебные метаданные блока |

## 3. Блоки по категориям

### Текст

#### `core/paragraph` — Paragraph

Разметка:
```html
<!-- wp:paragraph {"align":"center"} -->
<p class="has-text-align-center">Текст абзаца</p>
<!-- /wp:paragraph -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | rich-text | — | Текст абзаца (HTML) |
| `dropCap` | boolean | false | Буквица |
| `placeholder` | string | — | Плейсхолдер |
| `direction` | string (ltr, rtl) | — | Направление текста ltr/rtl |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/heading` — Heading

Разметка:
```html
<!-- wp:heading {"level":2,"textAlign":"center"} -->
<h2 class="has-text-align-center">Заголовок</h2>
<!-- /wp:heading -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | rich-text | — | Текст заголовка |
| `level` | number | 2 | Уровень 1–6 |
| `levelOptions` | array | — | Доступные уровни |
| `placeholder` | string | — | Плейсхолдер |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/list` — List

Разметка:
```html
<!-- wp:list {"ordered":true} -->
<ol><!-- wp:list-item --><li>Пункт</li><!-- /wp:list-item --></ol>
<!-- /wp:list -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `ordered` | boolean | false | Нумерованный список |
| `values` | string | "" | Элементы списка (HTML) |
| `type` | string | — | Стиль маркера |
| `start` | number | — | Стартовый номер |
| `reversed` | boolean | — | Обратный порядок |
| `placeholder` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/quote` — Quote

Разметка:
```html
<!-- wp:quote -->
<blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Цитата</p><!-- /wp:paragraph --><cite>Автор</cite></blockquote>
<!-- /wp:quote -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `value` | string | "" | Текст цитаты |
| `citation` | rich-text | — | Источник/автор |
| `textAlign` | string | — | Выравнивание текста |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/pullquote` — Pullquote

Разметка:
```html
<!-- wp:pullquote {"align":"wide"} -->
<figure class="wp-block-pullquote alignwide"><blockquote><p>Цитата</p><cite>Автор</cite></blockquote></figure>
<!-- /wp:pullquote -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `value` | rich-text | — | Текст цитаты |
| `citation` | rich-text | — | Источник/автор |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/code` — Code

Разметка:
```html
<!-- wp:code -->
<pre class="wp-block-code"><code>…код…</code></pre>
<!-- /wp:code -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | rich-text | — | Код (HTML-escaped) |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/preformatted` — Preformatted

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | rich-text | — | Преформатированный текст |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/verse` — Poetry

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | rich-text | — | Стих/текст с переносами |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/table` — Table

Разметка:
```html
<!-- wp:table {"hasFixedLayout":true} -->
<figure class="wp-block-table"><table><thead><tr><th>…</th></tr></thead><tbody><tr><td>…</td></tr></tbody></table></figure>
<!-- /wp:table -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `hasFixedLayout` | boolean | true | Фиксированная ширина колонок |
| `caption` | rich-text | — | Подпись таблицы |
| `head` | array | [] | Строка заголовка |
| `body` | array | [] | Строки тела |
| `foot` | array | [] | Строка подвала |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/details` — Details

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `showContent` | boolean | false | Открыто по умолчанию |
| `summary` | rich-text | — | Видимый заголовок (summary) |
| `name` | string | — | Имя группы аккордеона |
| `placeholder` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/footnotes` — Footnotes

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

### Медиа

#### `core/image` — Image

Разметка:
```html
<!-- wp:image {"id":5,"sizeSlug":"large","linkDestination":"none","align":"wide"} -->
<figure class="wp-block-image alignwide size-large"><img src="/wp-content/uploads/…" alt="Описание"/></figure>
<!-- /wp:image -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `blob` | string | — |  |
| `url` | string | — | URL изображения (src) |
| `alt` | string | "" | Alt-текст |
| `caption` | rich-text | — | Подпись |
| `lightbox` | object | — | Лайтбокс при клике |
| `title` | string | — |  |
| `href` | string | — | Ссылка при клике |
| `rel` | string | — |  |
| `linkClass` | string | — |  |
| `id` | number | — | ID вложения |
| `width` | string | — | Ширина |
| `height` | string | — | Высота |
| `aspectRatio` | string | — | Соотношение сторон |
| `scale` | string | — | object-fit: cover/contain |
| `focalPoint` | object | — |  |
| `sizeSlug` | string | — | Размер (thumbnail/medium/large/full) |
| `linkDestination` | string | — |  |
| `linkTarget` | string | — |  |
| `isDecorative` | boolean | false |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/gallery` — Gallery

Разметка:
```html
<!-- wp:gallery {"columns":3,"linkTo":"none"} -->
<figure class="wp-block-gallery has-nested-images columns-3"><!-- wp:image … -->…<!-- /wp:image --></figure>
<!-- /wp:gallery -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `images` | array | [] | Массив изображений |
| `ids` | array | [] | ID вложений |
| `dynamicContent` | object | — |  |
| `navigationButtonType` | string (icon, text, both) | "icon" |  |
| `shortCodeTransforms` | array | [] |  |
| `columns` | number | — | Кол-во колонок |
| `caption` | rich-text | — | Подпись галереи |
| `imageCrop` | boolean | true | Обрезка в квадрат |
| `randomOrder` | boolean | false |  |
| `fixedHeight` | boolean | true |  |
| `linkTarget` | string | — |  |
| `linkTo` | string | — | Куда ведут: none/media/attachment |
| `sizeSlug` | string | "large" | Размер изображений |
| `allowResize` | boolean | false |  |
| `aspectRatio` | string | "auto" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/video` — Video

Разметка:
```html
<!-- wp:video -->
<figure class="wp-block-video"><video controls src="/wp-content/uploads/…"></video></figure>
<!-- /wp:video -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `autoplay` | boolean | — | Автовоспроизведение |
| `caption` | rich-text | — | Подпись |
| `controls` | boolean | true | Показывать контролы |
| `id` | number | — | ID вложения |
| `loop` | boolean | — | Зациклить |
| `muted` | boolean | — | Без звука |
| `poster` | string | — | Постер |
| `preload` | string | "metadata" | auto/metadata/none |
| `blob` | string | — |  |
| `src` | string | — | URL видеофайла |
| `width` | number | — |  |
| `height` | number | — |  |
| `playsInline` | boolean | — |  |
| `tracks` | array | [] |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `anchor` | string | — | общий |

#### `core/audio` — Audio

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `blob` | string | — |  |
| `src` | string | — | URL аудио |
| `caption` | rich-text | — | Подпись |
| `id` | number | — |  |
| `autoplay` | boolean | — | Автовоспроизведение |
| `loop` | boolean | — | Зациклить |
| `preload` | string | — | auto/metadata/none |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `anchor` | string | — | общий |

#### `core/embed` — Embed

Разметка:
```html
<!-- wp:embed {"url":"https://youtu.be/…","type":"video","providerNameSlug":"youtube"} -->
<figure class="wp-block-embed is-type-video is-provider-youtube"><div class="wp-block-embed__wrapper">…</div></figure>
<!-- /wp:embed -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `url` | string | — | URL встраиваемого контента |
| `caption` | rich-text | — | Подпись |
| `type` | string | — | Тип провайдера |
| `providerNameSlug` | string | — | Провайдер (youtube, vimeo…) |
| `allowResponsive` | boolean | true | Адаптивность |
| `responsive` | boolean | false |  |
| `previewable` | boolean | true |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `anchor` | string | — | общий |

#### `core/cover` — Cover

Разметка:
```html
<!-- wp:cover {"url":"/uploads/bg.jpg","dimRatio":50,"overlayColor":"foreground","minHeight":400,"align":"full"} -->
<div class="wp-block-cover alignfull"><span aria-hidden="true" class="wp-block-cover__background has-foreground-background-color"></span><div class="wp-block-cover__inner-container">…блоки…</div></div>
<!-- /wp:cover -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `url` | string | — | Фоновое изображение |
| `useFeaturedImage` | boolean | false | Использовать featured image поста |
| `id` | number | — |  |
| `alt` | string | "" |  |
| `hasParallax` | boolean | false | Параллакс |
| `isRepeated` | boolean | false | Повторение фона |
| `dimRatio` | number | 100 | Затемнение 0–100 |
| `overlayColor` | string | — | Слаг оверлея |
| `customOverlayColor` | string | — | Свой цвет оверлея |
| `isUserOverlayColor` | boolean | — |  |
| `backgroundType` | string | "image" | image/video |
| `focalPoint` | object | — | Точка фокуса {x,y} |
| `minHeight` | number | — | Мин. высота |
| `minHeightUnit` | string | — | Единицы (px/vh) |
| `gradient` | string | — | общий |
| `customGradient` | string | — |  |
| `contentPosition` | string | — | Позиция контента |
| `isDark` | boolean | true |  |
| `templateLock` | string/boolean (all, insert, contentOnly, False) | — |  |
| `tagName` | string | "div" |  |
| `sizeSlug` | string | — |  |
| `poster` | string | — |  |
| `allowedVideoProviders` | array | ["youtube", "vimeo", "videopress", "a… |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `textColor` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/media-text` — Media & Text

Разметка:
```html
<!-- wp:media-text {"mediaUrl":"/uploads/…","mediaType":"image","mediaPosition":"left","mediaWidth":50} -->
<div class="wp-block-media-text is-stacked-on-mobile"><figure class="wp-block-media-text__media"><img src="…"/></figure><div class="wp-block-media-text__content">…</div></div>
<!-- /wp:media-text -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `align` | string | "none" | общий |
| `mediaAlt` | string | "" | Alt |
| `mediaPosition` | string | "left" | Слева/справа |
| `mediaId` | number | — | ID вложения |
| `mediaUrl` | string | — | URL медиа |
| `mediaLink` | string | — |  |
| `linkDestination` | string | — | Куда ведёт медиа |
| `linkTarget` | string | — |  |
| `href` | string | — |  |
| `rel` | string | — |  |
| `linkClass` | string | — |  |
| `mediaType` | string | — | image/video |
| `mediaWidth` | number | 50 | Ширина медиа % |
| `mediaSizeSlug` | string | — |  |
| `isStackedOnMobile` | boolean | true | Стопка на мобильных |
| `verticalAlignment` | string | — | Вертикальное выравнивание |
| `imageFill` | boolean | — | Обрезка изображения |
| `focalPoint` | object | — |  |
| `useFeaturedImage` | boolean | false |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/icon` — Icon

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `icon` | string | — | Имя иконки |
| `flipHorizontal` | boolean | false | Отразить по горизонтали |
| `flipVertical` | boolean | false | Отразить по вертикали |
| `rotation` | number | 0 | Поворот градусов |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `borderColor` | string | — | общий |
| `ariaLabel` | string | — |  |
| `anchor` | string | — | общий |

#### `core/file` — File

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `id` | number | — |  |
| `blob` | string | — |  |
| `href` | string | — | URL файла |
| `fileId` | string | — |  |
| `fileName` | rich-text | — | Имя |
| `textLinkHref` | string | — | Ссылка-текст |
| `textLinkTarget` | string | — |  |
| `showDownloadButton` | boolean | true | Кнопка скачивания |
| `downloadButtonText` | rich-text | — | Текст кнопки |
| `displayPreview` | boolean | — | Превью |
| `previewHeight` | number | 600 |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

### Макет

#### `core/group` — Group

Разметка:
```html
<!-- wp:group {"tagName":"section","layout":{"type":"constrained"},"className":"hero"} -->
<section class="wp-block-group hero">…блоки…</section>
<!-- /wp:group -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `tagName` | string | "div" | Тег: div/section/header/footer/main/article/aside |
| `templateLock` | string/boolean (all, insert, contentOnly, False) | — | Блокировка шаблона |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — | {type: constrained/flex, orientation, flexWrap, justifyContent…} |
| `ariaLabel` | string | — |  |
| `anchor` | string | — | общий |

#### `core/columns` — Columns

Разметка:
```html
<!-- wp:columns {"isStackedOnMobile":true} -->
<div class="wp-block-columns"><!-- wp:column {"width":"50%"} --><div class="wp-block-column">…</div><!-- /wp:column --><!-- wp:column --><div class="wp-block-column">…</div><!-- /wp:column --></div>
<!-- /wp:columns -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `verticalAlignment` | string | — | Выравнивание колонок |
| `isStackedOnMobile` | boolean | true | Стопка на мобильных |
| `templateLock` | string/boolean (all, insert, contentOnly, False) | — | Блокировка |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/column` — Column

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `verticalAlignment` | string | — | Выравнивание контента колонки |
| `width` | string | — | Ширина колонки % или px |
| `templateLock` | string/boolean (all, insert, contentOnly, False) | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/spacer` — Spacer

Разметка:
```html
<!-- wp:spacer {"height":"64px"} -->
<div style="height:64px" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `height` | string | "100px" | Высота px |
| `width` | string | — | Ширина px |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `anchor` | string | — | общий |

#### `core/separator` — Separator

Разметка:
```html
<!-- wp:separator {"opacity":"css","align":"center"} -->
<hr class="wp-block-separator has-css-opacity"/>
<!-- /wp:separator -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `opacity` | string | "alpha-channel" | Прозрачность |
| `tagName` | string (hr, div) | "hr" | hr/div |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/buttons` — Buttons

Разметка:
```html
<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"backgroundColor":"accent"} --><div class="wp-block-button"><a class="wp-block-button__link has-accent-background-color has-text-color has-background" href="…">Кнопка</a></div><!-- /wp:button --></div>
<!-- /wp:buttons -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — | Раскладка кнопок |
| `anchor` | string | — | общий |

#### `core/button` — Button

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `tagName` | string (a, button) | "a" | a/button |
| `type` | string | "button" | submit/button/reset |
| `url` | string | — | Ссылка |
| `title` | string | — |  |
| `text` | rich-text | — | Текст кнопки |
| `linkTarget` | string | — | _blank и т.д. |
| `rel` | string | — | nofollow и т.д. |
| `placeholder` | string | — | Плейсхолдер |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/more` — More

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `customText` | string | "" | Текст «Читать дальше» |
| `noTeaser` | boolean | false | Без тизера |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |

#### `core/nextpage` — Page Break

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |

### Тема (архивы)

#### `core/query` — Query Loop

Разметка:
```html
<!-- wp:query {"query":{"perPage":9,"postType":"recap","order":"desc"}} -->
<div class="wp-block-query"><!-- wp:post-template {"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:post-featured-image /--><!-- wp:post-title {"level":3,"isLink":true} /--><!-- wp:post-excerpt /-->
<!-- /wp:post-template -->
<!-- wp:query-pagination -->…<!-- /wp:query-pagination --></div>
<!-- /wp:query -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `queryId` | number | — | ID запроса |
| `query` | object | {"perPage": null, "pages": 0, "offset… | {perPage, pages, offset, postType, order, orderBy, sticky, taxonomyQuery, author, search} |
| `tagName` | string | "div" |  |
| `namespace` | string | — |  |
| `enhancedPagination` | boolean | false | AJAX-пагинация |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |
| `style` | object | — | общий |

#### `core/post-template` — Post Template

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — | Раскладка сетки карточек |
| `anchor` | string | — | общий |

#### `core/query-pagination` — Pagination

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `paginationArrow` | string | "none" | Стрелки: none/arrow/chevron |
| `showLabel` | boolean | true | Показывать «Previous/Next» |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/query-pagination-numbers` — Page Numbers

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `midSize` | number | 2 | Сколько номеров вокруг текущего |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/query-pagination-next` — Next Page

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `label` | string | — | Текст «Next» |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/query-pagination-previous` — Previous Page

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `label` | string | — | Текст «Previous» |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/query-title` — Query Title

Разметка:
```html
<!-- wp:query-title {"type":"archive","showPrefix":false} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `type` | string | — | archive/search/404 |
| `level` | number | 1 | Уровень заголовка |
| `levelOptions` | array | — |  |
| `showPrefix` | boolean | true | Показывать «Архив:» |
| `showSearchTerm` | boolean | true | Показывать запрос |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/query-no-results` — No Results

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/terms-query` — Terms Query

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `termQuery` | object | {"perPage": 10, "taxonomy": "category… | {taxonomy, order, orderBy, parent} |
| `tagName` | string | "div" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |
| `style` | object | — | общий |

#### `core/term-template` — Term Template

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — | Раскладка |
| `anchor` | string | — | общий |

#### `core/term-name` — Term Name

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `level` | number | 0 | Уровень заголовка |
| `isLink` | boolean | false | Ссылка на архив терма |
| `levelOptions` | array | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/term-description` — Term Description

Разметка:
```html
<!-- wp:term-description /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/term-count` — Term Count

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `bracketType` | string (none, round, square, curly, angle) | "round" | Скобки: none/parenthesis/square |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

### Тема (single)

#### `core/post-title` — Title

Разметка:
```html
<!-- wp:post-title {"level":1,"isLink":true} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `level` | number | 2 | Уровень заголовка 1–6 |
| `levelOptions` | array | — |  |
| `isLink` | boolean | false | Заголовок-ссылка |
| `rel` | string | "" | rel для ссылки |
| `linkTarget` | string | "_self" | Цель ссылки |
| `placeholder` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-content` — Content

Разметка:
```html
<!-- wp:post-content {"layout":{"type":"constrained"}} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `tagName` | string | "div" | Тег-обёртка |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/post-featured-image` — Featured Image

Разметка:
```html
<!-- wp:post-featured-image {"isLink":true,"aspectRatio":"16/9"} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `isLink` | boolean | false | Изображение-ссылка |
| `aspectRatio` | string | — | Соотношение сторон |
| `width` | string | — | Ширина |
| `height` | string | — | Высота |
| `scale` | string | "cover" | cover/contain |
| `sizeSlug` | string | — | Размер вложения |
| `rel` | string | "" |  |
| `linkTarget` | string | "_self" |  |
| `overlayColor` | string | — | Цвет оверлея |
| `customOverlayColor` | string | — |  |
| `dimRatio` | number | 0 | Затемнение оверлея |
| `gradient` | string | — | общий |
| `customGradient` | string | — |  |
| `useFirstImageFromPost` | boolean | false |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-date` — Date

Разметка:
```html
<!-- wp:post-date {"format":"j F Y","isLink":true} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `datetime` | string | — | Служебное |
| `format` | string | — | Формат даты (PHP) |
| `isLink` | boolean | false | Ссылка |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-author` — Author (deprecated)

Разметка:
```html
<!-- wp:post-author {"showAvatar":true,"showBio":false} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `textAlign` | string | — |  |
| `avatarSize` | number | 48 | Размер аватара |
| `showAvatar` | boolean | true | Показывать аватар |
| `showBio` | boolean | — | Показывать био |
| `byline` | string | — | Текст «By» |
| `isLink` | boolean | false | Ссылка |
| `linkTarget` | string | "_self" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-terms` — Post Terms

Разметка:
```html
<!-- wp:post-terms {"term":"genre","separator":", "} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `term` | string | — | Таксономия: category/post_tag/custom |
| `separator` | string | ", " | Разделитель |
| `prefix` | string | "" | Префикс |
| `suffix` | string | "" | Суффикс |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-excerpt` — Excerpt

Разметка:
```html
<!-- wp:post-excerpt {"excerptLength":20} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `moreText` | string | — | Текст «Читать дальше» |
| `showMoreOnNewLine` | boolean | true | С новой строки |
| `excerptLength` | number | 55 | Длина слов |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-navigation-link` — Post Navigation Link

Разметка:
```html
<!-- wp:post-navigation-link {"type":"next","label":"Следующий"} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `type` | string | "next" | previous/next |
| `label` | string | — | Текст ссылки |
| `showTitle` | boolean | false | Показывать заголовок поста |
| `linkLabel` | boolean | false |  |
| `arrow` | string | "none" | Стрелка |
| `taxonomy` | string | "" | Таксономия для навигации |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-time-to-read` — Time to Read

Разметка:
```html
<!-- wp:post-time-to-read /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `displayAsRange` | boolean | true | Диапазон минут |
| `displayMode` | string | "time" |  |
| `averageReadingSpeed` | number | 189 | Слов в минуту |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/post-comments` — 

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `textAlign` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |

#### `core/comment-template` — Comment Template

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

### Тема (сайт)

#### `core/site-title` — Site Title

Разметка:
```html
<!-- wp:site-title {"level":0} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `level` | number | 1 | Уровень |
| `levelOptions` | array | [0, 1, 2, 3, 4, 5, 6] |  |
| `isLink` | boolean | true | Ссылка на главную |
| `linkTarget` | string | "_self" | Цель |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/site-tagline` — Site Tagline

Разметка:
```html
<!-- wp:site-tagline /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `level` | number | 0 | Уровень |
| `levelOptions` | array | [0, 1, 2, 3, 4, 5, 6] |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/site-logo` — Site Logo

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `width` | number | — | Ширина |
| `isLink` | boolean | true | Ссылка |
| `linkTarget` | string | "_self" |  |
| `shouldSyncIcon` | boolean | — | Синхронизировать иконку |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `anchor` | string | — | общий |

#### `core/navigation` — Navigation

Разметка:
```html
<!-- wp:navigation {"ref":3,"overlayMenu":"mobile"} --><!-- wp:navigation-link {"label":"Главная","url":"/","kind":"custom"} /--><!-- /wp:navigation -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `ref` | number | — | ID меню (wp_navigation) |
| `textColor` | string | — | общий |
| `customTextColor` | string | — |  |
| `rgbTextColor` | string | — |  |
| `backgroundColor` | string | — | общий |
| `customBackgroundColor` | string | — |  |
| `rgbBackgroundColor` | string | — |  |
| `showSubmenuIcon` | boolean | true |  |
| `submenuVisibility` | string (hover, click, always) | "hover" |  |
| `overlayMenu` | string | "mobile" | Поведение на мобильных |
| `overlay` | string | — |  |
| `icon` | string | "handle" |  |
| `hasIcon` | boolean | true |  |
| `__unstableLocation` | string | — |  |
| `overlayBackgroundColor` | string | — |  |
| `customOverlayBackgroundColor` | string | — |  |
| `overlayTextColor` | string | — |  |
| `customOverlayTextColor` | string | — |  |
| `maxNestingLevel` | number | 5 |  |
| `templateLock` | string/boolean (all, insert, contentOnly, False) | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `layout` | object | — | Раскладка |
| `ariaLabel` | string | — |  |
| `anchor` | string | — | общий |

#### `core/navigation-link` — Custom Link

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `label` | string | — | Текст ссылки |
| `type` | string | — |  |
| `description` | string | — |  |
| `rel` | string | — | rel |
| `id` | number | — | ID объекта |
| `opensInNewTab` | boolean | false | Новая вкладка |
| `url` | string | — | URL |
| `title` | string | — |  |
| `kind` | string | — | custom/post-type/taxonomy |
| `isTopLevelLink` | boolean | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/navigation-submenu` — Submenu

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `label` | string | — | Текст подменю |
| `type` | string | — |  |
| `description` | string | — |  |
| `rel` | string | — |  |
| `id` | number | — | ID объекта |
| `opensInNewTab` | boolean | false |  |
| `url` | string | — | URL |
| `title` | string | — |  |
| `kind` | string | — | custom/post-type/taxonomy |
| `isTopLevelItem` | boolean | — |  |
| `isParentSubmenu` | boolean | true | Родительское подменю |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/template-part` — Template Part

Разметка:
```html
<!-- wp:template-part {"slug":"header","theme":"frost","area":"header"} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `slug` | string | — | Слаг части (header/footer…) |
| `theme` | string | — | Тема |
| `tagName` | string | — |  |
| `area` | string | — | Область: header/footer/general |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |

#### `core/pattern` — Pattern Placeholder

Разметка:
```html
<!-- wp:pattern {"slug":"frost/hero"} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `slug` | string | — | Слаг паттерна (theme/pattern-slug) |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |

#### `core/breadcrumbs` — Breadcrumbs

Разметка:
```html
<!-- wp:breadcrumbs /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `prefersTaxonomy` | boolean | false | Приоритет таксономии |
| `separator` | string | "/" | Разделитель |
| `showHomeItem` | boolean | true | Показывать «Home» |
| `showCurrentItem` | boolean | true |  |
| `showOnHomePage` | boolean | false |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/avatar` — Avatar

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `userId` | number | — | ID пользователя |
| `size` | number | 96 | Размер |
| `isLink` | boolean | false | Ссылка |
| `linkTarget` | string | "_self" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/loginout` — Login/out

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `displayLoginAsForm` | boolean | false | Форма вместо ссылки |
| `redirectToCurrent` | boolean | true | Редирект на текущую |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

### Виджеты

#### `core/search` — Search

Разметка:
```html
<!-- wp:search {"label":"Поиск","buttonText":"Найти","buttonPosition":"button-inside"} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `label` | string | — | Подпись поля |
| `showLabel` | boolean | true | Показывать подпись |
| `placeholder` | string | "" | Плейсхолдер |
| `width` | number | — | Ширина |
| `widthUnit` | string | — |  |
| `buttonText` | string | — | Текст кнопки |
| `buttonPosition` | string | "button-outside" | button-inside/button-outside |
| `buttonUseIcon` | boolean | false | Кнопка-иконка |
| `query` | object | [] | Запрос |
| `tagName` | string | "" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/categories` — Terms List

Разметка:
```html
<!-- wp:categories {"showPostCounts":false} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `taxonomy` | string | "category" | Таксономия |
| `displayAsDropdown` | boolean | false | Выпадающий список |
| `showHierarchy` | boolean | false | Иерархия |
| `showPostCounts` | boolean | false | Счётчики |
| `showOnlyTopLevel` | boolean | false | Только верхний уровень |
| `showEmpty` | boolean | false |  |
| `label` | string | — |  |
| `showLabel` | boolean | true |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/tag-cloud` — Tag Cloud

Разметка:
```html
<!-- wp:tag-cloud {"numberOfTags":15} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `numberOfTags` | number | 45 | Кол-во тегов |
| `taxonomy` | string | "post_tag" | Таксономия |
| `showTagCounts` | boolean | false | Счётчики |
| `smallestFontSize` | string | "8pt" | Мин. размер |
| `largestFontSize` | string | "22pt" | Макс. размер |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/latest-posts` — Latest Posts

Разметка:
```html
<!-- wp:latest-posts {"postsToShow":5,"displayPostDate":true} /-->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `categories` | array | — | Категории-фильтр |
| `selectedAuthor` | number | — |  |
| `postsToShow` | number | 5 | Кол-во постов |
| `displayPostContent` | boolean | false | Показывать контент |
| `displayPostContentRadio` | string | "excerpt" |  |
| `excerptLength` | number | 55 | Длина |
| `displayAuthor` | boolean | false |  |
| `displayPostDate` | boolean | false | Дата |
| `order` | string | "desc" | asc/desc |
| `orderBy` | string | "date" | date/title… |
| `displayFeaturedImage` | boolean | false | Обложка |
| `featuredImageAlign` | string (left, center, right) | — |  |
| `featuredImageSizeSlug` | string | "thumbnail" |  |
| `featuredImageSizeWidth` | number | null |  |
| `featuredImageSizeHeight` | number | null |  |
| `addLinkToFeaturedImage` | boolean | false |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/latest-comments` — Latest Comments

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `commentsToShow` | number | 5 | Кол-во |
| `displayAvatar` | boolean | true | Аватар |
| `displayDate` | boolean | true | Дата |
| `displayContent` | string (none, excerpt, full) | "excerpt" |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/archives` — Archives

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `displayAsDropdown` | boolean | false | Выпадающий список |
| `showLabel` | boolean | true |  |
| `showPostCounts` | boolean | false | Счётчики |
| `type` | string | "monthly" | monthly/yearly… |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/page-list` — Page List

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `parentPageID` | integer | 0 | Родительская страница |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/calendar` — Calendar

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `month` | integer | — | Месяц |
| `year` | integer | — | Год |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/rss` — RSS

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `columns` | number | 2 |  |
| `blockLayout` | string | "list" |  |
| `feedURL` | string | "" | URL RSS |
| `itemsToShow` | number | 5 | Кол-во |
| `displayExcerpt` | boolean | false | Выдержка |
| `displayAuthor` | boolean | false | Автор |
| `displayDate` | boolean | false | Дата |
| `excerptLength` | number | 55 |  |
| `openInNewTab` | boolean | false |  |
| `rel` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

#### `core/social-links` — Social Icons

Разметка:
```html
<!-- wp:social-links {"openInNewTab":true} --><!-- wp:social-link {"url":"https://t.me/…","service":"telegram"} /--><!-- /wp:social-links -->
```

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `iconColor` | string | — |  |
| `customIconColor` | string | — |  |
| `iconColorValue` | string | — |  |
| `iconBackgroundColor` | string | — |  |
| `customIconBackgroundColor` | string | — |  |
| `iconBackgroundColorValue` | string | — |  |
| `openInNewTab` | boolean | false | Новые вкладки |
| `showLabels` | boolean | false | Подписи |
| `size` | string | — | Размер иконок |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `align` | string (left, center, right, wide, full) | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `gradient` | string | — | общий |
| `borderColor` | string | — | общий |
| `layout` | object | — |  |
| `anchor` | string | — | общий |

#### `core/social-link` — Social Icon

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `url` | string | — | URL профиля |
| `service` | string | — | Сервис: twitter/instagram/youtube… |
| `label` | string | — | Подпись |
| `rel` | string | — |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `anchor` | string | — | общий |
| `style` | object | — | общий |

#### `core/html` — Custom HTML

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | string | — | Произвольный HTML |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |

#### `core/shortcode` — Shortcode

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `text` | string | — | Код шорткода |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |

#### `core/block` — Pattern

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `ref` | number | — | ID reusable-блока |
| `content` | object | [] |  |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |

#### `core/read-more` — Read More

| Атрибут | Тип | Дефолт | Назначение |
|---|---|---|---|
| `content` | string | — | Текст ссылки |
| `linkTarget` | string | "_self" | Цель |
| `lock` | object | — | общий |
| `metadata` | object | — | общий |
| `className` | string | — | общий |
| `style` | object | — | общий |
| `backgroundColor` | string | — | общий |
| `textColor` | string | — | общий |
| `gradient` | string | — | общий |
| `fontSize` | string | — | общий |
| `fontFamily` | string | — | общий |
| `borderColor` | string | — | общий |
| `anchor` | string | — | общий |

## 4. Остальные core-блоки (кратко)

`core/accordion`, `core/accordion-heading`, `core/accordion-item`, `core/accordion-panel`, `core/comment-author-name`, `core/comment-content`, `core/comment-date`, `core/comment-edit-link`, `core/comment-reply-link`, `core/comments`, `core/comments-pagination`, `core/comments-pagination-next`, `core/comments-pagination-numbers`, `core/comments-pagination-previous`, `core/comments-title`, `core/freeform`, `core/home-link`, `core/legacy-widget`, `core/list-item`, `core/math`, `core/missing`, `core/navigation-overlay-close`, `core/page-list-item`, `core/playlist`, `core/playlist-track`, `core/post-author-biography`, `core/post-author-name`, `core/post-comments-count`, `core/post-comments-form`, `core/post-comments-link`, `core/query-total`, `core/tab-list`, `core/tab-panel`, `core/tab-panels`, `core/tabs`, `core/text-columns`, `core/widget-group`

## 5. Заметки для компилятора Forma AI

- **Whitelist**: компилятор генерирует ТОЛЬКО блоки из списка выше (проверенные); неизвестный `type` в JSON — жёсткая ошибка, не fallback
- **Маппинг Block_Map**: семантический тип секции → core-блок + правила атрибутов. Примеры: `hero` → `core/cover` + `core/heading` + `core/paragraph` + `core/buttons`; `text` → `core/paragraph`; `cards` → `core/query` + `core/post-template`; `cta` → `core/group` + `core/buttons`
- **Детерминизм**: порядок атрибутов фиксированный (сортировка), никаких `current_time`/рандома; одинаковый JSON → одинаковый байт-в-байт `serialize_blocks()`
- **Темы (FSE)**: single-шаблон = `core/post-title`, `core/post-featured-image`, `core/post-content`, `core/post-terms`, `core/post-navigation-link`; archive-шаблон = `core/query-title`, `core/query` + `core/post-template`, `core/query-pagination`
- **Цвета/типографика**: атрибуты `backgroundColor`/`textColor`/`fontSize` принимают **слаги из theme.json темы** (Frost) — компилятор маппит семантические цвета на слаги палитры темы
- **Изображения**: `core/image`/`core/cover` работают с уже загруженными вложениями (`id`) или прямыми URL; на этапе компиляции URL — наша забота (загрузка в media library), модель отдаёт только URL/alt