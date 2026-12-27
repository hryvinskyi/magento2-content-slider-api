<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * What a place shows once a slider is gone, to those who see that slider there now
 *
 * @api
 */
enum PlaceOutcome: string
{
    /** Nobody sees the slider there now, so nothing changes */
    case Same = 'same';

    /** Another slider at once */
    case Another = 'another';

    /** Nothing until the first day of another slider */
    case Later = 'later';

    /** Nothing */
    case Empty = 'empty';
}
