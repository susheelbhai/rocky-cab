import { router } from '@inertiajs/react';
import { useState } from 'react';
import SearchInput from '@/components/table/search-input';

export default function RouteSearchForm({ initialTerm }: { initialTerm: string }) {
    const [term, setTerm] = useState(initialTerm);

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        router.get(route('cab.routes.index'), term ? { q: term } : {}, { preserveScroll: true });
    };

    return (
        <form onSubmit={submit} className="mb-8">
            <SearchInput value={term} onChange={setTerm} placeholder="Search by city or route" />
        </form>
    );
}
