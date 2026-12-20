<?php

declare(strict_types=1);

namespace Revoltify\Support\Forms\Components;

use Revoltify\Support\Forms\Contracts\FormComponent;

class Tab implements FormComponent
{
    private string $key;

    private ?string $label = null;

    private ?string $icon = null;

    private ?string $badge = null;

    /** @var list<FormComponent> */
    private array $schema = [];

    private ?string $visibleWhen = null;

    private mixed $visibleWhenValue = null;

    public static function make(string $key): self
    {
        $instance = new self;
        $instance->key = $key;

        return $instance;
    }

    public function label(string $label): self
    {
        $this->label = $label;

        return $this;
    }

    public function icon(string $icon): self
    {
        $this->icon = $icon;

        return $this;
    }

    public function badge(string $badge): self
    {
        $this->badge = $badge;

        return $this;
    }

    /**
     * @param  list<FormComponent>  $schema
     */
    public function schema(array $schema): self
    {
        $this->schema = $schema;

        return $this;
    }

    public function visibleWhen(string $field, mixed $value): self
    {
        $this->visibleWhen = $field;
        $this->visibleWhenValue = $value;

        return $this;
    }

    public function getKey(): string
    {
        return $this->key;
    }

    public function getLabel(): ?string
    {
        return $this->label;
    }

    public function getType(): string
    {
        return 'tab';
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'type' => 'tab',
            'key' => $this->key,
            'label' => $this->label,
            'icon' => $this->icon,
            'badge' => $this->badge,
            'schema' => $this->schema,
            'visibleWhen' => $this->visibleWhen,
            'visibleWhenValue' => $this->visibleWhenValue,
        ];
    }
}
