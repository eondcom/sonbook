<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { searchBooks, createBook, createReading } from '$lib/api';
	import BarcodeScanner from '$lib/components/BarcodeScanner.svelte';
	import BookCard from '$lib/components/BookCard.svelte';
	import type { Book } from '$lib/api';

	let user = $derived($auth);

	type Step = 'scan' | 'search' | 'result' | 'done';
	let step = $state<Step>('scan');
	let scanning = $state(true);
	let searchQuery = $state('');
	let books = $state<Book[]>([]);
	let selectedBook = $state<Book | null>(null);
	let loading = $state(false);
	let error = $state('');
	let message = $state('');

	$effect(() => {
		if (!user) goto('/login');
	});

	async function handleScan(isbn: string) {
		scanning = false;
		loading = true;
		error = '';
		try {
			const res = await searchBooks({ isbn });
			books = res.books;
			step = books.length > 0 ? 'result' : 'search';
			if (books.length === 0) error = '바코드로 책을 찾지 못했어요. 제목으로 검색해보세요.';
		} catch (e: any) {
			error = e.message;
			step = 'search';
		} finally {
			loading = false;
		}
	}

	async function handleSearch() {
		if (!searchQuery.trim()) return;
		loading = true;
		error = '';
		try {
			const res = await searchBooks({ q: searchQuery });
			books = res.books;
			step = 'result';
			if (books.length === 0) error = '검색 결과가 없어요.';
		} catch (e: any) {
			error = e.message;
		} finally {
			loading = false;
		}
	}

	async function handleSelectBook(book: Book) {
		selectedBook = book;
		loading = true;
		try {
			// 책 DB 등록
			const bookRes = await createBook(book);
			// 독서 기록 추가
			const readRes = await createReading(bookRes.id);
			message = readRes.message;
			step = 'done';
		} catch (e: any) {
			error = e.message;
		} finally {
			loading = false;
		}
	}

	function reset() {
		step = 'scan';
		scanning = true;
		searchQuery = '';
		books = [];
		selectedBook = null;
		error = '';
		message = '';
	}
</script>

<div class="page">
	{#if step === 'scan'}
		<div class="scan-header">
			<h1>{user?.role === 'child' ? '책을 찍어봐!' : '바코드를 찍어주세요'}</h1>
		</div>

		{#if scanning}
			<BarcodeScanner onScan={handleScan} onError={(e) => { error = e; step = 'search'; }} />
		{/if}

		<button class="btn btn-secondary" style="width: 100%; margin-top: 16px;" onclick={() => { scanning = false; step = 'search'; }}>
			직접 검색하기
		</button>

		{#if error}
			<p class="error-msg">{error}</p>
		{/if}

	{:else if step === 'search'}
		<div class="scan-header">
			<h1>책 검색</h1>
		</div>

		<form class="search-form" onsubmit={(e) => { e.preventDefault(); handleSearch(); }}>
			<input class="input" type="text" placeholder="책 제목을 입력하세요" bind:value={searchQuery} autofocus />
			<button class="btn btn-primary" type="submit" disabled={loading}>
				{loading ? '검색 중...' : '검색'}
			</button>
		</form>

		{#if error}
			<p class="error-msg">{error}</p>
		{/if}

		{#if books.length > 0}
			<div class="book-list">
				{#each books as book}
					<BookCard {book} onClick={() => handleSelectBook(book)} />
				{/each}
			</div>
		{/if}

		<button class="text-btn" onclick={reset}>바코드 다시 찍기</button>

	{:else if step === 'result'}
		<div class="scan-header">
			<h1>이 책이 맞나요?</h1>
		</div>

		<div class="book-list">
			{#each books as book}
				<BookCard {book} onClick={() => handleSelectBook(book)} />
			{/each}
		</div>

		{#if loading}
			<p class="loading-text">기록 저장 중...</p>
		{/if}

		<button class="text-btn" onclick={() => { step = 'search'; }}>다른 책 검색하기</button>

	{:else if step === 'done'}
		<div class="done-screen">
			<div class="done-animation">🎉</div>
			<h1>잘했어요!</h1>
			{#if selectedBook}
				<p class="done-title">"{selectedBook.title}"</p>
			{/if}
			<p class="done-message">{message || '독서 기록이 저장되었어요!'}</p>

			<div class="done-actions">
				<button class="btn btn-primary btn-large" onclick={reset}>
					📷 또 찍기
				</button>
				<a href="/bookshelf" class="btn btn-secondary" style="width: 100%;">
					📚 내 책장 보기
				</a>
			</div>
		</div>
	{/if}
</div>

<style>
	.scan-header {
		text-align: center;
		margin-bottom: 20px;
	}

	.scan-header h1 {
		font-size: 24px;
		font-weight: 700;
	}

	.search-form {
		display: flex;
		gap: 8px;
		margin-bottom: 16px;
	}

	.search-form .input { flex: 1; }

	.book-list {
		display: flex;
		flex-direction: column;
		gap: 8px;
		margin: 16px 0;
	}

	.error-msg {
		text-align: center;
		color: var(--color-danger);
		margin: 12px 0;
		font-size: 14px;
	}

	.loading-text {
		text-align: center;
		color: var(--color-text-light);
		margin: 12px 0;
	}

	.text-btn {
		display: block;
		margin: 16px auto;
		background: none;
		color: var(--color-text-light);
		font-size: 14px;
		text-decoration: underline;
	}

	.done-screen {
		display: flex;
		flex-direction: column;
		align-items: center;
		text-align: center;
		padding-top: 40px;
		gap: 12px;
	}

	.done-animation {
		font-size: 80px;
		animation: bounce 0.6s ease;
	}

	@keyframes bounce {
		0% { transform: scale(0); }
		50% { transform: scale(1.2); }
		100% { transform: scale(1); }
	}

	.done-screen h1 {
		font-size: 28px;
		font-weight: 800;
		color: var(--color-primary);
	}

	.done-title {
		font-size: 18px;
		font-weight: 600;
		color: var(--color-text);
	}

	.done-message {
		color: var(--color-text-light);
		font-size: 15px;
	}

	.done-actions {
		width: 100%;
		display: flex;
		flex-direction: column;
		gap: 12px;
		margin-top: 24px;
	}
</style>
