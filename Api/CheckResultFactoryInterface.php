<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\CheckAction;
use Hryvinskyi\ContentSliderApi\Api\Data\CheckResultInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\CheckTone;

/**
 * Creates what checks say
 *
 * @api
 */
interface CheckResultFactoryInterface
{
    /**
     * Create a result; every argument is what the method of the same name in `CheckResultInterface` gives
     *
     * @param string $code
     * @param CheckTone $tone
     * @param string $title
     * @param string $text
     * @param string $field
     * @param int|null $itemNumber
     * @param CheckAction|null $action
     * @param string $actionLabel
     * @return CheckResultInterface
     */
    public function result(
        string $code,
        CheckTone $tone,
        string $title,
        string $text,
        string $field = '',
        ?int $itemNumber = null,
        ?CheckAction $action = null,
        string $actionLabel = ''
    ): CheckResultInterface;
}
