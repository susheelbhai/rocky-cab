// Service Card v5 — Expandable item (accordion-style)
import ExpandableItem from '@/components/cards/ExpandableItem';
import { type ServiceCardProps } from '../types';

export default function CardV5({ service, index }: ServiceCardProps) {
    return <ExpandableItem item={{ id: service.id, title: service.title, slug: service.slug, short_description: service.short_description, display_img: service.display_img }} href={route('serviceDetail', service.slug)} index={index} />;
}
