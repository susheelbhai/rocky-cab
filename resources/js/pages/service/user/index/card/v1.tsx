// Service Card v1 — Magazine card (image overlay with text at bottom)
import MagazineCard from '../components/MagazineCard';
import { type ServiceCardProps } from '../types';

export default function CardV1({ service, index }: ServiceCardProps) {
    return <MagazineCard service={service} isFirst={index === 0} />;
}
