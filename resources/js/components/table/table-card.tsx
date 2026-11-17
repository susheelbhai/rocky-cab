export default function TableCard({ children, className }: { children?: React.ReactNode; className?: string }) {
    return (
        <div className={`flex flex-1 flex-col gap-4 rounded-div py-4 ${className}`}>
            <div className="border-sidebar-border/70 dark:border-sidebar-border relative flex-1 overflow-hidden rounded-div border">
                <div className="">
                    <div className="overflow-x-auto">{children}</div>
                </div>
            </div>
        </div>
    );
}
