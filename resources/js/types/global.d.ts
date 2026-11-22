import type { Auth } from '@/types/auth';
import type { LearningProfile } from '@/types/vocabulary';
import type { Config } from 'ziggy-js';

declare module 'react' {
    interface InputHTMLAttributes<T> {
        passwordrules?: string;
    }
}

declare module '@inertiajs/core' {
    export interface InertiaConfig {
        sharedPageProps: {
            name: string;
            auth: Auth;
            learningProfile: LearningProfile | null;
            sidebarOpen: boolean;
            ziggy?: Config;
            [key: string]: unknown;
        };
    }
}
