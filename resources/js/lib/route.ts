import { route as ziggyRoute } from 'ziggy-js';
import type { Config, RouteName, RouteParams } from 'ziggy-js';

type ZiggyPageProps = {
    ziggy?: Config;
};

export function route<T extends RouteName>(
    name: T,
    params?: RouteParams<T>,
    absolute?: boolean,
): string {
    const page = (globalThis as unknown as { __inertia_page?: ZiggyPageProps })
        .__inertia_page;

    const ziggy = page?.ziggy;

    if (! ziggy) {
        return `/${String(name).replace(/\./g, '/')}`;
    }

    return ziggyRoute(name, params, absolute, ziggy as Config);
}