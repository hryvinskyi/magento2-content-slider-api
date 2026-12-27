<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\StandingInterface;

/**
 * Tells of every slider in a place whether it is shown, and why not
 *
 * @api
 */
interface PlaceStandingsInterface
{
    /**
     * Get how the sliders of a place stand for one visitor
     *
     * @param string $place
     * @param int $storeId
     * @param int $customerGroupId
     * @param string|null $day `Y-m-d`; null for today by the clock of the store view
     * @return list<StandingInterface> in the order of the place
     */
    public function forVisitor(string $place, int $storeId, int $customerGroupId, ?string $day = null): array;

    /**
     * Get how they stand for the shop as a whole
     *
     * A slider is shown when a visitor of some store view and customer group sees it, and behind when others are
     * before it for all of them. So the store view and the customer group are a reason only for one that is for
     * nobody.
     *
     * @param string $place
     * @param string|null $day `Y-m-d`; null for today by the clock of the default scope
     * @return list<StandingInterface> in the order of the place
     */
    public function forEverybody(string $place, ?string $day = null): array;
}
