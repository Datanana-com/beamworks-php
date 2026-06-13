<?php

declare(strict_types=1);

namespace DatananaCom\BeamworksPhp\Dto;

/**
 * One developer key-value tag on a Workshop query result row
 * (Ugc::getQueryUgcKeyValueTag()). Requires setReturnKeyValueTags() before the
 * query is sent.
 */
final readonly class UgcKeyValueTag
{
    public function __construct(
        public string $key,
        public string $value,
    ) {}
}
