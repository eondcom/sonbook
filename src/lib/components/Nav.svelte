<script lang="ts">
	import { page } from '$app/state';
	import { auth } from '$lib/stores/auth';

	let user = $derived($auth);
	let currentPath = $derived(page.url.pathname);

	const childNav = [
		{ href: '/', icon: '📷', label: '찍기' },
		{ href: '/bookshelf', icon: '📚', label: '내 책장' },
	];

	const parentNav = [
		{ href: '/', icon: '🏠', label: '홈' },
		{ href: '/scan', icon: '📷', label: '찍기' },
		{ href: '/bookshelf', icon: '📚', label: '책장' },
		{ href: '/parent', icon: '📊', label: '통계' },
	];

	let navItems = $derived(user?.role === 'child' ? childNav : parentNav);
</script>

{#if user}
<nav class="bottom-nav">
	{#each navItems as item}
		<a
			href={item.href}
			class="nav-item"
			class:active={currentPath === item.href}
		>
			<span class="icon">{item.icon}</span>
			<span>{item.label}</span>
		</a>
	{/each}
</nav>
{/if}
