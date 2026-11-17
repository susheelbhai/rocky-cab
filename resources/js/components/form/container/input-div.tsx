import { lazy, Suspense } from 'react';

// --- Lightweight, commonly-used inputs: kept static so simple forms (e.g. the
// public contact/appointment form) render instantly with no async chunk. ---
import InputCheckbox from '../input/input-checkbox';
import InputDefault from '../input/input-default';
import InputHidden from '../input/input-hidden';
import InputMultiCheckbox from '../input/input-multi-checkbox';
import InputRadio from '../input/input-radio';
import InputSelect from '../input/input-select';
import InputSwitch from '../input/input-switch';
import InputText from '../input/input-text';
import InputTextarea from '../input/input-textarea';

// --- Heavy / rarely-used inputs: lazy-loaded so their dependencies
// (rich-text editor, QR scanner, date-fns/react-day-picker, react-select, media
// uploaders, etc.) are code-split into their own chunks and only downloaded on
// pages that actually render that field type. ---
const InputAsyncSelect = lazy(() => import('../input/input-async-select'));
const InputClockTimePicker = lazy(() => import('../input/input-clock-time-picker'));
const InputColor = lazy(() => import('../input/input-color'));
const InputDate = lazy(() => import('../input/input-date'));
const InputDatePicker = lazy(() => import('../input/input-date-picker'));
const InputDateRangePicker = lazy(() => import('../input/input-date-range-picker'));
const InputDateRangePickerExpended = lazy(() => import('../input/input-date-range-picker-expended'));
const InputDateTimePicker = lazy(() => import('../input/input-datetime-picker'));
const InputEditor = lazy(() => import('../input/input-editor'));
const InputFile = lazy(() => import('../input/input-file'));
const InputMultiFile = lazy(() => import('../input/input-file-multiple'));
const InputIcon = lazy(() => import('../input/input-icon'));
const InputImage = lazy(() => import('../input/input-image'));
const InputMultiImage = lazy(() => import('../input/input-image-multiple'));
const InputMultiSelect = lazy(() => import('../input/input-multi-select'));
const InputSelectSource = lazy(() => import('../input/input-select-source'));
const InputQr = lazy(() => import('../input/input-qr'));
const InputRecaptcha = lazy(() => import('../input/input-recaptcha'));
const InputQrSerial = lazy(() => import('../input/input-qr-serial'));
const InputStarRating = lazy(() => import('../input/input-star-rating'));
const InputTags = lazy(() => import('../input/input-tags'));
const InputTimePicker = lazy(() => import('../input/input-time-picker'));
const InputMultiVideo = lazy(() => import('../input/input-video-multiple'));

import type { InputDivProps } from './input-types';

export function InputDiv(props: InputDivProps) {
    const { type } = props;

    const rendered = (() => {
        switch (type) {
            case 'text':
            case 'email':
            case 'password':
            case 'tel':
            case 'number':
            case 'url':
                return <InputText {...props} />;

            case 'hidden':
                return <InputHidden {...props} />;

            case 'editor':
                return <InputEditor {...props} />;

            case 'textarea':
                return <InputTextarea {...props} />;

            case 'date':
            case 'datetime-local':
                return <InputDate {...props} />;

            case 'date-picker':
                return <InputDatePicker {...props} />;

            case 'date-range-picker':
                return <InputDateRangePicker {...props} />;

            case 'date-range-picker-expended':
                return <InputDateRangePickerExpended {...props} />;

            case 'time-picker':
                return <InputTimePicker {...props} />;

            case 'clock-time-picker':
                return <InputClockTimePicker {...props} />;

            case 'date-time-picker':
                return <InputDateTimePicker {...props} />;

            case 'radio':
                return <InputRadio {...props} />;

            case 'select':
                return <InputSelect {...props} />;

            case 'multiselect':
                return <InputMultiSelect {...props} />;

            case 'async-select':
                return <InputAsyncSelect {...props} />;

            case 'select-source':
                return <InputSelectSource {...props} />;

            case 'checkbox':
                return <InputCheckbox {...props} />;

            case 'multicheckbox':
                return <InputMultiCheckbox {...props} />;

            case 'image':
                return <InputImage {...props} />;

            case 'images':
                return <InputMultiImage {...props} />;

            case 'file':
                return <InputFile {...props} />;

            case 'files':
                return <InputMultiFile {...props} />;

            case 'switch':
                return <InputSwitch {...props} />;

            case 'tags':
                return <InputTags {...props} />;

            case 'icon':
                return <InputIcon {...props} />;

            case 'qr':
                return <InputQr {...props} />;

            case 'qrSerial':
                return <InputQrSerial {...props} />;

            case 'star':
                return <InputStarRating {...props} />;

            case 'videos':
                return <InputMultiVideo {...props} />;

            case 'color':
                return <InputColor {...props} />;
            case 'recaptcha':
                return <InputRecaptcha {...props} />;

            default:
                return <InputDefault {...props} />;
        }
    })();

    return <Suspense fallback={null}>{rendered}</Suspense>;
}

export default InputDiv;
