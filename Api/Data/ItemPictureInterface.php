<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The picture of an item, the point of it that stays in sight, and the pictures that stand in for it on small screens
 *
 * @api
 */
interface ItemPictureInterface extends NamesFilesInterface
{
    /**
     * Get the path from the media directory
     *
     * @return string
     */
    public function getPath(): string;

    /**
     * Get the point every cut keeps in sight, in percent from the left
     *
     * @return int
     */
    public function getPointX(): int;

    /**
     * Get the same point, in percent from the top
     *
     * @return int
     */
    public function getPointY(): int;

    /**
     * Get what the picture shows, for a screen reader
     *
     * @return string '' for a picture that is decoration
     */
    public function getDescription(): string;

    /**
     * Get the picture that a tablet shows
     *
     * @return string|null null for the same one
     */
    public function getTabletPath(): ?string;

    /**
     * Get the picture that a phone shows
     *
     * @return string|null null for the same one
     */
    public function getPhonePath(): ?string;
}
