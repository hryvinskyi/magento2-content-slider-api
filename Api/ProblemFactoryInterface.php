<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\ProblemInterface;

/**
 * Creates the problems a rule finds
 *
 * @api
 */
interface ProblemFactoryInterface
{
    /**
     * Create a problem; every argument is what the method of the same name in `ProblemInterface` gives
     *
     * @param string $code
     * @param string $field
     * @param string $sentence
     * @param int|null $itemNumber
     * @param int $storeId
     * @return ProblemInterface
     */
    public function problem(
        string $code,
        string $field,
        string $sentence,
        ?int $itemNumber = null,
        int $storeId = 0
    ): ProblemInterface;
}
