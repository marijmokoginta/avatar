# M2Code Avatar

Flexible and deterministic avatar generator library.

## Installation

```bash
composer require m2code/avatar
```

## Basic Usage

```php
use M2Code\Avatar\Application\Avatar\Avatar;

$result = Avatar::make('Marij')->generate();

echo $result->type;    // svg
echo $result->mime;    // image/svg+xml
echo $result->content; // SVG content
```

## With Driver and Options

```php
use M2Code\Avatar\Facades\Avatar;

$result = Avatar::make('Marij')
    ->driver('initial')
    ->options([
        'size' => 128,
        'font_size' => 52,
    ])
    ->generate();
```

## Architecture

- `Application`: Fluent entrypoint for avatar generation.
- `Domain`: Contracts and value objects.
- `Drivers`: Concrete avatar generators.
- `Core/Resolvers`: Driver resolver.
- `Facades`: Static entry adapter.

## Notes

- Deterministic output based on seed.
- No storage integration included.
- Designed as foundation for future drivers.
