<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { getStats, getChildren } from '$lib/api';
	import type { Stats, Child } from '$lib/api';

	let user = $derived($auth);
	let stats = $state<Stats | null>(null);
	let childrenList = $state<Child[]>([]);

	$effect(() => {
		if (user === null) {
			goto('/login');
		} else if (user.role === 'child') {
			goto('/scan');
		} else {
			loadData();
		}
	});

	async function loadData() {
		try {
			[stats, childrenList] = await Promise.all([getStats(), getChildren()]);
		} catch {}
	}
</script>

{#if user?.role === 'parent'}
<div class="page">
	<header class="header">
		<h1 class="greeting">안녕하세요, {user.name}님!</h1>
		<button class="logout-btn" onclick={() => { auth.logout(); goto('/login'); }}>로그아웃</button>
	</header>

	{#if stats}
	<section class="stats-grid">
		<div class="stat-card">
			<span class="stat-icon">📅</span>
			<span class="stat-number">{stats.weekly}</span>
			<span class="stat-label">이번 주</span>
		</div>
		<div class="stat-card">
			<span class="stat-icon">📆</span>
			<span class="stat-number">{stats.monthly}</span>
			<span class="stat-label">이번 달</span>
		</div>
		<div class="stat-card">
			<span class="stat-icon">🏆</span>
			<span class="stat-number">{stats.total}</span>
			<span class="stat-label">전체</span>
		</div>
	</section>
	{/if}

	{#if childrenList.length > 0}
	<section class="children-section">
		<h2>우리 아이들</h2>
		<div class="children-list">
			{#each childrenList as child}
				<a href="/parent?child={child.id}" class="child-card card">
					<span class="child-avatar">
						{#if child.avatar === 'bear'}🐻
						{:else if child.avatar === 'rabbit'}🐰
						{:else if child.avatar === 'cat'}🐱
						{:else if child.avatar === 'dog'}🐶
						{:else}🦊{/if}
					</span>
					<span class="child-name">{child.name}</span>
				</a>
			{/each}
		</div>
	</section>
	{/if}

	<section class="actions">
		<a href="/scan" class="btn btn-primary btn-large scan-btn">
			📷 책 찍기
		</a>
		<a href="/parent/children" class="btn btn-secondary" style="margin-top: 12px; width: 100%;">
			아이 관리
		</a>
	</section>
</div>
{/if}

<style>
	.header {
		display: flex;
		justify-content: space-between;
		align-items: center;
		margin-bottom: 24px;
	}

	.greeting {
		font-size: 22px;
		font-weight: 700;
	}

	.logout-btn {
		background: none;
		color: var(--color-text-light);
		font-size: 14px;
		padding: 8px;
	}

	.stats-grid {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 12px;
		margin-bottom: 24px;
	}

	.stat-card {
		background: white;
		border-radius: var(--radius);
		padding: 16px 12px;
		text-align: center;
		display: flex;
		flex-direction: column;
		gap: 4px;
		box-shadow: var(--shadow);
	}

	.stat-icon { font-size: 28px; }

	.stat-number {
		font-size: 32px;
		font-weight: 800;
		color: var(--color-primary);
	}

	.stat-label {
		font-size: 13px;
		color: var(--color-text-light);
	}

	.children-section { margin-bottom: 24px; }
	.children-section h2 { font-size: 18px; margin-bottom: 12px; }

	.children-list {
		display: flex;
		gap: 12px;
		overflow-x: auto;
	}

	.child-card {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 8px;
		padding: 16px 24px;
		min-width: 100px;
	}

	.child-avatar { font-size: 40px; }
	.child-name { font-size: 15px; font-weight: 600; }

	.actions {
		display: flex;
		flex-direction: column;
		align-items: center;
		margin-top: 12px;
	}

	.scan-btn {
		width: 100%;
		font-size: 22px;
		padding: 24px;
	}
</style>
