// Blog Card v1 — Content card (vertical image + text)
import ContentCard from '@/components/cards/ContentCard';
import { type CardComponentProps } from '../types';

export default function CardV1({ item, href }: CardComponentProps) {
    return <ContentCard item={item} href={href} />;
}
