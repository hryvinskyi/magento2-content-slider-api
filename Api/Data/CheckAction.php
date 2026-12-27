<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a person can do about a warning at once; the editor carries it out
 *
 * @api
 */
enum CheckAction: string
{
    /** Open the item the warning is about */
    case OpenItem = 'open_item';

    /** Give the item light text of its own */
    case UseLightText = 'use_light_text';

    /** Give the item dark text of its own */
    case UseDarkText = 'use_dark_text';
}
