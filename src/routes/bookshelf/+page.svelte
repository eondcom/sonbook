<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { getReadings } from '$lib/api';
	import BookCard from '$lib/components/BookCard.svelte';
	import type { ReadingLog } from '$lib/api';

	let user = $derived($auth);
	let readings = $state<ReadingLog[]>([]);
	let loading = $state(true);

	$effect(() => {
		if (!user) {
			goto('/login');
		} else {
			loadReadings();
		}
	});

	async function loadReadings() {
		try {
			readings = await getReadings();
		} catch {}
		loading = false;
	}
</script>

<div class="page">
	<h1 class="page-title">
		{user?.role === 'child' ? '내 책장' : '📚 책장'}
	</h1>

	{#if loading}
		<div class="loading">
			<span class="loading-icon">📚</span>
			<p>책장을 불러오는 중...</p>
		</div>
	{:else if readings.length === 0}
		<div class="empty">
			<span class="empty-icon">📖</span>
			<p>아직 읽은 책이 없어요!</p>
			<a href="/scan" class="btn btn-primary" style="margin-top: 16px;">
				📷 첫 책을 찍어볼까?
			</a>
		</div>
	{:else}
		<div class="shelf-grid">
			{#each readings as reading}
				<BookCard
					book={{
						isbn: reading.isbn,
						title: reading.title,
						author: reading.author,
						cover_url: reading.cover_url,
						publisher: '',
					}}
					compact
				/>
			{/each}
		</div>
	{/if}
</div>

<style>
	.page-title {
		font-size: 24px;
		font-weight: 700;
		margin-bottom: 20px;
	}

	.shelf-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 12px;
	}

	.loading, .empty {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		padding: 60px 20px;
		text-align: center;
		gap: 12px;
	}

	.loading-icon, .empty-icon {
		font-size: 64px;
	}

	.loading p, .empty p {
		color: var(--color-text-light);
		font-size: 16px;
	}
</style>
