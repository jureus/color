<?php

namespace Design2u\Syncms\Services;

class Collection implements \Iterator
{
    private array $arSource;

    function __construct(array $arSource)
    {
        $this->arSource = $arSource;
    }

    public static function collect(array $arSource): static
    {
        return new static($arSource);
    }

    public function filter(callable $callback): static
    {
        $arResult = [];
        foreach ($this->arSource as $key => $value) {
            if ($callback($value, $key)) {
                $arResult[$key] = $value;
            }
        }

        return new static($arResult);
    }

    public function unique(): self
    {
        $this->arSource = array_unique($this->arSource);

        return $this;
    }

    public function map(callable $callback): static
    {
        $arResult = [];
        foreach ($this->arSource as $key => $item) {
            $arResult[$key] = $callback($item, $key);
        }

        return new static($arResult);
    }

    public function mapWithKeys(callable $callback): static
    {
        $arResult = [];
        foreach ($this->arSource as $key => $item) {
            foreach ($callback($item, $key) as $newKey => $newItem) {
                $arResult[$newKey] = $newItem;
            }
        }

        return new static($arResult);
    }

    public function mapToGroups(callable $callback): static
    {
        $arResult = [];

        foreach ($this->arSource as $key => $item) {
            $grouped = $callback($item, $key);

            foreach ($grouped as $groupKey => $groupValue) {
                if (!isset($arResult[$groupKey])) {
                    $arResult[$groupKey] = [];
                }
                $arResult[$groupKey][] = $groupValue;
            }
        }

        return new static($arResult);
    }

    public function current(): mixed
    {
        return current($this->arSource);
    }

    public function next(): void
    {
        next($this->arSource);
    }

    public function key(): mixed
    {
        return key($this->arSource);
    }

    public function valid(): bool
    {
        return key($this->arSource) !== null;
    }

    public function rewind(): void
    {
        reset($this->arSource);
    }

    public function firstKey(): int|string|null
    {
        return array_key_first($this->arSource);
    }

    public function first()
    {
        return $this->arSource[array_key_first($this->arSource)];
    }

    public function last()
    {
        return $this->arSource[array_key_last($this->arSource)];
    }

    public function get($key)
    {
        return $this->arSource[$key];
    }

    public function values(): self
    {
        $this->arSource = array_values($this->arSource);

        return $this;
    }

    public function merge(array $items): self
    {
        $this->arSource = array_merge($this->arSource, $items);

        return $this;
    }

    public function toArray()
    {
        return $this->arSource;
    }

    public function column($column): self
    {
        $this->arSource = array_column($this->arSource, $column);

        return $this;
    }
}