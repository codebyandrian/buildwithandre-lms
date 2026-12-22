<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kelulusan — BuildWithAndre</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Helvetica', 'Arial', sans-serif;
            background-color: #FFFFFF;
            color: #0F172A;
        }
        .frame-outer {
            position: fixed;
            top: 22px;
            right: 26px;
            bottom: 22px;
            left: 26px;
            border: 3px solid #0F172A;
            background-color: #FFFFFF;
        }
        .frame-gold {
            position: fixed;
            top: 28px;
            right: 32px;
            bottom: 28px;
            left: 32px;
            border: 1px solid #D97706;
        }
        .frame-inner {
            position: fixed;
            top: 33px;
            right: 37px;
            bottom: 33px;
            left: 37px;
            border: 2px solid #0071E3;
            background-color: #FAFCFF;
        }
        .top-ribbon {
            position: fixed;
            top: 33px;
            left: 37px;
            right: 37px;
            height: 10px;
            background-color: #0071E3;
        }
        .content-area {
            position: fixed;
            top: 62px;
            right: 66px;
            bottom: 52px;
            left: 66px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .brand-logo {
            width: 48px;
            height: 48px;
            border-radius: 24px;
            background-color: #0F172A;
        }
        .brand-name {
            font-size: 18px;
            font-weight: bold;
            color: #0F172A;
        }
        .brand-tagline {
            font-size: 10px;
            font-weight: bold;
            color: #0071E3;
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .credential-pill {
            display: inline-block;
            background-color: #EFF6FF;
            color: #0071E3;
            border: 1px solid #93C5FD;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            padding: 7px 15px;
            border-radius: 14px;
        }
        .center-stage {
            text-align: center;
            margin-top: 46px;
        }
        .cert-sub {
            font-size: 11px;
            font-weight: bold;
            color: #D97706;
            letter-spacing: 3.5px;
            text-transform: uppercase;
        }
        .cert-title {
            font-size: 38px;
            font-weight: bold;
            color: #0F172A;
            letter-spacing: 2px;
            margin: 6px 0 0 0;
        }
        .divider-ornament {
            width: 140px;
            height: 2.5px;
            background-color: #0071E3;
            margin: 12px auto 0 auto;
        }
        .presented-label {
            font-size: 14px;
            color: #64748B;
            margin-top: 34px;
        }
        .recipient-name {
            font-family: 'Times New Roman', 'Georgia', serif;
            font-style: italic;
            font-weight: bold;
            font-size: 46px;
            color: #0071E3;
            margin: 10px auto 0 auto;
            padding: 0 46px 8px 46px;
            border-bottom: 1.5px solid #CBD5E1;
            display: inline-block;
        }
        .completion-desc {
            font-size: 13.5px;
            color: #475569;
            margin-top: 26px;
        }
        .course-banner {
            margin: 14px auto 0 auto;
            padding: 16px 32px;
            background-color: #FFFFFF;
            border: 1px solid #BFDBFE;
            border-left: 5px solid #0071E3;
            border-right: 5px solid #0071E3;
            border-radius: 8px;
            display: inline-block;
            min-width: 72%;
        }
        .course-title {
            font-size: 21px;
            font-weight: bold;
            color: #0F172A;
            margin: 0;
        }
        .course-meta {
            font-size: 11px;
            color: #64748B;
            margin-top: 5px;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 108px;
            border-top: 1px solid #E2E8F0;
        }
        .meta-title {
            font-size: 9px;
            font-weight: bold;
            color: #64748B;
            letter-spacing: 1.4px;
            text-transform: uppercase;
        }
        .code-box {
            display: inline-block;
            margin-top: 5px;
            font-family: 'Courier', monospace;
            font-size: 13px;
            font-weight: bold;
            color: #0F172A;
            background-color: #EFF6FF;
            border: 1px solid #BFDBFE;
            padding: 5px 12px;
            border-radius: 5px;
        }
        .date-text {
            font-size: 11px;
            color: #334155;
            margin-top: 7px;
        }
        .verify-note {
            font-size: 9px;
            color: #64748B;
            margin-top: 3px;
        }
        .seal-outer {
            display: inline-block;
            border: 2px solid #D97706;
            padding: 4px;
            border-radius: 12px;
            background-color: #FFFBEB;
        }
        .seal-inner {
            border: 1px solid #0071E3;
            background-color: #EFF6FF;
            padding: 8px 18px;
            border-radius: 8px;
            text-align: center;
        }
        .seal-top {
            font-size: 8px;
            font-weight: bold;
            color: #0071E3;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }
        .seal-year {
            font-size: 15px;
            font-weight: bold;
            color: #0F172A;
            margin: 2px 0;
        }
        .seal-bot {
            font-size: 7.5px;
            font-weight: bold;
            color: #D97706;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }
        .sign-script {
            font-family: 'Times New Roman', 'Georgia', serif;
            font-style: italic;
            font-size: 24px;
            color: #0071E3;
            border-bottom: 1.5px solid #94A3B8;
            padding-bottom: 4px;
            margin-bottom: 6px;
            display: inline-block;
            min-width: 215px;
            text-align: center;
        }
        .signer-name {
            font-size: 13px;
            font-weight: bold;
            color: #0F172A;
        }
        .signer-title {
            font-size: 10px;
            color: #64748B;
            margin-top: 2px;
        }
    </style>
</head>
<body>
    <div class="frame-outer"></div>
    <div class="frame-gold"></div>
    <div class="frame-inner"></div>
    <div class="top-ribbon"></div>

    <div class="content-area">
        <table class="header-table">
            <tr>
                <td style="width: 58px; vertical-align: middle;">
                    @if(file_exists(public_path('images/logo.png')))
                        <img src="{{ public_path('images/logo.png') }}" alt="Logo" class="brand-logo">
                    @else
                        <div style="width:48px;height:48px;border-radius:24px;background:#0071E3;color:#fff;text-align:center;line-height:48px;font-weight:bold;font-size:19px;">B</div>
                    @endif
                </td>
                <td style="vertical-align: middle;">
                    <div class="brand-name">BuildWith<span style="color:#0071E3;">Andre</span></div>
                    <div class="brand-tagline">Academy &bull; Digital Learning Platform</div>
                </td>
                <td style="text-align: right; vertical-align: middle;">
                    <span class="credential-pill">Official Verified Credential</span>
                </td>
            </tr>
        </table>

        <div class="center-stage">
            <div class="cert-sub">Certificate of Completion</div>
            <h1 class="cert-title">SERTIFIKAT KELULUSAN</h1>
            <div class="divider-ornament"></div>

            <div class="presented-label">Dengan bangga diberikan kepada:</div>
            <div class="recipient-name">{{ $certificate->user->name }}</div>

            <div class="completion-desc">
                Telah berhasil menyelesaikan seluruh kurikulum pembelajaran dan studi kasus pada kelas:
            </div>

            <div class="course-banner">
                <div class="course-title">{{ $certificate->course->title }}</div>
                <div class="course-meta">
                    Kategori: <strong>{{ $certificate->course->category->name ?? 'Teknologi & Desain' }}</strong>
                    &nbsp;&bull;&nbsp;
                    Tingkat: <strong style="text-transform: uppercase;">{{ $certificate->course->level ?? 'All Levels' }}</strong>
                </div>
            </div>
        </div>

        <table class="footer-table">
            <tr>
                <td style="width: 42%; vertical-align: bottom; text-align: left; padding-top: 16px;">
                    <div class="meta-title">ID Kredensial Sertifikat</div>
                    <div><span class="code-box">{{ $certificate->certificate_code }}</span></div>
                    <div class="date-text">Diterbitkan pada: <strong>{{ $certificate->issued_at->format('d F Y') }}</strong></div>
                    <div class="verify-note">Cek keaslian sertifikat pada portal resmi BuildWithAndre</div>
                </td>

                <td style="width: 16%; vertical-align: bottom; text-align: center; padding-top: 16px;">
                    <div class="seal-outer">
                        <div class="seal-inner">
                            <div class="seal-top">Verified</div>
                            <div class="seal-year">2026</div>
                            <div class="seal-bot">Official</div>
                        </div>
                    </div>
                </td>

                <td style="width: 42%; vertical-align: bottom; text-align: right; padding-top: 16px;">
                    <div class="sign-script">Andrian F.R.</div>
                    <div class="signer-name">Ahmad Andrian Fitzal Rahman</div>
                    <div class="signer-title">Founder &amp; Lead Mentor, BuildWithAndre</div>
                </td>
            </tr>
        </table>
    </div>
</body>
</html>