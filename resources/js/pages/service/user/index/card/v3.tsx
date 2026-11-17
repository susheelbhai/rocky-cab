// Service Card v3 — Numbered list item
import NumberedListItem from '../components/NumberedListItem';
import { type ServiceCardProps } from '../types';

export default function CardV3({ service, index }: ServiceCardProps) {
    return <NumberedListItem service={service} index={index} />;
}
