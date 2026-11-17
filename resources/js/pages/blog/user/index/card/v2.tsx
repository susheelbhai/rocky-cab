// Blog Card v2 — List card (horizontal image + text)
import ListCard from '@/components/cards/ListCard';
import { type CardComponentProps } from '../types';

export default function CardV2({ item, href }: CardComponentProps) {
    return <ListCard item={item} href={href} />;
}
