<style>
    /* Keep static copy visually neutral while preserving selection and editing. */
    body { cursor: default; }

    :where(a[href], button, summary, label, [role="button"], [role="link"], [role="menuitem"], [role="tab"], input[type="button"], input[type="submit"], input[type="reset"], input[type="image"], input[type="file"], input[type="checkbox"], input[type="radio"], input[type="color"], input[type="range"]) {
        cursor: pointer;
    }

    :where(input:not([type="button"]):not([type="submit"]):not([type="reset"]):not([type="image"]):not([type="file"]):not([type="checkbox"]):not([type="radio"]):not([type="color"]):not([type="range"]):not([type="hidden"]), textarea, [contenteditable]:not([contenteditable="false"]), [role="textbox"]) {
        cursor: text;
    }

    :where(select) { cursor: auto; }
</style>