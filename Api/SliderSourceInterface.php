<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api;

use Hryvinskyi\ContentProvider\Api\Data\EntityReferenceInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SliderInterface;
use Hryvinskyi\ContentSliderApi\Api\Data\SourceAnswerInterface;

/**
 * Asks the source a slider takes its items from
 *
 * @api
 */
interface SliderSourceInterface
{
    /**
     * Ask the source of a slider for its items
     *
     * A visitor gets only the fields the slider shows; for a preview every field is asked for. What a source throws is
     * not caught here: who asks knows whether a page, a row or a check goes on without the items.
     *
     * @param SliderInterface $slider
     * @param int $storeId
     * @param int $customerGroupId 0 for a guest
     * @param string $day `Y-m-d`, in the calendar of the store view
     * @param EntityReferenceInterface|null $page what the page is about on which the slider stands
     * @param bool $isPreview whether a person who edits looks at the slider, and not a visitor
     * @return SourceAnswerInterface|null null when the slider shows its own items, which the code of its source says,
     *     and otherwise when its source is not installed
     */
    public function ask(
        SliderInterface $slider,
        int $storeId,
        int $customerGroupId,
        string $day,
        ?EntityReferenceInterface $page = null,
        bool $isPreview = false
    ): ?SourceAnswerInterface;
}
