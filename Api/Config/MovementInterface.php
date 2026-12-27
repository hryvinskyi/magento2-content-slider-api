<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Config;

/**
 * What moves the sliders that follow the shop
 *
 * @api
 */
interface MovementInterface
{
    public const XML_PATH_ENGINE = 'hryvinskyi_content_slider/movement/engine';

    /**
     * Get the engine of a store view
     *
     * @param int $storeId
     * @return string the code of an engine that is installed; the built-in one when the chosen one is not
     */
    public function getEngine(int $storeId): string;
}
