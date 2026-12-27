<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * A new order of the sliders that stand in one place
 *
 * It carries the order the person saw, so that a save does not undo what somebody else changed meanwhile.
 *
 * @api
 */
interface PlaceOrderInterface
{
    /**
     * Get the code of the place
     *
     * @return string
     */
    public function getPlace(): string;

    /**
     * Get the sliders that stood there when the person looked, the first one first
     *
     * @return list<int>
     */
    public function getSeen(): array;

    /**
     * Get the order that is wanted
     *
     * @return list<int> with 0 for a slider that has no id yet
     */
    public function getWanted(): array;
}
