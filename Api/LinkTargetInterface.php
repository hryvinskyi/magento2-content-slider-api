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
 * A kind of thing an item can lead to, such as a category or an address
 *
 * An extension point: a module adds a kind as an item of the `kinds` argument of
 * `Hryvinskyi\ContentSlider\Model\Link\LinkTargets` in its global di.xml, under the kind's code. The editor needs a
 * control that chooses such a target.
 *
 * @api
 */
interface LinkTargetInterface
{
    /**
     * Get the code a link names the kind by
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the name a person reads, translated
     *
     * @return string
     */
    public function getLabel(): string;

    /**
     * Read what links of this kind lead to in a store view, all of them at once
     *
     * @param list<string> $targets in the form the links keep them
     * @param int $storeId
     * @return list<LinkedTargetInterface> one for each target, in the same order
     */
    public function read(array $targets, int $storeId): array;

    /**
     * Get the sentence about an item whose target a visitor cannot open, translated
     *
     * @param LinkState $state `Hidden` or `Gone`
     * @param string $item the name of the item
     * @return string
     */
    public function getLostSentence(LinkState $state, string $item): string;
}
