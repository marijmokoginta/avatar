# M2Code Avatar

Flexible and deterministic avatar generator library, ready for Laravel integration.

## Installation

```bash
composer require m2code/avatar
```

## Laravel Usage (Facade)

```php
use M2Code\Avatar\Facades\Avatar;

$result = Avatar::make('Marij Mokoginta')->generate();

echo $result->type;    // svg
echo $result->mime;    // image/svg+xml
echo $result->content; // SVG content
echo $result->toBase64();
```

Or use Laravel alias directly:

```php
$result = \Avatar::make('Marij Mokoginta')->generate();
```

## Standalone Usage (No Laravel)

```php
use M2Code\Avatar\Application\Avatar\Avatar;

$result = Avatar::make('Marij Mokoginta')
    ->size(128)
    ->initials(2)
    ->background('#ff0000')
    ->generate();
```

## Laravel Configuration

Publish config:

```bash
php artisan vendor:publish --tag=avatar-config
```

## Configuration

Default config is in `config/avatar.php`:

```php
return [
    'default_driver' => 'initial',
    'initial' => [
        'length' => 2,
        'size' => 100,
        'font_size' => 40,
        'background' => 'auto',
    ],
];
```

`background => auto` means deterministic color based on the seed hash.

## Testing

```bash
composer test
```

## Architecture

- `Application`: Fluent entrypoint for avatar generation.
- `AvatarServiceProvider`: Laravel integration layer.
- `Domain`: Contracts and value objects.
- `Drivers`: Concrete avatar generators.
- `Core/Resolvers`: Driver resolver.
- `Support`: Internal config reader.
- `Facades`: Laravel facade entrypoint (`Avatar`).

## Notes

- Deterministic output based on seed.
- No storage integration included.
- Designed as foundation for future drivers.
