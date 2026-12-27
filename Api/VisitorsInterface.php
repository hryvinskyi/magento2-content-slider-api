<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Who can come to the shop: every customer group in every store view
 *
 * @api
 */
interface VisitorsInterface
{
    /**
     * Get every pair of a store view and a customer group
     *
     * @return list<array{store:int,group:int}>
     */
    public function getAll(): array;
}
