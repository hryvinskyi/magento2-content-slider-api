<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\SliderLeavingInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * Looks at what visitors would lose
 *
 * @api
 */
interface SliderLookInterface
{
    /**
     * Look before a slider is deleted
     *
     * @param int $sliderId
     * @param string|null $day `Y-m-d`; null for today by the clock of the default scope
     * @return SliderLeavingInterface
     * @throws NoSuchEntityException
     */
    public function beforeDelete(int $sliderId, ?string $day = null): SliderLeavingInterface;
}
