# UniRate Exchange Rates for Joomla

A site module (`mod_unirate`) that shows live currency exchange rates from the [UniRate API](https://unirateapi.com) in any module position: pick a base currency and the currencies to list, and the module renders a small rates table.

- Joomla 5 and 6, PHP 8.2+
- No third-party libraries: uses Joomla's own HTTP client and cache
- Results are cached (30 minutes by default) so page views don't use up your API quota
- The API key is never shown in error messages or page output
- Optional credit link, off by default

## Install

1. Download `mod_unirate-<version>.zip` from [Releases](https://github.com/UniRate-API/joomla-unirate/releases).
2. Joomla administrator → System → Install → Extensions → upload the zip.
3. Content → Site Modules → New → *UniRate Exchange Rates*; enter your API key, base currency and the currencies to show, choose a position, publish.

Get a free API key at [unirateapi.com](https://unirateapi.com). The free tier covers current rates for 170+ currencies; endpoint docs at [unirateapi.com/apidocs](https://unirateapi.com/apidocs/).

## Support

Open an issue in this repository.

## License

GNU General Public License version 2 or later.
