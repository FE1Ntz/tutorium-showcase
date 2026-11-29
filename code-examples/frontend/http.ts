import type { ApiError } from '../types';

const csrf = (): string => document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? '';

export async function request<TResponse>(url: string, options: RequestInit = {}): Promise<TResponse> {
    const response = await fetch(url, {
        headers: {
            Accept: 'application/json',
            ...(options.body instanceof FormData ? {} : { 'Content-Type': 'application/json' }),
            'X-CSRF-TOKEN': csrf(),
            'Accept-Language': document.documentElement.lang || 'uk',
            ...(options.headers ?? {}),
        },
        credentials: 'same-origin',
        ...options,
    });

    const data = await response.json().catch(() => ({}));

    if (!response.ok) {
        const error = new Error(data.message || 'Request failed.') as ApiError;
        error.status = response.status;
        error.errors = data.errors ?? {};
        throw error;
    }

    return data as TResponse;
}
