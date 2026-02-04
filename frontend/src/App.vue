<template>
    <header>
        <h1>Battle Game Simulator</h1>
    </header>
    <main>
        <BattleSimulator />
    </main>
</template>
//Frontend: npm run dev
//Backend: php artisan serve
<script setup>
import BattleSimulator from './components/BattleSimulator.vue';
</script>

<style>
/* Basic styles */
#app {
    font-family: Avenir, Helvetica, Arial, sans-serif;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
    text-align: center;
    color: #2c3e50;
    margin-top: 60px;
}
</style>
