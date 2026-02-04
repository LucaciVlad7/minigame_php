<script setup>
import { ref } from 'vue';
import axios from 'axios';

// Toate variabilele reactive
const battleLog = ref([]);
const initialHeroStats = ref(null);
const finalHeroStats = ref(null);
const initialEnemyStats = ref(null);
const finalEnemyStats = ref(null);
const isLoading = ref(false);
const winner = ref(null);

const startBattle = async () => {
    battleLog.value = [];
    initialHeroStats.value = null;
    finalHeroStats.value = null;
    initialEnemyStats.value = null;
    finalEnemyStats.value = null;
    winner.value = null;
    isLoading.value = true;

    try {
        const response = await axios.post('http://localhost:8000/api/start-battle', {});
        const data = response.data;

        initialHeroStats.value = data.initial_hero_stats;
        finalHeroStats.value = data.final_hero_stats;
        initialEnemyStats.value = data.initial_enemy_stats;
        finalEnemyStats.value = data.final_enemy_stats;
        battleLog.value = data.log;
        winner.value = data.winner;

    } catch (error) {
        console.error('Error starting battle:', error);
        battleLog.value = ['Error: Could not connect to the battle API.'];
    } finally {
        isLoading.value = false;
    }
};
</script>

<template>
    <div class="battle-simulator">
        <h2>Combat Arena</h2>

        <button @click="startBattle" :disabled="isLoading">
            {{ isLoading ? 'Loading...' : 'Start New Battle (15 Rounds Max)' }}
        </button>
        <p v-if="isLoading">Waiting for the battle simulation to complete...</p>

        <div class="stats-container" v-if="initialHeroStats && initialEnemyStats">
            <div class="stat-card">
                <h3>⚔️ Kratos (Hero)</h3>
                <div>
                    <p><strong>Inițial:</strong></p>
                    <p>
                        HP: {{ initialHeroStats.health }},
                        STR: {{ initialHeroStats.strength }},
                        DEF: {{ initialHeroStats.defense }},
                        SPD: {{ initialHeroStats.speed }},
                        LCK: {{ initialHeroStats.luck }}%
                    </p>
                </div>
                <div v-if="finalHeroStats">
                    <p><strong>Final:</strong></p>
                    <p>
                        HP: {{ finalHeroStats.health }},
                        STR: {{ finalHeroStats.strength }},
                        DEF: {{ finalHeroStats.defense }},
                        SPD: {{ finalHeroStats.speed }},
                        LCK: {{ finalHeroStats.luck }}%
                    </p>
                </div>
            </div>

            <div class="stat-card">
                <h3>👹 WildMonster (Enemy)</h3>
                <div>
                    <p><strong>Inițial:</strong></p>
                    <p>
                        HP: {{ initialEnemyStats.health }},
                        STR: {{ initialEnemyStats.strength }},
                        DEF: {{ initialEnemyStats.defense }},
                        SPD: {{ initialEnemyStats.speed }},
                        LCK: {{ initialEnemyStats.luck }}%
                    </p>
                </div>
                <div v-if="finalEnemyStats">
                    <p><strong>Final:</strong></p>
                    <p>
                        HP: {{ finalEnemyStats.health }},
                        STR: {{ finalEnemyStats.strength }},
                        DEF: {{ finalEnemyStats.defense }},
                        SPD: {{ finalEnemyStats.speed }},
                        LCK: {{ finalEnemyStats.luck }}%
                    </p>
                </div>
            </div>
        </div>

        <hr v-if="battleLog.length > 0">

        <!-- only render the grey log box when there is a log or a winner -->
        <div class="battle-log" v-if="battleLog.length > 0 || winner">
            <h3 v-if="battleLog.length > 0">Battle Log</h3>
            <div v-if="winner" :class="{'win': winner.is_hero, 'loss': !winner.is_hero}" class="winner-box">
                {{ winner.message }}
            </div>
            <ul>
                <li v-for="(event, index) in battleLog" :key="index" :class="{'round-header': event.startsWith('--- Runda')}">
                    {{ event }}
                </li>
            </ul>
        </div>
    </div>
</template>

<style scoped>
.battle-simulator {
    max-width: 800px;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    text-align: left;
}
.stats-container {
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}
.stat-card {
    border: 1px solid #ccc;
    padding: 15px;
    border-radius: 8px;
    flex: 1;
}
.battle-log {
    max-height: 400px;
    overflow-y: auto;
    padding: 10px;
    background: #f9f9f9;
    border-radius: 4px;
}
.battle-log ul {
    list-style: none;
    padding: 0;
}
.battle-log li {
    margin-bottom: 5px;
    border-bottom: 1px dotted #ddd;
    padding-bottom: 3px;
    font-size: 0.9em;
}
.round-header {
    font-weight: bold;
    color: #4CAF50;
    margin-top: 10px;
}
.winner-box {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 5px;
    font-weight: bold;
    text-align: center;
    font-size: 1.1em;
}
.win {
    background-color: #d4edda;
    color: #155724;
    border: 1px solid #c3e6cb;
}
.loss {
    background-color: #f8d7da;
    color: #721c24;
    border: 1px solid #f5c6cb;
}

.battle-simulator button {
    background: linear-gradient(90deg, #5a8dee 0%, #4b6fd6 100%);
    color: #fff;
    border: none;
    padding: 10px 16px;
    font-size: 14px;
    font-weight: 600;
    border-radius: 8px;
    box-shadow: 0 6px 14px rgba(74, 111, 255, 0.18);
    cursor: pointer;
    transition: transform 120ms ease, box-shadow 120ms ease, opacity 120ms ease;
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
}

/* Hover / active */
.battle-simulator button:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 10px 20px rgba(74, 111, 255, 0.22);
}

/* Disabled / loading state */
.battle-simulator button:disabled {
    background: linear-gradient(90deg, #cbd8ff 0%, #b6c8ff 100%);
    color: #fff;
    cursor: not-allowed;
    opacity: 0.95;
    box-shadow: none;
    position: relative;
}

/* Simple spinner shown when button is disabled (loading) */
.battle-simulator button:disabled::after {
    content: "";
    width: 14px;
    height: 14px;
    border: 2px solid rgba(255,255,255,0.6);
    border-top-color: #fff;
    border-radius: 50%;
    display: inline-block;
    margin-left: 6px;
    animation: bs-spin 0.8s linear infinite;
    vertical-align: middle;
}

/* Spinner keyframes */
@keyframes bs-spin {
    from { transform: rotate(0deg); }
    to   { transform: rotate(360deg); }
}
</style>
