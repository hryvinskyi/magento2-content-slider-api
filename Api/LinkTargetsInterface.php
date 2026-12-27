<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\ItemLinkInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\LinkedTargetInterface;
use Magento\Framework\Exception\NoSuchEntityException;

/**
 * What the links of items lead to
 *
 * @api
 */
interface LinkTargetsInterface
{
    /**
     * Get the kinds of targets that are installed, in the order a person chooses from
     *
     * @return array<string,LinkTargetInterface> by the code
     */
    public function getKinds(): array;

    /**
     * Get a kind
     *
     * @param string $code
     * @return LinkTargetInterface
     * @throws NoSuchEntityException when none is installed under the code
     */
    public function getKind(string $code): LinkTargetInterface;

    /**
     * Read links in a store view; each kind is asked once for all of its links
     *
     * @template K of array-key
     * @param array<K,ItemLinkInterface> $links
     * @param int $storeId
     * @return array<K,LinkedTargetInterface> under the keys of the links, in any order; a link without a target, and
     *     one of a kind that is not installed, is absent
     */
    public function read(array $links, int $storeId): array;

    /**
     * Read an address that is no link of an item, such as one a source of items gave
     *
     * It goes through the same rule as an address a person typed, so what a link may not have is not printed.
     *
     * @param string $address
     * @param int $storeId
     * @return LinkedTargetInterface
     */
    public function readAddress(string $address, int $storeId): LinkedTargetInterface;
}
