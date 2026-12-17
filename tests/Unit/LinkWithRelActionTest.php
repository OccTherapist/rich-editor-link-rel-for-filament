<?php

declare(strict_types=1);

use OccTherapist\RichEditorLinkRelForFilament\Actions\LinkWithRelAction;
use OccTherapist\RichEditorLinkRelForFilament\LinkWithRelPlugin;

it('parses and formats rel tokens against the allowed list', function (): void {
    $allowed = ['sponsored', 'nofollow', 'external', 'noopener', 'noreferrer'];

    expect(LinkWithRelAction::parseRel('sponsored nofollow external ugc', $allowed))
        ->toBe(['sponsored', 'nofollow', 'external'])
        ->and(LinkWithRelAction::formatRel(['nofollow', 'external', 'sponsored', 'sponsored'], $allowed))
        ->toBe('sponsored nofollow external')
        ->and(LinkWithRelAction::formatRel([], $allowed))
        ->toBeNull()
        ->and(LinkWithRelAction::parseRel(null, $allowed))
        ->toBe([]);
});

it('builds a link action named link', function (): void {
    $plugin = LinkWithRelPlugin::make();

    expect(LinkWithRelAction::make($plugin)->getName())->toBe('link');
});

it('allows customising rel options on the plugin', function (): void {
    $plugin = LinkWithRelPlugin::make()
        ->relOptions(['sponsored' => 'Sponsored', 'ugc' => 'UGC'])
        ->relLabel('Custom rel')
        ->relHelperText('Custom help')
        ->relColumns(3);

    expect($plugin->getRelOptions())->toBe(['sponsored' => 'Sponsored', 'ugc' => 'UGC'])
        ->and($plugin->getRelLabel())->toBe('Custom rel')
        ->and($plugin->getRelHelperText())->toBe('Custom help')
        ->and($plugin->getRelColumns())->toBe(3);
});
