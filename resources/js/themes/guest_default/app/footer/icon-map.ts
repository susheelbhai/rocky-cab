import type React from 'react';
import {
    FaFacebookF,
    FaInstagram,
    FaLinkedinIn,
    FaXTwitter,
    FaYoutube,
} from 'react-icons/fa6';

export const iconMap: Record<string, React.ComponentType<{ className?: string }>> = {
    'fa-facebook-f': FaFacebookF,
    'fa-x-twitter': FaXTwitter,
    'fa-linkedin-in': FaLinkedinIn,
    'fa-instagram': FaInstagram,
    'fa-youtube': FaYoutube,
};
