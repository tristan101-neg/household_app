<?php
// index.php — Eastern Samar Household landing page

$e = fn($v) => htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8');
$stats = ['Households' => 0, 'Residents' => 0, 'Assistance Received' => 0];
try {
    require_once __DIR__ . '/includes/config.php';
    $pdo = getDB();
    $stats['Households']          = (int)$pdo->query("SELECT COUNT(*) FROM households")->fetchColumn();
    $stats['Residents']           = (int)$pdo->query("SELECT COUNT(*) FROM persons")->fetchColumn();
    $stats['Assistance Received'] = (int)$pdo->query("SELECT COUNT(*) FROM received_benefits")->fetchColumn();
} catch (Throwable $ex) {
    // error_log($ex->getMessage());  // uncomment to see the reason in your hosting error log
}
$maxStat = max(1, ...array_values($stats));

// Finds assets/lip/img-N.* so the file extension doesn't matter (.jpg/.png/.webp)
$imgFor = function ($n) {
    $f = glob(__DIR__ . "/assets/lip/img-$n.*");
    return $f ? 'assets/lip/' . basename($f[0]) : '';
};

// "In the community" highlights: [title, description, facebook link]
// Order matches assets/lip/img-1 ... img-6
$highlights = [
  ['Conversion of Eastern Samar Provincial Hospital (ESPH) to tertiary hospital',
   'Matagumpay na naaprubahan ng Committee on Health sa Kongreso ang ating panukalang batas na naglalayong gawing isang tertiary hospital ang Eastern Samar Provincial Hospital (ESPH) at tatawaging Eastern Samar Training and Regional Medical Center.',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid0J43eqvgDL5EK9ogJC79jgJn9N6taxkkDUMwuiMAvKPtXZaoBwBAZAGMYFACGSzdel'],
  ['Scholarship Grant sa ilalim ng SMART grant program ng CHED',
   'Nais kong batiin at pasalamatan si Shyla Karylie Cabrera sa kanyang obra na ibinigay sa akin, isang 3rd-year Political Science student sa Eastern Samar State University.',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid034DMHj7DUnqgTotkrMx1fLyaC5DWZgJy58388rzkeNziDgDojv1wcugjJfP7wPM2Fl'],
  ['Maslog, Eastern Samar Medical Outreach',
   'Katuwang and 1Life, DOH, at ang LGU Maslog, sa ika-9 na araw, dumayo tayo sa bayan ng Maslog, 352 po na ating mga kababayan doon ang nabigyan ng libreng serbisyo medical.',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid0mzPyWugMYorVyvzsYSUFjKPJzPMbb6Es7MC9VfNDjMAepM9CCiBzBtiue929ngUxl'],
  ['Balangkayan, Eastern Samar construction of seawall',
   'Pinangunahan natin ang ginawang Groundbreaking Ceremony sa bayan ng Balangkayan, Eastern Samar para sa construction of seawall na may habang 356.317 meters at nagkakahalaga ng ₱50-Million.',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid0Z3goZ1Gfn4HqyVqsscyF1P4aWdGPQrf9Mq12KhzctjczxLPhEDvD7yYkL6YoiUvHl'],
  ['Pagbibigay Pugay sa mga Atletang Estehanon',
   'Binigyang pugay natin ang ating mga kampeon sa EVRAA 2024, ang team ng Kidlat Este Football (Secondary Boys) at Futsal (Secondary Girls) na parehong nagmula sa Taft National Highschool. Nag host tayo ng lunch sa kanila at binigyan ng Certificate of Appreciation bilang pagkilala sa kanilang pagpupunyagi. Saludo ako sa inyong lahat!',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid02JaJAQqqd4P99v5GM8K7uCaqMqAtVt24r7C44iQrMQbCYochkL4VQ66Ny4EYYorBnl'],
  ['Tulong Pinansyal 1300+ na mga Benepisyaryo sa Bayan ng Oras',
   'Katuwang ang Department of Social Welfare and Development (DSWD), matagumpay po nating naipamahagi ang tulong pinansyal para sa mahigit 1300 na mga benepisyaryo sa bayan ng Oras, Eastern Samar. Ang bawat isa ay nakatanggap ng ₱3,000 halaga ng ayuda na pinondohan ng ating tanggapan.',
   'https://www.facebook.com/NonoyLibanan/posts/pfbid0fGqxVEBMty2DERz42ouTCG5NC2XtDs18yTKq6juCbMs4h3961mbGK1DYUcZcE7SKl'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Eastern Samar Household</title>
<?php include __DIR__ . '/includes/pwa.php'; ?>
<link rel="icon" type="image" href="/assets/logo/mcl-cares-lg.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=EB+Garamond:wght@400;500&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root { --ink:#1e1e1e; --muted:#6b6a66; --line:#dcdcde; --blue:#2631fd; --red:#f11616; --dark:#1e1e1e; --navy:#0c1a55; --panel:#f6f7f7;
        --display:'Anton','Arial Narrow',Impact,sans-serif; --serif:'EB Garamond',Georgia,serif; --font:'Inter',-apple-system,'Helvetica Neue',Arial,sans-serif; }
html { scroll-padding-top:120px; }
body { background:#fff; color:var(--ink); font-family:var(--font); font-size:.92rem; line-height:1.6; -webkit-font-smoothing:antialiased; }
a { color:var(--blue); }
h2.sec { font-size:1.35rem; font-weight:600; margin:0 0 16px; line-height:1.2; }
.wrap { max-width:1180px; margin:0 auto; padding:0 24px; }

/* Dark nav + sub-bar */
.topbar { background: #f11616; color:#fff; position:sticky; top:0; z-index:100; }
.topbar .wrap, .subbar .wrap { display:flex; align-items:center; gap:24px; }
.topbar .wrap { height:56px; }
.nav-brand { display:inline-flex; align-items:center; gap:10px; font-family:var(--display); font-size:1.5rem; text-transform:uppercase; color:#fff; text-decoration:none; white-space:nowrap; }
.nav-brand img { height:36px; width:auto; display:block; filter: drop-shadow(0 0 1px #fff) drop-shadow(0 0 1px #fff) drop-shadow(0 0 1px #fff); }
.topbar a.nl, .subbar a { color:#fff; text-decoration:none; font-size:.85rem; }
.topbar a.nl:hover, .subbar a:hover { text-decoration:underline; }
.nav-sp { flex:1; }
.btn { display:inline-flex; align-items:center; justify-content:center; font:600 .85rem var(--font); padding:10px 22px; border:1px solid var(--blue); background:var(--blue); color:#fff; cursor:pointer; text-decoration:none; border-radius:2px; transition:background .15s,color .15s; }
.btn:hover { background:var(--ink); border-color:var(--ink); color:#fff; }
.btn.alt { background:#fff; color:var(--blue); }
.btn.alt:hover { background:var(--blue); color:#fff; border-color:var(--blue); }
.btn.sm { padding:8px 16px; }
.subbar { background:#2c3338; border-top:1px solid #3c434a; }
.subbar .wrap { height:48px; }
.topbar .btn:hover { background:#1a23c9; border-color:#1a23c9; color:#fff; }

/* Title block */
.title-block { padding:44px 0 28px; }
.title-block h1 { font-family:var(--serif); font-weight:400; font-size:2.6rem; line-height:1.1; }
.author { display:inline-flex; align-items:center; gap:10px; margin-top:14px; font-size:.85rem; }
.author .av { width:40px; height:40px; border-radius:50%; border:1px solid var(--blue); overflow:hidden; flex:none; }
.author .av img { display:block; width:100%; height:100%; object-fit:cover; object-position:center top; }

/* Two-column body */
.cols { display:grid; grid-template-columns:1fr 340px; gap:56px; padding-bottom:64px; }
.preview { border:1px solid var(--line); margin-bottom:36px; background:#fff; }
.preview-hero { position:relative; min-height:360px; background:linear-gradient(120deg,#0c1a55 55%,#2631fd); color:#fff; overflow:hidden; display:flex; align-items:center; }
.preview-hero .copy { position:relative; z-index:2; padding:40px; max-width:58%; }
.preview-hero h2 { font-family:var(--display); font-weight:400; font-size:clamp(2rem,5vw,3.6rem); text-transform:uppercase; line-height:.98; margin-bottom:12px; }
.preview-hero p { font-size:.88rem; opacity:.85; margin-bottom:18px; }
.preview-hero img { position:absolute; right:4%; bottom:0; height:92%; width:auto; }
.preview-feats { display:grid; grid-template-columns:repeat(3,1fr); gap:16px; padding:24px 16px; text-align:center; }
.preview-feats i { font-size:1.4rem; color:var(--blue); }
.preview-feats strong { display:block; margin-top:6px; font-size:.85rem; }
.preview-feats span { font-size:.75rem; color:var(--muted); }
.lead { font-size:.95rem; margin-bottom:36px; }
.block { margin-bottom:40px; }
.link-list { line-height:1.9; font-size:.82rem; color:var(--muted); }

/* Photo grid (Patterns-style) */
.pat-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:14px; }
.pat { border:1px solid var(--line); padding:10px; background:#fff; }
.pat img { display:block; width:100%; height:300px; object-fit:cover; object-position:center top; filter:grayscale(.6); transition:filter .3s; }
.pat:hover img { filter:none; }
.pat figcaption { margin-top:8px; font-size:.75rem; color:var(--muted); }

/* Community highlight cards (clickable -> Facebook post) */
a.pat.news { display:flex; flex-direction:column; color:inherit; text-decoration:none; transition:border-color .15s; }
.pat.news img { height:220px; background:#f1f1f1; }
.pat.news strong { display:block; margin-top:10px; font-size:.9rem; line-height:1.3; }
.pat.news p { margin-top:6px; font-size:.78rem; color:var(--muted); display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; }
.pat.news .more { display:block; margin-top:auto; padding-top:8px; padding-right:12px; text-align:right; font-size:1.1rem; color:var(--blue); transition:transform .15s; }
.pat.news:hover .more { transform:translateX(4px); }
.pat.news:hover { border-color:var(--blue); }

.map-box { border:1px solid var(--line); overflow:hidden; }

/* Sidebar */
.side h3 { font-size:1.15rem; font-weight:600; margin:0 0 12px; }
.side .box { margin-bottom:36px; }
.side p { font-size:.85rem; margin-bottom:14px; }
.btn-row { display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:18px; }
.meta { width:100%; border-collapse:collapse; font-size:.82rem; margin-bottom:10px; }
.meta td { padding:9px 0; border-bottom:1px solid var(--line); }
.meta td:last-child { text-align:right; }
.bars .row { display:grid; grid-template-columns:120px 1fr 56px; gap:10px; align-items:center; font-size:.78rem; padding:4px 0; }
.bars .row i { display:block; height:16px; background:var(--panel); }
.bars .row i b { display:block; height:100%; background:#e26f56; }
.bars .row span { color:var(--blue); }
.bars .row span:last-child { text-align:right; }
.crow { display:flex; gap:10px; font-size:.85rem; margin-bottom:12px; }
.crow i { color:var(--red); }
.side ul { list-style:none; font-size:.85rem; line-height:2; }

/* Prev/next bar + footer */
.pn { border-top:1px solid var(--line); }
.pn .wrap { display:flex; justify-content:space-between; padding-top:18px; padding-bottom:18px; font-size:.85rem; }
.pn a { text-decoration:none; }
.page-footer { background: var(--navy); position: relative; overflow: hidden; padding: 56px 36px 0; }
.footer-map-bg { position: absolute; top: 50%; right: -40px; transform: translateY(-50%); width: 420px; height: 420px; opacity: .14; z-index: 0; pointer-events: none; filter: grayscale(1) brightness(2); }
.footer-top { position: relative; z-index: 1; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 48px; max-width: 1300px; margin: 0 auto; padding-bottom: 48px; }
.footer-brand { max-width: 360px; }
.footer-brand img { height: 48px; margin-bottom: 20px; display: block; }
.footer-brand p { font-size: .85rem; color: rgba(255,255,255,.72); line-height: 1.7; margin-bottom: 20px; }
.footer-socials { display: flex; gap: 10px; }
.footer-socials a { width: 36px; height: 36px; background: rgba(255,255,255,.1); display: flex; align-items: center; justify-content: center; color: #fff; font-size: 1rem; text-decoration: none; transition: background .15s, color .15s; }
.footer-socials a:hover { background: var(--blue); color: #fff; }
.footer-contact h6 { font-family: var(--display); font-weight: 400; font-size: 1.5rem; letter-spacing: .02em; text-transform: uppercase; color: #fff; margin-bottom: 18px; }
.footer-contact p { font-size: .85rem; color: rgba(255,255,255,.8); line-height: 1.7; margin-bottom: 16px; }
.footer-contact p strong { color: #fff; }
.footer-contact a { color: rgba(255,255,255,.8); text-decoration: none; }
.footer-contact a:hover { color: var(--blue); }
.footer-bottom { position: relative; z-index: 1; border-top: 1px solid rgba(255,255,255,.2); margin: 0 -36px; padding: 20px 36px; display: flex; justify-content: space-between; gap: 16px; font-size: .62rem; font-weight: 700; letter-spacing:.1em; text-transform:uppercase; color:rgba(255,255,255,.75); }

.box-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(190px,1fr)); gap:12px; }
.box-grid a { display:flex; align-items:center; gap:10px; padding:14px 16px; border:1px solid var(--line); background:#fff; color:var(--ink); text-decoration:none; font-size:.85rem; font-weight:500; line-height:1.3; transition:border-color .15s,color .15s; }
.box-grid a i { color:var(--blue); font-size:1.2rem; flex:none; }
.box-grid a:hover { border-color:var(--blue); color:var(--blue); }
.box-grid.static div { display:flex; align-items:center; gap:10px; padding:14px 16px; border:1px solid var(--line); background:#fff; color:var(--ink); font-size:.85rem; font-weight:500; line-height:1.3; cursor:default; }
.box-grid.static div i { color:var(--blue); font-size:1.2rem; flex:none; }

@media (max-width:991px) {
  .cols { grid-template-columns:1fr; gap:36px; }
  .nav-l { display:none; } .subbar .wrap { overflow-x:auto; overflow-y:hidden; gap:20px; scrollbar-width:none; -webkit-overflow-scrolling:touch; } .subbar .wrap::-webkit-scrollbar { display:none; } .subbar .nav-sp { display:none; } .subbar a { white-space:nowrap; flex-shrink:0; }
  .preview-hero .copy { max-width:100%; padding:28px 20px 220px; }
  .preview-hero img { right:50%; transform:translateX(50%); height:200px; }
  .pat img { height:220px; }
}
@media (max-width:575px) { .title-block h1 { font-size:2rem; } .preview-feats { grid-template-columns:1fr; } .pat-grid { grid-template-columns:1fr; } }

@media (max-width: 767px) {
    .page-footer { padding: 40px 20px 0; }
    .footer-top { flex-direction: column; gap: 36px; padding-bottom: 36px; }
    .footer-map-bg { width: 280px; height: 280px; right: -60px; opacity: .1; }
    .footer-bottom { margin: 0 -20px; padding: 20px; flex-direction: column; text-align: center; }
}

/* ===== Login modal (unchanged) ===== */
.modal-overlay { position:fixed; inset:0; z-index:1000; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.85); opacity:0; pointer-events:none; transition:opacity .28s ease; }
.modal-overlay.open { opacity:1; pointer-events:all; }
.modal-box { width:100vw; height:100vh; background:#fff; padding:24px; position:relative; transform:translateY(16px); transition:transform .3s ease; display:flex; flex-direction:column; align-items:center; justify-content:center; overflow-y:auto; text-align:center; isolation:isolate; }
.modal-overlay.open .modal-box { transform:translateY(0); }
.modal-logo-badge { width:140px; height:140px; border-radius:50%; background:#fff; border:1px solid rgba(17,17,17,.22); display:flex; align-items:center; justify-content:center; margin:0 auto 28px; padding:18px; }
.modal-logo-badge img { width:100%; height:auto; object-fit:contain; }
.modal-form-inner { width:100%; max-width:420px; margin:0 auto; }
.modal-title { font-family:var(--display); font-weight:400; font-size:3.2rem; text-transform:uppercase; margin-bottom:22px; line-height:1; }
.field-g { margin-bottom:16px; text-align:left; }
.field-w { position:relative; }
.field-w input { width:100%; height:56px; padding:16px; border:1px solid rgba(17,17,17,.55); border-radius:0; font:1rem var(--font); color:var(--ink); background:#fff; outline:none; transition:border-color .15s,box-shadow .15s; }
.field-w input:hover, .field-w input:focus { border-color:var(--ink); }
.field-w input:focus { box-shadow:0 0 0 1px var(--ink); }
.field-w label { position:absolute; left:12px; top:50%; transform:translateY(-50%); padding:0 4px; background:#fff; color:var(--muted); font-size:1rem; line-height:1; pointer-events:none; transition:top .15s,font-size .15s,color .15s; }
.field-w input:focus + label, .field-w input:not(:placeholder-shown) + label, .field-w input:-webkit-autofill + label { top:0; font-size:.72rem; letter-spacing:.06em; text-transform:uppercase; }
.field-w input:focus + label { color:var(--ink); }
.tog-pass { position:absolute; right:14px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:var(--muted); }
#panePassword .field-w input#password { padding-right:48px; }
.field-g.has-error .field-w input { border-color:#ff5a4f; color:#ff5a4f; }
.field-g.has-error .field-w input:focus { box-shadow:0 0 0 1px #ff5a4f; }
.field-g.has-error .field-w label, .field-g.has-error .field-w input:focus + label { color:#ff5a4f; }
.field-g .field-error-text { display:none !important; }
.modal-btn-row { display:flex; gap:12px; margin-top:24px; }
.btn-close-modal, .btn-submit { flex:1; height:50px; border-radius:0; font:1rem var(--display); letter-spacing:.06em; text-transform:uppercase; cursor:pointer; transition:background .15s,color .15s; }
.btn-close-modal { background:transparent; color:var(--ink); border:1px solid var(--ink); }
.btn-close-modal:hover { background:#e9ecef; color:var(--ink); border-color:var(--ink); }
.btn-submit { background:var(--blue); border:1px solid var(--blue); color:#fff; }
.btn-submit:hover { background:#1a23c9; border-color:#1a23c9; }
.btn-submit:disabled { opacity:1; cursor:default; }
.btn-submit.is-loading, .btn-submit.is-loading:disabled { background:var(--blue); border:1px solid var(--blue); display:flex; align-items:center; justify-content:center; }
.login-spinner { display:block; width:22px; height:22px; border:3px solid rgba(255,255,255,.35); border-top-color:#fff; border-radius:50%; animation:loginSpin .7s linear infinite; }
@keyframes loginSpin { to { transform:rotate(360deg); } }
.success-popup { border-radius:0 !important; }

.bars .row span:first-child { color:var(--ink); text-transform:uppercase; font-weight:600; letter-spacing:.03em; }

/* ===== Install-app banner ===== */
.install-bar { position:fixed; left:12px; right:12px; bottom:calc(12px + env(safe-area-inset-bottom)); z-index:900; max-width:520px; margin:0 auto; background:#1e1e1e; color:#fff; padding:12px 12px 12px 14px; align-items:center; gap:12px; box-shadow:0 6px 24px rgba(0,0,0,.25); }
.install-bar img { width:40px; height:40px; flex:none; background:#fff; padding:3px; }
.install-bar .ib-text { flex:1; min-width:0; font-size:.85rem; line-height:1.3; }
.install-bar .ib-text b { display:block; font-size:.92rem; }
.install-bar .ib-go { flex:none; height:38px; padding:0 16px; border:0; background:var(--blue); color:#fff; font:600 .8rem var(--font); text-transform:uppercase; letter-spacing:.04em; cursor:pointer; }
.install-bar .ib-x { flex:none; width:32px; height:32px; border:0; background:none; color:#aeb6c2; font-size:1.3rem; line-height:1; cursor:pointer; }
html.install-dismissed .install-bar { display:none !important; }
</style>
</head>
<body>

<!-- ===== Top nav + sub-bar ===== -->
<header class="topbar">
    <div class="wrap">
        <a href="#top" class="nav-brand">
            <img src="assets/logo/mcl-cares-lg.png" alt="MCL logo">
            MCL Cares
        </a>
        <span class="nav-sp"></span>
        <button class="btn sm" data-open-login>Get Started</button>
    </div>
    <div class="subbar">
        <div class="wrap">
            <a href="#top">Household</a>
            <span class="nav-sp"></span>
            <a href="records.php">Track Record</a>
            <a href="services.php">Services</a>
            <a href="contact.php">Contact</a>
            <a href="https://4ps.mclcares.com/" target="_blank" rel="noopener">4Ps</a>
        </div>
    </div>
</header>

<main class="wrap" id="top">
    <div class="title-block">
        <h1>Eastern Samar Household</h1>
        <div class="author"><span class="av"><img src="assets/img/cong.png" alt="Cong. Marcelino C. Libanan"></span>
            <a href="profile.php">Cong. Marcelino C. Libanan</a></div>
    </div>

    <div class="cols">
        <!-- ===== LEFT COLUMN ===== -->
        <div>
            <div class="preview">
                <div class="preview-hero">
                    <div class="copy">
                        <h2>Leading with integrity and passion</h2>
                        <p>House Minority Leader &amp; 4Ps Partylist Representative.</p>
                    </div>
                    <img src="assets/img/cong.png" alt="Cong. Nonoy Libanan">
                </div>
                <div class="preview-feats">
                    <div><i class="bi bi-file-earmark-text"></i><strong>166 Bills Authored</strong><span>Principal-authored legislation.</span></div>
                    <div><i class="bi bi-bank"></i><strong>20 Laws Enacted</strong><span>Signed into law.</span></div>
                    <div><i class="bi bi-buildings"></i><strong>120 Projects</strong><span>Delivered across Eastern Samar.</span></div>
                </div>
            </div>

            <p class="lead">Eastern Samar Household is the official page of Cong. Marcelino "Nonoy" Libanan, with social services for the people of Eastern Samar and secure staff access to the household registry.</p>

            <div class="block" id="values">
                <h2 class="sec">Core Values</h2>
                <div class="box-grid static">
                    <div><i class="bi bi-shield-check"></i>Integrity Champion</div>
                    <div><i class="bi bi-bank"></i>Governance Advocate</div>
                    <div><i class="bi bi-award"></i>Public Service Exemplar</div>
                    <div><i class="bi bi-hammer"></i>Justice Defender</div>
                    <div><i class="bi bi-journal-text"></i>Legislative Leader</div>
                    <div><i class="bi bi-people"></i>Community Empowerment Advocate</div>
                </div>
            </div>

            <!-- ===== In the community (click a card -> opens its Facebook post) ===== -->
            <div class="block" id="gallery">
                <h2 class="sec">Leading with integrity and passion</h2>
                <div class="pat-grid">
                    <?php foreach ($highlights as $i => $h): ?>
                    <a class="pat news" href="<?= $e($h[2]) ?>" target="_blank" rel="noopener">
                        <img src="<?= $e($imgFor($i + 1)) ?>" alt="<?= $e($h[0]) ?>" loading="lazy">
                        <strong><?= $e($h[0]) ?></strong>
                        <p><?= $e($h[1]) ?></p>
                        <span class="more"><i class="bi bi-arrow-right"></i></span>
                    </a>
                    <?php endforeach; ?>
                </div>
                <a href="records.php" class="btn alt" style="margin-top:18px;">View all records</a>
            </div>

            <div class="block" id="services">
                <h2 class="sec">Social Services Offered</h2>
                <div class="box-grid">
                    <a href="services.php?s=medicine"><i class="bi bi-capsule"></i>Medicine Assistance</a>
                    <a href="services.php?s=hospital-bill"><i class="bi bi-hospital"></i>Hospital Bill Assistance</a>
                    <a href="services.php?s=laboratory"><i class="bi bi-clipboard2-pulse"></i>Laboratory Assistance</a>
                    <a href="services.php?s=funeral"><i class="bi bi-flower1"></i>Funeral / Burial Assistance</a>
                    <a href="services.php?s=dialysis"><i class="bi bi-heart-pulse"></i>Chemo, Dialysis &amp; PT Assistance</a>
                    <a href="services.php?s=indigent"><i class="bi bi-people"></i>Assistance to Indigent Patients</a>
                </div>
            </div>

            <div class="block" id="office">
                <h2 class="sec">Office Location</h2>
                <div class="map-box">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4417.123!2d125.438633!3d11.615653!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3308e4575e7de243%3A0x73671d688f1d2221!2sBaybay%20Blvd%2C%20City%20of%20Borongan%2C%20Eastern%20Samar!5e0!3m2!1sen!2sph!4v1700000000000!5m2!1sen!2sph" width="100%" height="380" style="display:block;border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>

        <!-- ===== SIDEBAR ===== -->
        <aside class="side">
            <div class="box">
                <h3>Household Registry</h3>
                <p>Authorized staff can sign in to manage household and resident records.</p>
            </div>

            <div class="box" id="trackRecord">
                <h3>Households &amp; Assistance</h3>
                <table class="meta">
                    <?php foreach ($stats as $label => $n): ?>
                    <tr><td><?= $e($label) ?></td><td><?= number_format($n) ?></td></tr>
                    <?php endforeach; ?>
                </table>
            </div>

            <div class="box" id="contact">
                <h3>Contact</h3>
                <div class="crow"><i class="bi bi-geo-alt-fill"></i><div><strong>Main Office</strong><br>Baybay 5 Boulevard, Borongan City, Eastern Samar</div></div>
                <div class="crow"><i class="bi bi-telephone-fill"></i><div><strong>Phone</strong><br>+63</div></div>
                <div class="crow"><i class="bi bi-envelope-fill"></i><div><strong>Email</strong><br><a href="mailto:info@mclcares.com">info@mclcares.com</a></div></div>
            </div>

            <div class="box">
                <h3>Follow</h3>
                <ul>
                    <li><a href="https://www.facebook.com/NonoyLibanan" target="_blank" rel="noopener">Facebook</a></li>
                    <li><a href="https://www.youtube.com/@4pspartylist889" target="_blank" rel="noopener">YouTube</a></li>
                    <li><a href="https://4ps.mclcares.com/" target="_blank" rel="noopener">4ps.mclcares.com</a></li>
                </ul>
            </div>
        </aside>
    </div>
</main>

<div class="pn">
    <div class="wrap"><a href="#top">&uarr; Back to top</a><a href="https://4ps.mclcares.com/" target="_blank" rel="noopener">4ps.mclcares.com</a></div>
</div>

<!-- ===== Footer ===== -->
<footer class="page-footer">
    <div class="footer-map-bg" aria-hidden="true">
        <img src="assets/img/phil-map.svg" alt="" style="width:100%;height:100%;object-fit:contain;">
    </div>

    <div class="footer-top">
        <div class="footer-brand">
            <img src="assets/logo/mcl-cares-lg.png" alt="MCL">
            <p>Stay informed and engaged by following our social media for updates and insights on policies that impact you. Join the conversation and be part of the movement driving positive change in our community!</p>
            <div class="footer-socials">
                <a href="https://www.facebook.com/NonoyLibanan" target="_blank" rel="noopener" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="https://www.youtube.com/@4pspartylist889" target="_blank" rel="noopener" aria-label="YouTube"><i class="bi bi-youtube"></i></a>
            </div>
        </div>

        <div class="footer-contact">
            <h6>Contact us</h6>
            <p>Baybay 5 Boulevard,<br>Borongan City, Eastern Samar<br>Philippines</p>
            <p><strong>Phone:</strong> +63</p>
            <p><strong>Email:</strong> <a href="mailto:info@mclcares.com">info@mclcares.com</a></p>
        </div>
    </div>

    <div class="footer-bottom">
        <span>© Copyright MCL. All Rights Reserved</span>
        <span>Borongan City — Eastern Samar</span>
    </div>
</footer>

<!-- ===== Login modal ===== -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal-box" id="modalBox">
        <div class="modal-logo-badge"><img src="assets/logo/mcl-cares-lg.png" alt="MCL Logo"></div>
        <div class="modal-form-inner">
            <div id="panePassword">
                <h2 class="modal-title">Login</h2>
                <form method="POST" action="login_process.php" id="loginForm" novalidate>
                    <div class="field-g" id="fieldUsername">
                        <div class="field-w">
                            <input type="text" id="username" name="username" value="" placeholder=" " autocomplete="username" required>
                            <label for="username">Username</label>
                        </div>
                        <p class="field-error-text"></p>
                    </div>
                    <div class="field-g" id="fieldPassword">
                        <div class="field-w">
                            <input type="password" id="password" name="password" placeholder=" " autocomplete="current-password" required>
                            <label for="password">Password</label>
                            <button type="button" class="tog-pass" id="togPass" tabindex="-1"><i class="bi bi-eye" id="togIcon"></i></button>
                        </div>
                        <p class="field-error-text"></p>
                    </div>
                    <div class="modal-btn-row">
                        <button type="button" class="btn-close-modal">Close</button>
                        <button type="submit" class="btn-submit" id="loginBtn">Login</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function openModal() {
    document.getElementById('modalOverlay').classList.add('open');
    document.body.style.overflow = 'hidden';
    setTimeout(function(){ var i = document.getElementById('username'); if (i) i.focus(); }, 360);
}
function closeModal() {
    document.getElementById('modalOverlay').classList.remove('open');
    document.body.style.overflow = '';
}
document.querySelectorAll('[data-open-login]').forEach(function(b){ b.addEventListener('click', openModal); });
document.querySelectorAll('.btn-close-modal').forEach(function(b){ b.addEventListener('click', closeModal); });
document.getElementById('modalOverlay').addEventListener('click', function(e){ if (e.target === this) closeModal(); });
document.addEventListener('keydown', function(e){ if (e.key === 'Escape') closeModal(); });

function setFieldError(id, msg) { var w = document.getElementById(id); if (!w) return; w.classList.add('has-error'); w.querySelector('.field-error-text').textContent = msg; }
function clearFieldError(id) { var w = document.getElementById(id); if (!w) return; w.classList.remove('has-error'); w.querySelector('.field-error-text').textContent = ''; }
function clearAllFieldErrors() { ['fieldUsername', 'fieldPassword'].forEach(clearFieldError); }

['username', 'password'].forEach(function(id){
    document.getElementById(id).addEventListener('input', function(){
        clearFieldError('field' + id.charAt(0).toUpperCase() + id.slice(1));
    });
});

var fieldErrors = [];
var serverFieldMap = { username:'fieldUsername', password:'fieldPassword', deviceName:'fieldDeviceName', address:'fieldAddress' };
if (fieldErrors && Object.keys(fieldErrors).length > 0) {
    document.addEventListener('DOMContentLoaded', function(){
        openModal();
        Object.keys(fieldErrors).forEach(function(k){ var w = serverFieldMap[k]; if (w) setFieldError(w, fieldErrors[k]); });
    });
}

document.getElementById('togPass').addEventListener('click', function(){
    var inp = document.getElementById('password'), ico = document.getElementById('togIcon');
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
});

document.getElementById('loginForm').addEventListener('submit', function (e) {
    e.preventDefault();
    var form = this, btn = document.getElementById('loginBtn');
    var u = document.getElementById('username').value.trim();
    var p = document.getElementById('password').value.trim();
    clearAllFieldErrors();
    var hasError = false;
    if (!u) { setFieldError('fieldUsername', 'Please enter your username'); hasError = true; }
    if (!p) { setFieldError('fieldPassword', 'Please enter your password'); hasError = true; }
    if (hasError) return;

    function resetBtn() { btn.disabled = false; btn.classList.remove('is-loading'); btn.textContent = 'Login'; }
    btn.disabled = true; btn.classList.add('is-loading');
    btn.innerHTML = '<span class="login-spinner" role="status" aria-label="Loading"></span>';

    fetch('login_process.php', { method:'POST', headers:{ 'X-Requested-With':'XMLHttpRequest' }, body:new FormData(form), credentials:'same-origin' })
    .then(function (r) { return r.text(); })
    .then(function (text) {
        var data;
        try { data = JSON.parse(text.slice(text.indexOf('{'))); }
        catch (err) { console.log('LOGIN RESPONSE (not JSON):', text); throw err; }

        if (data.success) {
            setTimeout(function () { window.location.href = data.redirect || '/backend/pages/index.php'; }, 1500);
            return;
        }
        resetBtn();
        if (data.fieldErrors) {
            Object.keys(data.fieldErrors).forEach(function (k) { var w = serverFieldMap[k]; if (w) setFieldError(w, data.fieldErrors[k]); });
            document.getElementById('password').value = '';
            document.getElementById('password').focus();
        } else if (data.error) {
            Swal.fire({ title:'Something went wrong', text:data.error, icon:'error', width:340, padding:'1.5rem', showConfirmButton:true, customClass:{ popup:'success-popup' } });
        }
    })
    .catch(function () {
        resetBtn();
        Swal.fire({ title:'Connection problem', text:'Could not reach the server. Please try again.', icon:'error', width:340, padding:'1.5rem', showConfirmButton:true, customClass:{ popup:'success-popup' } });
    });
});
</script>

<script>
(function(){
    history.pushState(null,'',location.href);
    window.addEventListener('popstate',function(){history.pushState(null,'',location.href);});
    window.addEventListener('keydown',function(e){
        if(e.altKey&&(e.key==='ArrowLeft'||e.key==='ArrowRight')){e.preventDefault();history.pushState(null,'',location.href);}
        if(e.key==='Backspace'){
            var t=document.activeElement,tag=t.tagName.toLowerCase(),type=(t.type||'').toLowerCase();
            var typing=tag==='textarea'||(tag==='input'&&['checkbox','radio','submit','button','file','image'].indexOf(type)===-1)||t.isContentEditable;
            if(!typing){e.preventDefault();history.pushState(null,'',location.href);}
        }
    });
    window.addEventListener('mousedown',function(e){if(e.button===3||e.button===4){e.preventDefault();history.pushState(null,'',location.href);}});
})();

if (new URLSearchParams(location.search).get('login') === '1') {
    openModal();
    history.replaceState(null, '', location.pathname);
}

(function () {
    function jumpToHash() {
        if (!location.hash) return;
        var el = document.querySelector(location.hash);
        if (el) el.scrollIntoView({ behavior: 'instant', block: 'start' });
    }
    jumpToHash();
    window.addEventListener('load', function () {
        jumpToHash();
        document.documentElement.style.scrollBehavior = 'smooth';
    });
})();
</script>
<!-- ===== Install-app banner (shows only when the app can be installed) ===== -->
<div class="install-bar js-install-app" role="region" aria-label="Install app">
    <img src="/assets/pwa/icon-192.png" alt="">
    <div class="ib-text"><b>Install the app</b>Open the registry from your home screen.</div>
    <button type="button" class="ib-go">Install</button>
    <button type="button" class="ib-x" aria-label="Dismiss">&times;</button>
</div>
<div class="install-bar js-install-ios" role="region" aria-label="Add to Home Screen">
    <img src="/assets/pwa/icon-192.png" alt="">
    <div class="ib-text"><b>Install the app</b>Add it to your Home Screen.</div>
    <button type="button" class="ib-go">How</button>
    <button type="button" class="ib-x" aria-label="Dismiss">&times;</button>
</div>
<script>
(function () {
    try { if (sessionStorage.getItem('eshInstallDismissed')) document.documentElement.classList.add('install-dismissed'); } catch (e) {}
    document.querySelectorAll('.install-bar .ib-x').forEach(function (x) {
        x.addEventListener('click', function (ev) {
            ev.stopPropagation();
            document.documentElement.classList.add('install-dismissed');
            try { sessionStorage.setItem('eshInstallDismissed', '1'); } catch (e) {}
        });
    });
    // Opened from the home-screen icon: go straight to the sign-in form
    if (document.documentElement.classList.contains('is-app') && typeof openModal === 'function') openModal();
})();
</script>
</body>
</html>