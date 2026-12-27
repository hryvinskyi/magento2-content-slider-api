<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\CheckResultInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\CheckSubjectInterface;

/**
 * Something a person who edits a slider is told about it
 *
 * An extension point: a module adds a check as an item of the `checks` argument of
 * `Hryvinskyi\ContentSlider\Model\Check\SliderChecks` in its global di.xml. A check warns or confirms and stops
 * nothing; what may not be saved is said by `SliderRuleInterface`.
 *
 * @api
 */
interface CheckInterface
{
    /**
     * Look at a slider
     *
     * @param CheckSubjectInterface $subject
     * @return list<CheckResultInterface> empty when there is nothing to say
     */
    public function check(CheckSubjectInterface $subject): array;
}
