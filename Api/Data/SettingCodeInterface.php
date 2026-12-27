<?php
/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

declare(strict_types=1);

namespace Hryvinskyi\ContentSliderApi\Api\Data;

/**
 * The codes of the settings the types of the module describe
 *
 * A type of another module may use them for settings that mean the same, and has codes of its own for the rest.
 *
 * @api
 */
interface SettingCodeInterface
{
    /** `inside`, `outside` or `none` */
    public const ARROWS = 'arrows';
    public const ARROWS_ON_HOVER = 'arrows_on_hover';
    /** `dots`, `thumbs`, `count`, `bar` or `none`, as far as the type has them */
    public const NAVIGATION = 'navigation';
    /** `slide` or `fade` */
    public const EFFECT = 'effect';
    public const SLOW_ZOOM = 'slow_zoom';
    public const LOOP = 'loop';
    public const AUTOPLAY = 'autoplay';
    public const SECONDS = 'seconds';
    public const PAUSE = 'pause';
    /** A number for each screen, with parts */
    public const COLUMNS = 'columns';
    /** `none`, `small`, `medium` or `large` */
    public const GAP = 'gap';
    /** `one` or `page` */
    public const STEP = 'step';
    public const FILTER = 'filter';
    /** `left`, `right`, `above` or `below` */
    public const SIDE = 'side';
    /** `50`, `60` or `70`: the part of the width the picture takes, in percent */
    public const SHARE = 'share';
    /** `none`, `cream` or `dark` */
    public const PANEL = 'panel';

    /** The shape of the picture for each screen, such as `16:9` */
    public const RATIO = 'ratio';
    /** A value of `Shade` */
    public const SHADE = 'shade';
    public const SHADE_STRENGTH = 'shade_strength';
    /** `shop` or `own` */
    public const SCREENS = 'screens';
    public const TABLET_FROM = 'tablet_from';
    public const DESKTOP_FROM = 'desktop_from';

    public const POSITION = 'position';
    /** `under` or `over` */
    public const PHONE_TEXT = 'phone_text';
    /** A value of `TextColour` */
    public const TEXT_COLOUR = 'text_colour';
    /** `narrow` or `wide` */
    public const TEXT_WIDTH = 'text_width';
    /** `own` or `theme` */
    public const CARD = 'card';
    /** `under` or `over` */
    public const TEXT_PLACE = 'text_place';
    public const SHOW_TITLE = 'show_title';
    /** `small`, `medium` or `large` */
    public const TITLE_SIZE = 'title_size';
    public const SHOW_TEXT = 'show_text';
    public const SHOW_BADGE = 'show_badge';
    public const SHOW_BUTTON = 'show_button';
    /** `filled`, `line` or `text` */
    public const BUTTON_STYLE = 'button_style';
    public const WHOLE_LINK = 'whole_link';

    /** `full` or `content` */
    public const WIDTH = 'width';
    /** `1`, `2` or `0`: how many items are loaded at once */
    public const LOAD_FIRST = 'load_first';
    /** `shop`, or the code of an engine */
    public const ENGINE = 'engine';

    /** The value of `ENGINE` that follows the shop */
    public const ENGINE_SHOP = 'shop';

    /**
     * Settings every type has in its tab, and a slider keeps for itself, whatever its type is
     *
     * They are members of the slider's document under the same names. The settings kept for a type do not have them.
     */
    public const OF_THE_SLIDER = ['heading', 'label', 'css_class', 'css'];
}
