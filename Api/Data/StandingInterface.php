<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * How a slider stands in a place on a day
 *
 * @api
 */
interface StandingInterface
{
    /**
     * Get the slider
     *
     * @return SliderInterface
     */
    public function getSlider(): SliderInterface;

    /**
     * Get whether it is shown, or why not
     *
     * @return StandingState
     */
    public function getState(): StandingState;

    /**
     * Get the day the state speaks of
     *
     * @return string|null `Y-m-d`: the first day of one that waits, the first day without one that is over; else null
     */
    public function getDay(): ?string;

    /**
     * Whether a slider that waits will be shown on its first day, as the place is ordered now
     *
     * @return bool false for a slider that does not wait
     */
    public function takesPlace(): bool;
}
