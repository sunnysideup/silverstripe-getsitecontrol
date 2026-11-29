## Fixed
- src/Extensions/PageExtension.php: `$this instanceof $className` checked the extension, not the page; now uses `getOwner()` so include/exclude class lists work.
- src/Extensions/PageControllerExtension.php: removed stale todo comment (the `Extension` use statement already exists).

No security issues or other SS6 upgrade problems found.
