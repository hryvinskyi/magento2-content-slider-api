<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * Something that names files of the media directory, and can follow them to other addresses
 *
 * @api
 */
interface NamesFilesInterface
{
    /**
     * Get the files it names
     *
     * @return list<string> paths from the media directory, each once
     */
    public function getFiles(): array;

    /**
     * Get the same with files that have other addresses now
     *
     * @param array<string,string> $addresses the new path by the old one
     * @return static
     */
    public function withAddresses(array $addresses): static;
}
