<?php

/**
 * A note kept with the words it is found by.
 */
#[\Wexample\Pseudocode\Attribute\PseudocodeExport]
class StoredNote
{
    /** @var int The row it is kept in, none before it is saved. */
    private ?int $id = null;

    /** @var array The words it is found by. */
    private array $tags = [];

    /**
     * Opens a note.
     *
     * @param string $title What it is called.
     * @param mixed $source
     */
    public function __construct(
        string $title,
        mixed $source = null
    ) {
        // TODO: Implement function body
    }

    public function archive()
    {
        // TODO: Implement function body
    }
}
