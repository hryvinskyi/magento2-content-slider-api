<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * An item of a slider that names a file of the media directory
 *
 * @api
 */
interface PictureUseInterface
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
     * Get the number of the item
     *
     * @return int from 1
     */
    public function getItemNumber(): int;

    /**
     * Get the file
     *
     * @return string path from the media directory
     */
    public function getPath(): string;
}
