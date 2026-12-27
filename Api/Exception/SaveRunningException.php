<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Exception;

use Magento\Framework\Exception\LocalizedException;

/**
 * Says that a save has not ended yet, so nobody can tell how it ends
 *
 * @api
 */
class SaveRunningException extends LocalizedException
{
}
