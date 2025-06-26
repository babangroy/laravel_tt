<script setup>
import { router } from '@inertiajs/vue3';
import { BedDouble, Clock4, RefreshCcw } from 'lucide-vue-next';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';

const props = defineProps({
    data: Array,
});

const chunkSize = Math.ceil(props.data.length / 2);
const chunkedData = computed(() => [props.data.slice(0, chunkSize), props.data.slice(chunkSize)]);

const countdown = ref(30);
const now = ref(
    new Date().toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
        hour12: true,
    }),
);

let interval = null;
let clockInterval = null;

onMounted(() => {
    interval = setInterval(() => {
        if (countdown.value > 0) {
            countdown.value--;
        } else {
            refreshPage();
        }
    }, 1000);

    clockInterval = setInterval(() => {
        now.value = new Date().toLocaleTimeString('en-US', {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true,
        });
    }, 1000);
});

onBeforeUnmount(() => {
    clearInterval(interval);
    clearInterval(clockInterval);
});

function refreshPage() {
    router.reload({ only: ['data'], preserveScroll: true });
    countdown.value = 30;
}
</script>

<style scoped>
@keyframes marquee {
    0% {
        transform: translateX(100%);
    }
    100% {
        transform: translateX(-100%);
    }
}

.animate-marquee {
    animation: marquee 20s linear infinite;
}
</style>
<template>
    <div class="relative min-h-screen overflow-hidden bg-white p-6 pb-12 text-black">
        <!-- Header & Timer -->
        <div class="relative mb-4 flex items-center justify-center pb-3">
            <!-- Judul di tengah -->
            <h2 class="absolute left-1/2 flex -translate-x-1/2 items-center gap-2 text-2xl font-bold tracking-wider uppercase">
                <BedDouble class="h-6 w-6" />
                Monitoring Tempat Tidur
            </h2>

            <!-- Timer di kanan -->
            <div class="ml-auto flex items-center gap-6">
                <span class="inline-flex items-center gap-1 text-sm">
                    <RefreshCcw class="h-5 w-5" />
                    {{ countdown }}
                </span>
                <span class="inline-flex items-center gap-1 text-sm">
                    <Clock4 class="h-5 w-5" />
                    {{ now }}
                </span>
            </div>
        </div>

        <!-- Grid Tabel -->
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
            <div v-for="(chunk, index) in chunkedData" :key="index" class="overflow-hidden rounded-xl border border-gray-300 shadow-md">
                <table class="w-full table-auto text-sm leading-relaxed">
                    <thead class="bg-gray-200 text-lg tracking-wide text-gray-600 uppercase">
                        <tr>
                            <th class="px-4 py-2 text-center">No</th>
                            <th class="px-4 py-2 text-left">Ruangan</th>
                            <th class="px-4 py-2 text-left">Kelas</th>
                            <th class="px-4 py-2 text-center">Pasien</th>
                            <th class="px-4 py-2 text-center">Kamar</th>
                            <th class="px-4 py-2 text-center">Tersedia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="(item, i) in chunk"
                            :key="i"
                            :class="{
                                'animate-pulse bg-red-200': item.KETERSEDIAAN === 0,
                                'hover:bg-gray-100': true,
                            }"
                            class="border-b border-gray-300"
                        >
                            <td class="px-4 py-2 text-center">{{ i + 1 + index * chunkSize }}</td>
                            <td class="px-4 py-2">{{ item.NAMA }}</td>
                            <td class="px-4 py-2">{{ item.KELAS }}</td>
                            <td class="px-4 py-2 text-center">{{ item.JUMLAH_PASIEN }}</td>
                            <td class="px-4 py-2 text-center">{{ item.JUMLAH_KAMAR }}</td>
                            <td
                                class="px-4 py-2 text-center font-bold"
                                :class="{
                                    'text-green-600': item.KETERSEDIAAN > 0,
                                    'text-red-600': item.KETERSEDIAAN === 0,
                                }"
                            >
                                {{ item.KETERSEDIAAN }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Footer Marquee -->
        <div class="fixed bottom-0 left-0 z-50 w-full overflow-hidden bg-gray-200 py-2">
            <div class="whitespace-nowrap">
                <div class="animate-marquee min-w-full">
                    <span class="mx-6 inline-flex items-center gap-4 text-lg font-bold">
                        <img src="/images/logo.png" alt="Logo RS" class="h-6 w-auto align-middle" />
                        Selamat Datang Di UPTD KHUSUS RS JIWA PROF DR MUHAMMAD ILDREM - Jl. Tali Air No.21, Mangga, Kec. Medan Tuntungan, Kota Medan
                        <img src="/images/logo.png" alt="Logo RS" class="h-6 w-auto align-middle" />
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>
