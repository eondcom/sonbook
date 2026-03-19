<script lang="ts">
	import type { Book } from '$lib/api';

	interface Props {
		book: Book;
		onClick?: () => void;
		compact?: boolean;
	}

	let { book, onClick, compact = false }: Props = $props();
</script>

<button class="book-card" class:compact onclick={onClick}>
	<div class="cover">
		{#if book.cover_url}
			<img src={book.cover_url} alt={book.title} />
		{:else}
			<div class="no-cover">
				<span>📖</span>
			</div>
		{/if}
	</div>
	{#if !compact}
		<div class="info">
			<h3 class="title">{book.title}</h3>
			<p class="author">{book.author}</p>
		</div>
	{/if}
</button>

<style>
	.book-card {
		display: flex;
		gap: 12px;
		padding: 12px;
		background: white;
		border-radius: 16px;
		box-shadow: 0 2px 12px rgba(0,0,0,0.06);
		text-align: left;
		width: 100%;
		transition: transform 0.15s;
	}

	.book-card:active {
		transform: scale(0.98);
	}

	.book-card.compact {
		flex-direction: column;
		align-items: center;
		padding: 8px;
		gap: 8px;
		width: auto;
	}

	.cover {
		flex-shrink: 0;
		width: 60px;
		height: 80px;
		border-radius: 8px;
		overflow: hidden;
		background: #F0F0F0;
	}

	.compact .cover {
		width: 80px;
		height: 110px;
	}

	.cover img {
		width: 100%;
		height: 100%;
		object-fit: cover;
	}

	.no-cover {
		width: 100%;
		height: 100%;
		display: flex;
		align-items: center;
		justify-content: center;
		font-size: 28px;
		background: linear-gradient(135deg, #FFE66D, #FF6B35);
	}

	.info {
		flex: 1;
		min-width: 0;
	}

	.title {
		font-size: 15px;
		font-weight: 600;
		line-height: 1.3;
		display: -webkit-box;
		-webkit-line-clamp: 2;
		-webkit-box-orient: vertical;
		overflow: hidden;
	}

	.author {
		font-size: 13px;
		color: #636E72;
		margin-top: 4px;
	}

	.compact .title {
		font-size: 12px;
		text-align: center;
	}
</style>
