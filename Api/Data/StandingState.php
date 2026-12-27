<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * Whether a slider is shown, or what keeps it from that
 *
 * When several things do, it is the first of them in the order of the cases after `Shown`.
 *
 * @api
 */
enum StandingState: string
{
    case Shown = 'shown';

    /** It is switched off */
    case Off = 'off';

    /** Its first day is still to come */
    case Waits = 'waits';

    /** Its last day is gone */
    case Over = 'over';

    /** It is not for the store view */
    case OtherStoreView = 'other_store_view';

    /** It is not for the customer group */
    case OtherCustomers = 'other_customers';

    /** It fits, but one before it in the place does too */
    case Behind = 'behind';
}
