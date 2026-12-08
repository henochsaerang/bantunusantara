// Smoke test WebSocket Laravel Reverb (tanpa dependensi browser).
// Jalankan: node scripts/realtime-smoke-test.mjs
// Lalu picu event dari terminal lain, contoh:
// php artisan tinker --execute="broadcast(new App\Events\DonationReceived(1, 'Smoke Test', ['display_name'=>'Tester','amount'=>50000,'message'=>null,'payment_method'=>'QRIS','created_at'=>now()->toIso8601String()], ['collected_amount'=>1,'progress'=>1,'donors_count'=>1]));"
const key = process.env.REVERB_APP_KEY ?? 'bn-reverb-key';
const host = process.env.REVERB_HOST ?? '127.0.0.1';
const port = process.env.REVERB_PORT ?? '8085';

const channels = process.argv.slice(2);
const targets = channels.length ? channels : ['crisis-global', 'campaign.1'];

const socket = new WebSocket(`ws://${host}:${port}/app/${key}?protocol=7&client=js&version=8.4.0&flash=false`);

socket.addEventListener('open', () => {
    console.log(`[ws] terhubung ke Reverb ${host}:${port}`);
    for (const channel of targets) {
        socket.send(JSON.stringify({ event: 'pusher:subscribe', data: { channel } }));
        console.log(`[ws] subscribe ${channel}`);
    }
    console.log('[ws] menunggu event selama 20 detik…');
});

socket.addEventListener('message', (message) => {
    console.log('[ws]', message.data);
});

socket.addEventListener('error', (error) => {
    console.error('[ws] error:', error.message ?? error);
    process.exit(1);
});

setTimeout(() => {
    console.log('[ws] selesai.');
    socket.close();
    process.exit(0);
}, 20_000);
