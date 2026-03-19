import { writable } from 'svelte/store';
import type { User } from '$lib/api';

function createAuthStore() {
	const { subscribe, set } = writable<User | null>(null);

	return {
		subscribe,
		init() {
			if (typeof localStorage === 'undefined') return;
			const token = localStorage.getItem('sonbook_token');
			if (!token) return;

			try {
				const parts = token.split('.');
				const payload = JSON.parse(atob(parts[1]));
				if (payload.exp < Date.now() / 1000) {
					localStorage.removeItem('sonbook_token');
					return;
				}
				set({ id: payload.id, name: payload.name, role: payload.role });
			} catch {
				localStorage.removeItem('sonbook_token');
			}
		},
		login(token: string, user: User) {
			localStorage.setItem('sonbook_token', token);
			set(user);
		},
		logout() {
			localStorage.removeItem('sonbook_token');
			set(null);
		},
	};
}

export const auth = createAuthStore();
