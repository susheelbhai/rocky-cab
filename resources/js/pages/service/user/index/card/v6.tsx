// Service Card v6 — Bento card (image bg with overlay text)
import BentoCard from '../components/BentoCard';
import { type ServiceCardProps } from '../types';

export default function CardV6({ service, index }: ServiceCardProps) {
    return <BentoCard service={service} index={index} isLarge={index === 0 || index % 4 === 0} />;
}
