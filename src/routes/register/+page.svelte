<script lang="ts">
	import { auth } from '$lib/stores/auth';
	import { goto } from '$app/navigation';
	import { register } from '$lib/api';

	let name = $state('');
	let email = $state('');
	let password = $state('');
	let passwordConfirm = $state('');
	let error = $state('');
	let loading = $state(false);

	async function handleRegister() {
		if (!name || !email || !password) { error = '모든 항목을 입력해주세요.'; return; }
		if (password !== passwordConfirm) { error = '비밀번호가 일치하지 않습니다.'; return; }
		if (password.length < 4) { error = '비밀번호는 4자 이상이어야 합니다.'; return; }

		loading = true;
		error = '';
		try {
			const res = await register(name, email, password);
			auth.login(res.token, res.user);
			goto('/');
		} catch (e: any) {
			error = e.message;
		} finally {
			loading = false;
		}
	}
</script>

<div class="page login-page">
	<div class="logo">
		<span class="logo-icon">📚</span>
		<h1>손북</h1>
		<p class="subtitle">부모 계정 만들기</p>
	</div>

	<form class="login-form" onsubmit={(e) => { e.preventDefault(); handleRegister(); }}>
		{#if error}
			<p class="error">{error}</p>
		{/if}

		<input class="input" type="text" placeholder="이름" bind:value={name} autocomplete="name" />
		<input class="input" type="email" placeholder="이메일" bind:value={email} autocomplete="email" />
		<input class="input" type="password" placeholder="비밀번호" bind:value={password} autocomplete="new-password" />
		<input class="input" type="password" placeholder="비밀번호 확인" bind:value={passwordConfirm} autocomplete="new-password" />

		<button class="btn btn-primary" type="submit" disabled={loading} style="width: 100%;">
			{loading ? '가입 중...' : '회원가입'}
		</button>

		<a href="/login" class="register-link">이미 계정이 있으신가요? <strong>로그인</strong></a>
	</form>
</div>

<style>
	.login-page {
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		min-height: 100dvh;
		padding-bottom: 40px;
	}

	.logo { text-align: center; margin-bottom: 40px; }
	.logo-icon { font-size: 64px; }

	.logo h1 {
		font-size: 36px;
		font-weight: 800;
		color: var(--color-primary);
		margin-top: 8px;
	}

	.subtitle { color: var(--color-text-light); font-size: 16px; margin-top: 4px; }

	.login-form {
		width: 100%;
		max-width: 360px;
		display: flex;
		flex-direction: column;
		gap: 12px;
	}

	.error {
		background: #FFE0D6;
		color: var(--color-danger);
		padding: 12px;
		border-radius: var(--radius-sm);
		font-size: 14px;
		text-align: center;
	}

	.register-link {
		text-align: center;
		color: var(--color-text-light);
		font-size: 14px;
		margin-top: 8px;
	}
</style>
