<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderItemInterface;

/**
 * Tells which of its own items a slider shows on a day
 *
 * @api
 */
interface ShownItemsInterface
{
    /**
     * Get the items that are switched on and whose days the day is one of, the first and the last included
     *
     * @param SliderInterface $slider
     * @param string $day `Y-m-d`
     * @return list<SliderItemInterface> none when the items of the slider come from another source
     */
    public function of(SliderInterface $slider, string $day): array;
}
