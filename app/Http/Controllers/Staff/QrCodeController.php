<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

class QrCodeController extends Controller
{
    /** Tujuan QR: kunci => [path, judul kartu, keterangan] */
    public const TARGETS = [
        'menu' => ['/menu', 'Pindai untuk Memesan', 'Arahkan kamera HP ke kode di atas untuk melihat menu dan memesan.'],
        'antrian' => ['/ambil', 'Pindai untuk Antri', 'Arahkan kamera HP ke kode di atas untuk mengambil nomor antrian.'],
    ];

    public function menu(Request $request)
    {
        $target = array_key_exists($request->query('tujuan'), self::TARGETS) ? $request->query('tujuan') : 'menu';
        [$path, $title, $caption] = self::TARGETS[$target];
        $suggested = $this->baseUrl($request).$path;
        $url = filter_var($request->query('url'), FILTER_VALIDATE_URL) ?: $suggested;

        $writer = new Writer(new ImageRenderer(new RendererStyle(320, 1), new SvgImageBackEnd()));
        $svg = $writer->writeString($url);
        // Buang deklarasi XML agar SVG bisa disisipkan langsung ke HTML
        $svg = preg_replace('/^<\?xml[^>]*>\s*/', '', $svg);

        return view('staff.qr.menu', [
            'url' => $url,
            'target' => $target,
            'title' => $title,
            'caption' => $caption,
            'svg' => $svg,
            'isLocal' => $this->isLoopback(parse_url($url, PHP_URL_HOST)),
        ]);
    }

    /**
     * Alamat dasar aplikasi untuk QR. Jika staf membuka lewat 127.0.0.1/localhost,
     * alamat itu diganti IP WiFi laptop, karena 127.0.0.1 di HP menunjuk ke HP itu sendiri.
     */
    private function baseUrl(Request $request): string
    {
        if ($public = config('app.public_url')) {
            return rtrim($public, '/');
        }

        // Dibuka lewat alamat publik (tunnel) -> pakai alamat itu
        $host = $request->getHost();
        if (! $this->isLoopback($host) && ! filter_var($host, FILTER_VALIDATE_IP)) {
            return $request->getSchemeAndHttpHost();
        }

        if ($this->isLoopback($host) && $lan = $this->lanIp()) {
            $host = $lan;
        }

        return $request->getScheme().'://'.$host.':'.$request->getPort();
    }

    private function isLoopback(?string $host): bool
    {
        return in_array($host, ['127.0.0.1', 'localhost', '::1', '[::1]'], true);
    }

    private function lanIp(): ?string
    {
        $ips = gethostbynamel(gethostname()) ?: [];

        // Utamakan alamat jaringan rumah/kantor yang umum (192.168.x.x)
        foreach (['192.168.', '10.', '172.'] as $prefix) {
            foreach ($ips as $ip) {
                if (str_starts_with($ip, $prefix)) {
                    return $ip;
                }
            }
        }

        return null;
    }
}
