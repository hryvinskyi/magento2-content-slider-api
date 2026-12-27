<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\CheckResultInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\UiFormElements\Api\Settings\Screen;

/**
 * Every check of the installed modules
 *
 * @api
 */
interface SliderChecksInterface
{
    /**
     * Check a slider, saved or not
     *
     * @param SliderInterface $slider
     * @param int $storeId the store view whose texts, links and items are looked at
     * @param string $day `Y-m-d`
     * @param Screen $screen
     * @return list<CheckResultInterface> warnings first; empty for own items while there are none, and for a type that
     *     is not installed
     */
    public function check(SliderInterface $slider, int $storeId, string $day, Screen $screen): array;
}
