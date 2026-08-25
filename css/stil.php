<style>
:root {
    --ink: #14110e;
    --panel: #221c16;
    --cream: #f7f1e6;
    --paper: #fffaf3;
    --gold: #c9a227;
    --gold-soft: #e0c56a;
    --text: #2a241c;
    --muted: #6b6258;
    --line: #e6d9c2;
    --row: #f3ead8;
    --danger: #6b1d1d;
}

html {
    height: 100%;
}

body {
    margin: 0;
    padding: 0;
    min-height: 100%;
    color: var(--text);
    font-family: "Trebuchet MS", "Segoe UI", sans-serif;
    background-color: #1a1612;
    background-image:
        radial-gradient(circle at 8% 10%, rgba(201, 162, 39, 0.14), transparent 32%),
        radial-gradient(circle at 92% 88%, rgba(201, 162, 39, 0.08), transparent 28%),
        repeating-radial-gradient(circle at -18% 48%, rgba(255, 255, 255, 0.035) 0 2px, transparent 2px 9px),
        linear-gradient(180deg, #241e18 0%, #14110e 42%, #1a1612 100%);
}

p {
    margin: 0;
    padding: 0;
}

img {
    border: 0;
}

table {
    border-collapse: collapse;
}

table.no-spacing {
    border-spacing: 0;
    border-collapse: collapse;
}

img[src="images/sredinagore.jpg"],
img[src="images/sredinadole.jpg"] {
    display: none !important;
}

font[color="#D8E7F4"] {
    color: transparent !important;
    font-size: 1px !important;
    line-height: 8px !important;
}

font[color="darkblue"],
font[color="black"] {
    color: var(--text) !important;
}

font[color="white"] {
    color: var(--cream) !important;
}

.flt {
    float: left;
}
.flt1 {
    clear: left;
}
.flt2 {
    float: right;
}
.flt3 {
    float: left;
}

.app-banner {
    width: 100%;
    background: #14110e;
}

.app-banner-inner {
    display: flex;
    align-items: center;
    gap: 22px;
    padding: 18px 28px 16px;
    background: linear-gradient(90deg, #14110e 0%, #2c241c 52%, #14110e 100%);
    border-bottom: 3px solid var(--gold);
}

.vinyl-mark {
    width: 72px;
    height: 72px;
    border-radius: 50%;
    flex-shrink: 0;
    background:
        radial-gradient(circle at 50% 50%,
            #c9a227 0 7px,
            #1a1612 8px 12px,
            transparent 13px 16px,
            #1a1612 17px 22px,
            transparent 23px 26px,
            #1a1612 27px 32px,
            #0e0c0a 33px 100%);
    box-shadow: 0 0 0 4px rgba(201, 162, 39, 0.22), inset 0 0 0 1px rgba(255, 255, 255, 0.08);
}

.topblock {
    margin: 0;
}

.tp_txtplay {
    font: bold 20px/1.3 "Trebuchet MS", sans-serif;
    color: var(--cream) !important;
    text-decoration: none;
    background: transparent !important;
}

.tp_txtplay:hover {
    color: var(--gold-soft) !important;
    text-decoration: none;
    background: transparent !important;
}

.app-banner-sub {
    margin-top: 8px;
    color: var(--gold);
    letter-spacing: 0.14em;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: bold;
}

.tp_txtcss { font: bold 22px Trebuchet MS; color: #000000; }
.tp_home, .tp_home2 { font: bold 16px Trebuchet MS; color: #000000; margin: 0; text-decoration: none; }
.tp_pipe { display: inline; margin: 0 10px; }

.topbar {
    width: 100%;
    background: var(--panel) !important;
    border-bottom: 1px solid rgba(201, 162, 39, 0.35);
}

.topbar td {
    padding: 8px 10px;
    color: var(--cream);
    font: 13px/1.4 "Trebuchet MS", sans-serif;
}

.topbar a,
.topbar a:link,
.topbar a:visited {
    color: var(--gold) !important;
    background: transparent !important;
    text-decoration: none;
    font-weight: bold;
    letter-spacing: 0.04em;
    border: 1px solid rgba(201, 162, 39, 0.55);
    padding: 4px 12px;
    display: inline-block;
}

.topbar a:hover {
    color: var(--ink) !important;
    background: var(--gold) !important;
}

table.app-stage {
    width: 100%;
    background: transparent !important;
}

table.app-stage > tbody > tr > td {
    vertical-align: top;
    padding-top: 14px;
    padding-bottom: 22px;
}

table[bgcolor="#D8E7F4"] {
    background: var(--paper) !important;
    border: 1px solid var(--line) !important;
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
}

table[bgcolor="#D8E7F4"] table[bgcolor="#D8E7F4"] {
    box-shadow: none !important;
    border: none !important;
}

table[bgcolor="#B7F0F7"] {
    background: #f4ead3 !important;
}

body.print-list {
    background: var(--cream);
    color: var(--text);
}

table[bgcolor="#D8E7F4"] > tbody > tr > td {
    color: var(--text);
}

.nav-side {
    width: 100%;
    background: var(--panel) !important;
    border: 1px solid rgba(201, 162, 39, 0.35);
    box-shadow: 0 12px 28px rgba(0, 0, 0, 0.22);
}

.nav-side-title {
    padding: 16px 14px 10px;
    color: var(--gold);
    font: bold 15px/1.3 "Trebuchet MS", sans-serif;
    letter-spacing: 0.08em;
    border-bottom: 1px solid rgba(201, 162, 39, 0.35);
}

.nav-side-group {
    padding: 12px 14px 4px;
    color: #cfc6b8;
    font: bold 12px/1.3 "Trebuchet MS", sans-serif;
    letter-spacing: 0.08em;
    text-transform: uppercase;
}

.nav-side a,
.nav-side a:link,
.nav-side a:visited {
    display: block;
    padding: 8px 14px;
    color: var(--cream) !important;
    background: transparent !important;
    text-decoration: none;
    font: 14px/1.4 "Trebuchet MS", sans-serif;
    border-left: 3px solid transparent;
}

.nav-side a:hover {
    background: rgba(201, 162, 39, 0.14) !important;
    color: var(--gold-soft) !important;
    border-left-color: var(--gold);
    text-decoration: none;
}

.nav-side-spacer {
    height: 12px;
}

input[type="text"],
input[type="password"],
input[type="number"],
input[type="date"],
input[type="file"],
select,
textarea {
    font: 14px "Trebuchet MS", sans-serif;
    color: var(--text);
    background: #fff;
    border: 1px solid #d2c4aa;
    padding: 6px 8px;
    min-height: 32px;
    box-sizing: border-box;
}

input[type="text"]:focus,
input[type="password"]:focus,
input[type="number"]:focus,
input[type="date"]:focus,
select:focus,
textarea:focus {
    outline: 2px solid rgba(201, 162, 39, 0.55);
    border-color: var(--gold);
}

input[type="submit"],
button {
    font: bold 13px "Trebuchet MS", sans-serif;
    letter-spacing: 0.04em;
    color: var(--cream);
    background: var(--ink);
    border: 1px solid var(--gold);
    padding: 7px 14px;
    cursor: pointer;
}

input[type="submit"]:hover,
button:hover {
    background: var(--gold);
    color: var(--ink);
}

input[type="submit"][value="ОБРИШИ"],
input[type="submit"][value="OBRISI"] {
    background: var(--danger);
    border-color: #a33;
}

input[type="submit"][value="ОБРИШИ"]:hover,
input[type="submit"][value="OBRISI"]:hover {
    background: #8b2e2e;
    color: #fff;
}

table[border="1"] {
    background: #fff !important;
    border: 1px solid var(--line) !important;
}

table[border="1"] td {
    border: 1px solid var(--line) !important;
    padding: 8px 9px !important;
    font-size: 13px;
    color: var(--text);
    vertical-align: middle;
}

table[border="1"] > tbody > tr:first-child > td,
tr[bgcolor="#B7F3FE"] > td {
    background: var(--panel) !important;
    color: var(--cream) !important;
    font-weight: bold;
    letter-spacing: 0.03em;
}

table[border="1"] > tbody > tr:first-child > td font,
tr[bgcolor="#B7F3FE"] > td font,
table[border="1"] > tbody > tr:first-child > td b {
    color: var(--cream) !important;
}

table[border="1"] > tbody > tr:nth-child(even) > td {
    background: #fbf6ec;
}

table[border="1"] > tbody > tr:hover > td {
    background: var(--row);
}

table[border="1"] > tbody > tr:first-child:hover > td,
tr[bgcolor="#B7F3FE"]:hover > td {
    background: var(--panel) !important;
}

table[border="1"] img {
    border: 1px solid var(--line);
    background: #fff;
}

a:link,
a:visited {
    color: #6b4f12;
    text-decoration: none;
    background-color: transparent;
}

a:hover {
    color: #14110e;
    text-decoration: underline;
    background-color: transparent;
}

a:active {
    color: #8a6a16;
    background-color: transparent;
}

.app-footer,
td.app-footer {
    background: var(--ink) !important;
    color: #d9d0c3 !important;
    text-align: center;
    padding: 14px 10px !important;
    border-top: 3px solid var(--gold);
    font: 13px "Trebuchet MS", sans-serif;
}

.app-footer a,
.app-footer a:link,
.app-footer a:visited {
    color: var(--gold) !important;
    background: transparent !important;
}

.app-footer font,
.app-footer font[color="white"] {
    color: #d9d0c3 !important;
}

.welcome-hero,
.login-wrap {
    text-align: center;
    padding: 36px 24px 42px;
}

.welcome-hero h1,
.login-wrap h1 {
    margin: 0 0 12px;
    font-size: 28px;
    color: var(--ink);
}

.podnaslov {
    display: inline-block;
    margin-bottom: 14px;
    padding: 4px 12px;
    border: 1px solid var(--gold);
    color: #7a6418;
    letter-spacing: 0.16em;
    text-transform: uppercase;
    font-size: 11px;
    font-weight: bold;
}

.welcome-hero p {
    margin: 10px 0 0;
    color: var(--muted);
    font-size: 16px;
}

.login-wrap h1 {
    font-size: 22px;
    letter-spacing: 0.06em;
}

.login-wrap table td {
    padding: 6px 4px;
}

@media print {
    body {
        background: #ffffff !important;
        color: #000000 !important;
    }
    table[bgcolor="#D8E7F4"],
    table[bgcolor="#B7F0F7"] {
        box-shadow: none !important;
        border: 1px solid #000 !important;
        background: #fff !important;
    }
    a:link,
    a:visited {
        background: transparent !important;
        color: #000 !important;
    }
}

.rp_topcornn { margin: 0; }
.ft_bg { width: 100%; }
</style>
