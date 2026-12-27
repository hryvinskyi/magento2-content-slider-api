<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentSliderApi\Api\Data\ProblemInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;

/**
 * Something that has to be so for a slider to be saved
 *
 * An extension point: a module adds a rule as an item of the `rules` argument of
 * `Hryvinskyi\ContentSlider\Model\Rule\SliderRules` in its global di.xml. A save asks all of them and gives a person
 * all the problems at once. A rule about something that is not installed finds no problem in it.
 *
 * @api
 */
interface SliderRuleInterface
{
    /**
     * Get what is wrong
     *
     * @param SliderInterface $slider as it would be saved
     * @param SliderInterface|null $stored as the shop has it; null for a new one
     * @return list<ProblemInterface>
     */
    public function check(SliderInterface $slider, ?SliderInterface $stored): array;
}
