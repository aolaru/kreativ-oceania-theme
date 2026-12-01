# Kreativ Core Translations

Kreativ Core uses `languages/kreativ-core.pot` as the source of truth. A locale is shipped only when it translates every template string, has native-speaker review, and compiles without warnings.

## Release status

| Locale | Status | Distribution |
| --- | --- | --- |
| Romanian (`ro_RO`) | Complete and compiled | Bundled with the theme |
| Spanish (`es_ES`) | Next review batch | WordPress.org GlotPress |
| German (`de_DE`) | Next review batch | WordPress.org GlotPress |
| French (`fr_FR`) | Next review batch | WordPress.org GlotPress |
| Brazilian Portuguese (`pt_BR`) | Planned | WordPress.org GlotPress |
| Japanese (`ja`) | Planned | WordPress.org GlotPress |

## Translation rules

- Use native speakers for review. Machine translation can prepare a private draft but must not be published without review.
- Preserve placeholders such as `%s`, `%1$s`, `%2$s`, `{year}`, and `{site_title}` exactly.
- Preserve HTML, Gutenberg block comments, and URLs.
- Keep theme names, plugin names, and technical terms untranslated unless the target locale's WordPress glossary specifies otherwise.
- Check the result with long labels, non-Latin scripts, and right-to-left content when applicable.

## WordPress.org workflow

1. Open the Kreativ Core project in Translate WordPress and select the target locale.
2. Translate the current POT strings using the locale glossary.
3. Request review from the locale's translation editors.
4. Verify the approved language pack in a WordPress test site.

## Local verification

Install GNU gettext, then run:

```sh
scripts/check-translations.sh
```

The command confirms that every shipped `.po` matches the template and regenerates its paired `.mo` file.
