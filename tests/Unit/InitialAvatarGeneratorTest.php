<?php

declare(strict_types=1);

use M2Code\Avatar\Drivers\Generators\InitialAvatarGenerator;

it('generates same svg for same seed', function (): void {
    $generator = new InitialAvatarGenerator();

    $a = $generator->generate('Marij Mokoginta');
    $b = $generator->generate('Marij Mokoginta');

    expect($a->content)->toBe($b->content);
});

it('generates different color for different seed', function (): void {
    $generator = new InitialAvatarGenerator();

    $a = $generator->generate('Marij Mokoginta');
    $b = $generator->generate('John Doe');

    preg_match("/fill='(#[0-9a-fA-F]{6})'/", $a->content, $aMatches);
    preg_match("/fill='(#[0-9a-fA-F]{6})'/", $b->content, $bMatches);

    $aColor = $aMatches[1] ?? null;
    $bColor = $bMatches[1] ?? null;

    expect($aColor)->not->toBeNull()
        ->and($bColor)->not->toBeNull()
        ->and($aColor)->not->toBe($bColor);
});

it('extracts initials and provides valid base64 output', function (): void {
    $generator = new InitialAvatarGenerator([
        'length' => 2,
    ]);

    $result = $generator->generate('Marij Mokoginta');
    $base64 = $result->toBase64();

    expect($result->content)->toContain('>MM</text>')
        ->and($base64)->toStartWith('data:image/svg+xml;base64,');

    $decoded = base64_decode(substr($base64, strlen('data:image/svg+xml;base64,')), true);
    expect($decoded)->toBeString()
        ->and($decoded)->toBe($result->content);
});
