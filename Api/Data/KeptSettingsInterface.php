<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The settings a slider keeps for one type or one source
 *
 * They are the values as they were given, not read against any description: the module that describes them may not be
 * installed now. Whoever uses them reads them with `SettingReaderInterface` of the module of form elements.
 *
 * @api
 */
interface KeptSettingsInterface
{
    /**
     * Get the code of the type or the source
     *
     * @return string
     */
    public function getCode(): string;

    /**
     * Get the values by the codes of the settings
     *
     * @return array<string,mixed>
     */
    public function getValues(): array;

    /**
     * Get the values as the JSON object they were given as
     *
     * @return string
     */
    public function getJson(): string;
}
