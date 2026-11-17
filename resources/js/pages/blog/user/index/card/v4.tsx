// Blog Card v4 — Row card (compact horizontal with accent bar)
import RowCard from '@/components/cards/RowCard';
import { type CardComponentProps } from '../types';

export default function CardV4({ item, href }: CardComponentProps) {
    return <RowCard item={item} href={href} />;
}
