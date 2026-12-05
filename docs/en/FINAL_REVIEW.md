## Fixed
- tasks/LinkableMigrationTask.php: ported BuildTask to SS6 API (`execute(InputInterface, PolyOutput): int`, static `$description`, typed `$title`, `$commandName`, removed `$segment`/`$enabled`/`run()`); output via PolyOutput.

## ⚠️ Upgrade work still to do
- composer.json: `sheadawson/silverstripe-linkable` is not required (no SS6 release); the task references `Sheadawson\Linkable\Models\Link` and needs it installed (the VCS fork). `silverstripe/subsites` is used optionally. Verify `gorriecoe/silverstripe-link ^2.0` supports SS6.
