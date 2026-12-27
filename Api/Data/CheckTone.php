<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * How a check ended
 *
 * @api
 */
enum CheckTone: string
{
    /** Something is worth changing; it stops nothing */
    case Warning = 'warning';

    /** Something is as it should be, or good to know */
    case Fine = 'fine';
}
