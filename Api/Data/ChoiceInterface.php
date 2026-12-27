<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a visitor sees, on which day, and until when
 *
 * @api
 */
interface ChoiceInterface
{
    /**
     * Get the slider to show
     *
     * @return SliderInterface|null null when there is nothing to show
     */
    public function getSlider(): ?SliderInterface;

    /**
     * Get the day the answer is for
     *
     * @return string `Y-m-d`
     */
    public function getDay(): string;

    /**
     * Get the moment after which the answer, or the own items of the slider, can be another one by a date
     *
     * It says nothing of a source of items: that tells its own next change in the list it gives.
     *
     * @return int|null in seconds of Unix time; null when no date is to come, or the day was asked for
     */
    public function getNextChange(): ?int;
}
