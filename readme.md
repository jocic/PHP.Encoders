# Encoders

[![Coverage Status](https://coveralls.io/repos/github/jocic/PHP.Encoders/badge.svg?branch=master)](https://coveralls.io/github/jocic/PHP.Encoders?branch=master) [![Latest Stable Version](https://poser.pugx.org/jocic/encoders/v/stable)](https://packagist.org/packages/jocic/encoders) [![License](https://poser.pugx.org/jocic/encoders/license)](https://packagist.org/packages/jocic/encoders)

PHP library containing common data encoding implementations.

![Project Image](images/project-image-small.png)

Following specifications are referenced:

*   [RFC 4648](other/specifications/rfc4648.txt) - Base16, Base32 & Base64 Data Encodings
*   [Z-Base32](other/specifications/z-base-32.txt) - Z-Base32 (z-base-32) Data Encoding
*   [Crockford's Base32](other/specifications/draft-crockford-davis-base32-for-humans-01.txt) - Crockford's Base32 (Base32plus) Data Encoding
*   [IETF Base58 Draft v3](other/specifications/draft-msporny-base58-03.txt) - Base58 Data Encoding

## Implementations

Encoding schemes implemented within the library.

### Base16

| **Variant**       | **Code** | **Constant**    |
| :---------------- | :------- | :-------------- |
| RFC4648 (Default) | 0        | VARIANT_DEFAULT |

### Base32

| **Variant**                  | **Code** | **Constant**    |
| :--------------------------- | :------- | :-------------- |
| RFC4648 (Default)            | 0        | VARIANT_DEFAULT |
| RFC4648 (Hex)                | 1        | VARIANT_HEX     |
| Zooko's Base32 (z-base-32)   | 2        | VARIANT_Z       |
| Crockford's Base32 (Base32+) | 3        | VARIANT_PLUS    |

### Base58

| **Variant**    | **Code** | **Constant**    |
| :------------- | :------- | :-------------- |
| msporny-base58 | 0        | VARIANT_DEFAULT |

### Base64

| **Variant**       | **Code** | **Constant**    |
| :---------------- | :------- | :-------------- |
| RFC4648 (Default) | 0        | VARIANT_DEFAULT |
| RFC4648 (URL)     | 1        | VARIANT_URL     |

## Example

Additional examples are available [here](examples).

```php
$encoder = new Base64();

$encoder->setVariant(Base64::VARIANT_URL);

echo $encoder->encode("foo");
echo $encoder->decode("Zm9v");
```

## Versioning Scheme

I use a 3-digit [Semantic Versioning](https://semver.org/spec/v2.0.0.html) identifier, for example 1.0.2. These digits have the following meaning:

*   The first digit (1) specifies the MAJOR version number.
*   The second digit (0) specifies the MINOR version number.
*   The third digit (2) specifies the PATCH version number.

Complete documentation can be found by following the link above.

## Requirements

You need to have `PHP >=8.5` available on your system to use `Encoders`.

There are no production-level dependencies.

For unit testing you should have the following PHP extensions installed:
*   [Multibyte String](https://www.php.net/manual/en/book.mbstring.php)
*   [DOM](https://www.php.net/manual/en/dom.setup.php)

```bash
apt-get install php-mbstring php-xml -y
```

For minor to moderate performance gains in `Base58` encoding you may install `GMP` or `BCMath` extensions.
*   [GMP](https://www.php.net/manual/en/book.gmp.php)
*   [BCMath](https://www.php.net/manual/en/book.bc.php)

```bash
apt-get install php-gmp php-bcmath -y
```

## Installation

There's two ways you can add **Encoders** library to your project:

*   Copying files from the `source` directory to your project and requiring the `Autoload.php` script
*   Via Composer, by executing the command below

```bash
composer require jocic/encoders
```

## Tests

Following unit tests are available:

*   [Essentials](tests/0-essentials) - Tests for library's essentials ex. Autoloader, etc.
*   [Base16](tests/1-base16) - Base16 data encoding tests.
*   [Base32](tests/2-base32) - Base32 data encoding tests.
*   [Base58](tests/3-base58) - Base58 data encoding tests.
*   [Base64](tests/4-base64) - Base64 data encoding tests.

Reference the examples below if you ever need to run them.

```bash
bash ./scripts/phpunit.sh --testsuite essentials
bash ./scripts/phpunit.sh --testsuite base-16
bash ./scripts/phpunit.sh --testsuite base-32
bash ./scripts/phpunit.sh --testsuite base-58
bash ./scripts/phpunit.sh --testsuite base-64
```

#### Installing Dependencies

```bash
bash ./scripts/composer.sh install
```

## Copyright & License

Copyright (C) 2026 Đorđe Jocić

Licensed under the MIT license.
