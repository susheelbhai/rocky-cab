import type { InputDivProps } from '../container/input-types';
import InputAsyncSelect from './input-async-select';
import InputSelect from './input-select';

/**
 * Renders a plain select or an async searchable select depending on the
 * `source` payload built by `App\Support\InputSelectSource` on the backend.
 * Async mode is used only when the backend decided the dataset is too large
 * to ship inline (i.e. it returned a `searchUrl`).
 */
export default function InputSelectSource(props: InputDivProps) {
    const { source, options, initialOption, ...rest } = props;
    const searchUrl = source?.searchUrl?.trim() ?? '';

    if (searchUrl !== '') {
        const selected = initialOption ?? source?.selectedOption ?? undefined;

        return (
            <InputAsyncSelect
                {...rest}
                type="async-select"
                fetchUrl={searchUrl}
                initialOption={selected ?? undefined}
            />
        );
    }

    return (
        <InputSelect
            {...rest}
            type="select"
            options={options ?? source?.options ?? []}
        />
    );
}
