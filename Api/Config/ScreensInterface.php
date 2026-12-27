<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Config;

/**
 * Where the three screens begin; a slider may have widths of its own
 *
 * @api
 */
interface ScreensInterface
{
    public const XML_PATH_TABLET = 'hryvinskyi_content_slider/screens/tablet';
    public const XML_PATH_DESKTOP = 'hryvinskyi_content_slider/screens/desktop';

    /**
     * Get the width of the window from which it is a tablet; a narrower one is a phone
     *
     * @param int $storeId
     * @return int in pixels
     */
    public function getTabletStart(int $storeId): int;

    /**
     * Get the width of the window from which it is a desktop
     *
     * @param int $storeId
     * @return int in pixels
     */
    public function getDesktopStart(int $storeId): int;
}
