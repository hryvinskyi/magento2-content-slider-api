<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

use Hryvinskyi\ContentSliderApi\Api\PlaceInterface;

/**
 * Where a slider stands in a place, and who stands beside it
 *
 * @api
 */
interface PlacedInterface
{
    /**
     * Get the code of the place
     *
     * @return string
     */
    public function getPlaceCode(): string;

    /**
     * Get the place
     *
     * @return PlaceInterface|null null when nobody offers it any more
     */
    public function getPlace(): ?PlaceInterface;

    /**
     * Get the rank of the slider there
     *
     * @return int 1 for the first
     */
    public function getNumber(): int;

    /**
     * Get how many sliders stand there
     *
     * @return int
     */
    public function getCount(): int;

    /**
     * Get the slider before it
     *
     * @return SliderInterface|null
     */
    public function getPrevious(): ?SliderInterface;

    /**
     * Get the slider after it
     *
     * @return SliderInterface|null
     */
    public function getNext(): ?SliderInterface;
}
