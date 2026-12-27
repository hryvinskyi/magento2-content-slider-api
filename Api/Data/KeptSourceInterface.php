<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

use Hryvinskyi\ContentProvider\Api\FieldMappingInterface;

/**
 * What a slider keeps for one source: its settings, and which of its fields fills which field of an item
 *
 * @api
 */
interface KeptSourceInterface extends KeptSettingsInterface
{
    /**
     * Get the mapping a person chose
     *
     * @return FieldMappingInterface|null null when the source's usual mapping holds
     */
    public function getMapping(): ?FieldMappingInterface;

    /**
     * Get the source with other settings
     *
     * @param array<string,mixed> $values these replace the ones of the same code
     * @return static
     */
    public function withValues(array $values): static;
}
