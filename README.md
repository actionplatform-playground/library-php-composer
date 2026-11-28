# library-php-composer

## Install

```bash
composer require actionplatform-playground/library-php-composer
```

## Usage

```php
use LibraryPhpComposer\Hello;

Hello::greet('ana'); // "hello, ana"
```

## Develop

```bash
composer install
composer test
composer lint
composer analyse
```

## Layout

```
src/            # PSR-4: LibraryPhpComposer\
tests/          # PHPUnit
.code_quality/  # phpcs (PSR12) + phpstan
```
