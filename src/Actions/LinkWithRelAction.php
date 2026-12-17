<?php

declare(strict_types=1);

namespace OccTherapist\RichEditorLinkRelForFilament\Actions;

use Filament\Actions\Action;
use Filament\Forms\Components\Checkbox;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\RichEditor\EditorCommand;
use Filament\Forms\Components\TextInput;
use Filament\Support\Enums\Width;
use OccTherapist\RichEditorLinkRelForFilament\LinkWithRelPlugin;

/**
 * Filament RichEditor link modal with editable HTML {@see rel} tokens.
 */
final class LinkWithRelAction
{
    public static function make(LinkWithRelPlugin $plugin): Action
    {
        return Action::make('link')
            ->label(__('filament-forms::components.rich_editor.actions.link.label'))
            ->modalHeading(__('filament-forms::components.rich_editor.actions.link.modal.heading'))
            ->modalWidth(Width::Large)
            ->fillForm(fn (array $arguments): array => [
                'url' => $arguments['url'] ?? null,
                'shouldOpenInNewTab' => $arguments['shouldOpenInNewTab'] ?? false,
                'rel' => self::parseRel(
                    isset($arguments['rel']) && is_string($arguments['rel']) ? $arguments['rel'] : null,
                    array_keys($plugin->getRelOptions()),
                ),
            ])
            ->schema([
                TextInput::make('url')
                    ->label(__('filament-forms::components.rich_editor.actions.link.modal.form.url.label'))
                    ->inputMode('url'),
                Checkbox::make('shouldOpenInNewTab')
                    ->label(__('filament-forms::components.rich_editor.actions.link.modal.form.should_open_in_new_tab.label')),
                CheckboxList::make('rel')
                    ->label($plugin->getRelLabel())
                    ->helperText($plugin->getRelHelperText())
                    ->options($plugin->getRelOptions())
                    ->columns($plugin->getRelColumns()),
            ])
            ->action(function (array $arguments, array $data, RichEditor $component) use ($plugin): void {
                $isSingleCharacterSelection = ($arguments['editorSelection']['head'] ?? null) === ($arguments['editorSelection']['anchor'] ?? null);

                if (blank($data['url'] ?? null)) {
                    $component->runCommands(
                        [
                            ...($isSingleCharacterSelection ? [EditorCommand::make(
                                'extendMarkRange',
                                arguments: ['link'],
                            )] : []),
                            EditorCommand::make('unsetLink'),
                        ],
                        editorSelection: $arguments['editorSelection'],
                    );

                    return;
                }

                $component->runCommands(
                    [
                        ...($isSingleCharacterSelection ? [EditorCommand::make(
                            'extendMarkRange',
                            arguments: ['link'],
                        )] : []),
                        EditorCommand::make(
                            'setLink',
                            arguments: [[
                                'href' => $data['url'],
                                'target' => ($data['shouldOpenInNewTab'] ?? false) ? '_blank' : null,
                                'rel' => self::formatRel(
                                    is_array($data['rel'] ?? null) ? $data['rel'] : null,
                                    array_keys($plugin->getRelOptions()),
                                ),
                            ]],
                        ),
                    ],
                    editorSelection: $arguments['editorSelection'],
                );
            });
    }

    /**
     * @param  list<string>  $allowed
     * @return list<string>
     */
    public static function parseRel(?string $rel, array $allowed): array
    {
        if ($rel === null || mb_trim($rel) === '') {
            return [];
        }

        return array_values(array_filter(
            preg_split('/\s+/u', mb_trim($rel)) ?: [],
            static fn (string $token): bool => in_array($token, $allowed, true),
        ));
    }

    /**
     * @param  list<string>|null  $tokens
     * @param  list<string>  $allowed
     */
    public static function formatRel(?array $tokens, array $allowed): ?string
    {
        if ($tokens === null || $tokens === []) {
            return null;
        }

        $normalized = [];

        foreach ($allowed as $token) {
            if (in_array($token, $tokens, true)) {
                $normalized[] = $token;
            }
        }

        return $normalized === [] ? null : implode(' ', $normalized);
    }
}
