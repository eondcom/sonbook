<script lang="ts">
	import { onMount, onDestroy } from 'svelte';
	import { Html5Qrcode } from 'html5-qrcode';

	interface Props {
		onScan: (isbn: string) => void;
		onError?: (error: string) => void;
	}

	let { onScan, onError }: Props = $props();

	let scanner: Html5Qrcode | null = null;
	let scanning = $state(false);
	let containerId = 'barcode-reader';

	onMount(async () => {
		scanner = new Html5Qrcode(containerId);
		try {
			await scanner.start(
				{ facingMode: 'environment' },
				{
					fps: 10,
					qrbox: { width: 250, height: 150 },
					aspectRatio: 1.0,
				},
				(decodedText) => {
					// ISBN 바코드: 13자리 또는 10자리 숫자
					const isbn = decodedText.replace(/[^0-9Xx]/g, '');
					if (isbn.length === 13 || isbn.length === 10) {
						onScan(isbn);
					}
				},
				() => {} // ignore scan failures
			);
			scanning = true;
		} catch (err) {
			onError?.('카메라를 사용할 수 없어요. 카메라 권한을 확인해주세요.');
		}
	});

	onDestroy(() => {
		if (scanner && scanning) {
			scanner.stop().catch(() => {});
		}
	});
</script>

<div class="scanner-wrapper">
	<div id={containerId} class="scanner-view"></div>
	{#if !scanning}
		<div class="scanner-loading">
			<span class="loading-icon">📸</span>
			<p>카메라 준비 중...</p>
		</div>
	{/if}
</div>

<style>
	.scanner-wrapper {
		position: relative;
		width: 100%;
		border-radius: 20px;
		overflow: hidden;
		background: #000;
		aspect-ratio: 1;
	}

	.scanner-view {
		width: 100%;
	}

	.scanner-view :global(video) {
		border-radius: 20px;
	}

	.scanner-loading {
		position: absolute;
		inset: 0;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		color: white;
		gap: 12px;
	}

	.loading-icon {
		font-size: 48px;
		animation: pulse 1.5s infinite;
	}

	@keyframes pulse {
		0%, 100% { transform: scale(1); opacity: 1; }
		50% { transform: scale(1.1); opacity: 0.7; }
	}
</style>
