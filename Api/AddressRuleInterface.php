<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

/**
 * Which addresses a link may have, on a save and on a page
 *
 * @api
 */
interface AddressRuleInterface
{
    /**
     * Whether a link may lead to an address
     *
     * The schemes are `http`, `https`, `mailto` and `tel`; an address without one leads inside the shop. Spaces and
     * signs that are not seen are left out before the scheme is read, as a browser leaves some of them out. An address
     * that begins with two slashes names another host without a scheme, and is not allowed. An empty address leads
     * nowhere and is not allowed either.
     *
     * @param string $address
     * @return bool
     */
    public function isAllowed(string $address): bool;
}
