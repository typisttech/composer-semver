# ComSem

ComSem runs [composer/semver](https://github.com/composer/semver) from the command line and prints JSON.

ComSem requires PHP 8.5 or a later PHP 8 release.
Run `composer install` in the project directory.
Run `bin/comsem list` to see the commands or `bin/comsem help semver:satisfies` for an example.

## Check versions

Quote [constraints](https://getcomposer.org/doc/articles/versions.md) so the shell passes them to ComSem unchanged.

```console
$ bin/comsem semver:satisfies 2.0.0 '^1.0'
{"result":false}
$ bin/comsem semver:satisfied-by '^1.0' v1.8 2.0.0 1.2
{"result":["v1.8","1.2"]}
$ bin/comsem semver:sort v2.0 1.2 1.2.0-beta
{"result":["1.2.0-beta","1.2","v2.0"]}
```

Sorting and filtering preserve the original version strings.
Comparisons use [normalized versions](GLOSSARY.md).

```console
$ bin/comsem comparator:equal-to v1.2.3 1.2.3.0
{"result":true}
$ bin/comsem parser:normalize v1.2.3
{"result":"1.2.3.0"}
```

## Read the result

A `result` means the command succeeded and exited with status `0`, even when the value is `false`.
If Composer throws an exception, ComSem writes the error to standard output and exits with status `1`.

```console
$ bin/comsem parser:normalize bad
{"error":{"class":"UnexpectedValueException","message":"Invalid version string \"bad\""}}
```

Symfony Console handles help and usage errors as plain text.
