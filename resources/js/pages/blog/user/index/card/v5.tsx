// Blog Card v5 — Expandable item (accordion-style)
import ExpandableItem from '@/components/cards/ExpandableItem';
import { type CardComponentProps } from '../types';

export default function CardV5({ item, href, index }: CardComponentProps) {
    return <ExpandableItem item={item} href={href} index={index} />;
}
