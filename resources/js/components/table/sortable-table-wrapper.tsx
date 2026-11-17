import { DndContext, closestCenter, KeyboardSensor, PointerSensor, useSensor, useSensors, type DragEndEvent } from '@dnd-kit/core';
import { SortableContext, sortableKeyboardCoordinates, verticalListSortingStrategy } from '@dnd-kit/sortable';
import { router } from '@inertiajs/react';
import { Save } from 'lucide-react';
import { type ReactNode, useCallback, useState } from 'react';

interface SortableTableWrapperProps<T extends { id: number }> {
    items: T[];
    reorderUrl: string;
    children: (sortedItems: T[], hasChanges: boolean) => ReactNode;
}

export default function SortableTableWrapper<T extends { id: number }>({
    items,
    reorderUrl,
    children,
}: SortableTableWrapperProps<T>) {
    const [sortedItems, setSortedItems] = useState<T[]>(items);
    const [hasChanges, setHasChanges] = useState(false);
    const [saving, setSaving] = useState(false);

    const sensors = useSensors(
        useSensor(PointerSensor, { activationConstraint: { distance: 5 } }),
        useSensor(KeyboardSensor, { coordinateGetter: sortableKeyboardCoordinates }),
    );

    const handleDragEnd = useCallback(
        (event: DragEndEvent) => {
            const { active, over } = event;
            if (!over || active.id === over.id) return;

            const oldIndex = sortedItems.findIndex((item) => item.id === active.id);
            const newIndex = sortedItems.findIndex((item) => item.id === over.id);

            if (oldIndex === -1 || newIndex === -1) return;

            const updated = [...sortedItems];
            const [moved] = updated.splice(oldIndex, 1);
            updated.splice(newIndex, 0, moved);

            setSortedItems(updated);
            setHasChanges(true);
        },
        [sortedItems],
    );

    const handleSave = useCallback(() => {
        setSaving(true);
        router.post(
            reorderUrl,
            { ids: sortedItems.map((item) => item.id) },
            {
                preserveScroll: true,
                onFinish: () => {
                    setSaving(false);
                    setHasChanges(false);
                },
            },
        );
    }, [sortedItems, reorderUrl]);

    return (
        <div>
            {hasChanges && (
                <div className="mb-4 flex items-center gap-3">
                    <button
                        type="button"
                        onClick={handleSave}
                        disabled={saving}
                        className="inline-flex cursor-pointer items-center gap-2 rounded-button bg-primary px-4 py-2 text-sm font-medium text-primary-foreground hover:bg-primary/90 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        <Save className="h-4 w-4" />
                        {saving ? 'Saving...' : 'Save Order'}
                    </button>
                    <span className="text-sm text-muted-foreground">You have unsaved order changes</span>
                </div>
            )}
            <DndContext sensors={sensors} collisionDetection={closestCenter} onDragEnd={handleDragEnd}>
                <SortableContext items={sortedItems.map((item) => item.id)} strategy={verticalListSortingStrategy}>
                    {children(sortedItems, hasChanges)}
                </SortableContext>
            </DndContext>
        </div>
    );
}
