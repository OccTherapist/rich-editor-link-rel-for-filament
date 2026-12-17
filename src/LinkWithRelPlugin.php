<?php

declare(strict_types=1);

namespace OccTherapist\RichEditorLinkRelForFilament;

use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor\Plugins\Contracts\RichContentPlugin;
use Filament\Forms\Components\RichEditor\RichEditorTool;
use Filament\Support\Icons\Heroicon;
use OccTherapist\RichEditorLinkRelForFilament\Actions\LinkWithRelAction;
use Tiptap\Core\Extension;

/**
 * Replaces the default RichEditor link tool/action so HTML {@see rel} can be edited per link.
 */
final class LinkWithRelPlugin implements RichContentPlugin
{
    /** @var array<string, string>|null */
    private ?array $relOptions = null;

    private ?string $relLabel = null;

    private ?string $relHelperText = null;

    private int $relColumns = 2;

    public static function make(): self
    {
        return new self;
    }

    /**
     * @param  array<string, string>  $options
     */
    public function relOptions(array $options): self
    {
        $this->relOptions = $options;

        return $this;
    }

    public function relLabel(string $label): self
    {
        $this->relLabel = $label;

        return $this;
    }

    public function relHelperText(?string $helperText): self
    {
        $this->relHelperText = $helperText;

        return $this;
    }

    public function relColumns(int $columns): self
    {
        $this->relColumns = max(1, $columns);

        return $this;
    }

    /**
     * @return array<string, string>
     */
    public function getRelOptions(): array
    {
        return $this->relOptions ?? [
            'sponsored' => 'sponsored',
            'nofollow' => 'nofollow',
            'external' => 'external',
            'noopener' => 'noopener',
            'noreferrer' => 'noreferrer',
        ];
    }

    public function getRelLabel(): string
    {
        return $this->relLabel ?? __('rich-editor-link-rel-for-filament::plugin.rel_label');
    }

    public function getRelHelperText(): ?string
    {
        if ($this->relHelperText !== null) {
            return $this->relHelperText;
        }

        return __('rich-editor-link-rel-for-filament::plugin.rel_helper');
    }

    public function getRelColumns(): int
    {
        return $this->relColumns;
    }

    /**
     * @return array<Extension>
     */
    public function getTipTapPhpExtensions(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    public function getTipTapJsExtensions(): array
    {
        return [];
    }

    /**
     * @return array<RichEditorTool>
     */
    public function getEditorTools(): array
    {
        return [
            RichEditorTool::make('link')
                ->label(__('filament-forms::components.rich_editor.tools.link'))
                ->action(arguments: '{ url: $getEditor().getAttributes(\'link\')?.href, shouldOpenInNewTab: $getEditor().getAttributes(\'link\')?.target === \'_blank\', rel: $getEditor().getAttributes(\'link\')?.rel ?? null }')
                ->toggle()
                ->icon(Heroicon::Link),
        ];
    }

    /**
     * @return array<Action>
     */
    public function getEditorActions(): array
    {
        return [
            LinkWithRelAction::make($this),
        ];
    }
}
