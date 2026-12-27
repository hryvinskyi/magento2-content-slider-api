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
 * The types that are installed
 *
 * @api
 */
interface DisplayTypePoolInterface
{
    /**
     * Whether a type is installed under a code
     *
     * @param string $code
     * @return bool
     */
    public function has(string $code): bool;

    /**
     * Get a type
     *
     * @param string $code
     * @return DisplayTypeInterface
     * @throws NoSuchEntityException when none is installed under the code
     */
    public function get(string $code): DisplayTypeInterface;

    /**
     * Get every type, in the order a person chooses from
     *
     * @return array<string,DisplayTypeInterface> by the code
     */
    public function getAll(): array;
}
