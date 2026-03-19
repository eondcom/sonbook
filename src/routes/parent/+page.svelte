<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { page } from '$app/state';
	import { getStats, getReadings, getChildren } from '$lib/api';
	import type { Stats, ReadingLog, Child } from '$lib/api';

	let user = $derived($auth);
	let childId = $derived(Number(page.url.searchParams.get('child')) || undefined);
	let stats = $state<Stats | null>(null);
	let readings = $state<ReadingLog[]>([]);
	let childrenList = $state<Child[]>([]);
	let selectedChild = $derived(childrenList.find(c => c.id === childId));

	$effect(() => {
		if (!user || user.role !== 'parent') {
			goto('/login');
		} else {
			loadData();
		}
	});

	async function loadData() {
		try {
			const [s, r, c] = await Promise.all([
				getStats(childId),
				getReadings(childId),
				getChildren(),
			]);
			stats = s;
			readings = r;
			childrenList = c;
		} catch {}
	}
</script>

<div class="page">
	<h1 class="page-title">
		{selectedChild ? `${selectedChild.name}의 독서 현황` : '📊 독서 통계'}
	</h1>

	{#if childrenList.length > 0}
	<div class="child-tabs">
		<a href="/parent" class="tab" class:active={!childId}>전체</a>
		{#each childrenList as child}
			<a href="/parent?child={child.id}" class="tab" class:active={childId === child.id}>
				{child.name}
			</a>
		{/each}
	</div>
	{/if}

	{#if stats}
	<div class="stats-row">
		<div class="stat-box">
			<span class="num">{stats.weekly}</span>
			<span class="label">이번 주</span>
		</div>
		<div class="stat-box">
			<span class="num">{stats.monthly}</span>
			<span class="label">이번 달</span>
		</div>
		<div class="stat-box">
			<span class="num">{stats.total}</span>
			<span class="label">전체</span>
		</div>
	</div>

	{#if stats.daily.length > 0}
	<div class="chart card">
		<h3>최근 7일</h3>
		<div class="bar-chart">
			{#each stats.daily as day}
				<div class="bar-item">
					<div class="bar" style="height: {Math.max(day.count * 30, 4)}px"></div>
					<span class="bar-label">{day.read_at.slice(5)}</span>
				</div>
			{/each}
		</div>
	</div>
	{/if}
	{/if}

	<h2 class="section-title">최근 독서 기록</h2>
	{#if readings.length === 0}
		<p class="empty-text">아직 독서 기록이 없어요.</p>
	{:else}
		<div class="records-list">
			{#each readings as r}
				<div class="record-item card">
					<div class="record-cover">
						{#if r.cover_url}
							<img src={r.cover_url} alt={r.title} />
						{:else}
							<div class="no-cover">📖</div>
						{/if}
					</div>
					<div class="record-info">
						<h3>{r.title}</h3>
						<p class="record-author">{r.author}</p>
						<p class="record-date">{r.read_at}</p>
					</div>
				</div>
			{/each}
		</div>
	{/if}
</div>

<style>
	.page-title { font-size: 22px; font-weight: 700; margin-bottom: 16px; }

	.child-tabs {
		display: flex;
		gap: 8px;
		margin-bottom: 20px;
		overflow-x: auto;
	}

	.tab {
		padding: 8px 16px;
		border-radius: 20px;
		background: white;
		font-size: 14px;
		font-weight: 500;
		white-space: nowrap;
		box-shadow: var(--shadow);
	}

	.tab.active {
		background: var(--color-primary);
		color: white;
	}

	.stats-row {
		display: grid;
		grid-template-columns: repeat(3, 1fr);
		gap: 12px;
		margin-bottom: 20px;
	}

	.stat-box {
		background: white;
		border-radius: var(--radius);
		padding: 16px;
		text-align: center;
		box-shadow: var(--shadow);
	}

	.stat-box .num {
		display: block;
		font-size: 28px;
		font-weight: 800;
		color: var(--color-primary);
	}

	.stat-box .label {
		font-size: 12px;
		color: var(--color-text-light);
	}

	.chart { padding: 16px; margin-bottom: 20px; }
	.chart h3 { font-size: 15px; margin-bottom: 12px; }

	.bar-chart {
		display: flex;
		align-items: flex-end;
		gap: 8px;
		height: 120px;
	}

	.bar-item {
		flex: 1;
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 4px;
	}

	.bar {
		width: 100%;
		max-width: 32px;
		background: var(--color-primary);
		border-radius: 4px 4px 0 0;
		transition: height 0.3s;
	}

	.bar-label {
		font-size: 11px;
		color: var(--color-text-light);
	}

	.section-title { font-size: 18px; margin: 20px 0 12px; }

	.empty-text {
		text-align: center;
		color: var(--color-text-light);
		padding: 20px;
	}

	.records-list { display: flex; flex-direction: column; gap: 8px; }

	.record-item {
		display: flex;
		gap: 12px;
		padding: 12px;
	}

	.record-cover {
		width: 50px;
		height: 70px;
		border-radius: 6px;
		overflow: hidden;
		flex-shrink: 0;
		background: #f0f0f0;
	}

	.record-cover img {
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
		font-size: 20px;
	}

	.record-info { flex: 1; min-width: 0; }
	.record-info h3 { font-size: 14px; font-weight: 600; }
	.record-author { font-size: 13px; color: var(--color-text-light); margin-top: 2px; }
	.record-date { font-size: 12px; color: var(--color-text-light); margin-top: 4px; }
</style>
