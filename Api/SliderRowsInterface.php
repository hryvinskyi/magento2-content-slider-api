<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderRowInterface;

/**
 * The sliders of the shop as a list shows them
 *
 * @api
 */
interface SliderRowsInterface
{
    /**
     * Get a row for every slider, by its name
     *
     * The source of each slider that has one is asked for its items as a guest of the default store view.
     *
     * @param string|null $day `Y-m-d`; null for today by the clock of the default scope
     * @return list<SliderRowInterface>
     */
    public function getAll(?string $day = null): array;
}
