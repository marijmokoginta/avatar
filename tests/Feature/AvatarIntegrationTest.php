<?php

declare(strict_types=1);

use M2Code\Avatar\Application\Avatar\AvatarManager;

it('resolves avatar manager from container', function (): void {
    $manager = app('avatar');

    expect($manager)->toBeInstanceOf(AvatarManager::class);

    $result = $manager->make('Marij Mokoginta')->generate();

    expect($result->mime)->toBe('image/svg+xml')
        ->and($result->content)->toContain('<svg');
});

it('can use facade', function (): void {
    $result = \Avatar::make('Marij Mokoginta')->generate();

    expect($result)->not->toBeNull()
        ->and($result->mime)->toBe('image/svg+xml');
});

it('applies laravel config values', function (): void {
    config()->set('avatar.initial.length', 1);
    config()->set('avatar.initial.size', 132);
    config()->set('avatar.initial.background', '#112233');

    $result = app('avatar')->make('Marij Mokoginta')->generate();

    expect($result->content)->toContain("width='132'")
        ->and($result->content)->toContain('>M</text>')
        ->and($result->content)->toContain("fill='#112233'");
});
