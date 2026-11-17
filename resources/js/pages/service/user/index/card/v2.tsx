// Service Card v2 — Zigzag row (alternating image/text)
import ZigzagRow from '../components/ZigzagRow';
import { type ServiceCardProps } from '../types';

export default function CardV2({ service, index }: ServiceCardProps) {
    return <ZigzagRow service={service} index={index} />;
}
