<script lang="ts">
	import { onMount } from 'svelte';
	import { auth } from '$lib/stores/auth';
	import Nav from '$lib/components/Nav.svelte';
	import '../app.css';

	let { children } = $props();

	onMount(() => {
		auth.init();
	});
</script>

<svelte:head>
	<title>손북</title>
</svelte:head>

{@render children()}
<Nav />
