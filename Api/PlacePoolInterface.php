<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Magento\Framework\Exception\NoSuchEntityException;

/**
 * The places that the installed themes and modules offer
 *
 * A slider can stand in a place that nobody offers any more; it is kept there and shown nowhere.
 *
 * @api
 */
interface PlacePoolInterface
{
    /**
     * Whether a place is offered
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool;

    /**
     * Get a place
     *
     * @param string $code
     * @return PlaceInterface
     * @throws NoSuchEntityException
     */
    public function get(string $code): PlaceInterface;

    /**
     * Get every place in the order a person chooses from
     *
     * @return array<string,PlaceInterface> by the code
     */
    public function getAll(): array;
}
