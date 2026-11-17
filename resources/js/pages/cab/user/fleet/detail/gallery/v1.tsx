// Fleet detail gallery v1 — main image with thumbnail strip
import { useState } from 'react';
import { type GalleryComponentProps } from '../components/types';

export default function GalleryV1({ name, images }: GalleryComponentProps) {
    const [active, setActive] = useState(0);

    if (images.length === 0) {
        return null;
    }

    return (
        <div>
            <div className="aspect-video overflow-hidden rounded-div bg-muted">
                <img src={images[active]} alt={name} className="h-full w-full object-cover" />
            </div>
            {images.length > 1 && (
                <div className="mt-3 grid grid-cols-4 gap-3">
                    {images.map((src, index) => (
                        <button
                            key={src}
                            type="button"
                            onClick={() => setActive(index)}
                            className={`cursor-pointer overflow-hidden rounded-div border-2 ${index === active ? 'border-primary' : 'border-border'}`}
                        >
                            <img src={src} alt={`${name} ${index + 1}`} className="aspect-video h-full w-full object-cover" />
                        </button>
                    ))}
                </div>
            )}
        </div>
    );
}
