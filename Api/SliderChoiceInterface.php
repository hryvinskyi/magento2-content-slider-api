<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\ChoiceInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;

/**
 * Chooses what a visitor sees
 *
 * A slider fits a visitor when it is on, the day is one of its days, and it is for the store view and the customer
 * group. Without a day it is today by the clock of the store view. Whether sliders are switched on for the store view
 * at all is not asked here.
 *
 * @api
 */
interface SliderChoiceInterface
{
    /**
     * Choose for a place: the first slider of its order that fits
     *
     * @param string $place
     * @param int $storeId
     * @param int $customerGroupId
     * @param string|null $day `Y-m-d`; null for today
     * @return ChoiceInterface
     */
    public function forPlace(string $place, int $storeId, int $customerGroupId, ?string $day = null): ChoiceInterface;

    /**
     * Choose where a page names one slider: that one when it fits
     *
     * @param SliderInterface $slider
     * @param int $storeId
     * @param int $customerGroupId
     * @param string|null $day `Y-m-d`; null for today
     * @return ChoiceInterface
     */
    public function forSlider(
        SliderInterface $slider,
        int $storeId,
        int $customerGroupId,
        ?string $day = null
    ): ChoiceInterface;
}
