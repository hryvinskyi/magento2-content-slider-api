<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The video of an item
 *
 * @api
 */
interface ItemVideoInterface extends NamesFilesInterface
{
    /**
     * Get the address of the video's page, or the path of a file from the media directory
     *
     * @return string
     */
    public function getAddress(): string;

    /**
     * Whether the address is that of a file of the shop
     *
     * @return bool
     */
    public function isFile(): bool;

    /**
     * Whether it plays by itself in place of the picture, and not when a visitor presses the button
     *
     * @return bool
     */
    public function playsByItself(): bool;

    /**
     * Get the picture that stands there until the video plays
     *
     * @return string|null path from the media directory; null for the picture of the item
     */
    public function getStillPath(): ?string;
}
