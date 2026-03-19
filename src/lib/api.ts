const API_BASE = '/api';

function getToken(): string | null {
	if (typeof localStorage === 'undefined') return null;
	return localStorage.getItem('sonbook_token');
}

async function request<T>(path: string, options: RequestInit = {}): Promise<T> {
	const token = getToken();
	const headers: Record<string, string> = {
		'Content-Type': 'application/json',
		...(options.headers as Record<string, string>),
	};
	if (token) headers['Authorization'] = `Bearer ${token}`;

	const res = await fetch(`${API_BASE}${path}`, { ...options, headers });
	const data = await res.json();

	if (!res.ok) throw new Error(data.error || '요청에 실패했습니다.');
	return data;
}

// Auth
export async function login(email: string, password: string) {
	return request<{ token: string; user: User }>('/auth/login', {
		method: 'POST',
		body: JSON.stringify({ email, password }),
	});
}

export async function loginChild(childId: number, pin: string) {
	return request<{ token: string; user: User }>('/auth/login', {
		method: 'POST',
		body: JSON.stringify({ child_id: childId, pin }),
	});
}

export async function register(name: string, email: string, password: string) {
	return request<{ token: string; user: User }>('/auth/register', {
		method: 'POST',
		body: JSON.stringify({ name, email, password }),
	});
}

// Books
export async function searchBooks(params: { isbn?: string; q?: string }) {
	const qs = new URLSearchParams(params as Record<string, string>).toString();
	return request<{ books: Book[]; source: string }>(`/books/search?${qs}`);
}

export async function createBook(book: Partial<Book>) {
	return request<{ id: number }>('/books', {
		method: 'POST',
		body: JSON.stringify(book),
	});
}

// Readings
export async function getReadings(childId?: number, page = 1) {
	const params = new URLSearchParams({ page: String(page) });
	if (childId) params.set('child_id', String(childId));
	return request<ReadingLog[]>(`/readings?${params}`);
}

export async function createReading(bookId: number, readAt?: string) {
	return request<{ id: number; message: string }>('/readings', {
		method: 'POST',
		body: JSON.stringify({ book_id: bookId, read_at: readAt || new Date().toISOString().slice(0, 10) }),
	});
}

export async function getStats(childId?: number) {
	const params = childId ? `?child_id=${childId}` : '';
	return request<Stats>(`/readings/stats${params}`);
}

// Children
export async function getChildren() {
	return request<Child[]>('/children');
}

export async function addChild(name: string, pin: string, avatar: string) {
	return request<Child>('/children', {
		method: 'POST',
		body: JSON.stringify({ name, pin, avatar }),
	});
}

// Types
export interface User {
	id: number;
	name: string;
	role: 'parent' | 'child';
}

export interface Book {
	id?: number;
	isbn: string;
	title: string;
	author: string;
	publisher: string;
	cover_url: string;
	description?: string;
}

export interface ReadingLog {
	id: number;
	read_at: string;
	photo_path: string | null;
	book_id: number;
	isbn: string;
	title: string;
	author: string;
	cover_url: string;
}

export interface Child {
	id: number;
	name: string;
	avatar: string;
}

export interface Stats {
	weekly: number;
	monthly: number;
	total: number;
	daily: { read_at: string; count: number }[];
}
