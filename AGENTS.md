# ComSem

| Rule | Enforcement |
| --- | --- |
| Use `%method%` in command help. Keep the Composer method name and source URL in the generated output. | `SemverHelp::format()` builds both links. `HelpCommandTest.php` checks the plain text output with `composer test`. |
