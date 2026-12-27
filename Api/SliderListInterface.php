<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;

/**
 * All sliders of the shop
 *
 * @api
 */
interface SliderListInterface
{
    /**
     * Get every slider by its name
     *
     * @return list<SliderInterface>
     */
    public function getAll(): array;

    /**
     * Get the sliders that stand in a place, whether a visitor can see them now or not
     *
     * @param string $place
     * @return list<int> their ids, the first one first
     */
    public function getOrder(string $place): array;
}
