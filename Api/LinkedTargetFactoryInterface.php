<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\LinkedTargetInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\LinkState;

/**
 * Creates what a kind of link finds
 *
 * @api
 */
interface LinkedTargetFactoryInterface
{
    /**
     * Create a target; every argument is what the method of the same name in `LinkedTargetInterface` gives
     *
     * @param LinkState $state
     * @param string $address '' in every state but `Open`
     * @param string $name
     * @param list<string> $cacheTags those of the thing asked for, in every state
     * @return LinkedTargetInterface
     */
    public function target(
        LinkState $state,
        string $address,
        string $name,
        array $cacheTags = []
    ): LinkedTargetInterface;
}
