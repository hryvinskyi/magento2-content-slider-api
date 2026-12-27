<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A slider that takes a whole folder of the media directory as its source
 *
 * @api
 */
interface FolderUseInterface
{
    /**
     * Get the id of the slider
     *
     * @return int
     */
    public function getSliderId(): int;

    /**
     * Get the name of the slider
     *
     * @return string
     */
    public function getSliderName(): string;

    /**
     * Get the folder
     *
     * @return string path from the media directory
     */
    public function getFolder(): string;

    /**
     * Whether the source with the folder is the one that is chosen, and not only kept
     *
     * @return bool
     */
    public function isChosen(): bool;
}
