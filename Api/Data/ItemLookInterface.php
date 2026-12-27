<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

use Hryvinskyi\UiFormElements\Api\Settings\Position;

/**
 * What an item has of a look of its own; null is always "as the slider"
 *
 * @api
 */
interface ItemLookInterface
{
    /**
     * Get where the text stands
     *
     * @return Position|null
     */
    public function getPosition(): ?Position;

    /**
     * Get the colour of the text
     *
     * @return TextColour|null
     */
    public function getTextColour(): ?TextColour;

    /**
     * Get which part of the picture has a shade over it
     *
     * @return Shade|null
     */
    public function getShade(): ?Shade;

    /**
     * Get how strong the shade is, in percent
     *
     * @return int|null from 0 to 80
     */
    public function getShadeStrength(): ?int;
}
