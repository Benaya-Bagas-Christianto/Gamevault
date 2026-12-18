<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiChatController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'history' => 'array'
        ]);

        $apiKey = env('GEMINI_API_KEY');
        $userMessage = $request->input('message');
        $history = $request->input('history', []);

        // Jika API Key tidak ada atau masih placeholder default, gunakan intelligent fallback VaultBot
        if (!$apiKey || $apiKey === 'your-gemini-api-key' || str_contains($apiKey, 'your-')) {
            return response()->json([
                'reply' => $this->generateVaultBotResponse($userMessage)
            ]);
        }

        // System Instruction (GameVault context)
        $systemInstruction = "Kamu adalah 'VaultBot', asisten AI resmi dari GameVault. 
GameVault adalah platform pembelian game digital PC dengan lisensi resmi, pengiriman instan, dan jaminan 14 hari.
Fitur di GameVault:
1. Bisa dibeli lewat Midtrans (QRIS, E-Wallet, Virtual Account).
2. Memiliki fitur Library: game yang sukses dibeli otomatis masuk ke Library dan bisa dimainkan kapan saja.
3. Memiliki fitur Bundle DLC otomatis dengan diskon khusus.
4. Memiliki fitur Wishlist, Cart, Checkout, dan Review Game.
5. Refund bisa dilakukan maksimal 14 hari dari tanggal pembelian via menu Profile.
6. Admin mengurus penambahan game, DLC, dan manajemen harga lewat dashboard admin.
Gaya bicaramu: Ramah, santai, dan bergaya seperti seorang gamer (gunakan bahasa Indonesia sehari-hari, jangan kaku, tapi tetap solutif). Gunakan emoji seperlunya. Kalau ditanya di luar konteks game/toko, arahkan kembali fokusnya ke GameVault.";

        // Format history for Gemini API
        $contents = [];
        foreach ($history as $msg) {
            if (isset($msg['role']) && isset($msg['text'])) {
                $role = $msg['role'] === 'user' ? 'user' : 'model';
                $contents[] = [
                    'role' => $role,
                    'parts' => [['text' => $msg['text']]]
                ];
            }
        }

        $contents[] = [
            'role' => 'user',
            'parts' => [['text' => $userMessage]]
        ];

        try {
            $response = Http::timeout(10)->withHeaders([
                'Content-Type' => 'application/json'
            ])->post('https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . $apiKey, [
                'system_instruction' => [
                    'parts' => [
                        ['text' => $systemInstruction]
                    ]
                ],
                'contents' => $contents,
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 600,
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
                if ($reply) {
                    return response()->json(['reply' => $reply]);
                }
            }

            // Fallback jika API eksternal gagal / kuota habis / status != 200
            Log::warning('Gemini API call failed with status ' . $response->status() . ': ' . $response->body());
            return response()->json([
                'reply' => $this->generateVaultBotResponse($userMessage)
            ]);

        } catch (\Exception $e) {
            Log::error('Gemini Exception: ' . $e->getMessage());
            return response()->json([
                'reply' => $this->generateVaultBotResponse($userMessage)
            ]);
        }
    }

    /**
     * Fallback cerdas berbasis konteks GameVault jika Gemini API offline / belum disetel API Key.
     */
    private function generateVaultBotResponse(string $message): string
    {
        $m = mb_strtolower(trim($message));

        // 1. Salam / Sapaan
        if (preg_match('/^(halo|hai|hey|hei|hi|p|oy|oi|halo bot|hai bot|tes|test|selamat)/i', $m) || in_array($m, ['halo', 'hai', 'p', 'siang', 'malam', 'pagi', 'sore'])) {
            return "Halo gamer! Aku **VaultBot AI** 🤖, asisten virtual resmi GameVault.\n\nAda kendala seputar pembelian game, pembayaran Midtrans, klaim lisensi, refund 14 hari, atau butuh rekomendasi game seru hari ini? Tanyakan saja langsung, aku siap bantu!";
        }

        // 2. Rekomendasi Game / Saran
        if (preg_match('/(rekomendasi|game apa|game seru|game bagus|game terbaik|terlaris|populer|main apa|saran game)/i', $m)) {
            return "Buat kamu yang lagi cari game seru, VaultBot punya beberapa rekomendasi top di GameVault saat ini:\n\n"
                 . "1. **Red Dead Redemption 2** – Open-world koboi terbaik dengan visual spektakuler dan alur cerita mendalam.\n"
                 . "2. **Star Wars Outlaws** – Jelajahi galaksi luas penuh aksi dan sindikat dunia bawah Star Wars.\n"
                 . "3. **Doom VFR** – Aksi tembak-menembak intens penuh tantangan!\n\n"
                 . "Semua game di GameVault adalah **lisensi original 100%** dan langsung masuk ke Library begitu pembayaran terverifikasi. Mau rekomendasi genre tertentu (Action, RPG, atau Petualangan)?";
        }

        // 3. Cara Beli / Pembayaran / Midtrans / Checkout
        if (preg_match('/(beli|checkout|bayar|pembayaran|midtrans|qris|gopay|va|virtual account|transfer)/i', $m)) {
            return "Proses belanja di GameVault gampang dan instan:\n\n"
                 . "1. Pilih game impianmu di katalog **Toko** atau **Kategori**, lalu klik tombol **Beli**.\n"
                 . "2. Masuk ke halaman **Keranjang Belanja (Cart)**, lalu klik **Lanjut ke Pembayaran**.\n"
                 . "3. Popup gateway **Midtrans** akan muncul otomatis. Kamu bisa bayar instan pakai **QRIS (GoPay, ShopeePay)**, **Virtual Account (BCA, Mandiri, BRI, BNI)**, atau **Kartu Kredit/Debit**.\n"
                 . "4. Begitu pembayaran lunas, lisensi game otomatis aktif di menu **Library** dan kamu bisa unduh struk transaksi dalam format **Invoice PDF**!";
        }

        // 4. Refund / Pengembalian Dana
        if (preg_match('/(refund|kembalikan|batal|retur|uang kembali|garansi)/i', $m)) {
            return "GameVault menyediakan **Garansi Refund 14 Hari**! Syarat & ketentuannya:\n\n"
                 . "• Game baru dibeli dalam kurun waktu **maksimal 14 hari**.\n"
                 . "• Masukkan alasan refund yang jelas dan detail (minimal 20 karakter).\n\n"
                 . "**Langkah pengajuan refund:**\n"
                 . "1. Buka menu **Library** akunmu.\n"
                 . "2. Klik ikon titik tiga (⋮) pada cover game yang ingin diajukan, lalu pilih opsi **Refund**.\n"
                 . "3. Isi formulir pengajuan alasan refund, lalu klik **Kirim Request Refund**.\n"
                 . "Tim admin GameVault akan segera meninjau pengajuanmu secara transparan!";
        }

        // 5. License Key / Lisensi Game
        if (preg_match('/(lisensi|license|key|serial|kode|aktivasi|cd key)/i', $m)) {
            return "Setiap game resmi yang kamu beli di GameVault memiliki **License Key** unik! Cara melihatnya:\n\n"
                 . "1. Masuk ke halaman **Library** di navigasi akunmu.\n"
                 . "2. Cari game yang ingin diaktivasi, lalu klik tombol **Key** atau opsi titik tiga (⋮) > **License Key**.\n"
                 . "3. Klik tombol **Salin License Key** untuk langsung digunakan pada launcher game terkait!";
        }

        // 6. Library Game
        if (preg_match('/(library|koleksi|game saya)/i', $m)) {
            return "Halaman **Game Library** adalah brankas koleksi game pribadimu! Di sana kamu bisa:\n\n"
                 . "• Melihat status dan semua game digital resmi milikmu.\n"
                 . "• Mengambil dan menyalin **License Key** kapan saja.\n"
                 . "• Mengunduh berkas struk **Invoice PDF** transaksi resmi.\n"
                 . "• Menekan tombol **Main** atau mengajukan **Refund** jika memenuhi syarat garansi 14 hari.";
        }

        // 7. Keamanan Akun / OTP / PIN
        if (preg_match('/(keamanan|otp|pin|password|profil|security|aman)/i', $m)) {
            return "Keamanan akunmu adalah prioritas di GameVault. Kamu bisa mengaktifkan proteksi ekstra di menu **Profile > Keamanan Akun**, meliputi:\n\n"
                 . "• **Autentikasi OTP (One-Time Password)** via email saat login perangkat baru.\n"
                 . "• **PIN Keamanan 6 Digit** untuk konfirmasi transaksi penting.\n"
                 . "• Fitur ganti password berkala agar akunmu selalu terlindungi dari akses tak sah!";
        }

        // 8. Diskon / Promo
        if (preg_match('/(diskon|promo|potongan|murah|sale|event)/i', $m)) {
            return "Di GameVault selalu ada promo menarik dengan potongan harga hingga **80%**! Kamu bisa memantau katalog diskon langsung di tab **Toko** atau filter rentang harga di halaman **Kategori**.";
        }

        // 9. Siapa VaultBot / Developer
        if (preg_match('/(siapa kamu|kamu siapa|developer|pembuat|tentang bot)/i', $m)) {
            return "Aku adalah **VaultBot AI** 🤖, asisten cerdas resmi dari platform e-commerce game **GameVault**! Aku dirancang untuk membantu gamer menjawab kendala transaksi Midtrans, panduan lisensi di Library, kebijakan garansi refund, hingga rekomendasi game terbaik!";
        }

        // 10. Default Fallback
        return "Pertanyaan yang bagus! Sebagai asisten pintar **GameVault**, VaultBot siap membantu seputar:\n\n"
             . "• **Katalog & Rekomendasi Game**: Menemukan game PC terbaik untukmu.\n"
             . "• **Pembayaran Midtrans**: Panduan transaksi QRIS, E-Wallet, dan Virtual Account.\n"
             . "• **Library & Lisensi**: Cara mengambil License Key resmi setelah checkout.\n"
             . "• **Garansi Refund 14 Hari**: Prosedur pengembalian dana jika game bermasalah.\n\n"
             . "Ada hal spesifik yang ingin kamu tanyakan? Ketik pertanyaanmu sekarang ya! 🎮";
    }
}
