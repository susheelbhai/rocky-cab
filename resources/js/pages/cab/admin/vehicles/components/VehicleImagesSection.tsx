import type { VehicleDetail } from './types';

export default function VehicleImagesSection({ data }: { data: VehicleDetail }) {
    return (
        <div className="mt-6 rounded-div border border-border bg-card p-6">
            <div className="mb-3 font-medium text-foreground">Images</div>
            <div className="flex flex-wrap gap-3">
                <img src={data.display_img} alt="" className="h-24 rounded-div object-cover" />
                {data.gallery_images.map((src) => (
                    <img key={src} src={src} alt="" className="h-24 rounded-div object-cover" />
                ))}
            </div>
        </div>
    );
}
