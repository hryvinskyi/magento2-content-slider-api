<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What goes with a slider when it is deleted
 *
 * Its own items go with it. What a source shows stays in the shop, and so do pictures.
 *
 * @api
 */
interface SliderLeavingInterface
{
    /**
     * Get the slider
     *
     * @return SliderInterface
     */
    public function getSlider(): SliderInterface;

    /**
     * Get what becomes of each place it stands in
     *
     * @return list<PlaceAfterInterface>
     */
    public function getPlaces(): array;

    /**
     * Get the CMS pages and blocks that name it and show nothing in its stead
     *
     * @return list<PageUseInterface>
     */
    public function getPages(): array;
}
