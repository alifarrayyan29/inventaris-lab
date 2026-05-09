<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use App\Filament\Widgets\StatsOverview;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Support\Enums\MaxWidth;
use Filament\View\PanelsRenderHook;
use Filament\Widgets;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\HtmlString;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login(Login::class)

            // ── Branding ─────────────────────────────────────────────────
            ->brandName('SIMLAB')
            ->favicon(asset('favicon.ico'))
            ->font('Inter', 'https://fonts.bunny.net/css?family=inter:300,400,500,600,700,800,900')

            // ── Warna tema (selaras dengan landing page) ──────────────────
            ->colors([
                'primary' => Color::Violet,
            ])

            // ── Layout ───────────────────────────────────────────────────
            ->maxContentWidth(MaxWidth::Full)
            ->sidebarCollapsibleOnDesktop()

            // ── Global Search ─────────────────────────────────────────────
            ->globalSearch()
            ->globalSearchKeyBindings(['command+k', 'ctrl+k'])

            // ── Tema & CSS global + Login layout kustom ─────────────────
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): HtmlString => new HtmlString('
                <style>
                /* ─── GLOBAL ─── */
                :root { font-family: "Inter", system-ui, sans-serif; }
                .fi-header-heading { letter-spacing: -0.02em; }
                .fi-btn { transition: all 0.2s; }

                /* ─── LOGIN PAGE OVERRIDES ─── */

                /* Background halaman auth → gradient ungu SIMLAB */
                .fi-simple-layout {
                    background: linear-gradient(135deg, #5b21b6 0%, #7c3aed 50%, #4c1d95 100%) !important;
                    min-height: 100vh !important;
                    padding: 0 !important;
                    display: flex !important;
                    align-items: center !important;
                    justify-content: center !important;
                    position: relative !important;
                    overflow: hidden !important;
                }

                /* Orb dekoratif */
                .fi-simple-layout::before {
                    content: "";
                    position: fixed;
                    width: 500px; height: 500px;
                    border-radius: 50%;
                    background: rgba(255,255,255,.05);
                    top: -150px; left: -150px;
                    pointer-events: none;
                    z-index: 0;
                }
                .fi-simple-layout::after {
                    content: "";
                    position: fixed;
                    width: 400px; height: 400px;
                    border-radius: 50%;
                    background: rgba(245,158,11,.1);
                    bottom: -120px; right: -100px;
                    pointer-events: none;
                    z-index: 0;
                }

                /* Container tengah */
                .fi-simple-main {
                    background: transparent !important;
                    box-shadow: none !important;
                    padding: 0 !important;
                    width: 100% !important;
                    max-width: 980px !important;
                    margin: 2rem auto !important;
                    position: relative !important;
                    z-index: 10 !important;
                }

                /* Wrapper halaman — posisi relatif untuk absolute panel */
                .fi-simple-page {
                    position: relative !important;
                    min-height: 580px !important;
                    border-radius: 28px !important;
                    overflow: hidden !important;
                    box-shadow: 0 40px 80px rgba(0,0,0,.35), 0 0 0 1px rgba(255,255,255,.1) !important;
                    background: #fff !important;
                    padding: 0 !important;
                    display: block !important;
                }

                /* Section form: margin-left agar brand panel tidak overlap */
                .fi-simple-page > section {
                    background: #fff !important;
                    padding: 3rem !important;
                    display: flex !important;
                    flex-direction: column !important;
                    justify-content: center !important;
                    gap: 1.25rem !important;
                    border-radius: 0 !important;
                    min-height: 580px !important;
                    margin-left: 420px !important;
                }

                /* Sembunyikan heading default Filament — kita pakai punya sendiri di brand panel */
                .fi-simple-header { display: none !important; }

                /* Brand panel kiri — absolute di sisi kiri */
                #simlab-brand-panel {
                    background: linear-gradient(160deg, #5b21b6 0%, #7c3aed 100%);
                    padding: 3rem;
                    display: flex;
                    flex-direction: column;
                    justify-content: space-between;
                    border-right: 1px solid rgba(255,255,255,.12);
                    position: absolute;
                    top: 0; left: 0; bottom: 0;
                    width: 420px;
                    overflow: hidden;
                    z-index: 5;
                }
                #simlab-brand-panel::before {
                    content: "";
                    position: absolute;
                    width: 280px; height: 280px;
                    border-radius: 50%;
                    background: rgba(255,255,255,.05);
                    top: -80px; right: -60px;
                    pointer-events: none;
                }
                #simlab-brand-panel::after {
                    content: "";
                    position: absolute;
                    width: 160px; height: 160px;
                    border-radius: 50%;
                    background: rgba(245,158,11,.12);
                    bottom: -40px; left: -40px;
                    pointer-events: none;
                }

                .slb-logo {
                    display: flex;
                    align-items: center;
                    gap: .75rem;
                }
                .slb-logo-icon {
                    width: 50px; height: 50px;
                    background: #f59e0b;
                    border-radius: 14px;
                    display: flex; align-items: center; justify-content: center;
                    font-size: 1.5rem;
                    box-shadow: 0 8px 20px rgba(245,158,11,.4);
                    flex-shrink: 0;
                }
                .slb-logo-name {
                    color: #fff;
                    font-size: 1.5rem;
                    font-weight: 900;
                    letter-spacing: -.03em;
                    line-height: 1;
                    font-family: "Inter", sans-serif;
                }
                .slb-logo-sub {
                    color: rgba(255,255,255,.5);
                    font-size: .68rem;
                    font-weight: 500;
                    text-transform: uppercase;
                    letter-spacing: .1em;
                    font-family: "Inter", sans-serif;
                }

                .slb-headline {
                    flex: 1;
                    padding: 2rem 0;
                }
                .slb-eyebrow {
                    color: #fcd34d;
                    font-size: .72rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: .12em;
                    margin-bottom: .75rem;
                    font-family: "Inter", sans-serif;
                }
                .slb-headline h2 {
                    color: #fff;
                    font-size: clamp(1.5rem, 2vw, 2rem);
                    font-weight: 900;
                    line-height: 1.2;
                    letter-spacing: -.03em;
                    margin-bottom: 1rem;
                    font-family: "Inter", sans-serif;
                }
                .slb-headline p {
                    color: rgba(255,255,255,.65);
                    font-size: .88rem;
                    line-height: 1.7;
                    font-family: "Inter", sans-serif;
                }

                .slb-features { display: flex; flex-direction: column; gap: .65rem; margin-bottom: 2rem; }
                .slb-feat {
                    display: flex; align-items: center; gap: .6rem;
                    color: rgba(255,255,255,.75);
                    font-size: .83rem;
                    font-weight: 500;
                    font-family: "Inter", sans-serif;
                }
                .slb-dot {
                    width: 6px; height: 6px;
                    border-radius: 50%;
                    background: #fcd34d;
                    flex-shrink: 0;
                }
                .slb-back {
                    color: rgba(255,255,255,.5);
                    font-size: .8rem;
                    text-decoration: none;
                    font-family: "Inter", sans-serif;
                    font-weight: 500;
                    transition: color .2s;
                    display: inline-block;
                }
                .slb-back:hover { color: rgba(255,255,255,.9); }

                /* Inputs */
                .fi-input-wrp .fi-input,
                .fi-fo-text-input input,
                input[type="email"],
                input[type="password"],
                input[type="text"] {
                    border-radius: 10px !important;
                    border: 1.5px solid #e5e7eb !important;
                    font-family: "Inter", sans-serif !important;
                    font-size: .9rem !important;
                    color: #1f2937 !important;
                    background-color: #fff !important;
                    -webkit-text-fill-color: #1f2937 !important;
                    transition: border-color .2s, box-shadow .2s !important;
                }
                .fi-input-wrp .fi-input:focus,
                input[type="email"]:focus,
                input[type="password"]:focus {
                    border-color: #7c3aed !important;
                    box-shadow: 0 0 0 3px rgba(124,58,237,.15) !important;
                    outline: none !important;
                }

                /* Submit button */
                .fi-btn-primary,
                .fi-form-actions .fi-btn {
                    background: linear-gradient(135deg, #5b21b6, #7c3aed) !important;
                    border: none !important;
                    border-radius: 10px !important;
                    font-weight: 700 !important;
                    font-family: "Inter", sans-serif !important;
                    box-shadow: 0 6px 18px rgba(91,33,182,.3) !important;
                    transition: transform .2s, box-shadow .2s !important;
                }
                .fi-btn-primary:hover,
                .fi-form-actions .fi-btn:hover {
                    transform: translateY(-2px) !important;
                    box-shadow: 0 12px 28px rgba(91,33,182,.4) !important;
                }

                /* Labels */
                .fi-fo-field-wrp-label label,
                .fi-label-wrp label {
                    font-weight: 600 !important;
                    color: #1f2937 !important;
                    font-size: .85rem !important;
                }

                /* Forgot password & links */
                .fi-link { color: #7c3aed !important; font-weight: 600 !important; }
                .fi-link:hover { color: #5b21b6 !important; }

                /* Form header (judul login di kolom kanan) */
                .slb-form-header { margin-bottom: .5rem; }
                .slb-form-eyebrow {
                    color: #7c3aed;
                    font-size: .72rem;
                    font-weight: 700;
                    text-transform: uppercase;
                    letter-spacing: .12em;
                    margin-bottom: .6rem;
                    font-family: "Inter", sans-serif;
                }
                .slb-form-title {
                    color: #1f2937;
                    font-size: 1.65rem;
                    font-weight: 900;
                    letter-spacing: -.03em;
                    line-height: 1.1;
                    margin-bottom: .4rem;
                    font-family: "Inter", sans-serif;
                }
                .slb-form-sub {
                    color: #6b7280;
                    font-size: .85rem;
                    line-height: 1.6;
                    font-family: "Inter", sans-serif;
                }

                /* Responsive */
                @media (max-width: 768px) {
                    #simlab-brand-panel { display: none !important; }
                    .fi-simple-page > section { margin-left: 0 !important; padding: 2.5rem 2rem !important; }
                }
                </style>
                ')
            )

            // ── Login page: branding panel kiri ─────────────────────────
            ->renderHook(
                PanelsRenderHook::SIMPLE_PAGE_START,
                fn (): HtmlString => new HtmlString(
                    '<div id="simlab-brand-panel">
                        <div class="slb-logo">
                            <div class="slb-logo-icon">🖥️</div>
                            <div>
                                <div class="slb-logo-name">SIMLAB</div>
                                <div class="slb-logo-sub">Sistem Inventaris Lab TIK</div>
                            </div>
                        </div>
                        <div class="slb-headline">
                            <div class="slb-eyebrow">✦ Platform Manajemen Aset</div>
                            <h2>Kelola Aset Lab<br>dengan Cerdas &amp; Efisien</h2>
                            <p>Inventaris modern untuk manajemen aset, unit barang, dan laporan perbaikan laboratorium secara terpadu.</p>
                        </div>
                        <div class="slb-features">
                            <div class="slb-feat"><span class="slb-dot"></span>Tracking real-time kondisi aset</div>
                            <div class="slb-feat"><span class="slb-dot"></span>Hak akses per laboratorium</div>
                            <div class="slb-feat"><span class="slb-dot"></span>Laporan perbaikan otomatis</div>
                            <div class="slb-feat"><span class="slb-dot"></span>Riwayat perpindahan aset</div>
                        </div>
                        <a href="/" class="slb-back">← Kembali ke halaman utama</a>
                    </div>'
                )
            )

            // ── Header form login (judul di kolom kanan) ─────────────────
            ->renderHook(
                PanelsRenderHook::AUTH_LOGIN_FORM_BEFORE,
                fn (): HtmlString => new HtmlString(
                    '<div class="slb-form-header">
                        <div class="slb-form-eyebrow">✦ Selamat Datang Kembali</div>
                        <h3 class="slb-form-title">Masuk ke Panel Admin</h3>
                        <p class="slb-form-sub">Masukkan kredensial Anda untuk mengakses dashboard inventaris.</p>
                    </div>'
                )
            )

            // ── Resources & Pages ─────────────────────────────────────────
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Pages\Dashboard::class,
            ])

            // ── Widgets (eksplisit — tidak pakai discoverWidgets agar tidak duplikat) ─
            ->widgets([
                \App\Filament\Widgets\StatsOverview::class,
                \App\Filament\Widgets\RecentPerbaikan::class,
                \App\Filament\Widgets\PerbaikanChartWidget::class,
                \App\Filament\Widgets\KondisiUnitChart::class,
            ])

            // ── Middleware ────────────────────────────────────────────────
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
