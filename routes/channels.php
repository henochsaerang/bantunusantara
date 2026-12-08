<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| BantuNusantara hanya memakai channel publik karena payload yang disiarkan
| adalah data publik: judul kronologi, agregat korban, nominal donasi, dan
| nama tampilan donatur. Nomor telepon, identitas korban, dan data pribadi
| lainnya TIDAK PERNAH masuk ke payload broadcast (UU PDP No. 27/2022).
|
| Channel:
| - campaign.{campaignId} : kronologi live, update dampak, & donasi kampanye
| - crisis-global         : statistik nasional di Crisis Command Center
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (string) $user->id === (string) $id;
});

// Channel publik — dipakai oleh Echo::channel(), bukan private channel.
// Definisi berikut didokumentasikan untuk kebutuhan audit keamanan.
Broadcast::channel('campaign.{campaignId}', function ($user = null, $campaignId = null) {
    return true;
});

Broadcast::channel('crisis-global', function ($user = null) {
    return true;
});
