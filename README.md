# borrowd.org

The marketing website for [Borrow'd](https://borrowd.org), an open source,
nonprofit platform for sharing within your communities. The app itself lives
in [borrowd/borrowd](https://github.com/borrowd/borrowd).

## Translation

Pages are written in English, and each translatable string is wrapped in a
helper from `partials/i18n.php`:

- `<?= t('Plain text') ?>` for text and attribute values (HTML-escaped).
- `<?= t_html('Text with <a href="/roadmap/">a link</a>.') ?>` for text with
  inline markup. Keep each sentence whole, links included. Translators can
  move the tags but not change them; a translation that adds, drops or edits
  a tag falls back to English.
- `<?= t_js('Text') ?>` inside inline `<script>` blocks; it outputs a quoted
  JavaScript string.

Use single-quoted PHP strings (`\'` for apostrophes) and write characters
rather than HTML entities in `t()` strings.

Every page loads `partials/i18n.php` with `require_once` on its first line, before any output.
The legal pages (privacy policy, terms of use, borrower-lender agreement and
liability agreement) stay in English: they aren't extracted, and visitors
using another language see a notice saying so.

### Language choice

The language comes from `?lang=<code>` (remembered in a `lang` cookie), then
that cookie, then the browser's `Accept-Language` header, then English. URLs
stay the same in every language. Only languages listed in `I18N_PUBLIC` in
`partials/i18n.php` appear in the footer switcher, get `hreflang` links and
are picked from the browser; any language with a catalogue can be previewed
with `?lang=<code>` before it is listed.

### Catalogues and Weblate

Catalogues are gettext files in `locale/`: `messages.pot` is the template,
`<lang>/LC_MESSAGES/messages.po` holds each translation, and the compiled
`messages.mo` next to it is what the site reads. Translators edit the `.po`
files in Weblate. After changing page text, run (needs GNU gettext):

```sh
bin/i18n extract   # update messages.pot and every messages.po
bin/i18n compile   # rebuild the messages.mo files
```

`bin/i18n add <lang>` starts a new language.

The Weblate component uses:

- File format: gettext PO file
- File mask: `locale/*/LC_MESSAGES/messages.po`
- Template for new translations: `locale/messages.pot`
- Add-ons: "Update PO files to match POT (msgmerge)" and "Generate MO files"

## License

This repository holds both code and content, and each is licensed separately.

- **Code** (PHP, CSS, JavaScript and markup structure) is licensed under the
  GNU Affero General Public License version 3; see [LICENSE.txt](LICENSE.txt).
- **Content** (page text, including translations, plus images and videos) is
  licensed under the Creative Commons Attribution-ShareAlike 4.0 International
  license; see [LICENSE-CONTENT.txt](LICENSE-CONTENT.txt). Attribute it to
  "Borrow'd contributors" with a link to https://borrowd.org.

The following are not covered by either license:

- **The Borrow'd name and logo** (`assets/logo.png`, `assets/favicon.png`) are
  trademarks of Borrow'd. You may refer to Borrow'd by name, but may not use
  the name or logo in a way that suggests endorsement or affiliation.
- **Team photos** (`assets/team/`) show real people and are not licensed for
  reuse.
- **Third-party material** remains under its own license, as credited where it
  is used:
  - Icons from [Font Awesome Free](https://fontawesome.com/license/free),
    CC BY 4.0.
  - The champion badge (`assets/trophy.png`, `assets/trophy-gray.png`), adapted from an icon by
    [Oksana Latysheva](https://thenounproject.com/creator/latyshevaoksana/)
    from Noun Project, CC BY 3.0.
