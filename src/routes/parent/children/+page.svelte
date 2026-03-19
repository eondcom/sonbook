<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { getChildren, addChild } from '$lib/api';
	import type { Child } from '$lib/api';

	let user = $derived($auth);
	let childrenList = $state<Child[]>([]);
	let showForm = $state(false);

	let name = $state('');
	let pin = $state('');
	let avatar = $state('bear');
	let error = $state('');
	let loading = $state(false);

	const avatars = [
		{ id: 'bear', emoji: '🐻' },
		{ id: 'rabbit', emoji: '🐰' },
		{ id: 'cat', emoji: '🐱' },
		{ id: 'dog', emoji: '🐶' },
		{ id: 'fox', emoji: '🦊' },
		{ id: 'penguin', emoji: '🐧' },
	];

	$effect(() => {
		if (!user || user.role !== 'parent') {
			goto('/login');
		} else {
			loadChildren();
		}
	});

	async function loadChildren() {
		try {
			childrenList = await getChildren();
		} catch {}
	}

	async function handleAdd() {
		if (!name.trim()) { error = '이름을 입력해주세요.'; return; }
		if (pin.length !== 4 || !/^\d{4}$/.test(pin)) { error = '4자리 숫자 PIN을 입력해주세요.'; return; }

		loading = true;
		error = '';
		try {
			await addChild(name, pin, avatar);
			name = '';
			pin = '';
			avatar = 'bear';
			showForm = false;
			await loadChildren();
		} catch (e: any) {
			error = e.message;
		} finally {
			loading = false;
		}
	}
</script>

<div class="page">
	<h1 class="page-title">아이 관리</h1>

	{#if childrenList.length === 0 && !showForm}
		<div class="empty">
			<span style="font-size: 64px;">👶</span>
			<p>아직 등록된 아이가 없어요.</p>
		</div>
	{/if}

	<div class="children-grid">
		{#each childrenList as child}
			<div class="child-item card">
				<span class="avatar">
					{avatars.find(a => a.id === child.avatar)?.emoji || '🐻'}
				</span>
				<span class="name">{child.name}</span>
			</div>
		{/each}
	</div>

	{#if showForm}
		<div class="form card">
			<h2>아이 추가</h2>

			{#if error}
				<p class="error">{error}</p>
			{/if}

			<input class="input" type="text" placeholder="아이 이름" bind:value={name} />
			<input class="input" type="text" placeholder="4자리 PIN (숫자)" bind:value={pin} maxlength="4" inputmode="numeric" pattern="[0-9]*" />

			<div class="avatar-picker">
				<p class="avatar-label">아바타 선택</p>
				<div class="avatar-list">
					{#each avatars as a}
						<button
							class="avatar-btn"
							class:selected={avatar === a.id}
							onclick={() => avatar = a.id}
						>
							{a.emoji}
						</button>
					{/each}
				</div>
			</div>

			<div class="form-actions">
				<button class="btn btn-primary" onclick={handleAdd} disabled={loading}>
					{loading ? '추가 중...' : '추가'}
				</button>
				<button class="btn" style="background: #eee;" onclick={() => showForm = false}>
					취소
				</button>
			</div>
		</div>
	{:else}
		<button class="btn btn-primary" style="width: 100%; margin-top: 16px;" onclick={() => showForm = true}>
			+ 아이 추가
		</button>
	{/if}
</div>

<style>
	.page-title { font-size: 22px; font-weight: 700; margin-bottom: 20px; }

	.empty {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 12px;
		padding: 40px;
		text-align: center;
		color: var(--color-text-light);
	}

	.children-grid {
		display: grid;
		grid-template-columns: repeat(2, 1fr);
		gap: 12px;
	}

	.child-item {
		display: flex;
		flex-direction: column;
		align-items: center;
		gap: 8px;
		padding: 20px;
	}

	.child-item .avatar { font-size: 48px; }
	.child-item .name { font-size: 16px; font-weight: 600; }

	.form {
		margin-top: 16px;
		display: flex;
		flex-direction: column;
		gap: 12px;
	}

	.form h2 { font-size: 18px; }

	.error {
		background: #FFE0D6;
		color: var(--color-danger);
		padding: 10px;
		border-radius: var(--radius-sm);
		font-size: 14px;
	}

	.avatar-label {
		font-size: 14px;
		color: var(--color-text-light);
		margin-bottom: 8px;
	}

	.avatar-list {
		display: flex;
		gap: 8px;
	}

	.avatar-btn {
		font-size: 32px;
		padding: 8px;
		border-radius: 12px;
		background: #f0f0f0;
		transition: transform 0.15s;
	}

	.avatar-btn.selected {
		background: var(--color-accent);
		transform: scale(1.1);
	}

	.form-actions {
		display: flex;
		gap: 8px;
	}

	.form-actions .btn { flex: 1; }
</style>
