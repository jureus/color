<?php

declare(strict_types=1);

namespace Design2u\Syncms\Services\Json\StreamParser;

use Design2u\Syncms\Services\Json\StreamParser\Exception\InvalidArgumentException;
use Design2u\Syncms\Services\Json\StreamParser\Exception\JsonMachineException;

/**
 * Entry-point facade for JSON Machine.
 */
final class Items implements \IteratorAggregate, PositionAware
{
    use FacadeTrait;

    /**
     * @param iterable $bytesIterator
     *
     * @throws InvalidArgumentException
     */
    public function __construct($bytesIterator, array $options = [])
    {
        $options = new ItemsOptions($options);
        $this->debugEnabled = $options['debug'];

        $this->parser = $this->createParser($bytesIterator, $options, false);
    }

    /**
     * @param string $string
     *
     * @throws InvalidArgumentException
     */
    public static function fromString($string, array $options = []): self
    {
        return new self(new StringChunks($string), $options);
    }

    /**
     * @param string $file
     *
     * @throws InvalidArgumentException
     */
    public static function fromFile($file, array $options = []): self
    {
        return new self(new FileChunks($file), $options);
    }

    /**
     * @param resource $stream
     *
     * @throws InvalidArgumentException
     */
    public static function fromStream($stream, array $options = []): self
    {
        return new self(new StreamChunks($stream), $options);
    }

    /**
     * @param iterable $iterable
     *
     * @throws InvalidArgumentException
     */
    public static function fromIterable($iterable, array $options = []): self
    {
        return new self($iterable, $options);
    }

    /**
     * @return \Generator
     */
    #[\ReturnTypeWillChange]
    public function getIterator()
    {
        return $this->parser->getIterator();
    }

    public function getJsonPointers(): array
    {
        return $this->parser->getJsonPointers();
    }

    /**
     * @throws JsonMachineException
     */
    public function getCurrentJsonPointer(): string
    {
        return $this->parser->getCurrentJsonPointer();
    }

    /**
     * @throws JsonMachineException
     */
    public function getMatchedJsonPointer(): string
    {
        return $this->parser->getMatchedJsonPointer();
    }
}
