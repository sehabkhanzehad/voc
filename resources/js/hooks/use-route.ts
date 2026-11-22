import { usePage } from '@inertiajs/react';
import { route as ziggyRoute } from 'ziggy-js';
import type { Config, RouteParams, RouteName } from 'ziggy-js';

type PageProps = {
    ziggy?: Config;
};

export function useRoute() {
    const { ziggy } = usePage<PageProps>().props;

    return <T extends RouteName>(
        name: T,
        params?: RouteParams<T>,
        absolute?: boolean,
    ): string => {
        if (! ziggy) {
            return '/';
        }

        return ziggyRoute(name, params, absolute, ziggy);
    };
}