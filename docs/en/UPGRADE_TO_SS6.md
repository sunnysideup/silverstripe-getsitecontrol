# Upgrade to Silverstripe CMS 6

## Requirements

⚠️ **BREAKING CHANGE:** The module now requires `silverstripe/recipe-cms: ^6.0`. Support for CMS 4 and 5 is dropped. Projects on CMS 4/5 must stay on the previous release.

`composer.json`: `"extra": []` is now `"extra": {}` (valid JSON object; no action needed).

## Extension base classes

Silverstripe 6 removed `SiteTreeExtension` and `DataExtension`; all extensions now derive from `SilverStripe\Core\Extension`.

⚠️ **BREAKING CHANGE:** Update any subclasses or overrides of these module classes:

| Class | Old parent | New parent |
|---|---|---|
| `Sunnysideup\GetSiteControl\Extensions\PageExtension` | `SiteTreeExtension` | `SilverStripe\Core\Extension` |
| `Sunnysideup\GetSiteControl\Extensions\SiteConfigExtension` | `DataExtension` | `SilverStripe\Core\Extension` |

Replace any `use SilverStripe\CMS\Model\SiteTreeExtension;` / `use SilverStripe\ORM\DataExtension;` in your own code that extends these classes.

## Bug fix

`PageExtension::IsGetSiteControlEnabledOnPageLevel()` compared `$this` (the extension) against the configured class names, so `page_classes_included_from_get_site_control` and `page_classes_excluded_from_get_site_control` never matched correctly. It now checks `$this->getOwner()`.

**🚨 CRITICAL REVIEW REQUIRED: Include/exclude behaviour now actually takes effect. Pages that were previously (wrongly) shown or hidden GetSiteControl widgets may change. Review your `page_classes_included_*` / `page_classes_excluded_*` config and test affected page types.**

## Follow-up checks

**🚨 CRITICAL REVIEW REQUIRED: `PageExtension` and `SiteConfigExtension` still declare `$db` fields (`ActiveGetSiteControl`, `GetSiteControlAPI`). Run `dev/build?flush=1` after upgrading and confirm the fields are still present on `Page` and `SiteConfig`.**

**🚨 CRITICAL REVIEW REQUIRED: Confirm the extensions are still applied via YAML config in your project/module (`Page::class` / `SiteConfig::class`). The diff does not touch the YAML config. `PageExtension` calls `isPublished()`, `isOnDraft()` and `canPublish()` on the owner, and `PageControllerExtension` reads `dataRecord`; verify these still exist and behave as expected in CMS 6 by testing the CMS edit form and front-end output.**

**🚨 CRITICAL REVIEW REQUIRED: Both extensions have stray/unused `use` statements and blank lines (e.g. `ErrorPage`, `RedirectorPage`). Tidy and check they resolve in CMS 6. Only the changed lines were upgraded; no other CMS 6 API review is evidenced in the diff.**

## Housekeeping (no action needed)

- Added `.editorconfig` and `.gitignore` (`.agents/`).
- Added `docs/en/FINAL_REVIEW.md` (internal review notes).
- Removed a stale `//todo` comment in `PageControllerExtension`.
