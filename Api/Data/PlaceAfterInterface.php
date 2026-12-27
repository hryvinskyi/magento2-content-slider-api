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
 * What becomes of a place when a slider leaves it
 *
 * @api
 */
interface PlaceAfterInterface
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
     * Get what it shows then
     *
     * @return PlaceOutcome
     */
    public function getOutcome(): PlaceOutcome;

    /**
     * Get the slider that is shown there then
     *
     * @return SliderInterface|null null unless the outcome is `Another` or `Later`
     */
    public function getSlider(): ?SliderInterface;

    /**
     * Get the day that slider comes
     *
     * @return string|null `Y-m-d`; null unless the outcome is `Later`
     */
    public function getDay(): ?string;
}
