import { useFormHandler } from '@/lib/use-form-handler';
import { cn } from '@/lib/utils';

type NewsletterForm = {
    email: string;
};

export function ComingSoonNotifyForm({
    url,
    placeholder,
    buttonLabel,
    className,
}: {
    url: string;
    placeholder: string;
    buttonLabel: string;
    className?: string;
}) {
    const { submit, inputDivData, processing } = useFormHandler<NewsletterForm>({
        url,
        initialValues: {
            email: '',
        },
        method: 'POST',
    });

    const { data, setData, errors } = inputDivData;
    const emailError = errors.email?.[0];

    return (
        <div className={cn('mx-auto w-full max-w-lg', className)}>
            <form
                onSubmit={submit}
                className="rounded-div flex flex-col gap-2 border border-white/12 bg-white/5 p-2 backdrop-blur-md sm:flex-row sm:gap-0"
            >
                <input
                    type="email"
                    name="email"
                    required
                    value={data.email}
                    onChange={(event) => setData('email', event.target.value)}
                    placeholder={placeholder}
                    className="min-w-0 flex-1 bg-transparent px-4 py-3.5 text-center text-[15px] text-foreground outline-none placeholder:text-muted-foreground sm:text-left"
                />
                <button
                    type="submit"
                    disabled={processing}
                    className="cursor-pointer rounded-button bg-white px-6 py-3.5 text-sm font-bold text-dark transition hover:-translate-y-0.5 hover:shadow-lg disabled:cursor-not-allowed disabled:opacity-60"
                >
                    {buttonLabel}
                </button>
            </form>
            {emailError && <span className="mt-2 block text-sm text-destructive">{emailError}</span>}
        </div>
    );
}
