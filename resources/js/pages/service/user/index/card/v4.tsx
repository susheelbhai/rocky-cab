// Service Card v4 — Row card (compact horizontal with accent bar)
import RowCard from '@/components/cards/RowCard';
import { type ServiceCardProps } from '../types';

export default function CardV4({ service }: ServiceCardProps) {
    return <RowCard item={{ id: service.id, title: service.title, slug: service.slug, short_description: service.short_description, display_img: service.display_img }} href={route('serviceDetail', service.slug)} />;
}
