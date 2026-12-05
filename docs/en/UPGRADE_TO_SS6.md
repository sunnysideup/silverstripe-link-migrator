# Upgrading to Silverstripe CMS 6

## Dependencies (`composer.json`)

### ⚠️ BREAKING CHANGE: Framework and Link module constraints

- Change `silverstripe/framework` from `^5.0` to `^6.0`.
- Change `gorriecoe/silverstripe-link` from `*` to `^2.0`.

**🚨 CRITICAL REVIEW REQUIRED: Verify that `gorriecoe/silverstripe-link ^2.0` actually supports Silverstripe CMS 6 before releasing. This has not been confirmed.**

### ⚠️ BREAKING CHANGE: `sheadawson/silverstripe-linkable` is no longer required

- Remove `sheadawson/silverstripe-linkable` from `require`. It has no stable Silverstripe 6 release.
- It is now listed under `suggest` only.
- A VCS repository pointing to the fork `https://github.com/chrometoasters/silverstripe-linkable.git` has been added to `repositories`.

**🚨 CRITICAL REVIEW REQUIRED: `LinkableMigrationTask` still depends on `Sheadawson\Linkable\Models\Link`, but the package is no longer installed automatically. Install it manually before running the task (`composer require sheadawson/silverstripe-linkable:*`, resolved from the VCS fork). Confirm the fork is compatible with SS6. Until then the migration cannot run.**

**🚨 CRITICAL REVIEW REQUIRED: `minimum-stability` is `dev`, which the VCS fork relies on. Replace the fork with a tagged release once one exists.**

### Dev dependencies

- Remove `phpunit/phpunit ^5.7`. Use the PHPUnit version supplied by `silverstripe/framework` 6.

### Optional dependency

- `silverstripe/subsites` is used only if installed (`class_exists` guard). Ensure the installed version is SS6-compatible.

## BuildTask API (`tasks/LinkableMigrationTask.php`)

### ⚠️ BREAKING CHANGE: `BuildTask` ported to the SS6 API

If you extend or copy `LinkableMigrationTask`, or write your own tasks, apply the following:

| SS5 | SS6 |
| --- | --- |
| `public function run($request)` | `protected function execute(InputInterface $input, PolyOutput $output): int` |
| `private static $segment` | `private static $commandName` |
| `protected $title` | `protected string $title` |
| `protected $description` | `protected static string $description` (now static) |
| `protected $enabled` | Removed |

- Return `Command::SUCCESS` (from `Symfony\Component\Console\Command\Command`) from `execute()`. The method must return an int exit code.
- Add imports for `SilverStripe\PolyExecution\PolyOutput`, `Symfony\Component\Console\Input\InputInterface` and `Symfony\Component\Console\Command\Command`.

### ⚠️ BREAKING CHANGE: Output goes through `PolyOutput`

- Remove `echo` and `Director::is_cli()` branching. Use `$output->writeln()`.
- `write_message()` is no longer `static`. Replace `static::write_message()` with `$this->write_message()`.
- The task stores `PolyOutput` in the private property `$output`, set at the start of `execute()`. Any helper that writes output must run after `execute()` has set it.

### Running the task

- The task is now identified by `$commandName` (`LinkableMigrationTask`) instead of `$segment`. Update any scripts, cron jobs or documentation that invoke the old URL segment (`dev/tasks/LinkableMigrationTask`).

**🚨 CRITICAL REVIEW REQUIRED: Run the task against a database backup and verify the migrated records. The port has not been exercised against an SS6 install in this diff, and no tests accompany it.**

## Housekeeping

- `.gitignore` now ignores `.agents/`.
