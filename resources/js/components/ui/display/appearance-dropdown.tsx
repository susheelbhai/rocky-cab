import { Monitor, Moon, Sun } from 'lucide-react';
import type { HTMLAttributes } from 'react';
// Use the lightweight ButtonComponent (plain <button>) instead of the full
// Button, which pulls in button-handlers -> pop-alert -> SweetAlert2. This is a
// ghost icon trigger with no confirm/post action, so ButtonComponent is
// behaviour-identical and keeps SweetAlert2 off the guest header critical path.
import { ButtonComponent } from '@/components/ui/button/button-component';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/ui/overlay/dropdown-menu';
import { useAppearance } from '@/hooks/use-appearance';

export default function AppearanceToggleDropdown({ className = '', ...props }: HTMLAttributes<HTMLDivElement>) {
    const { appearance, updateAppearance } = useAppearance();

    const getCurrentIcon = () => {
        switch (appearance) {
            case 'dark':
                return <Moon className="h-5 w-5" />;
            case 'light':
                return <Sun className="h-5 w-5" />;
            default:
                return <Monitor className="h-5 w-5" />;
        }
    };

    return (
        <div className={className} {...props}>
            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    <ButtonComponent size="icon" className="h-9 w-9 rounded-div">
                        {getCurrentIcon()}
                        <span className="sr-only">Toggle theme</span>
                    </ButtonComponent>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuItem onClick={() => updateAppearance('light')}>
                        <span className="flex items-center gap-2">
                            <Sun className="h-5 w-5" />
                            Light
                        </span>
                    </DropdownMenuItem>
                    <DropdownMenuItem onClick={() => updateAppearance('dark')}>
                        <span className="flex items-center gap-2">
                            <Moon className="h-5 w-5" />
                            Dark
                        </span>
                    </DropdownMenuItem>
                    <DropdownMenuItem onClick={() => updateAppearance('system')}>
                        <span className="flex items-center gap-2">
                            <Monitor className="h-5 w-5" />
                            System
                        </span>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
    );
}
