/**
 * Copyright (c) 2026. Volodymyr Hryvinskyi. All rights reserved.
 * Author: Volodymyr Hryvinskyi <volodymyr@hryvinskyi.com>
 * GitHub: https://github.com/hryvinskyi
 */

/**
 * What the preview of a slider and its editor say to each other beside the messages every storefront preview has.
 *
 * Both sides give this channel and these readers to `previewProtocol()` of the storefront preview, which builds and
 * reads the messages. Of the messages every preview has, `outline` names an item by its id. An item that is not saved
 * yet is `new:3`, the third among all items of the draft, those that are not shown included.
 */
export const PREVIEW_CHANNEL = 'hryvinskyi:content-slider-preview';

/** What the frame says, by the message's name. */
export interface SaidByTheSlider {
    /** A person pressed an item in Edit. */
    readonly itemPicked: {
        /** What the page names the item by; `''` for one without a name. */
        readonly item: string;
        /** Its place among the items that are drawn, from 1. */
        readonly position: number;
    };
    /** The page is drawn, or has grown or shrunk. */
    readonly sized: {
        /** From the top of the page to the end of what is shown, with the room under it, in pixels of the page. */
        readonly height: number;
    };
}

/** What the editor says, by the message's name. */
export interface ToldToTheSlider {
    /** Mark the item at this place among the items that are drawn, from 1, and go to it. */
    readonly showItem: { readonly position: number };
}

type Posted = Readonly<Record<string, unknown>>;
type Readers<Table> = { readonly [K in keyof Table]: (fields: Posted) => Table[K] | null };

/** A whole number of at least 1, as places and heights are; null for anything else. */
const counted = (value: unknown): number | null =>
    (typeof value === 'number' && Number.isInteger(value) && value >= 1 ? value : null);

export const fromTheFrame: Readers<SaidByTheSlider> = {
    itemPicked: (fields) => {
        const item = fields['item'];
        const position = counted(fields['position']);

        return typeof item !== 'string' || position === null ? null : { item, position };
    },
    sized: (fields) => {
        const height = counted(fields['height']);

        return height === null ? null : { height };
    },
};

export const toTheFrame: Readers<ToldToTheSlider> = {
    showItem: (fields) => {
        const position = counted(fields['position']);

        return position === null ? null : { position };
    },
};
