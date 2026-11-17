// Blog Card v3 — Masonry card (varied heights)
import MasonryCard from '@/components/cards/MasonryCard';
import { type CardComponentProps } from '../types';

export default function CardV3({ item, href, index }: CardComponentProps) {
    return <MasonryCard item={item} href={href} index={index} />;
}
