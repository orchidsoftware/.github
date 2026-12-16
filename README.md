# Orchid Software - Community Files

Source code of the default community files for the Orchid Software.

## GitHub Actions

Choose the checks that a package supports. Keep events, PHP and Laravel versions,
and tool configuration in the package. Each named workflow runs independently.

```yaml
name: Tests

on: [push, pull_request]

permissions:
  contents: read

jobs:
  phpunit:
    strategy:
      fail-fast: false
      matrix:
        php: ['8.3', '8.4']
        laravel: ['12.*', '13.*']
    uses: orchidsoftware/.github/.github/workflows/phpunit.yml@v1
    with:
      php: ${{ matrix.php }}
      laravel: ${{ matrix.laravel }}

  phpstan:
    uses: orchidsoftware/.github/.github/workflows/phpstan.yml@v1
```

PHPUnit runs each pair on Ubuntu and Windows with both lowest and stable
dependencies. Composer resolves the requested Laravel version within the
package constraints. Exclude unsupported pairs in the caller.

| Workflow | Requirements and behavior |
| --- | --- |
| [PHPUnit](.github/workflows/phpunit.yml) | Pass `php` and `laravel`. The package must provide PHPUnit. |
| [Dusk](.github/workflows/dusk.yml) | Run the Browser suite using Testbench Dusk and dusk-updater. Upload screenshots and console logs on failure. |
| [Coverage](.github/workflows/coverage.yml) | Set an integer `minimum` from 0 to 100. Publish Clover, HTML and JSON even when coverage falls below the threshold. |
| [PHPStan](.github/workflows/phpstan.yml), [Rector](.github/workflows/rector.yml), [Soda](.github/workflows/soda.yml) | Install the selected tool in `require-dev`. Override `php` when needed. |
| [Composer](.github/workflows/composer-validate.yml) | Validate metadata (optionally with `strict: true`) and check for outdated direct production dependencies. |
| [Infection](.github/workflows/infection.yml) | Run the package’s `composer infection` script with PCOV. Keep mutation thresholds in the package. |
| [PHPLOC](.github/workflows/phploc.yml) | Measure the package's `src/` directory. |
| [Pint](.github/workflows/pint.yml) | Install Pint in the package. Set `commit: false` for read-only checks on pushes. Set `prettier: true` to format frontend files in the same commit. |
| [PHP CS Fixer](.github/workflows/php-cs-fixer.yml) | Use the package's `.php_cs.dist.php` rules. |
| [Semgrep](.github/workflows/semgrep.yml) | Optional `exclude-rule` applies only to the caller. |
| [Typos](.github/workflows/typos.yml) | Check spelling using the repository configuration. |
| [Dependency review](.github/workflows/dependency-review.yml) | Run on pull requests to reject high severity dependency changes. |

Dusk and Coverage default to PHP 8.3. Set `php` to override it.
For Coverage, set `badge: true` and grant `contents: write` to update
`.github/badges/coverage.svg` on successful pushes to the default branch.
Otherwise `contents: read` is sufficient.

Pint and PHP CS Fixer commit changes only on branch pushes, which require
`contents: write`. Other events check for a clean diff. Use read permissions
for pull requests. No personal token is required.

For custom jobs, check out the package first, then use
`orchidsoftware/.github/actions/setup-php@v1` with `php` and optional `coverage`,
or `orchidsoftware/.github/actions/npm-ci@v1` with `node` and a committed
`package-lock.json`. The PHP action leaves dependency installation to the caller.
