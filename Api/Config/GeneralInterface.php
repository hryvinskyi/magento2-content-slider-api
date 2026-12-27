<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Config;

/**
 * Whether sliders are shown
 *
 * @api
 */
interface GeneralInterface
{
    public const XML_PATH_ENABLED = 'hryvinskyi_content_slider/general/enabled';

    /**
     * Whether a store view shows sliders; set for its website
     *
     * @param int $storeId
     * @return bool false leaves every place empty
     */
    public function isEnabled(int $storeId): bool;
}
