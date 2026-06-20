@extends('layouts.app')

@section('content')
<style>
    .login-shell {
        --forest: #0f5c4a;
        --leaf: #2fa84f;
        --lime: #8bc540;
        --sun: #f2b83d;
        --moss: #d7e9ad;
        --mist: #eef8f3;
        --ink: #123127;
        min-height: calc(100vh - 11rem);
        display: flex;
        align-items: center;
    }

    .login-board {
        position: relative;
        overflow: hidden;
        border: 0;
        border-radius: 28px;
        background:
            radial-gradient(circle at top left, rgba(139, 197, 64, 0.28), transparent 31%),
            radial-gradient(circle at bottom right, rgba(47, 168, 79, 0.16), transparent 30%),
            linear-gradient(135deg, #f4fbec 0%, #ffffff 46%, #eef9ef 100%);
        box-shadow: 0 24px 70px rgba(15, 92, 74, 0.15);
    }

    .login-board::before,
    .login-board::after {
        content: "";
        position: absolute;
        border-radius: 999px;
        z-index: 0;
    }

    .login-board::before {
        width: 420px;
        height: 420px;
        top: -210px;
        left: -110px;
        background: radial-gradient(circle, rgba(139, 197, 64, 0.24), transparent 68%);
    }

    .login-board::after {
        width: 340px;
        height: 340px;
        right: -90px;
        bottom: -150px;
        background: radial-gradient(circle, rgba(47, 168, 79, 0.22), transparent 70%);
    }

    .login-panel,
    .login-form-card {
        position: relative;
        z-index: 1;
    }

    .login-panel {
        padding: 3rem 3rem 2.75rem;
        color: var(--ink);
    }

    .login-kicker {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.45rem 0.9rem;
        border-radius: 999px;
        background: rgba(15, 92, 74, 0.08);
        color: var(--forest);
        font-size: 0.85rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .login-title {
        max-width: 12ch;
        margin-top: 1.25rem;
        margin-bottom: 1rem;
        font-size: clamp(2.3rem, 4vw, 3.8rem);
        line-height: 0.95;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .login-copy {
        max-width: 48ch;
        color: rgba(18, 49, 39, 0.8);
        font-size: 1.02rem;
        line-height: 1.7;
    }

    .info-grid {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        margin-top: 1.75rem;
    }

    .info-chip {
        display: inline-flex;
        align-items: center;
        gap: 0.55rem;
        padding: 0.75rem 1rem;
        border-radius: 18px;
        color: #fff;
        font-weight: 700;
        box-shadow: 0 12px 22px rgba(0, 0, 0, 0.08);
    }

    .info-chip span:first-child {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.8rem;
        height: 1.8rem;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.18);
        font-size: 0.85rem;
    }

    .info-ptj { background: linear-gradient(135deg, #0b6f3a, #07512b); }
    .info-award { background: linear-gradient(135deg, #f2b83d, #c58a12); }
    .info-green { background: linear-gradient(135deg, #2fa84f, #14793a); }
    .info-link { background: linear-gradient(135deg, #5fae3b, #0f6a46); }

    .impact-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }

    .impact-tile {
        padding: 1.1rem 1rem;
        border: 1px solid rgba(15, 92, 74, 0.08);
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.72);
        backdrop-filter: blur(8px);
    }

    .impact-value {
        display: block;
        color: var(--forest);
        font-size: 1.1rem;
        font-weight: 800;
        letter-spacing: -0.03em;
    }

    .impact-label {
        display: block;
        margin-top: 0.3rem;
        color: rgba(18, 49, 39, 0.72);
        font-size: 0.92rem;
        line-height: 1.55;
    }

    .login-form-wrap {
        padding: 1.5rem;
    }

    .login-form-card {
        height: 100%;
        padding: 2rem;
        border: 1px solid rgba(15, 92, 74, 0.08);
        border-radius: 24px;
        background: rgba(255, 255, 255, 0.92);
        box-shadow: 0 16px 38px rgba(18, 49, 39, 0.08);
        backdrop-filter: blur(10px);
    }

    .login-form-card h4 {
        margin-bottom: 0.5rem;
        color: #10281f;
        font-size: 2rem;
        font-weight: 800;
        letter-spacing: -0.04em;
    }

    .login-form-card p {
        margin-bottom: 1.5rem;
        color: rgba(18, 49, 39, 0.68);
    }

    .login-form-card .form-label {
        color: #214538;
        font-weight: 700;
    }

    .login-form-card .form-control {
        min-height: 3.25rem;
        border-radius: 16px;
        border-color: rgba(15, 92, 74, 0.14);
        background: rgba(244, 251, 236, 0.72);
    }

    .login-form-card .form-control:focus {
        border-color: rgba(47, 168, 79, 0.38);
        box-shadow: 0 0 0 0.25rem rgba(47, 168, 79, 0.13);
        background: #fff;
    }

    .login-form-card .form-check-label {
        color: rgba(18, 49, 39, 0.74);
    }

    .btn-sustainability {
        min-height: 3.25rem;
        border: 0;
        border-radius: 16px;
        background: linear-gradient(135deg, var(--forest), var(--leaf));
        box-shadow: 0 16px 28px rgba(15, 92, 74, 0.22);
        font-weight: 700;
    }

    .btn-sustainability:hover,
    .btn-sustainability:focus {
        background: linear-gradient(135deg, #0d503f, #347e58);
    }

    .login-note {
        margin-top: 1rem;
        color: rgba(18, 49, 39, 0.62);
        font-size: 0.9rem;
    }

    .login-mini-link {
        color: var(--forest);
        font-weight: 700;
        text-decoration: none;
    }

    .login-mini-link:hover {
        text-decoration: underline;
    }

    @media (max-width: 991.98px) {
        .login-panel {
            padding: 2rem 2rem 0.5rem;
        }

        .login-form-wrap {
            padding: 0 2rem 2rem;
        }

        .login-title {
            max-width: none;
        }
    }

    @media (max-width: 767.98px) {
        .login-shell {
            min-height: auto;
        }

        .impact-grid {
            grid-template-columns: 1fr;
        }

        .login-panel,
        .login-form-wrap {
            padding-left: 1.25rem;
            padding-right: 1.25rem;
        }

        .login-form-card {
            padding: 1.5rem;
        }
    }
</style>

<section class="login-shell">
    <div class="container">
        <div class="login-board">
            <div class="row g-0 align-items-stretch">
                <div class="col-lg-7">
                    <div class="login-panel">
                        <div class="login-kicker">Portal Penilaian Green Leaf UTMCS</div>
                        <h1 class="login-title">Penyertaan lestari untuk fakulti, pejabat dan kolej kediaman.</h1>
                        <p class="login-copy">
                            Platform ini menyokong penghantaran maklumat PTJ, semakan evaluator, dan rujukan bukti berasaskan pautan bagi memudahkan analisis pemarkahan Green Leaf secara lebih tersusun.
                        </p>

                        <div class="info-grid" aria-label="Sorotan Green Leaf">
                            <div class="info-chip info-ptj"><span>PTJ</span><span>Penyertaan wajib</span></div>
                            <div class="info-chip info-award"><span>RM</span><span>Hadiah & trofi</span></div>
                            <div class="info-chip info-green"><span>GL</span><span>Anugerah Green Leaf</span></div>
                            <div class="info-chip info-link"><span>URL</span><span>Bukti melalui pautan</span></div>
                        </div>

                        <div class="impact-grid">
                            <div class="impact-tile">
                                <span class="impact-value">Penyertaan Wajib Kepada Semua PTJ</span>
                                <span class="impact-label">Semua pusat tanggungjawab diwajibkan menyertai. Kegagalan berbuat demikian memerlukan surat tunjuk sebab kepada pihak urusetia.</span>
                            </div>
                            <div class="impact-tile">
                                <span class="impact-value">Kategori Dipertandingkan</span>
                                <span class="impact-label">Melibatkan Fakulti, Pejabat, Kolej Kediaman dan COE / HICOE dalam penilaian Green Leaf.</span>
                            </div>
                            <div class="impact-tile">
                                <span class="impact-value">Syarat Penerafan Green Leaf</span>
                                <span class="impact-label">Trofi dan wang kemenangan hanya diberikan kepada PTJ dengan penerafan 4 Green Leaf ke atas, manakala sijil penghargaan untuk 3 Green Leaf ke atas.</span>
                            </div>
                            <div class="impact-tile">
                                <span class="impact-value">Hadiah Utama & Analisis Pemarkahan</span>
                                <span class="impact-label">Johan menerima RM1,000.00 dan trofi, naib johan serta tempat ketiga menerima ganjaran wang tunai. Sijil penyertaan dan analisis prestasi pemarkahan turut disediakan.</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="login-form-wrap">
                        <div class="login-form-card">
                            <h4>Log masuk</h4>
                            <p>Akses sistem penyertaan dan penilaian Green Leaf UTMCS.</p>

                            <form method="POST" action="{{ route('login.attempt') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label">Emel</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Kata Laluan</label>
                                    <input type="password" name="password" class="form-control" required>
                                </div>
                                <div class="form-check mb-4">
                                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                                    <label class="form-check-label" for="remember">Ingat saya</label>
                                </div>
                                <button type="submit" class="btn btn-sustainability text-white w-100">Log Masuk</button>
                            </form>

                            <div class="login-note">
                                Hubungi urusetia atau muat turun maklumat lanjut di
                                <a class="login-mini-link" href="https://sustainable.utm.my/green-leaf-2026/" target="_blank" rel="noopener noreferrer">sustainable.utm.my/green-leaf-2026/</a>.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
