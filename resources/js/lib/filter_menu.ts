import { type NavItem } from "@/types";

const routeExists = (name: string | null): boolean => {
    if (!name) return false;
    try {
        route(name);
        return true;
    } catch {
        return false;
    }
};

export function subfeatureEnabled(path: string | undefined, tree: unknown): boolean {
    if (!path) {
        return true;
    }

    if (tree == null) {
        return true;
    }

    return Boolean(
        path.split(".").reduce<unknown>((current, key) => {
            if (current && typeof current === "object" && key in current) {
                return (current as Record<string, unknown>)[key];
            }

            return undefined;
        }, tree),
    );
}

export const filterMenuItems = (items: NavItem[], subfeatures?: unknown): NavItem[] => {
    return items
        .filter((item) => {
            if (item.routeName && !routeExists(item.routeName)) {
                return false;
            }
            if (!subfeatureEnabled(item.subfeature, subfeatures)) {
                return false;
            }
            return true;
        })
        .map((item) => {
            const routePattern = item.routeName
                ? item.routeName.replace(/\.(index|create|edit|show)$/, "")
                : null;

            const processedItem = {
                ...item,
                href: item.routeName ? route(item.routeName) : item.href,
                routePattern: routePattern,
            };
            delete processedItem.routeName;

            if (processedItem.children) {
                // First, process all children
                const filteredChildren = filterMenuItems(
                    processedItem.children as NavItem[],
                    subfeatures,
                );

                // Check which children have siblings (same route pattern)
                const patternCounts = new Map<string, number>();
                filteredChildren.forEach((child: NavItem & { routePattern?: string }) => {
                    if (child.routePattern) {
                        patternCounts.set(
                            child.routePattern,
                            (patternCounts.get(child.routePattern) || 0) + 1
                        );
                    }
                });

                // Mark children that have siblings
                const childrenWithSiblingFlags = filteredChildren.map(
                    (child: NavItem & { routePattern?: string }) => {
                        const hasSiblingRoutes =
                            child.routePattern &&
                            (patternCounts.get(child.routePattern) || 0) > 1;
                        return { ...child, hasSiblingRoutes };
                    }
                );

                // Only include parent if it has visible children or its own href
                if (
                    childrenWithSiblingFlags.length === 0 &&
                    !processedItem.href
                ) {
                    return null;
                }
                return { ...processedItem, children: childrenWithSiblingFlags };
            }
            return processedItem;
        })
        .filter((item): item is NavItem => item !== null);
};

export const filterMenuBySubfeature = (items: NavItem[], subfeatures?: unknown): NavItem[] => {
    return items
        .filter((item) => subfeatureEnabled(item.subfeature, subfeatures))
        .map((item) => {
            if (!item.children) {
                return item;
            }

            const children = filterMenuBySubfeature(item.children as NavItem[], subfeatures);

            if (children.length === 0 && !item.href) {
                return null;
            }

            return { ...item, children };
        })
        .filter((item): item is NavItem => item !== null);
};

