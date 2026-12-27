<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The first and the last day of something, both included; which day it is says the clock of the store view
 *
 * @api
 */
interface PeriodInterface
{
    /**
     * Get the first day
     *
     * @return string|null `Y-m-d`; null when it has always begun
     */
    public function getFrom(): ?string;

    /**
     * Get the last day
     *
     * @return string|null `Y-m-d`; null when it never ends
     */
    public function getUntil(): ?string;

    /**
     * Whether the last day is not before the first
     *
     * @return bool
     */
    public function isInOrder(): bool;
}
