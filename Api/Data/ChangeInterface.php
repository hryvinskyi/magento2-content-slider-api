<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * Who changed something, and when
 *
 * @api
 */
interface ChangeInterface
{
    /**
     * Get who it was
     *
     * @return string the name that was given with the change
     */
    public function getPerson(): string;

    /**
     * Get the moment, in UTC
     *
     * @return \DateTimeImmutable
     */
    public function getMoment(): \DateTimeImmutable;
}
